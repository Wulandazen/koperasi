<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\AngsuranController;
use App\Http\Controllers\LaporanController;


// ==========================================
// HALAMAN UTAMA
// ==========================================

Route::get('/', function () {
    return redirect()->route('dashboard');
});


// ==========================================
// AUTENTIKASI
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

});


// ==========================================
// LOGOUT
// ==========================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==========================================
// SEMUA PENGGUNA YANG SUDAH LOGIN
// ==========================================

Route::middleware('auth')->group(function () {

    // ==========================================
    // DASHBOARD
    // ==========================================

    Route::get('/dashboard', function () {

        $user = auth()->user();

        // ADMIN DAN PENGURUS
        if ($user->hasAnyRole(['admin', 'pengurus'])) {

            $totalAnggota = \App\Models\Anggota::count();

            $totalSimpanan = \App\Models\Simpanan::where(
                'status',
                'terverifikasi'
            )->sum('nominal');

            $totalPinjaman = \App\Models\Pinjaman::count();

            $totalAngsuran = \App\Models\Angsuran::where(
                'status',
                'lunas'
            )->count();

        } else {

            // USER HANYA MELIHAT DATA MILIKNYA
            $anggotaId = $user->anggota_id;

            $totalAnggota = 0;
            $totalSimpanan = 0;
            $totalPinjaman = 0;
            $totalAngsuran = 0;

            if ($anggotaId !== null) {

                $totalSimpanan = \App\Models\Simpanan::where(
                    'anggota_id',
                    $anggotaId
                )
                    ->where('status', 'terverifikasi')
                    ->sum('nominal');

                $totalPinjaman = \App\Models\Pinjaman::where(
                    'anggota_id',
                    $anggotaId
                )->count();

                $totalAngsuran = \App\Models\Angsuran::whereHas(
                    'pinjaman',
                    function ($query) use ($anggotaId) {
                        $query->where('anggota_id', $anggotaId);
                    }
                )
                    ->where('status', 'lunas')
                    ->count();

            }
        }

        return view('dashboard', compact(
            'totalAnggota',
            'totalSimpanan',
            'totalPinjaman',
            'totalAngsuran'
        ));

    })->name('dashboard');


    // ==========================================
    // SIMPANAN: SEMUA ROLE DAPAT MELIHAT
    // ==========================================

    Route::resource('simpanans', SimpananController::class)
        ->only(['index', 'show']);


    // ==========================================
    // PINJAMAN: SEMUA ROLE DAPAT MELIHAT
    // ==========================================

    Route::resource('pinjaman', PinjamanController::class)
        ->only(['index', 'show']);


    // ==========================================
    // ANGSURAN: SEMUA ROLE DAPAT MELIHAT
    // ==========================================

    Route::get('/angsuran', [AngsuranController::class, 'index'])
        ->name('angsuran.index');

    Route::get('/angsuran/{id}', [AngsuranController::class, 'show'])
        ->name('angsuran.show');


    // PEMBAYARAN ANGSURAN
    Route::post('/angsuran/{id}/bayar', [AngsuranController::class, 'bayar'])
        ->name('angsuran.bayar');


    // ==========================================
    // KHUSUS ADMIN DAN PENGURUS
    // ==========================================

    Route::middleware('role:admin,pengurus')->group(function () {

        // ======================================
        // MANAJEMEN ANGGOTA
        // ======================================

        Route::resource('anggotas', AnggotaController::class);


        // ======================================
        // MANAJEMEN SIMPANAN
        // ======================================

        Route::resource('simpanans', SimpananController::class)
            ->except(['index', 'show']);


        // VERIFIKASI SIMPANAN
        Route::post(
            '/simpanans/{simpanan}/verifikasi',
            [SimpananController::class, 'verifikasi']
        )->name('simpanans.verifikasi');


        // TOLAK SIMPANAN
        Route::post(
            '/simpanans/{simpanan}/tolak',
            [SimpananController::class, 'tolak']
        )->name('simpanans.tolak');


        // ======================================
        // MANAJEMEN PINJAMAN
        // ======================================

        Route::resource('pinjaman', PinjamanController::class)
            ->except(['index', 'show']);


        // PERSETUJUAN PINJAMAN
        Route::patch(
            '/pinjaman/{id}/setujui',
            [PinjamanController::class, 'setujui']
        )->name('pinjaman.setujui');


        // PENOLAKAN PINJAMAN
        Route::patch(
            '/pinjaman/{id}/tolak',
            [PinjamanController::class, 'tolak']
        )->name('pinjaman.tolak');


        // PENCAIRAN PINJAMAN
        Route::patch(
            '/pinjaman/{id}/cairkan',
            [PinjamanController::class, 'cairkan']
        )->name('pinjaman.cairkan');


        // ======================================
        // LAPORAN
        // ======================================

        Route::prefix('laporan')->name('laporan.')->group(function () {

            // LAPORAN PINJAMAN
            Route::get(
                '/pinjaman',
                [LaporanController::class, 'pinjaman']
            )->name('pinjaman');


            // LAPORAN SIMPANAN
            Route::get(
                '/simpanan',
                [LaporanController::class, 'simpanan']
            )->name('simpanan');


            // LAPORAN ANGSURAN
            Route::get(
                '/angsuran',
                [LaporanController::class, 'angsuran']
            )->name('angsuran');


            // ==================================
            // EKSPOR EXCEL
            // ==================================

            Route::get(
                '/pinjaman/export',
                [LaporanController::class, 'exportPinjaman']
            )->name('pinjaman.export');


            Route::get(
                '/simpanan/export',
                [LaporanController::class, 'exportSimpanan']
            )->name('simpanan.export');


            Route::get(
                '/angsuran/export',
                [LaporanController::class, 'exportAngsuran']
            )->name('angsuran.export');


            // ==================================
            // CETAK PDF
            // ==================================

            Route::get(
                '/pinjaman/pdf',
                [LaporanController::class, 'pdfPinjaman']
            )->name('pinjaman.pdf');


            Route::get(
                '/simpanan/pdf',
                [LaporanController::class, 'pdfSimpanan']
            )->name('simpanan.pdf');


            // CETAK PDF ANGSURAN
            Route::get(
                '/angsuran/pdf',
                [LaporanController::class, 'pdfAngsuran']
            )->name('angsuran.pdf');

        });

    });


    // ==========================================
    // KHUSUS ADMIN
    // ==========================================

    Route::middleware('role:admin')->group(function () {

        // MANAJEMEN USER
        Route::resource('users', UserController::class);

    });

});
