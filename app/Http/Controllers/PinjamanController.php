<?php

namespace App\Http\Controllers;

use App\Models\Pinjaman;
use App\Models\Anggota;
use App\Models\Angsuran;
use App\Services\AngsuranService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PinjamanController extends Controller
{
    /**
     * Memastikan hanya admin dan pengurus yang dapat mengelola pinjaman.
     */
    private function authorizeManagement(): void
    {
        abort_unless(
            Auth::user()->hasAnyRole(['admin', 'pengurus']),
            403,
            'Anda tidak memiliki akses untuk mengelola pinjaman.'
        );
    }

    /**
     * Memastikan user hanya dapat melihat pinjaman miliknya sendiri.
     */
    private function authorizeView(Pinjaman $pinjaman): void
    {
        $user = Auth::user();

        if ($user->hasAnyRole(['admin', 'pengurus'])) {
            return;
        }

        abort_unless(
            $user->role === 'user'
            && $user->anggota_id !== null
            && (int) $user->anggota_id === (int) $pinjaman->anggota_id,
            403,
            'Anda tidak memiliki akses untuk melihat pinjaman ini.'
        );
    }

    // Menampilkan daftar pinjaman
    public function index(Request $request)
    {
        $user = Auth::user();

        $search = $request->input('search');
        $status = $request->input('status');

        $query = Pinjaman::with([
            'anggota',
            'pembuat',
            'pengurus',
        ]);

        // User hanya melihat pinjaman miliknya sendiri.
        if ($user->role === 'user') {
            abort_if(
                $user->anggota_id === null,
                403,
                'Akun Anda belum terhubung dengan data anggota.'
            );

            $query->where('anggota_id', $user->anggota_id);
        } else {
            $this->authorizeManagement();
        }

        $pinjamans = $query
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

    // Form pengajuan pinjaman
    public function create()
    {
        $this->authorizeManagement();

        $anggotas = Anggota::where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        return view('pinjaman.create', compact('anggotas'));
    }

    // Menyimpan pengajuan pinjaman
    public function store(Request $request)
    {
        $this->authorizeManagement();

        $validated = $request->validate([
            'anggota_id' => ['required', 'exists:anggota,id,status,aktif'],
            'nominal_pinjaman' => ['required', 'numeric', 'min:1'],
            'tujuan' => ['required', 'string', 'max:2000'],
            'tenor_bulan' => ['required', 'integer', 'min:1'],
            'bunga_persen' => ['required', 'numeric', 'min:0', 'max:999.99'],
            'tanggal_pengajuan' => ['required', 'date'],
        ]);

        do {
            $kodePinjaman = 'PJM-' . strtoupper(Str::random(8));
        } while (Pinjaman::where('kode_pinjaman', $kodePinjaman)->exists());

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

    // Detail pinjaman
    public function show(string $id)
    {
        $pinjaman = Pinjaman::with([
            'anggota',
            'pembuat',
            'pengurus',
            'angsuran',
        ])->findOrFail($id);

        $this->authorizeView($pinjaman);

        return view('pinjaman.show', compact('pinjaman'));
    }

    // Form edit pinjaman
    public function edit(string $id)
    {
        $this->authorizeManagement();

        $pinjaman = Pinjaman::findOrFail($id);

        if (!$pinjaman->isDiajukan()) {
            return redirect()
                ->route('pinjaman.show', $id)
                ->with('error', 'Pinjaman yang sudah diproses tidak dapat diedit.');
        }

        $anggotas = Anggota::where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        return view('pinjaman.edit', compact('pinjaman', 'anggotas'));
    }

    // Memperbarui pengajuan
    public function update(Request $request, string $id)
    {
        $this->authorizeManagement();

        $validated = $request->validate([
            'anggota_id' => ['required', 'exists:anggota,id,status,aktif'],
            'nominal_pinjaman' => ['required', 'numeric', 'min:1'],
            'tujuan' => ['required', 'string', 'max:2000'],
            'tenor_bulan' => ['required', 'integer', 'min:1'],
            'bunga_persen' => ['required', 'numeric', 'min:0', 'max:999.99'],
            'tanggal_pengajuan' => ['required', 'date'],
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

    // Menghapus pengajuan
    public function destroy(string $id)
    {
        $this->authorizeManagement();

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

    // Menyetujui pinjaman
    public function setujui(Request $request, string $id)
    {
        $this->authorizeManagement();

        $validated = $request->validate([
            'jumlah_disetujui' => ['required', 'numeric', 'min:1'],
            'catatan_persetujuan' => ['nullable', 'string', 'max:2000'],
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

            if ((float) $validated['jumlah_disetujui'] > (float) $pinjaman->nominal_pinjaman) {
                throw ValidationException::withMessages([
                    'jumlah_disetujui' => 'Jumlah persetujuan tidak boleh melebihi nominal pengajuan.',
                ]);
            }

            $pinjaman->update([
                'status' => Pinjaman::STATUS_DISETUJUI,
                'jumlah_disetujui' => $validated['jumlah_disetujui'],
                'catatan_persetujuan' => $validated['catatan_persetujuan'] ?? null,
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);
        });

        return redirect()
            ->route('pinjaman.show', $id)
            ->with('success', 'Pinjaman berhasil disetujui.');
    }

    // Menolak pinjaman
    public function tolak(Request $request, string $id)
    {
        $this->authorizeManagement();

        $validated = $request->validate([
            'catatan_persetujuan' => ['required', 'string', 'max:2000'],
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

    // Mencairkan pinjaman dan membuat jadwal angsuran
    public function cairkan(string $id, AngsuranService $angsuranService)
    {
        $this->authorizeManagement();

        DB::transaction(function () use ($id, $angsuranService) {
            $pinjaman = Pinjaman::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pinjaman->status !== 'disetujui') {
                abort(422, 'Pinjaman belum disetujui atau sudah dicairkan.');
            }

            if ((float) $pinjaman->jumlah_disetujui <= 0 || (int) $pinjaman->tenor_bulan <= 0) {
                abort(422, 'Jumlah pinjaman atau tenor tidak valid.');
            }

            if (Angsuran::where('pinjaman_id', $pinjaman->id)->exists()) {
                abort(422, 'Jadwal angsuran sudah tersedia.');
            }

            $pinjaman->update([
                'status' => 'berjalan',
                'tanggal_pencairan' => now()->toDateString(),
            ]);

            // Membuat jadwal angsuran menggunakan service terbaru.
            $angsuranService->generate($pinjaman);
        });

        return redirect()
            ->route('pinjaman.show', $id)
            ->with('success', 'Pinjaman berhasil dicairkan dan jadwal angsuran berhasil dibuat.');
    }
}
