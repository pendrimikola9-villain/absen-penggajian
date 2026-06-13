<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // Pastikan ini tetap ada

class IzinCutiController extends Controller
{
    public function index()
    {
        $user_id = Auth::user()->id;

        // 1. Hitung kuota cuti secara dinamis dari database
        $total_cuti_tahunan = 12;
        
        // Menghitung jumlah hari cuti yang sudah disetujui dari database
        $sudah_digunakan = DB::table('pengajuan_izin')
            ->where('user_id', $user_id)
            ->where('jenis_izin', 'Cuti')
            ->where('status', 'disetujui')
            ->sum('jumlah_hari'); 

        $sisa_cuti = $total_cuti_tahunan - $sudah_digunakan;

        // 2. Ambil riwayat pengajuan asli dari tabel baru kamu
        $riwayat_izin = DB::table('pengajuan_izin')
            ->where('user_id', $user_id)
            ->orderBy('id', 'desc')
            ->get();

        return view('presensi.izin_cuti', compact('total_cuti_tahunan', 'sudah_digunakan', 'sisa_cuti', 'riwayat_izin'));
    }

    public function store(Request $request)
{
    // Validasi inputan form
    $request->validate([
        'jenis_izin' => 'required',
        'tgl_mulai' => 'required|date',
        'jumlah_hari' => 'required|integer|min:1',
        'alasan' => 'required|string',
    ]);

    // Simpan ke database menggunakan Query Builder DB
    DB::table('pengajuan_izin')->insert([
    'user_id'     => Auth::id(), // <--- Ganti dengan ini, dijamin warna merahnya hilang
    'jenis_izin'  => $request->jenis_izin,
    'tgl_mulai'   => $request->tgl_mulai,
    'jumlah_hari' => $request->jumlah_hari,
    'alasan'      => $request->alasan,
    'status'      => 'pending',
    'created_at'  => now(),
    'updated_at'  => now(),
]);

    // Kembalikan ke halaman dengan pesan sukses
    return redirect()->back()->with('success', 'Pengajuan izin berhasil dikirim!');
}
}