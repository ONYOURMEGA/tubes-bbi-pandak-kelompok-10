<?php

use App\Http\Controllers\PanenController;
use App\Http\Controllers\PemeliharaanController;
use Illuminate\Support\Facades\Route;

Route::resource('pemeliharaan', PemeliharaanController::class)->except('show');
Route::resource('panen', PanenController::class)->except('show');