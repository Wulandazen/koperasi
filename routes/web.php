
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;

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

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Route untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Manajemen Data Anggota
    Route::resource('anggotas', AnggotaController::class);

    // Manajemen Simpanan
    Route::post(
        '/simpanans/{simpanan}/verifikasi',
        [SimpananController::class, 'verifikasi']
    )->name('simpanans.verifikasi');

    Route::post(
        '/simpanans/{simpanan}/tolak',
        [SimpananController::class, 'tolak']
    )->name('simpanans.tolak');

    Route::resource('simpanans', SimpananController::class);

    // Manajemen User: Khusus Admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });

});

//require __DIR__ . '/auth.php';
