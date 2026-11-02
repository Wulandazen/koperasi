<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PinjamanController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('pinjaman', PinjamanController::class);
