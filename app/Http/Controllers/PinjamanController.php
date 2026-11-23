<?php

namespace App\Http\Controllers;

use App\Models\Pinjaman;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\Angsuran;
use Illuminate\Support\Facades\DB;

class PinjamanController extends Controller
{
    // Menampilkan daftar pinjaman
    // Menampilkan daftar pinjaman
public function index(Request $request)
{
    $search = $request->search;
    $status = $request->status;

    $pinjamans = Pinjaman::with(['anggota', 'pembuat'])
        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('kode_pinjaman', 'like', "%{$search}%")
                    ->orWhereHas('anggota', function ($anggota) use ($search) {
                        $anggota->where('nama', 'like', "%{$search}%");
                    });
            });
        })
        ->when(
            in_array($status, ['diajukan', 'disetujui', 'ditolak', 'berjalan', 'lunas']),
            function ($query) use ($status) {
                $query->where('status', $status);
            }
        )
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('pinjaman.index', compact(
        'pinjamans',
        'search',
        'status'
    ));
}

    // Menampilkan form tambah pinjaman
    public function create()
    {
        $anggotas = Anggota::where('status', 'aktif')->get();

        return view('pinjaman.create', compact('anggotas'));
    }

    // Menyimpan data pinjaman
    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggota,id',
            'nominal_pinjaman' => 'required|numeric|min:1',
            'tujuan' => 'required|string',
            'tenor_bulan' => 'required|integer|min:1',
            'bunga_persen' => 'required|numeric|min:0',
            'tanggal_pengajuan' => 'required|date',
        ]);

        Pinjaman::create([
            'kode_pinjaman' => 'PJM-' . strtoupper(Str::random(8)),
            'anggota_id' => $validated['anggota_id'],
            'nominal_pinjaman' => $validated['nominal_pinjaman'],
            'tujuan' => $validated['tujuan'],
            'tenor_bulan' => $validated['tenor_bulan'],
            'bunga_persen' => $validated['bunga_persen'],
            'tanggal_pengajuan' => $validated['tanggal_pengajuan'],
            'status' => 'diajukan',
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('pinjaman.index')
            ->with('success', 'Data pinjaman berhasil ditambahkan.');
    }

    // Menampilkan detail pinjaman
    public function show(string $id)
    {
        $pinjaman = Pinjaman::with([
            'anggota',
            'pembuat',
            'pengurus'
        ])->findOrFail($id);

        return view('pinjaman.show', compact('pinjaman'));
    }

    // Menampilkan form edit
    public function edit(string $id)
    {
        $pinjaman = Pinjaman::findOrFail($id);

        if ($pinjaman->status !== 'diajukan') {
            return redirect()->route('pinjaman.show', $id)
                ->with('error', 'Pinjaman yang sudah diproses tidak dapat diedit.');
        }

        $anggotas = Anggota::where('status', 'aktif')->get();

        return view('pinjaman.edit', compact('pinjaman', 'anggotas'));
    }

    // Memperbarui data pinjaman
    public function update(Request $request, string $id)
    {
        $pinjaman = Pinjaman::findOrFail($id);

        if ($pinjaman->status !== 'diajukan') {
            return redirect()->route('pinjaman.show', $id)
                ->with('error', 'Pinjaman yang sudah diproses tidak dapat diperbarui.');
        }

        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggota,id',
            'nominal_pinjaman' => 'required|numeric|min:1',
            'tujuan' => 'required|string',
            'tenor_bulan' => 'required|integer|min:1',
            'bunga_persen' => 'required|numeric|min:0',
            'tanggal_pengajuan' => 'required|date',
        ]);

        $pinjaman->update($validated);

        return redirect()->route('pinjaman.index')
            ->with('success', 'Data pinjaman berhasil diperbarui.');
    }

    // Menghapus data pinjaman
    public function destroy(string $id)
    {
        $pinjaman = Pinjaman::findOrFail($id);

        if ($pinjaman->status !== 'diajukan') {
            return back()->with('error', 'Pinjaman yang sudah diproses tidak dapat dihapus.');
        }

        $pinjaman->delete();

        return redirect()->route('pinjaman.index')
            ->with('success', 'Data pinjaman berhasil dihapus.');
    }

    // Menyetujui pinjaman
    public function setujui(Request $request, $id)
    {
        $validated = $request->validate([
            'jumlah_disetujui' => 'required|numeric|min:1',
            'catatan_persetujuan' => 'nullable|string',
        ]);

        $pinjaman = Pinjaman::findOrFail($id);

        if ($pinjaman->status !== 'diajukan') {
            return back()->with('error', 'Pinjaman tidak dapat disetujui.');
        }

        if ($validated['jumlah_disetujui'] > $pinjaman->nominal_pinjaman) {
            return back()->with('error', 'Jumlah persetujuan tidak boleh melebihi pengajuan.');
        }

        $pinjaman->update([
            'status' => 'disetujui',
            'jumlah_disetujui' => $validated['jumlah_disetujui'],
            'catatan_persetujuan' => $validated['catatan_persetujuan'] ?? null,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('pinjaman.show', $id)
            ->with('success', 'Pinjaman berhasil disetujui.');
    }

    // Menolak pinjaman
    public function tolak(Request $request, $id)
    {
        $validated = $request->validate([
            'catatan_persetujuan' => 'required|string',
        ]);

        $pinjaman = Pinjaman::findOrFail($id);

        if ($pinjaman->status !== 'diajukan') {
            return back()->with('error', 'Pinjaman tidak dapat ditolak.');
        }

        $pinjaman->update([
            'status' => 'ditolak',
            'catatan_persetujuan' => $validated['catatan_persetujuan'],
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('pinjaman.show', $id)
            ->with('success', 'Pinjaman berhasil ditolak.');
    }

    // Mencairkan pinjaman
    public function cairkan($id)
    {
        DB::transaction(function () use ($id) {
            $pinjaman = Pinjaman::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pinjaman->status !== 'disetujui') {
                abort(422, 'Pinjaman belum disetujui atau sudah dicairkan.');
            }

            $pokok = (float) $pinjaman->jumlah_disetujui;
            $tenor = (int) $pinjaman->tenor_bulan;
            $bungaPersen = (float) $pinjaman->bunga_persen;

            if ($pokok <= 0 || $tenor <= 0) {
                abort(422, 'Jumlah pinjaman atau tenor tidak valid.');
            }

            if (Angsuran::where('pinjaman_id', $pinjaman->id)->exists()) {
                abort(422, 'Jadwal angsuran sudah tersedia.');
            }

            $totalBunga = round(
                $pokok * ($bungaPersen / 100) * $tenor,
                2
            );

            $pokokPerBulan = round($pokok / $tenor, 2);
            $bungaPerBulan = round($totalBunga / $tenor, 2);

            $sisaPokok = $pokok;
            $sisaBunga = $totalBunga;

            $tanggalCair = now();

            for ($i = 1; $i <= $tenor; $i++) {
                $pokokAngsuran = $i === $tenor
                    ? $sisaPokok
                    : $pokokPerBulan;

                $bungaAngsuran = $i === $tenor
                    ? $sisaBunga
                    : $bungaPerBulan;

                $totalTagihan = round(
                    $pokokAngsuran + $bungaAngsuran,
                    2
                );

                Angsuran::create([
                    'pinjaman_id' => $pinjaman->id,
                    'angsuran_ke' => $i,
                    'tanggal_jatuh_tempo' => $tanggalCair
                        ->copy()
                        ->addMonthsNoOverflow($i)
                        ->toDateString(),
                    'nominal_tagihan' => $totalTagihan,
                    'nominal_dibayar' => 0,
                    'denda' => 0,
                    'status' => 'menunggu',
                ]);

                $sisaPokok = round(
                    $sisaPokok - $pokokAngsuran,
                    2
                );

                $sisaBunga = round(
                    $sisaBunga - $bungaAngsuran,
                    2
                );
            }

            $pinjaman->update([
                'status' => 'berjalan',
                'tanggal_pencairan' => $tanggalCair->toDateString(),
            ]);
        });

        return redirect()
            ->route('pinjaman.show', $id)
            ->with('success', 'Pinjaman berhasil dicairkan dan jadwal angsuran berhasil dibuat.');
    }

}
