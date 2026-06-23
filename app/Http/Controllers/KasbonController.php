<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KasbonController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. Ambil data riwayat kasbon berdasarkan role
        if (trim($user->role) == 'admin') {
            $riwayat_kasbon = DB::table('kasbon')
                ->join('users', 'kasbon.user_id', '=', 'users.id')
                ->select('kasbon.*', 'users.name as karyawan_name', 'users.email as karyawan_code') // Simulasi kode karyawan pake email dulu
                ->orderBy('kasbon.id', 'desc')
                ->get();

            // Hitung statistik global untuk Admin
            $pinjaman_aktif_count = DB::table('kasbon')->where('status', 'aktif')->count();
            $total_sisa_pinjaman = DB::table('kasbon')->where('status', 'aktif')->selectRaw('SUM(jumlah - (cicilan_per_bulan * progress_cicilan)) as total')->value('total') ?? 0;
            $menunggu_setuju_count = DB::table('kasbon')->where('status', 'pending')->count();
        } else {
            $riwayat_kasbon = DB::table('kasbon')
                ->join('users', 'kasbon.user_id', '=', 'users.id')
                ->select('kasbon.*', 'users.name as karyawan_name', 'users.email as karyawan_code')
                ->where('kasbon.user_id', $user->id)
                ->orderBy('kasbon.id', 'desc')
                ->get();

            // Hitung statistik khusus Karyawan yang sedang login
            $pinjaman_aktif_count = DB::table('kasbon')->where('user_id', $user->id)->where('status', 'aktif')->count();
            $total_sisa_pinjaman = DB::table('kasbon')->where('user_id', $user->id)->where('status', 'aktif')->selectRaw('SUM(jumlah - (cicilan_per_bulan * progress_cicilan)) as total')->value('total') ?? 0;
            $menunggu_setuju_count = DB::table('kasbon')->where('user_id', $user->id)->where('status', 'pending')->count();
        }

        return view('keuangan.kasbon', compact('riwayat_kasbon', 'pinjaman_aktif_count', 'total_sisa_pinjaman', 'menunggu_setuju_count'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jumlah' => 'required|numeric|min:10000',
            'tenor_bulan' => 'required|numeric|min:1',
            'alasan' => 'required|string',
        ]);

        // Hitung otomatis besaran cicilan per bulan
        $cicilan_per_bulan = $request->jumlah / $request->tenor_bulan;

        DB::table('kasbon')->insert([
            'user_id' => Auth::id(),
            'jumlah' => $request->jumlah,
            'tenor_bulan' => $request->tenor_bulan,
            'cicilan_per_bulan' => $cicilan_per_bulan,
            'progress_cicilan' => 0,
            'alasan' => $request->alasan,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Pengajuan kasbon berhasil dikirim!');
    }

    public function updateStatus($id, $status)
    {
        DB::table('kasbon')->where('id', $id)->update([
            'status' => $status,
            'updated_at' => now()
        ]);

        return redirect()->back()->with('success', 'Status pengajuan kasbon berhasil diperbarui!');
    }
}