
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\HasilController;
use App\Http\Controllers\UserController;

// Dashboard
Route::get('/', [HasilController::class, 'dashboard'])
    ->middleware('auth')
    ->name('dashboard');

// Fitur utama untuk Admin dan User
Route::middleware('auth')->group(function () {
    Route::resource('karyawan', KaryawanController::class);

    Route::resource('kriteria', KriteriaController::class)
        ->parameters(['kriteria' => 'kriteria']);

    Route::resource('penilaian', PenilaianController::class);

    Route::get('/hasil', [HasilController::class, 'index'])
        ->name('hasil.index');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Manajemen akun khusus Admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('users', UserController::class)
        ->except(['show']);
});

require __DIR__.'/auth.php';
