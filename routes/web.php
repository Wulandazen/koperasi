<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\AngsuranController;
use App\Http\Controllers\LaporanController;

use App\Models\Anggota;
use App\Models\Simpanan;
use App\Models\Pinjaman;
use App\Models\Angsuran;


/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});


/*
|--------------------------------------------------------------------------
| ROUTE SETELAH LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {

        $totalAnggota = Anggota::count();

        $totalSimpanan = Simpanan::where('status', 'terverifikasi')
            ->sum('nominal');

        $totalPinjaman = Pinjaman::count();

        $totalAngsuran = Angsuran::where('status', 'lunas')
            ->count();

        return view('dashboard', compact(
            'totalAnggota',
            'totalSimpanan',
            'totalPinjaman',
            'totalAngsuran'
        ));

    })->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | DATA ANGGOTA
    |--------------------------------------------------------------------------
    */

    Route::resource('anggotas', AnggotaController::class);


    /*
    |--------------------------------------------------------------------------
    | DATA SIMPANAN
    |--------------------------------------------------------------------------
    */

    Route::get('/simpanans', [SimpananController::class, 'index'])
        ->name('simpanans.index');

    Route::get('/simpanans/create', [SimpananController::class, 'create'])
        ->middleware('role:admin,pengurus')
        ->name('simpanans.create');

    Route::get('/simpanans/{simpanan}', [SimpananController::class, 'show'])
        ->whereNumber('simpanan')
        ->name('simpanans.show');


    /*
    |--------------------------------------------------------------------------
    | DATA PINJAMAN
    |--------------------------------------------------------------------------
    */

    Route::get('/pinjaman', [PinjamanController::class, 'index'])
        ->name('pinjaman.index');

    Route::get('/pinjaman/create', [PinjamanController::class, 'create'])
        ->middleware('role:admin,pengurus')
        ->name('pinjaman.create');

    Route::get('/pinjaman/{pinjaman}', [PinjamanController::class, 'show'])
        ->whereNumber('pinjaman')
        ->name('pinjaman.show');


    /*
    |--------------------------------------------------------------------------
    | DATA ANGSURAN
    |--------------------------------------------------------------------------
    */

    Route::get('/angsuran', [AngsuranController::class, 'index'])
        ->name('angsuran.index');

    Route::get('/angsuran/{angsuran}', [AngsuranController::class, 'show'])
        ->whereNumber('angsuran')
        ->name('angsuran.show');

    Route::post('/angsuran/{angsuran}/bayar', [AngsuranController::class, 'bayar'])
        ->whereNumber('angsuran')
        ->name('angsuran.bayar');


    /*
    |--------------------------------------------------------------------------
    | ADMIN DAN PENGURUS
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,pengurus')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | SIMPANAN
        |--------------------------------------------------------------------------
        */

        Route::post('/simpanans', [SimpananController::class, 'store'])
            ->name('simpanans.store');

        Route::get('/simpanans/{simpanan}/edit', [SimpananController::class, 'edit'])
            ->whereNumber('simpanan')
            ->name('simpanans.edit');

        Route::put('/simpanans/{simpanan}', [SimpananController::class, 'update'])
            ->whereNumber('simpanan')
            ->name('simpanans.update');

        Route::patch('/simpanans/{simpanan}', [SimpananController::class, 'update'])
            ->whereNumber('simpanan');

        Route::delete('/simpanans/{simpanan}', [SimpananController::class, 'destroy'])
            ->whereNumber('simpanan')
            ->name('simpanans.destroy');

        Route::post('/simpanans/{simpanan}/verifikasi', [SimpananController::class, 'verifikasi'])
            ->whereNumber('simpanan')
            ->name('simpanans.verifikasi');

        Route::post('/simpanans/{simpanan}/tolak', [SimpananController::class, 'tolak'])
            ->whereNumber('simpanan')
            ->name('simpanans.tolak');


        /*
        |--------------------------------------------------------------------------
        | PINJAMAN
        |--------------------------------------------------------------------------
        */

        Route::post('/pinjaman', [PinjamanController::class, 'store'])
            ->name('pinjaman.store');

        Route::get('/pinjaman/{pinjaman}/edit', [PinjamanController::class, 'edit'])
            ->whereNumber('pinjaman')
            ->name('pinjaman.edit');

        Route::put('/pinjaman/{pinjaman}', [PinjamanController::class, 'update'])
            ->whereNumber('pinjaman')
            ->name('pinjaman.update');

        Route::patch('/pinjaman/{pinjaman}', [PinjamanController::class, 'update'])
            ->whereNumber('pinjaman');

        Route::delete('/pinjaman/{pinjaman}', [PinjamanController::class, 'destroy'])
            ->whereNumber('pinjaman')
            ->name('pinjaman.destroy');

        Route::post('/pinjaman/{pinjaman}/setujui', [PinjamanController::class, 'setujui'])
            ->whereNumber('pinjaman')
            ->name('pinjaman.setujui');

        Route::post('/pinjaman/{pinjaman}/tolak', [PinjamanController::class, 'tolak'])
            ->whereNumber('pinjaman')
            ->name('pinjaman.tolak');

        Route::post('/pinjaman/{pinjaman}/cairkan', [PinjamanController::class, 'cairkan'])
            ->whereNumber('pinjaman')
            ->name('pinjaman.cairkan');


        /*
        |--------------------------------------------------------------------------
        | LAPORAN SIMPANAN
        |--------------------------------------------------------------------------
        */

        Route::get('/laporan/simpanan', [LaporanController::class, 'simpanan'])
            ->name('laporan.simpanan');

        Route::get('/laporan/simpanan/export', [LaporanController::class, 'exportSimpanan'])
            ->name('laporan.simpanan.export');

        Route::get('/laporan/simpanan/pdf', [LaporanController::class, 'pdfSimpanan'])
            ->name('laporan.simpanan.pdf');


        /*
        |--------------------------------------------------------------------------
        | LAPORAN PINJAMAN
        |--------------------------------------------------------------------------
        */

        Route::get('/laporan/pinjaman', [LaporanController::class, 'pinjaman'])
            ->name('laporan.pinjaman');

        Route::get('/laporan/pinjaman/export', [LaporanController::class, 'exportPinjaman'])
            ->name('laporan.pinjaman.export');

        Route::get('/laporan/pinjaman/pdf', [LaporanController::class, 'pdfPinjaman'])
            ->name('laporan.pinjaman.pdf');


        /*
        |--------------------------------------------------------------------------
        | LAPORAN ANGSURAN
        |--------------------------------------------------------------------------
        */

        Route::get('/laporan/angsuran', [LaporanController::class, 'angsuran'])
            ->name('laporan.angsuran');

        Route::get('/laporan/angsuran/export', [LaporanController::class, 'exportAngsuran'])
            ->name('laporan.angsuran.export');

        Route::get('/laporan/angsuran/pdf', [LaporanController::class, 'pdfAngsuran'])
            ->name('laporan.angsuran.pdf');


        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN USER (KHUSUS ADMIN)
        |--------------------------------------------------------------------------
        */

        Route::middleware('role:admin')->group(function () {

            Route::resource('users', UserController::class);

        });

    });

});
