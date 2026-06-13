<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Presensi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PresensiController extends Controller
{
    public function store(Request $request)
    {
        $user_id = Auth::user()->id;
        $tgl_presensi = date("Y-m-d");
        $jam = date("H:i:s");
        
        // Menangkap data dari request
        $lokasi = $request->lokasi;
        $image = $request->image; // Ini data foto base64
        $catatan = $request->catatan;

        // Proses simpan gambar
        $image_parts = explode(";base64,", $image);
        $image_base64 = base64_decode($image_parts[1]);
        $nama_file = $user_id . "_" . time() . ".png";
        
        // Simpan foto ke folder storage/app/public/presensi
        Storage::disk('public')->put('presensi/' . $nama_file, $image_base64);

        // Simpan ke database
        $simpan = Presensi::create([
            'user_id' => $user_id,
            'tgl_presensi' => $tgl_presensi,
            'jam_in' => $jam,
            'foto_in' => $nama_file,
            'lokasi_in' => $lokasi,
            'catatan' => $catatan
        ]);

        if($simpan){
            return response()->json(['success' => 'Berhasil absen!']);
        } else {
            return response()->json(['error' => 'Gagal absen!']);
        }
    }

   public function rekap(Request $request)
{
    // Mengambil filter bulan & tahun (default bulan & tahun saat ini)
    $bulan = $request->bulan ?: date("m");
    $tahun = $request->tahun ?: date("Y");
    $user_id = Auth::user()->id;

    // Ambil data dari database
    $rekap = \App\Models\Presensi::where('user_id', $user_id)
        ->whereMonth('tgl_presensi', $bulan)
        ->whereYear('tgl_presensi', $tahun)
        ->orderBy('tgl_presensi', 'desc')
        ->get();

    return view('presensi.rekap', compact('rekap', 'bulan', 'tahun'));
}
}