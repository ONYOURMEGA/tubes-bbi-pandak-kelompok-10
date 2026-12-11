<?php
use App\Http\Controllers\PemijahanController;
use App\Http\Controllers\SeleksiIndukController;
use Illuminate\Support\Facades\Route;

Route::resource('seleksi-induk', SeleksiIndukController::class)->except('show');
Route::resource('pemijahan', PemijahanController::class)->except('show');