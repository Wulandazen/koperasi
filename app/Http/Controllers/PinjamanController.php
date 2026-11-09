<?php

namespace App\Http\Controllers;

use App\Models\Pinjaman;
use App\Models\Anggota;
use App\Services\AngsuranService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PinjamanController extends Controller
{
    /**
     * Menampilkan daftar pinjaman.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $pinjamans = Pinjaman::with([
            'anggota',
            'pembuat',
            'pengurus',
        ])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode_pinjaman', 'like', "%{$search}%")
                        ->orWhereHas('anggota', function ($anggota) use ($search) {
                            $anggota->where('nama', 'like', "%{$search}%");
                        });
                });
            })
            ->when(
                in_array($status, Pinjaman::STATUSES, true),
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

    /**
     * Menampilkan form pengajuan pinjaman.
     */
    public function create()
    {
        $anggotas = Anggota::where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        return view('pinjaman.create', compact('anggotas'));
    }

    /**
     * Menyimpan pengajuan pinjaman baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id' => [
                'required',
                'exists:anggota,id,status,aktif',
            ],
            'nominal_pinjaman' => [
                'required',
                'numeric',
                'min:1',
            ],
            'tujuan' => [
                'required',
                'string',
                'max:2000',
            ],
            'tenor_bulan' => [
                'required',
                'integer',
                'min:1',
            ],
            'bunga_persen' => [
                'required',
                'numeric',
                'min:0',
                'max:999.99',
            ],
            'tanggal_pengajuan' => [
                'required',
                'date',
            ],
        ]);

        do {
            $kodePinjaman = 'PJM-' . strtoupper(Str::random(8));
        } while (
            Pinjaman::where('kode_pinjaman', $kodePinjaman)->exists()
        );

        Pinjaman::create([
            'kode_pinjaman' => $kodePinjaman,
            'anggota_id' => $validated['anggota_id'],
            'nominal_pinjaman' => $validated['nominal_pinjaman'],
            'tujuan' => $validated['tujuan'],
            'tenor_bulan' => $validated['tenor_bulan'],
            'bunga_persen' => $validated['bunga_persen'],
            'tanggal_pengajuan' => $validated['tanggal_pengajuan'],
            'status' => Pinjaman::STATUS_DIAJUKAN,
            'created_by' => Auth::id(),
        ]);

        return redirect()
            ->route('pinjaman.index')
            ->with('success', 'Pengajuan pinjaman berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail pinjaman.
     */
    public function show(string $id)
    {
        $pinjaman = Pinjaman::with([
            'anggota',
            'pembuat',
            'pengurus',
            'angsuran',
        ])->findOrFail($id);

        return view('pinjaman.show', compact('pinjaman'));
    }

    /**
     * Menampilkan form edit pinjaman.
     */
    public function edit(string $id)
    {
        $pinjaman = Pinjaman::findOrFail($id);

        if (!$pinjaman->isDiajukan()) {
            return redirect()
                ->route('pinjaman.show', $id)
                ->with('error', 'Pinjaman yang sudah diproses tidak dapat diedit.');
        }

        $anggotas = Anggota::where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        return view('pinjaman.edit', compact(
            'pinjaman',
            'anggotas'
        ));
    }

    /**
     * Memperbarui data pinjaman.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'anggota_id' => [
                'required',
                'exists:anggota,id,status,aktif',
            ],
            'nominal_pinjaman' => [
                'required',
                'numeric',
                'min:1',
            ],
            'tujuan' => [
                'required',
                'string',
                'max:2000',
            ],
            'tenor_bulan' => [
                'required',
                'integer',
                'min:1',
            ],
            'bunga_persen' => [
                'required',
                'numeric',
                'min:0',
                'max:999.99',
            ],
            'tanggal_pengajuan' => [
                'required',
                'date',
            ],
        ]);

        DB::transaction(function () use ($id, $validated) {
            $pinjaman = Pinjaman::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$pinjaman->isDiajukan()) {
                throw ValidationException::withMessages([
                    'status' => 'Pinjaman yang sudah diproses tidak dapat diperbarui.',
                ]);
            }

            $pinjaman->update($validated);
        });

        return redirect()
            ->route('pinjaman.index')
            ->with('success', 'Data pinjaman berhasil diperbarui.');
    }

    /**
     * Menghapus data pinjaman.
     */
    public function destroy(string $id)
    {
        DB::transaction(function () use ($id) {
            $pinjaman = Pinjaman::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$pinjaman->isDiajukan()) {
                throw ValidationException::withMessages([
                    'status' => 'Pinjaman yang sudah diproses tidak dapat dihapus.',
                ]);
            }

            $pinjaman->delete();
        });

        return redirect()
            ->route('pinjaman.index')
            ->with('success', 'Data pinjaman berhasil dihapus.');
    }

    /**
     * Menyetujui pengajuan pinjaman.
     */
    public function setujui(Request $request, string $id)
    {
        $validated = $request->validate([
            'jumlah_disetujui' => [
                'required',
                'numeric',
                'min:1',
            ],
            'catatan_persetujuan' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use ($id, $validated) {
            $pinjaman = Pinjaman::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$pinjaman->isDiajukan()) {
                throw ValidationException::withMessages([
                    'status' => 'Pinjaman ini sudah diproses.',
                ]);
            }

            if (
                (float) $validated['jumlah_disetujui'] >
                (float) $pinjaman->nominal_pinjaman
            ) {
                throw ValidationException::withMessages([
                    'jumlah_disetujui' =>
                        'Jumlah persetujuan tidak boleh melebihi nominal pengajuan.',
                ]);
            }

            $pinjaman->update([
                'status' => Pinjaman::STATUS_DISETUJUI,
                'jumlah_disetujui' => $validated['jumlah_disetujui'],
                'catatan_persetujuan' =>
                    $validated['catatan_persetujuan'] ?? null,
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);
        });

        return redirect()
            ->route('pinjaman.show', $id)
            ->with('success', 'Pinjaman berhasil disetujui.');
    }

    /**
     * Menolak pengajuan pinjaman.
     */
    public function tolak(Request $request, string $id)
    {
        $validated = $request->validate([
            'catatan_persetujuan' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use ($id, $validated) {
            $pinjaman = Pinjaman::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$pinjaman->isDiajukan()) {
                throw ValidationException::withMessages([
                    'status' => 'Pinjaman tidak dapat ditolak karena sudah diproses.',
                ]);
            }

            $pinjaman->update([
                'status' => Pinjaman::STATUS_DITOLAK,
                'catatan_persetujuan' => $validated['catatan_persetujuan'],
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);
        });

        return redirect()
            ->route('pinjaman.show', $id)
            ->with('success', 'Pinjaman berhasil ditolak.');
    }

    /**
     * Mencairkan pinjaman dan membuat jadwal angsuran otomatis.
     */
    public function cairkan(string $id, AngsuranService $angsuranService)
    {
        DB::transaction(function () use ($id, $angsuranService) {
            $pinjaman = Pinjaman::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$pinjaman->isDisetujui()) {
                throw ValidationException::withMessages([
                    'status' => 'Hanya pinjaman yang disetujui yang dapat dicairkan.',
                ]);
            }

            if ((float) $pinjaman->jumlah_disetujui <= 0) {
                throw ValidationException::withMessages([
                    'jumlah_disetujui' => 'Jumlah pinjaman yang disetujui belum valid.',
                ]);
            }

            $pinjaman->update([
                'status' => Pinjaman::STATUS_BERJALAN,
                'tanggal_pencairan' => now()->toDateString(),
            ]);

            // Membuat jadwal angsuran dalam transaksi yang sama.
            $angsuranService->generate($pinjaman);
        });

        return redirect()
            ->route('pinjaman.show', $id)
            ->with(
                'success',
                'Pinjaman berhasil dicairkan dan jadwal angsuran berhasil dibuat.'
            );
    }
}
