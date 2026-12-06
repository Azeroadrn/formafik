<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\OrmawaController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\RiwayatController;
use Illuminate\Support\Facades\Route;

Route::get('/', [OrmawaController::class, 'index'])->name('ormawa.index');

Route::get('/daftar', [PendaftaranController::class, 'create'])
    ->name('pendaftaran.create');

Route::get('/ormawa/{id}', [OrmawaController::class, 'show'])->name('ormawa.show');

Route::post('/ormawa/{id}/keahlian/attach', [OrmawaController::class, 'attachKeahlian'])
    ->name('ormawa.keahlian.attach');

Route::delete('/ormawa/{id}/keahlian/{keahlianId}', [OrmawaController::class, 'detachKeahlian'])
    ->name('ormawa.keahlian.detach');

Route::get('/ormawa/{id}/template/download', [OrmawaController::class, 'downloadTemplate'])
    ->name('ormawa.template.download');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
});

Route::middleware('auth')->group(function () {
    // Logout dari fitur login Joan
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Riwayat pendaftaran Arkaan
    Route::get('/riwayat', [PendaftaranController::class, 'index'])
        ->name('riwayat.index');

    // Pengajuan revisi pendaftaran
    Route::post('/riwayat/{id}/revisi', [RiwayatController::class, 'updateRevisi'])
        ->name('riwayat.revisi');

    // Pembatalan pendaftaran Arkaan
    Route::delete('/pendaftaran/{id}', [PendaftaranController::class, 'destroy'])
        ->name('pendaftaran.destroy');
});