<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\HasilController;

Route::get('/', [HasilController::class, 'dashboard'])->name('dashboard');

Route::resource('karyawan', KaryawanController::class);
Route::resource('kriteria', KriteriaController::class);
Route::resource('penilaian', PenilaianController::class);
Route::get('/hasil', [HasilController::class, 'index'])->name('hasil.index');