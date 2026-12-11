<?php

use App\Http\Controllers\AkunController;
use Illuminate\Support\Facades\Route;

Route::get('/akun', [AkunController::class, 'edit'])->name('akun');
Route::put('/akun/profil', [AkunController::class, 'updateProfil'])->name('akun.profil');
Route::put('/akun/password', [AkunController::class, 'updatePassword'])->name('akun.password');