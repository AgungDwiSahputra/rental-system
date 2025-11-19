<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\PenitipanController;
use App\Http\Controllers\PenyewaanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('kendaraan', KendaraanController::class);
Route::resource('penitipan', PenitipanController::class);
Route::patch('penitipan/{penitipan}/akhiri', [PenitipanController::class, 'akhiri'])->name('penitipan.akhiri');
Route::resource('penyewaan', PenyewaanController::class);
