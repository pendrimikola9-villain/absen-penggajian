<?php

// Mengimpor controller ProfileController supaya bisa dipakai di file ini.
use App\Http\Controllers\ProfileController;
// TAMBAHKAN BARIS INI:
use App\Http\Controllers\PresensiController; 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IzinCutiController;
use App\Http\Controllers\LemburController;
use App\Http\Controllers\SlipGajiController;
use App\Http\Controllers\KasbonController;
use App\Http\Controllers\CabangController;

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

// Tambahkan ini di dalam grup middleware auth kamu
Route::get('/slip-gaji', [SlipGajiController::class, 'index'])
    ->middleware(['auth'])
    ->name('slip-gaji');

Route::post('/slip-gaji/store', [SlipGajiController::class, 'store'])->name('slip-gaji.store');

Route::post('/slip-gaji/setujui/{id}', [SlipGajiController::class, 'setujui'])->name('slip-gaji.setujui');

Route::get('/kasbon', function() {
    return "Halaman Kasbon / Pinjaman sedang dalam pengembangan.";
})->name('kasbon');

// Ganti route setujui yang kemarin dengan route update status ini
Route::post('/slip-gaji/update-status/{id}', [SlipGajiController::class, 'updateStatus'])->name('slip-gaji.update-status');

Route::get('/kasbon', [KasbonController::class, 'index'])->name('kasbon');
Route::post('/kasbon/store', [KasbonController::class, 'store'])->name('kasbon.store');
Route::post('/kasbon/status/{id}/{status}', [KasbonController::class, 'updateStatus'])->name('kasbon.status');

Route::get('/cabang', [CabangController::class, 'index'])->name('cabang.index');
Route::post('/cabang/store', [CabangController::class, 'store'])->name('cabang.store');
Route::delete('/cabang/delete/{id}', [CabangController::class, 'destroy'])->name('cabang.delete');
Route::put('/cabang/update/{id}', [CabangController::class, 'update'])->name('cabang.update');