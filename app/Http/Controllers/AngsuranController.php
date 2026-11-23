<?php

namespace App\Http\Controllers;

use App\Models\Angsuran;
use App\Models\Pinjaman;
use Illuminate\Support\Facades\DB;

class AngsuranController extends Controller
{
    // Menampilkan daftar angsuran
    public function index()
    {
        $angsurans = Angsuran::with('pinjaman.anggota')
            ->latest()
            ->paginate(10);

        return view('angsuran.index', compact('angsurans'));
    }

    // Menampilkan detail angsuran
    public function show($id)
    {
        $angsuran = Angsuran::with('pinjaman.anggota')
            ->findOrFail($id);

        return view('angsuran.show', compact('angsuran'));
    }

    // Melakukan pembayaran angsuran
    public function bayar($id)
    {
        DB::transaction(function () use ($id) {

            $angsuran = Angsuran::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $pinjaman = Pinjaman::whereKey($angsuran->pinjaman_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Memastikan pinjaman sedang berjalan
            if ($pinjaman->status !== 'berjalan') {
                abort(422, 'Pinjaman belum berjalan atau sudah lunas.');
            }

            // Memastikan angsuran belum dibayar
            if (!in_array($angsuran->status, ['menunggu', 'terlambat'], true)) {
                abort(422, 'Angsuran sudah dibayar.');
            }

            // Menghitung total pembayaran
            $totalBayar = round(
                (float) $angsuran->nominal_tagihan
                + (float) $angsuran->denda,
                2
            );

            // Menyimpan pembayaran
            $angsuran->update([
                'nominal_dibayar' => $totalBayar,
                'tanggal_bayar' => now()->toDateString(),
                'status' => 'dibayar',
            ]);

            // Memeriksa angsuran yang belum dibayar
            $belumDibayar = Angsuran::where(
                'pinjaman_id',
                $pinjaman->id
            )
                ->where('status', '!=', 'dibayar')
                ->exists();

            // Mengubah status pinjaman jika semua angsuran lunas
            if (!$belumDibayar) {
                $pinjaman->update([
                    'status' => 'lunas',
                    'lunas_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('angsuran.index')
            ->with('success', 'Pembayaran angsuran berhasil dicatat.');
    }
}
