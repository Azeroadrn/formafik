<?php

use App\Http\Controllers\OrmawaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [OrmawaController::class, 'index'])->name('ormawa.index');
