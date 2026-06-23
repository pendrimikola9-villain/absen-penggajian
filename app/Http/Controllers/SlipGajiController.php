<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SlipGajiController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Ambil list user untuk pilihan dropdown di modal admin
        $users = DB::table('users')->where('role', '!=', 'admin')->get();

        if (trim($user->role) == 'admin') {
            $slips = DB::table('slip_gaji')
                ->join('users', 'slip_gaji.user_id', '=', 'users.id')
                ->select('slip_gaji.*', 'users.name as karyawan_name', 'users.role as karyawan_role')
                ->orderBy('slip_gaji.id', 'desc')
                ->get();
        } else {
            $slips = DB::table('slip_gaji')
                ->join('users', 'slip_gaji.user_id', '=', 'users.id')
                ->select('slip_gaji.*', 'users.name as karyawan_name', 'users.role as karyawan_role')
                ->where('slip_gaji.user_id', $user->id)
                ->orderBy('slip_gaji.id', 'desc')
                ->get();
        }

        return view('keuangan.slip_gaji', compact('slips', 'users')); // Kirim variabel $users ke view
    }

   public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'bulan' => 'required',
            'tahun' => 'required',
            'gaji_pokok' => 'required|numeric|min:0',
        ]);

        // 1. Format nama periode bulan dan tahun
        $nama_bulan = date('F', mktime(0, 0, 0, $request->bulan, 1));
        $periode = $nama_bulan . " " . $request->tahun;

        // 2. DIUBAH: Menggunakan angka simulasi agar aman dari error Base Table Not Found
        $total_hadir = 20; 

        // 3. Hitung total lembur (simulasi / kalkulasi dari tabel lembur yang disetujui)
        $total_menit_lembur = DB::table('pengajuan_lembur')
            ->where('user_id', $request->user_id)
            ->where('status', 'disetujui')
            ->whereMonth('tgl_lembur', $request->bulan)
            ->whereYear('tgl_lembur', $request->tahun)
            ->sum('durasi_menit');

        // Upah lembur per jam adalah Rp 25.000
        $tunjangan_lembur = floor($total_menit_lembur / 60) * 25000;

        // 4. Simulasi hitungan potongan (misal potongan terlambat Rp 10.000 per kejadian)
        $total_terlambat = 0; 
        $total_potongan = $total_terlambat * 10000;

        // 5. Rumus hitung Gaji Bersih
        $gaji_bersih = $request->gaji_pokok + $tunjangan_lembur - $total_potongan;

        // 6. Simpan ke database
        DB::table('slip_gaji')->insert([
            'user_id' => $request->user_id,
            'periode' => $periode,
            'gaji_bersih' => $gaji_bersih,
            'total_hadir' => $total_hadir,
            'total_terlambat' => $total_terlambat,
            'tunjangan_lembur' => $tunjangan_lembur,
            'total_potongan' => $total_potongan,
            'status_karyawan' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Slip Gaji berhasil digenerate otomatis!');
    }

    public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:disetujui,disanggah,ditolak',
        'catatan' => 'nullable|string'
    ]);

    DB::table('slip_gaji')->where('id', $id)->update([
        'status_karyawan' => $request->status,
        'catatan' => $request->catatan,
        'updated_at' => now()
    ]);

    return redirect()->back()->with('success', 'Status slip gaji berhasil diperbarui!');
}
}