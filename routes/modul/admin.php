<?php
use App\Http\Controllers\JenisIkanController;
use App\Http\Controllers\KolamController;
use App\Http\Controllers\PenggunaController;
use Illuminate\Support\Facades\Route;

Route::middleware('role:admin')->group(function () {
    Route::resource('jenis-ikan', JenisIkanController::class)->except('show');
    Route::resource('kolam', KolamController::class)->except('show');
    Route::resource('pengguna', PenggunaController::class)->except(['show','destroy']);
    Route::patch('/pengguna/{pengguna}/status', [PenggunaController::class, 'ubahStatus'])->name('pengguna.status');
    Route::get('/pengguna/{pengguna}/reset', [PenggunaController::class, 'formReset'])->name('pengguna.reset');
    Route::put('/pengguna/{pengguna}/reset', [PenggunaController::class, 'reset'])->name('pengguna.reset.simpan');
});