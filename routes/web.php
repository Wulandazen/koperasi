<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\AngsuranController;


// =====================================
// HALAMAN UTAMA
// =====================================

Route::get('/', function () {
    return redirect()->route('dashboard');
});


// =====================================
// AUTENTIKASI
// =====================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

});


// =====================================
// LOGOUT
// =====================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// =====================================
// ROUTE PENGGUNA YANG SUDAH LOGIN
// =====================================

Route::middleware('auth')->group(function () {

    // DASHBOARD

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');


    // =====================================
    // MANAJEMEN ANGGOTA
    // =====================================

    Route::resource('anggotas', AnggotaController::class);


    // =====================================
    // MANAJEMEN SIMPANAN
    // =====================================

    Route::resource('simpanans', SimpananController::class);


    // =====================================
    // MANAJEMEN PINJAMAN
    // =====================================

    Route::resource('pinjaman', PinjamanController::class);


    // =====================================
    // MANAJEMEN ANGSURAN
    // =====================================

    Route::get(
        '/angsuran',
        [AngsuranController::class, 'index']
    )->name('angsuran.index');

    Route::get(
        '/angsuran/{angsuran}',
        [AngsuranController::class, 'show']
    )->name('angsuran.show');

    Route::post('/angsuran/{angsuran}/bayar', [AngsuranController::class, 'bayar'])
        ->name('angsuran.pay');


    // =====================================
    // KHUSUS ADMIN
    // =====================================

    Route::middleware('role:admin')->group(function () {

        // VERIFIKASI SIMPANAN

        Route::post(
            '/simpanans/{simpanan}/verifikasi',
            [SimpananController::class, 'verifikasi']
        )->name('simpanans.verifikasi');

        Route::post(
            '/simpanans/{simpanan}/tolak',
            [SimpananController::class, 'tolak']
        )->name('simpanans.tolak');


        // PERSETUJUAN DAN PENCAIRAN PINJAMAN

        Route::patch(
            '/pinjaman/{id}/setujui',
            [PinjamanController::class, 'setujui']
        )->name('pinjaman.setujui');

        Route::patch(
            '/pinjaman/{id}/tolak',
            [PinjamanController::class, 'tolak']
        )->name('pinjaman.tolak');

        Route::patch(
            '/pinjaman/{id}/cairkan',
            [PinjamanController::class, 'cairkan']
        )->name('pinjaman.cairkan');


        // MANAJEMEN USER

        Route::resource('users', UserController::class);

    });

});
