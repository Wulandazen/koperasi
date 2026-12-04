<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Simpanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SimpananController extends Controller
{
    /**
     * Memastikan hanya admin dan pengurus
     * yang dapat mengelola data simpanan.
     */
    private function authorizeManagement(): void
    {
        abort_unless(
            Auth::user()->hasAnyRole(['admin', 'pengurus']),
            403,
            'Anda tidak memiliki akses untuk mengelola simpanan.'
        );
    }

    /**
     * Memastikan user hanya dapat melihat
     * simpanan miliknya sendiri.
     */
    private function authorizeView(Simpanan $simpanan): void
    {
        $user = Auth::user();

        if ($user->hasAnyRole(['admin', 'pengurus'])) {
            return;
        }

        abort_unless(
            $user->isUser()
            && $user->anggota_id !== null
            && (int) $user->anggota_id === (int) $simpanan->anggota_id,
            403,
            'Anda tidak memiliki akses ke simpanan ini.'
        );
    }

    /**
     * Menampilkan daftar simpanan.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = Simpanan::with([
            'anggota',
            'pembuat',
            'verifikator',
        ]);

        // User hanya melihat simpanan miliknya.
        if ($user->isUser()) {
            abort_if(
                $user->anggota_id === null,
                403,
                'Akun Anda belum terhubung dengan data anggota.'
            );

            $query->where('anggota_id', $user->anggota_id);
        } else {
            abort_unless(
                $user->hasAnyRole(['admin', 'pengurus']),
                403,
                'Anda tidak memiliki akses ke data simpanan.'
            );
        }

        // Filter pencarian.
        $query
            ->when($request->filled('search'), function ($q) use ($request) {
                $keyword = $request->search;

                $q->where(function ($sub) use ($keyword) {
                    $sub->where('kode_transaksi', 'like', "%{$keyword}%")
                        ->orWhereHas('anggota', function ($a) use ($keyword) {
                            $a->where('nama', 'like', "%{$keyword}%")
                                ->orWhere('no_anggota', 'like', "%{$keyword}%");
                        });
                });
            })

            // Filter jenis simpanan.
            ->when($request->filled('jenis'), function ($q) use ($request) {
                $q->where('jenis', $request->jenis);
            })

            // Filter status.
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('status', $request->status);
            })

            // Filter tanggal mulai.
            ->when($request->filled('dari'), function ($q) use ($request) {
                $q->whereDate('tanggal_transaksi', '>=', $request->dari);
            })

            // Filter tanggal akhir.
            ->when($request->filled('sampai'), function ($q) use ($request) {
                $q->whereDate('tanggal_transaksi', '<=', $request->sampai);
            });

        // Daftar simpanan.
        $simpanan = (clone $query)
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        // Rekap hanya dari simpanan yang terverifikasi.
        // Untuk user, rekap hanya milik user tersebut.
        $rekap = (clone $query)
            ->where('status', 'terverifikasi')
            ->selectRaw("
                COALESCE(
                    SUM(CASE WHEN jenis = 'pokok'
                        THEN nominal ELSE 0 END), 0
                ) as total_pokok,

                COALESCE(
                    SUM(CASE WHEN jenis = 'wajib'
                        THEN nominal ELSE 0 END), 0
                ) as total_wajib,

                COALESCE(
                    SUM(CASE WHEN jenis = 'sukarela'
                        THEN nominal ELSE 0 END), 0
                ) as total_sukarela,

                COALESCE(SUM(nominal), 0) as total_simpanan
            ")
            ->first();

        return view('simpanan.index', compact(
            'simpanan',
            'rekap'
        ));
    }

    /**
     * Menampilkan formulir tambah simpanan.
     */
    public function create()
    {
        $this->authorizeManagement();

        $anggota = Anggota::where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        return view('simpanan.create', compact('anggota'));
    }

    /**
     * Menyimpan data simpanan baru.
     */
    public function store(Request $request)
    {
        $this->authorizeManagement();

        $validated = $request->validate([
            'anggota_id' => [
                'required',
                'integer',
                Rule::exists('anggota', 'id')
                    ->where('status', 'aktif'),
            ],

            'jenis' => [
                'required',
                Rule::in(['pokok', 'wajib', 'sukarela']),
            ],

            'nominal' => [
                'required',
                'numeric',
                'gt:0',
                'max:9999999999999',
            ],

            'tanggal_transaksi' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            Simpanan::create([
                'anggota_id' => $validated['anggota_id'],
                'kode_transaksi' => 'SMP-' . Str::upper(Str::random(8)),
                'jenis' => $validated['jenis'],
                'nominal' => $validated['nominal'],
                'tanggal_transaksi' => $validated['tanggal_transaksi'],
                'status' => 'menunggu',
                'keterangan' => $validated['keterangan'] ?? null,
                'dibuat_oleh' => Auth::id(),
            ]);
        });

        return redirect()
            ->route('simpanans.index')
            ->with('success', 'Data simpanan berhasil ditambahkan dan menunggu verifikasi.');
    }

    /**
     * Menampilkan detail simpanan.
     */
    public function show(Simpanan $simpanan)
    {
        $this->authorizeView($simpanan);

        $simpanan->load([
            'anggota',
            'pembuat',
            'verifikator',
        ]);

        return view('simpanan.show', compact('simpanan'));
    }

    /**
     * Menampilkan formulir edit simpanan.
     */
    public function edit(Simpanan $simpanan)
    {
        $this->authorizeManagement();

        abort_unless(
            $simpanan->status === 'menunggu',
            403,
            'Hanya simpanan yang menunggu verifikasi yang dapat diedit.'
        );

        $anggota = Anggota::where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        return view('simpanan.edit', compact(
            'simpanan',
            'anggota'
        ));
    }

    /**
     * Memperbarui data simpanan.
     */
    public function update(Request $request, Simpanan $simpanan)
    {
        $this->authorizeManagement();

        abort_unless(
            $simpanan->status === 'menunggu',
            403,
            'Hanya simpanan yang menunggu verifikasi yang dapat diperbarui.'
        );

        $validated = $request->validate([
            'anggota_id' => [
                'required',
                'integer',
                Rule::exists('anggota', 'id')
                    ->where('status', 'aktif'),
            ],

            'jenis' => [
                'required',
                Rule::in(['pokok', 'wajib', 'sukarela']),
            ],

            'nominal' => [
                'required',
                'numeric',
                'gt:0',
                'max:9999999999999',
            ],

            'tanggal_transaksi' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $simpanan->update([
            'anggota_id' => $validated['anggota_id'],
            'jenis' => $validated['jenis'],
            'nominal' => $validated['nominal'],
            'tanggal_transaksi' => $validated['tanggal_transaksi'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()
            ->route('simpanans.index')
            ->with('success', 'Data simpanan berhasil diperbarui.');
    }

    /**
     * Menghapus data simpanan.
     */
    public function destroy(Simpanan $simpanan)
    {
        $this->authorizeManagement();

        abort_unless(
            $simpanan->status === 'menunggu',
            403,
            'Hanya simpanan yang menunggu verifikasi yang dapat dihapus.'
        );

        $simpanan->delete();

        return redirect()
            ->route('simpanans.index')
            ->with('success', 'Data simpanan berhasil dihapus.');
    }

    /**
     * Memverifikasi simpanan.
     */
    public function verifikasi(Simpanan $simpanan)
    {
        $this->authorizeManagement();

        DB::transaction(function () use ($simpanan) {
            $simpanan = Simpanan::whereKey($simpanan->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $simpanan->status === 'menunggu',
                422,
                'Simpanan ini sudah diproses sebelumnya.'
            );

            $simpanan->update([
                'status' => 'terverifikasi',
                'diverifikasi_oleh' => Auth::id(),
                'diverifikasi_pada' => now(),
                'alasan_penolakan' => null,
            ]);
        });

        return redirect()
            ->route('simpanans.index')
            ->with('success', 'Simpanan berhasil diverifikasi.');
    }

    /**
     * Menolak simpanan.
     */
    public function tolak(Request $request, Simpanan $simpanan)
    {
        $this->authorizeManagement();

        $validated = $request->validate([
            'alasan_penolakan' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        DB::transaction(function () use ($simpanan, $validated) {
            $simpanan = Simpanan::whereKey($simpanan->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $simpanan->status === 'menunggu',
                422,
                'Simpanan ini sudah diproses sebelumnya.'
            );

            $simpanan->update([
                'status' => 'ditolak',
                'diverifikasi_oleh' => Auth::id(),
                'diverifikasi_pada' => now(),
                'alasan_penolakan' => $validated['alasan_penolakan'],
            ]);
        });

        return redirect()
            ->route('simpanans.index')
            ->with('success', 'Simpanan berhasil ditolak.');
    }
}
