<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CabangController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        // Ambil data cabang + fitur pencarian dinamis
        $cabang = DB::table('cabang')
            ->when($search, function ($query, $search) {
                return $query->where('nama_cabang', 'like', "%{$search}%")
                             ->orWhere('kode_cabang', 'like', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->get();

        return view('master.cabang', compact('cabang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_cabang' => 'required|max:10|unique:cabang,kode_cabang',
            'nama_cabang' => 'required|string|max:100',
            'alamat' => 'required|string',
            'koordinat' => 'required|string',
            'radius' => 'required|numeric|min:1',
        ]);

        DB::table('cabang')->insert([
            'kode_cabang' => strtoupper($request->kode_cabang),
            'nama_cabang' => $request->nama_cabang,
            'alamat' => $request->alamat,
            'koordinat' => $request->koordinat,
            'radius' => $request->radius,
            'status' => 'Aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Data cabang berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        DB::table('cabang')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Data cabang berhasil dihapus!');
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'kode_cabang' => 'required|max:10|unique:cabang,kode_cabang,'.$id,
        'nama_cabang' => 'required|string|max:100',
        'alamat' => 'required|string',
        'koordinat' => 'required|string',
        'radius' => 'required|numeric|min:1',
        'status' => 'required|in:Aktif,Nonaktif',
    ]);

    DB::table('cabang')->where('id', $id)->update([
        'kode_cabang' => strtoupper($request->kode_cabang),
        'nama_cabang' => $request->nama_cabang,
        'alamat' => $request->alamat,
        'koordinat' => $request->koordinat,
        'radius' => $request->radius,
        'status' => $request->status,
        'updated_at' => now(),
    ]);

    return redirect()->back()->with('success', 'Data cabang berhasil diperbarui!');
}
}