<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Contoh rute internal yang dilindungi auth:
    // Route::get('/daftar', ...)->name('pendaftaran.create');
    // Route::get('/riwayat', ...)->name('riwayat.index');
    // Route::get('/ringkasan', ...)->name('ringkasan.index');
});