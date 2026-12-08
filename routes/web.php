<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\OrmawaController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\Admin\AdminPendaftaranController;
use Illuminate\Support\Facades\Route;

Route::get('/', [OrmawaController::class, 'index'])->name('ormawa.index');

Route::middleware('auth')->group(function () {
    Route::get('/daftar', [PendaftaranController::class, 'create'])
        ->name('pendaftaran.create');

    Route::post('/daftar', [PendaftaranController::class, 'store'])
        ->name('pendaftaran.store');
});

Route::get('/ormawa/{id}', [OrmawaController::class, 'show'])->name('ormawa.show');

Route::get('/ormawa/{id}/template/download', [OrmawaController::class, 'downloadTemplate'])
    ->name('ormawa.template.download');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/riwayat', [RiwayatController::class, 'index'])
        ->name('riwayat.index');

    Route::post('/riwayat/{id}/revisi', [RiwayatController::class, 'updateRevisi'])
        ->name('riwayat.revisi');

    // Pengelolaan profil, status & keahlian ORMAWA (khusus admin)
    Route::put('/ormawa/{id}', [OrmawaController::class, 'update'])
        ->name('ormawa.update');

    Route::patch('/ormawa/{id}/status', [OrmawaController::class, 'toggleStatus'])
        ->name('ormawa.status.toggle');

    Route::post('/ormawa/{id}/keahlian/attach', [OrmawaController::class, 'attachKeahlian'])
        ->name('ormawa.keahlian.attach');

    Route::delete('/ormawa/{id}/keahlian/{keahlianId}', [OrmawaController::class, 'detachKeahlian'])
        ->name('ormawa.keahlian.detach');

    // Ringkasan statistik agregat (khusus admin)
    Route::get('/ringkasan', [PendaftaranController::class, 'ringkasan'])
        ->name('ringkasan');

    // Data seluruh pendaftar ORMAWA (khusus admin)
    Route::get('/admin/pendaftaran', [AdminPendaftaranController::class, 'index'])
        ->name('admin.pendaftaran.index');

    // Ubah status & catatan pendaftar (khusus admin)
    Route::patch('/admin/pendaftaran/{id}/status', [AdminPendaftaranController::class, 'updateStatus'])
        ->name('admin.pendaftaran.status');

    // Menghapus pendaftaran (khusus admin)
    Route::delete('/admin/pendaftaran/{id}', [AdminPendaftaranController::class, 'destroy'])
        ->name('admin.pendaftaran.destroy');

    // Melihat berkas pendaftaran (khusus admin)
    Route::get('/admin/pendaftaran/{id}/berkas', [AdminPendaftaranController::class, 'lihatBerkas'])
        ->name('admin.pendaftaran.berkas');

    // Pembatalan pendaftaran (Arkaan)
    Route::delete('/pendaftaran/{id}', [PendaftaranController::class, 'destroy'])
        ->name('pendaftaran.destroy');
});
