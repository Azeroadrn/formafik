<?php

use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\OrmawaController;
use App\Http\Controllers\PendaftaranController;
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

Route::get('/ormawa/{id}', [OrmawaController::class, 'show'])->name('ormawa.show');

Route::post('/ormawa/{id}/keahlian/attach', [OrmawaController::class, 'attachKeahlian'])
    ->name('ormawa.keahlian.attach');

Route::delete('/ormawa/{id}/keahlian/{keahlianId}', [OrmawaController::class, 'detachKeahlian'])
    ->name('ormawa.keahlian.detach');

Route::get('/ormawa/{id}/template/download', [OrmawaController::class, 'downloadTemplate'])
    ->name('ormawa.template.download');

//Route::middleware('auth')->group(function () {
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::post('/riwayat/{id}/revisi', [RiwayatController::class, 'updateRevisi'])->name('riwayat.revisi');
//});