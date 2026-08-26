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
        
        $lokasi = $request->lokasi;
        $image = $request->image;
        $catatan = $request->catatan;

        // Validasi Wajib Foto
        if (!$image || $image == "") {
            return response()->json(['error' => 'Silakan ambil foto selfie terlebih dahulu sebelum submit!'], 400);
        }

        // Proses simpan gambar base64
        $image_parts = explode(";base64,", $image);
        if (count($image_parts) < 2) {
            return response()->json(['error' => 'Format gambar tidak valid!'], 400);
        }
        
        $image_base64 = base64_decode($image_parts[1]);
        $nama_file = $user_id . "_" . time() . ".png";
        
        // Simpan foto ke storage/app/public/presensi
        Storage::disk('public')->put('presensi/' . $nama_file, $image_base64);

        // Cek apakah sudah absen hari ini
        $cek = Presensi::where('user_id', $user_id)
            ->where('tgl_presensi', $tgl_presensi)
            ->first();

        if ($cek) {
            // Absen Pulang
            $update = $cek->update([
                'jam_out' => $jam,
                'foto_out' => $nama_file,
                'lokasi_out' => $lokasi,
            ]);

            if ($update) {
                return response()->json(['success' => 'Berhasil presensi pulang!']);
            }
        } else {
            // Absen Masuk
            $simpan = Presensi::create([
                'user_id' => $user_id,
                'tgl_presensi' => $tgl_presensi,
                'jam_in' => $jam,
                'foto_in' => $nama_file,
                'lokasi_in' => $lokasi,
                'catatan' => $catatan
            ]);

            if ($simpan) {
                return response()->json(['success' => 'Berhasil presensi masuk!']);
            }
        }

        return response()->json(['error' => 'Gagal menyimpan presensi!'], 500);
    }

    public function rekap(Request $request)
    {
        $bulan = $request->bulan ?: date("m");
        $tahun = $request->tahun ?: date("Y");
        $q = $request->q;
        $user = Auth::user();

        // Mengambil data presensi beserta data Relasi User
        $query = Presensi::with('user')
            ->whereMonth('tgl_presensi', $bulan)
            ->whereYear('tgl_presensi', $tahun);

        if (trim($user->role) == 'admin') {
            if ($q) {
                $query->whereHas('user', function($userQuery) use ($q) {
                    $userQuery->where('name', 'like', '%' . $q . '%');
                });
            }
        } else {
            $query->where('user_id', $user->id);
        }

        $rekap = $query->orderBy('tgl_presensi', 'desc')->get();

        return view('presensi.rekap', compact('rekap', 'bulan', 'tahun'));
    }
}