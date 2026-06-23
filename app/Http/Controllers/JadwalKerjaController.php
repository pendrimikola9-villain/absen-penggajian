<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JadwalKerjaController extends Controller
{
    public function index(Request $request)
{
    $search = $request->get('search');
    $status = $request->get('status');

    $jadwal = DB::table('jadwal_kerja')
        ->when($status, function ($query, $status) {
            return $query->where('status', $status);
        })
        ->when($search, function ($query, $search) {
            return $query->where(function($q) use ($search) {
                $q->where('nama_jadwal', 'like', "%{$search}%")
                  ->orWhere('kode_jadwal', 'like', "%{$search}%");
            });
        })
        ->orderBy('id', 'desc')
        ->get();

    return view('master.jadwal_kerja', compact('jadwal'));
}

    public function store(Request $request)
    {
        $request->validate([
            'nama_jadwal' => 'required|string|max:100',
            'kode_jadwal' => 'required|max:20|unique:jadwal_kerja,kode_jadwal',
            'jam_masuk' => 'required',
            'jam_pulang' => 'required',
            'istirahat_mulai' => 'required',
            'istirahat_selesai' => 'required',
            'toleransi_terlambat' => 'required|numeric|min:0',
            'hari_kerja' => 'required|array',
            'keterangan' => 'nullable|string',
        ]);

        $hari_string = implode(', ', $request->hari_kerja);

        DB::table('jadwal_kerja')->insert([
            'nama_jadwal' => $request->nama_jadwal,
            'kode_jadwal' => strtoupper($request->kode_jadwal),
            'jam_masuk' => $request->jam_masuk,
            'jam_pulang' => $request->jam_pulang,
            'istirahat_mulai' => $request->istirahat_mulai,
            'istirahat_selesai' => $request->istirahat_selesai,
            'toleransi_terlambat' => $request->toleransi_terlambat,
            'hari_kerja' => $hari_string,
            'keterangan' => $request->keterangan,
            'status' => 'Aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Jadwal kerja baru berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        DB::table('jadwal_kerja')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Jadwal kerja berhasil dihapus!');
    }

    public function toggleStatus($id)
    {
        // Ambil data jadwal saat ini
        $jadwal = DB::table('jadwal_kerja')->where('id', $id)->first();
        
        if ($jadwal) {
            // Balik statusnya: jika Aktif jadi Nonaktif, jika Nonaktif jadi Aktif
            $status_baru = ($jadwal->status == 'Aktif') ? 'Nonaktif' : 'Aktif';
            
            DB::table('jadwal_kerja')->where('id', $id)->update([
                'status' => $status_baru,
                'updated_at' => now()
            ]);
            
            return redirect()->back()->with('success', 'Status jadwal kerja berhasil diperbarui!');
        }

        return redirect()->back()->with('error', 'Jadwal kerja tidak ditemukan.');
    }
}