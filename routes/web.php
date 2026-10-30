<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IzinCutiController;
use App\Http\Controllers\LemburController;
use App\Http\Controllers\SlipGajiController;
use App\Http\Controllers\KasbonController;
use App\Http\Controllers\CabangController;
use App\Http\Controllers\JadwalKerjaController;
use App\Http\Controllers\ManageUserController;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('welcome');
});

// ==========================================
// ROUTE AUTHENTICATED USERS (Bisa diakses Karyawan & Admin)
// ==========================================
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Halaman Profil Saya (Bisa diakses Karyawan & Admin)
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Presensi & Rekap
    Route::get('/presensi', function () {
        return view('presensi');
    })->name('presensi');
    Route::post('/presensi/store', [PresensiController::class, 'store'])->name('presensi.store');
    Route::get('/rekap-absensi', [PresensiController::class, 'rekap'])->name('rekap');

    // Izin & Cuti
    Route::get('/izin-cuti', [IzinCutiController::class, 'index'])->name('izin.cuti');
    Route::post('/izin-cuti/store', [IzinCutiController::class, 'store'])->name('izin.store');

    // Lembur
    Route::get('/lembur', [LemburController::class, 'index'])->name('lembur.index');
    Route::post('/lembur/store', [LemburController::class, 'store'])->name('lembur.store');

    // Slip Gaji
    Route::get('/slip-gaji', [SlipGajiController::class, 'index'])->name('slip-gaji');
    Route::post('/slip-gaji/store', [SlipGajiController::class, 'store'])->name('slip-gaji.store');
    Route::post('/slip-gaji/setujui/{id}', [SlipGajiController::class, 'setujui'])->name('slip-gaji.setujui');
    Route::post('/slip-gaji/update-status/{id}', [SlipGajiController::class, 'updateStatus'])->name('slip-gaji.update-status');

    // Kasbon
    Route::get('/kasbon', [KasbonController::class, 'index'])->name('kasbon');
    Route::post('/kasbon/store', [KasbonController::class, 'store'])->name('kasbon.store');
    Route::post('/kasbon/status/{id}/{status}', [KasbonController::class, 'updateStatus'])->name('kasbon.status');

    // Route Task Management
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::patch('/tasks/{id}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    // ==========================================
    // ROUTE KHUSUS ADMIN
    // ==========================================
    Route::group(['middleware' => function ($request, $next) {
        if (auth()->check() && trim(auth()->user()->role) !== 'admin') {
            return redirect('/dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut!');
        }
        return $next($request);
    }], function () {
        
        // Master Data Jadwal Kerja
        Route::get('/jadwal-kerja', [JadwalKerjaController::class, 'index'])->name('jadwal.index');
        Route::post('/jadwal-kerja/store', [JadwalKerjaController::class, 'store'])->name('jadwal.store');
        Route::delete('/jadwal-kerja/delete/{id}', [JadwalKerjaController::class, 'destroy'])->name('jadwal.delete');
        Route::post('/jadwal-kerja/toggle/{id}', [JadwalKerjaController::class, 'toggleStatus'])->name('jadwal.toggle');
        
        // Master Data Cabang
        Route::get('/cabang', [CabangController::class, 'index'])->name('cabang.index');
        Route::post('/cabang/store', [CabangController::class, 'store'])->name('cabang.store');
        Route::put('/cabang/update/{id}', [CabangController::class, 'update'])->name('cabang.update');
        Route::delete('/cabang/delete/{id}', [CabangController::class, 'destroy'])->name('cabang.delete');

        // Master Data Manajemen User
        Route::get('/manajemen-user', [ManageUserController::class, 'index'])->name('users.index');
        Route::post('/manajemen-user/store', [ManageUserController::class, 'store'])->name('users.store');
        Route::delete('/manajemen-user/delete/{id}', [ManageUserController::class, 'destroy'])->name('users.delete');
        
    });
    
});

require __DIR__.'/auth.php';