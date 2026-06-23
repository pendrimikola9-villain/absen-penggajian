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
use App\Http\Controllers\JadwalKerjaController;
use App\Http\Controllers\ManageUserController;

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

// Gerbang utama: Harus login (auth)
Route::middleware(['auth'])->group(function () {
    
    // Gerbang kedua: Hanya untuk role Admin saja
    Route::group(['middleware' => function ($request, $next) {
        if (auth()->check() && trim(auth()->user()->role) !== 'admin') {
            return redirect('/dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut!');
        }
        return $next($request);
    }], function () {
        
        // ==========================================
        // ROUTE MASTER DATA JADWAL KERJA
        // ==========================================
        Route::get('/jadwal-kerja', [JadwalKerjaController::class, 'index'])->name('jadwal.index');
        Route::post('/jadwal-kerja/store', [JadwalKerjaController::class, 'store'])->name('jadwal.store');
        Route::delete('/jadwal-kerja/delete/{id}', [JadwalKerjaController::class, 'destroy'])->name('jadwal.delete');
        Route::post('/jadwal-kerja/toggle/{id}', [JadwalKerjaController::class, 'toggleStatus'])->name('jadwal.toggle');
        
        // ==========================================
        // ROUTE MASTER DATA CABANG (PINDAH KE SINI)
        // ==========================================
        Route::get('/cabang', [CabangController::class, 'index'])->name('cabang.index');
        Route::post('/cabang/store', [CabangController::class, 'store'])->name('cabang.store');
        Route::put('/cabang/update/{id}', [CabangController::class, 'update'])->name('cabang.update');
        Route::delete('/cabang/delete/{id}', [CabangController::class, 'destroy'])->name('cabang.delete');

        // Gabungkan di dalam Route::group middleware admin yang sudah ada kemarin:
Route::get('/manajemen-user', [ManageUserController::class, 'index'])->name('users.index');
Route::post('/manajemen-user/store', [ManageUserController::class, 'store'])->name('users.store');
Route::delete('/manajemen-user/delete/{id}', [ManageUserController::class, 'destroy'])->name('users.delete');
        
    });
    
});