<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ManageUserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $role = $request->get('role');
        $cabang = $request->get('cabang');

        // Ambil data user beserta nama cabang dan jadwal kerjanya
        $users_data = DB::table('users')
            ->leftJoin('cabang', 'users.cabang_id', '=', 'cabang.id')
            ->leftJoin('jadwal_kerja', 'users.jadwal_id', '=', 'jadwal_kerja.id')
            ->select(
                'users.*', 
                'cabang.nama_cabang', 
                'jadwal_kerja.nama_jadwal', 
                'jadwal_kerja.jam_masuk', 
                'jadwal_kerja.jam_pulang'
            )
            ->when($search, function ($query, $search) {
                return $query->where(function($q) use ($search) {
                    $q->where('users.name', 'like', "%{$search}%")
                      ->orWhere('users.email', 'like', "%{$search}%")
                      ->orWhere('users.id_karyawan', 'like', "%{$search}%");
                });
            })
            ->when($role, function ($query, $role) {
                return $query->where('users.role', $role);
            })
            ->when($cabang, function ($query, $cabang) {
                return $query->where('users.cabang_id', $cabang);
            })
            ->orderBy('users.id', 'desc')
            ->get();

        // Ambil data pendukung untuk pilihan dropdown di form modal tambah data
        $list_cabang = DB::table('cabang')->where('status', 'Aktif')->get();
        $list_jadwal = DB::table('jadwal_kerja')->where('status', 'Aktif')->get();

        return view('master.users', compact('users_data', 'list_cabang', 'list_jadwal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_karyawan' => 'required|string|max:20|unique:users,id_karyawan',
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,employee,manager',
            'posisi' => 'required|string|max:100',
            'cabang_id' => 'nullable|exists:cabang,id',
            'jadwal_id' => 'nullable|exists:jadwal_kerja,id',
        ]);

        DB::table('users')->insert([
            'id_karyawan' => strtoupper($request->id_karyawan),
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'posisi' => $request->posisi,
            'cabang_id' => $request->cabang_id,
            'jadwal_id' => $request->jadwal_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'User / Karyawan baru berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        DB::table('users')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'User berhasil dihapus dari sistem!');
    }
}