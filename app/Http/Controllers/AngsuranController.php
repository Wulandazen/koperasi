<?php

namespace App\Http\Controllers;

use App\Models\Angsuran;
use App\Models\PembayaranAngsuran;
use App\Models\Pinjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AngsuranController extends Controller
{
    /**
     * Menampilkan daftar angsuran.
     */
    public function index(Request $request)
    {
        $query = Angsuran::with([
            'pinjaman.anggota',
        ]);

        // Pencarian kode pinjaman atau nama anggota.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('pinjaman', function ($q) use ($search) {
                $q->where('kode_pinjaman', 'like', "%{$search}%")
                    ->orWhereHas('anggota', function ($anggota) use ($search) {
                        $anggota->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        // Filter status angsuran.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Ringkasan berdasarkan hasil pencarian dan filter.
        $ringkasanQuery = clone $query;

        $ringkasan = [
            'total_tagihan' => (clone $ringkasanQuery)->sum('total_tagihan'),
            'total_dibayar' => (clone $ringkasanQuery)->sum('total_dibayar'),

            'sisa_tagihan' => (clone $ringkasanQuery)
                ->selectRaw('COALESCE(SUM(GREATEST(total_tagihan - total_dibayar, 0)), 0) as total')
                ->value('total'),

            'belum_bayar' => (clone $ringkasanQuery)
                ->where('status', Angsuran::STATUS_BELUM_BAYAR)
                ->count(),

            'sebagian' => (clone $ringkasanQuery)
                ->where('status', Angsuran::STATUS_SEBAGIAN)
                ->count(),

            'lunas' => (clone $ringkasanQuery)
                ->where('status', Angsuran::STATUS_LUNAS)
                ->count(),

            'terlambat' => (clone $ringkasanQuery)
                ->where('status', '!=', Angsuran::STATUS_LUNAS)
                ->whereDate('jatuh_tempo', '<', now()->toDateString())
                ->count(),
        ];

        $angsurans = $query
            ->orderBy('jatuh_tempo')
            ->orderBy('angsuran_ke')
            ->paginate(10)
            ->withQueryString();

        return view('angsuran.index', compact(
            'angsurans',
            'ringkasan'
        ));
    }

    /**
     * Menampilkan detail angsuran dan riwayat pembayaran.
     */
    public function show(Angsuran $angsuran)
    {
        $angsuran->load([
            'pinjaman.anggota',
            'pembayarans.petugas',
        ]);

        return view('angsuran.show', compact('angsuran'));
    }

    /**
     * Mencatat pembayaran angsuran.
     * Mendukung pembayaran sebagian maupun lunas.
     */
    public function bayar(Request $request, Angsuran $angsuran)
    {
        $validated = $request->validate([
            'nominal_dibayar' => [
                'required',
                'numeric',
                'min:0.01',
            ],
            'tanggal_bayar' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'keterangan' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        DB::transaction(function () use ($angsuran, $validated) {

            // Kunci data angsuran agar tidak dibayar bersamaan.
            $angsuran = Angsuran::whereKey($angsuran->id)
                ->lockForUpdate()
                ->firstOrFail();

            $pinjaman = Pinjaman::whereKey($angsuran->pinjaman_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pinjaman->status !== Pinjaman::STATUS_BERJALAN) {
                throw ValidationException::withMessages([
                    'nominal_dibayar' => 'Pinjaman ini tidak dalam status berjalan.',
                ]);
            }

            if ($angsuran->status === Angsuran::STATUS_LUNAS) {
                throw ValidationException::withMessages([
                    'nominal_dibayar' => 'Angsuran ini sudah lunas.',
                ]);
            }

            // Hitung dalam satuan sen untuk menghindari selisih pembulatan.
            $totalTagihanSen = (int) round(
                (float) $angsuran->total_tagihan * 100
            );

            $totalDibayarSen = (int) round(
                (float) $angsuran->total_dibayar * 100
            );

            $sisaTagihanSen = $totalTagihanSen - $totalDibayarSen;

            $jumlahBayarSen = (int) round(
                (float) $validated['nominal_dibayar'] * 100
            );

            if ($sisaTagihanSen <= 0) {
                throw ValidationException::withMessages([
                    'nominal_dibayar' => 'Angsuran ini tidak memiliki sisa tagihan.',
                ]);
            }

            if ($jumlahBayarSen > $sisaTagihanSen) {
                throw ValidationException::withMessages([
                    'nominal_dibayar' => 'Pembayaran melebihi sisa tagihan Rp'
                        . number_format($sisaTagihanSen / 100, 0, ',', '.')
                        . '.',
                ]);
            }

            // Hitung total pembayaran setelah transaksi ini.
            $totalSetelahBayarSen = $totalDibayarSen + $jumlahBayarSen;

            $sudahLunas = $totalSetelahBayarSen >= $totalTagihanSen;

            // Buat kode pembayaran unik.
            $kodePembayaran = 'BYR-'
                . now()->format('YmdHis')
                . '-'
                . strtoupper(Str::random(5));

            // Simpan riwayat pembayaran baru.
            PembayaranAngsuran::create([
                'angsuran_id' => $angsuran->id,
                'kode_pembayaran' => $kodePembayaran,
                'tanggal_bayar' => $validated['tanggal_bayar'],
                'jumlah_bayar' => $jumlahBayarSen / 100,
                'dibayar_oleh' => Auth::id(),
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            // Perbarui total pembayaran dan status angsuran.
            $angsuran->update([
                'total_dibayar' => $totalSetelahBayarSen / 100,

                'nominal_dibayar' => $totalSetelahBayarSen / 100,

                'tanggal_bayar' => $validated['tanggal_bayar'],

                'status' => $sudahLunas
                    ? Angsuran::STATUS_LUNAS
                    : Angsuran::STATUS_SEBAGIAN,

                'paid_at' => $sudahLunas
                    ? now()
                    : null,
            ]);

            // Periksa apakah semua angsuran pinjaman sudah lunas.
            $masihAdaTunggakan = Angsuran::where('pinjaman_id', $pinjaman->id)
                ->where('status', '!=', Angsuran::STATUS_LUNAS)
                ->exists();

            // Pinjaman otomatis lunas jika seluruh angsuran sudah lunas.
            if (!$masihAdaTunggakan) {
                $pinjaman->update([
                    'status' => Pinjaman::STATUS_LUNAS,
                    'lunas_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('angsuran.show', $angsuran->id)
            ->with('success', 'Pembayaran angsuran berhasil dicatat.');
    }
}
