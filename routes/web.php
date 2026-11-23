
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\AngsuranController;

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

    $totalAnggota = \App\Models\Anggota::count();

    $totalSimpanan = \App\Models\Simpanan::where(
        'status',
        'terverifikasi'
    )->sum('nominal');

    $totalPinjaman = \App\Models\Pinjaman::count();

    $totalAngsuran = \App\Models\Angsuran::where(
        'status',
        'dibayar'
    )->count();

    return view('dashboard', compact(
        'totalAnggota',
        'totalSimpanan',
        'totalPinjaman',
        'totalAngsuran'
    ));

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

    Route::get('/angsuran', [AngsuranController::class, 'index'])
    ->name('angsuran.index');

    Route::get('/angsuran/{id}', [AngsuranController::class, 'show'])
        ->name('angsuran.show');

    Route::post('/angsuran/{id}/bayar', [AngsuranController::class, 'bayar'])
        ->name('angsuran.bayar');


    // =====================================
    // MANAJEMEN USER (KHUSUS ADMIN)
    // =====================================

    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });

});

// Jangan aktifkan auth.php jika file tersebut belum tersedia.
