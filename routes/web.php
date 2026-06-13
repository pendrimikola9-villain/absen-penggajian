<?php

// Mengimpor controller ProfileController supaya bisa dipakai di file ini.
use App\Http\Controllers\ProfileController;
// TAMBAHKAN BARIS INI:
use App\Http\Controllers\PresensiController; 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IzinCutiController;
use App\Http\Controllers\LemburController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route untuk menampilkan halaman presensi
Route::get('/presensi', function () {
    return view('presensi');
})->middleware(['auth'])->name('presensi');

// Sekarang baris ini tidak akan merah lagi karena Controller sudah di-import di atas
Route::post('/presensi/store', [PresensiController::class, 'store'])->name('presensi.store');

// Tambahkan route ini
Route::get('/rekap-absensi', [PresensiController::class, 'rekap'])
    ->middleware(['auth', 'verified'])
    ->name('rekap');

require __DIR__.'/auth.php';

Route::get('/izin-cuti', [IzinCutiController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('izin.cuti');

Route::post('/izin-cuti/store', [IzinCutiController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('izin.store');

//lembur
Route::get('/lembur', [LemburController::class, 'index'])->middleware(['auth'])->name('lembur.index');
Route::post('/lembur/store', [LemburController::class, 'store'])->middleware(['auth'])->name('lembur.store');