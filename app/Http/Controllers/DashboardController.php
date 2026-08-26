<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Presensi;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $hari_ini = date("Y-m-d");
        $bulan_ini = date("m");
        $tahun_ini = date("Y");

        // 1. PRESENSI HARI INI
        $presensi_hari_ini = Presensi::where('user_id', $user->id)
                                    ->where('tgl_presensi', $hari_ini)
                                    ->first();

        // 2. TUGAS PRIORITY
        if (trim($user->role) == 'admin') {
            $tasks = Task::with('user')
                ->where('status', '!=', 'completed')
                ->orderBy('deadline', 'asc')
                ->take(5)
                ->get();
        } else {
            $tasks = Task::where('user_id', $user->id)
                ->where('status', '!=', 'completed')
                ->orderBy('deadline', 'asc')
                ->take(5)
                ->get();
        }

        // 3. STATISTIK QUICK CARDS (BULAN INI)
        $queryBulanIni = Presensi::whereMonth('tgl_presensi', $bulan_ini)
                                 ->whereYear('tgl_presensi', $tahun_ini);

        if (trim($user->role) != 'admin') {
            $queryBulanIni->where('user_id', $user->id);
        }

        $totalHadirBulanIni = (clone $queryBulanIni)->count();
        $totalTerlambatBulanIni = (clone $queryBulanIni)->where('jam_in', '>', '08:00:00')->count();
        $totalIzinCuti = 0; // Siapkan dari model Izin/Cuti jika ada
        $totalLembur = 0;   // Siapkan dari model Lembur jika ada

        // 4. STATISTIK MINGGUAN (SENIN - MINGGU)
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $queryMingguan = Presensi::whereBetween('tgl_presensi', [$startOfWeek, $endOfWeek]);
        if (trim($user->role) != 'admin') {
            $queryMingguan->where('user_id', $user->id);
        }

        $totalHadirMingguIni = (clone $queryMingguan)->count();
        $totalTerlambatMingguIni = (clone $queryMingguan)->where('jam_in', '>', '08:00:00')->count();

        // 5. ARRAY GRAFIK HARI SENIN - MINGGU
        $grafikKehadiran = [];
        for ($i = 0; $i < 7; $i++) {
            $date = Carbon::now()->startOfWeek()->addDays($i)->format('Y-m-d');
            $qDay = Presensi::where('tgl_presensi', $date);
            if (trim($user->role) != 'admin') {
                $qDay->where('user_id', $user->id);
            }
            $grafikKehadiran[] = $qDay->count();
        }

        return view('dashboard', compact(
            'presensi_hari_ini',
            'tasks',
            'totalHadirBulanIni',
            'totalTerlambatBulanIni',
            'totalIzinCuti',
            'totalLembur',
            'totalHadirMingguIni',
            'totalTerlambatMingguIni',
            'grafikKehadiran'
        ));
    }
}