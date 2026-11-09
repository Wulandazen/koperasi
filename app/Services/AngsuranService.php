<?php

namespace App\Services;

use App\Models\Angsuran;
use App\Models\Pinjaman;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AngsuranService
{
    /**
     * Membuat jadwal angsuran otomatis setelah pinjaman dicairkan.
     */
    public function generate(Pinjaman $pinjaman): void
    {
        DB::transaction(function () use ($pinjaman) {

            // Mengunci data pinjaman agar tidak diproses bersamaan.
            $pinjaman = Pinjaman::whereKey($pinjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Jadwal hanya dibuat untuk pinjaman berjalan.
            if ($pinjaman->status !== Pinjaman::STATUS_BERJALAN) {
                throw ValidationException::withMessages([
                    'pinjaman' => 'Jadwal hanya dapat dibuat untuk pinjaman berjalan.',
                ]);
            }

            // Mencegah pembuatan jadwal angsuran ganda.
            if ($pinjaman->angsuran()->exists()) {
                return;
            }

            $pokok = (float) $pinjaman->jumlah_disetujui;
            $tenor = (int) $pinjaman->tenor_bulan;
            $bungaTahunan = (float) $pinjaman->bunga_persen;

            // Validasi data pinjaman.
            if ($pokok <= 0 || $tenor <= 0 || $bungaTahunan < 0) {
                throw ValidationException::withMessages([
                    'pinjaman' => 'Jumlah pinjaman, bunga, atau tenor tidak valid.',
                ]);
            }

            // Menggunakan satuan sen untuk menghindari kesalahan pembulatan.
            $pokokSen = (int) round($pokok * 100);

            // Menghitung bunga flat bulanan.
            // Rumus: Pokok x bunga tahunan / 100 / 12.
            $bungaBulananSen = (int) round(
                $pokokSen * $bungaTahunan / 100 / 12
            );

            // Membagi pokok pinjaman sesuai tenor.
            $pokokBulananSen = intdiv($pokokSen, $tenor);
            $sisaPokokSen = $pokokSen;

            // Jatuh tempo pertama satu bulan dari tanggal pembuatan jadwal.
            $tanggalAwal = now()->startOfDay();

            for ($ke = 1; $ke <= $tenor; $ke++) {

                // Angsuran terakhir menyesuaikan sisa pembulatan pokok.
                $pokokAngsuranSen = $ke === $tenor
                    ? $sisaPokokSen
                    : $pokokBulananSen;

                $sisaPokokSen -= $pokokAngsuranSen;

                // Total tagihan = pokok angsuran + bunga bulanan.
                $totalSen = $pokokAngsuranSen + $bungaBulananSen;

                // Membuat tanggal jatuh tempo setiap bulan.
                $jatuhTempo = $tanggalAwal
                    ->copy()
                    ->addMonthsNoOverflow($ke);

                // Menyimpan jadwal angsuran.
                Angsuran::create([
                    'pinjaman_id' => $pinjaman->id,
                    'angsuran_ke' => $ke,
                    'jatuh_tempo' => $jatuhTempo->toDateString(),
                    'pokok' => $pokokAngsuranSen / 100,
                    'bunga' => $bungaBulananSen / 100,
                    'total_tagihan' => $totalSen / 100,
                    'total_dibayar' => 0,
                    'status' => Angsuran::STATUS_BELUM_BAYAR,
                ]);
            }
        });
    }
}
