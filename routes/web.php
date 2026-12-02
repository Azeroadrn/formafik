<?php

use App\Http\Controllers\OrmawaController;
use App\Http\Controllers\PendaftaranController;
use Illuminate\Support\Facades\Route;

Route::get('/', [OrmawaController::class, 'index'])->name('ormawa.index');

Route::get('/daftar', [PendaftaranController::class, 'create'])
    ->name('pendaftaran.create');
