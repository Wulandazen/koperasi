<?php

namespace App\Http\Controllers;

use App\Models\Angsuran;
use App\Models\Pinjaman;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AngsuranController extends Controller
{
    /**
     * Memeriksa hak akses terhadap angsuran.
     * Admin dan Pengurus dapat mengakses semua angsuran.
     * User hanya dapat mengakses angsuran miliknya.
     */
    private function authorizeAngsuran(Angsuran $angsuran): void
    {
        $user = Auth::user();

        if ($user->hasAnyRole(['admin', 'pengurus'])) {
            return;
        }

        $angsuran->loadMissing('pinjaman');

        abort_unless(
            $user->role === 'user'
            && $user->anggota_id !== null
            && $angsuran->pinjaman !== null
            && (int) $user->anggota_id === (int) $angsuran->pinjaman->anggota_id,
            403,
            'Anda tidak memiliki akses ke angsuran ini.'
        );
    }

    /**
     * Menampilkan daftar angsuran.
     */
    public function index()
    {
        $user = Auth::user();

        $query = Angsuran::with('pinjaman.anggota');

        if ($user->role === 'user') {
            abort_if(
                $user->anggota_id === null,
                403,
                'Akun Anda belum terhubung dengan data anggota.'
            );

            $query->whereHas('pinjaman', function ($q) use ($user) {
                $q->where('anggota_id', $user->anggota_id);
            });
        } else {
            abort_unless(
                $user->hasAnyRole(['admin', 'pengurus']),
                403,
                'Anda tidak memiliki akses ke data angsuran.'
            );
        }

        $angsurans = $query
            ->latest()
            ->paginate(10);

        return view('angsuran.index', compact('angsurans'));
    }

    /**
     * Menampilkan detail angsuran.
     */
    public function show($id)
    {
        $angsuran = Angsuran::with('pinjaman.anggota')
            ->findOrFail($id);

        $this->authorizeAngsuran($angsuran);

        return view('angsuran.show', compact('angsuran'));
    }

    /**
     * Melakukan pembayaran angsuran.
     * Hanya Admin dan Pengurus yang boleh mencatat pembayaran.
     */
    public function bayar($id)
    {
        abort_unless(
            Auth::user()->hasAnyRole(['admin', 'pengurus']),
            403,
            'Hanya Admin dan Pengurus yang dapat mencatat pembayaran angsuran.'
        );

        DB::transaction(function () use ($id) {

            $angsuran = Angsuran::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->authorizeAngsuran($angsuran);

            $pinjaman = Pinjaman::whereKey($angsuran->pinjaman_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Memastikan pinjaman sedang berjalan.
            if ($pinjaman->status !== 'berjalan') {
                abort(422, 'Pinjaman belum berjalan atau sudah lunas.');
            }

            // Memastikan angsuran belum dibayar.
            if (!in_array($angsuran->status, ['menunggu', 'terlambat'], true)) {
                abort(422, 'Angsuran sudah dibayar.');
            }

            // Menghitung total pembayaran.
            $totalBayar = round(
                (float) $angsuran->nominal_tagihan
                + (float) $angsuran->denda,
                2
            );

            // Menyimpan pembayaran.
            $angsuran->update([
                'nominal_dibayar' => $totalBayar,
                'tanggal_bayar' => now()->toDateString(),
                'status' => 'dibayar',
            ]);

            // Memeriksa apakah masih ada angsuran yang belum dibayar.
            $belumDibayar = Angsuran::where(
                'pinjaman_id',
                $pinjaman->id
            )
                ->where('status', '!=', 'dibayar')
                ->exists();

            // Mengubah status pinjaman jika semua angsuran lunas.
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
