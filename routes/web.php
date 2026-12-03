<?php

use App\Http\Controllers\BerkasController;
use App\Http\Controllers\CetakFormulirController;
use App\Http\Controllers\GoogleAuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
});

Route::middleware('auth')->group(function () {
    Route::get('/berkas/{kolom}', [BerkasController::class, 'show'])->name('berkas.show');
    Route::get('/cetak-formulir', CetakFormulirController::class)->name('cetak.formulir');
});
