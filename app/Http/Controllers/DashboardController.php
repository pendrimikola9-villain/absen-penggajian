<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Presensi; // Pastikan Model Presensi di-import
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
{
    $hari_ini = date("Y-m-d");
    $user_id = Auth::user()->id;
    
    // Kita ambil data absen user hari ini
    $presensi_hari_ini = \App\Models\Presensi::where('user_id', $user_id)
                                ->where('tgl_presensi', $hari_ini)
                                ->first();

    // Variabel $presensi_hari_ini dikirim ke view dashboard
    return view('dashboard', compact('presensi_hari_ini'));
}
}