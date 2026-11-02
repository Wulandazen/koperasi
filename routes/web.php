
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PinjamanController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Autentikasi
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Route untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');


    // =====================================
    // MANAJEMEN DATA ANGGOTA
    // =====================================
    Route::resource('anggotas', AnggotaController::class);


    // =====================================
    // MANAJEMEN SIMPANAN
    // =====================================

    Route::resource('simpanans', SimpananController::class);

    Route::post('/simpanans/{simpanan}/verifikasi',
        [SimpananController::class, 'verifikasi']
    )->name('simpanans.verifikasi');

    Route::post('/simpanans/{simpanan}/tolak',
        [SimpananController::class, 'tolak']
    )->name('simpanans.tolak');


    // =====================================
    // MANAJEMEN PINJAMAN
    // =====================================

    Route::resource('pinjaman', PinjamanController::class);

    // Persetujuan pinjaman
    Route::patch('/pinjaman/{id}/setujui',
        [PinjamanController::class, 'setujui']
    )->name('pinjaman.setujui');

    // Penolakan pinjaman
    Route::patch('/pinjaman/{id}/tolak',
        [PinjamanController::class, 'tolak']
    )->name('pinjaman.tolak');

    // Pencairan pinjaman
    Route::patch('/pinjaman/{id}/cairkan',
        [PinjamanController::class, 'cairkan']
    )->name('pinjaman.cairkan');

    // Pelunasan pinjaman
    Route::patch('/pinjaman/{id}/lunas',
        [PinjamanController::class, 'lunas']
    )->name('pinjaman.lunas');


    // =====================================
    // MANAJEMEN USER (KHUSUS ADMIN)
    // =====================================

    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });

});

// Jangan aktifkan auth.php jika file tersebut belum tersedia.
