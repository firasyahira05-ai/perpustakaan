<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/buku');

// login dan daftar akun
Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/daftar', [AuthController::class, 'formDaftar'])->name('daftar');
Route::post('/daftar', [AuthController::class, 'daftar']);

// halaman yang harus login dulu
Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'keluar'])->name('keluar');
    Route::resource('buku', BukuController::class)->except(['create', 'show']);
});
