<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LemburController extends Controller
{
    public function index()
    {
        $user_id = Auth::id();
        $bulan_sekarang = date('m');
        $tahun_sekarang = date('Y');

        // 1. Hitung jumlah pengajuan lembur yang DISETUJUI bulan ini
        $lembur_disetujui_count = DB::table('pengajuan_lembur')
            ->where('user_id', $user_id)
            ->where('status', 'disetujui')
            ->whereMonth('tgl_lembur', $bulan_sekarang)
            ->whereYear('tgl_lembur', $tahun_sekarang)
            ->count();

        // 2. Hitung total durasi menit lembur yang DISETUJUI
        $total_menit = DB::table('pengajuan_lembur')
            ->where('user_id', $user_id)
            ->where('status', 'disetujui')
            ->sum('durasi_menit');

        // Konversi menit ke format "X jam Y menit"
        $hours = floor($total_menit / 60);
        $minutes = $total_menit % 60;
        $total_jam_lembur = "{$hours} jam {$minutes} menit";

        // 3. Ambil riwayat pengajuan lembur
        $riwayat_lembur = DB::table('pengajuan_lembur')
            ->where('user_id', $user_id)
            ->orderBy('id', 'desc')
            ->get();

        return view('presensi.lembur', compact('lembur_disetujui_count', 'total_jam_lembur', 'riwayat_lembur'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tgl_lembur' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
            'deskripsi' => 'required|string',
        ]);

        // Hitung durasi otomatis berdasarkan selisih waktu mulai & selesai
        $mulai = strtotime($request->waktu_mulai);
        $selesai = strtotime($request->waktu_selesai);
        
        // Jika lembur melewati tengah malam
        if ($selesai < $mulai) {
            $selesai += 86400; // ditambah 24 jam
        }
        
        $durasi_menit = ($selesai - $mulai) / 60;

        DB::table('pengajuan_lembur')->insert([
            'user_id' => Auth::id(),
            'tgl_lembur' => $request->tgl_lembur,
            'waktu_mulai' => $request->waktu_mulai,
            'waktu_selesai' => $request->waktu_selesai,
            'durasi_menit' => $durasi_menit,
            'rate_lembur' => 0, // Bisa disesuaikan nanti jika ada kebijakan nominal rupiah per jam
            'deskripsi' => $request->deskripsi,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Pengajuan lembur berhasil dikirim!');
    }
}