<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $q = $request->q;
        $status = $request->status;
        $prioritas = $request->prioritas;

        $query = Task::with(['user', 'assigner']);

        // Logika Role Admin vs Karyawan
        if (trim($user->role) == 'admin') {
            if ($q) {
                $query->where(function($sub) use ($q) {
                    $sub->where('judul_tugas', 'like', '%' . $q . '%')
                        ->orWhereHas('user', function($u) use ($q) {
                            $u->where('name', 'like', '%' . $q . '%');
                        });
                });
            }
        } else {
            // Karyawan hanya bisa melihat tugas miliknya
            $query->where('user_id', $user->id);
            if ($q) {
                $query->where('judul_tugas', 'like', '%' . $q . '%');
            }
        }

        if ($status) $query->where('status', $status);
        if ($prioritas) $query->where('prioritas', $prioritas);

        $tasks = $query->orderBy('deadline', 'asc')->get();
        $karyawanList = (trim($user->role) == 'admin') ? User::where('role', 'karyawan')->get() : [];

        return view('tasks.index', compact('tasks', 'karyawanList'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'judul_tugas' => 'required|string|max:255',
            'deadline' => 'required|date',
            'prioritas' => 'required|in:tinggi,sedang,rendah',
        ]);

        $sumber = 'mandiri';
        $assigned_by = null;
        $target_user_id = $user->id;

        // Jika Admin yang menginput dan memilih karyawan
        if (trim($user->role) == 'admin' && $request->filled('user_id')) {
            $sumber = 'kantor';
            $assigned_by = $user->id;
            $target_user_id = $request->user_id;
        }

        Task::create([
            'user_id' => $target_user_id,
            'assigned_by' => $assigned_by,
            'judul_tugas' => $request->judul_tugas,
            'deskripsi' => $request->deskripsi,
            'sumber' => $sumber,
            'prioritas' => $request->prioritas,
            'status' => 'pending',
            'deadline' => $request->deadline,
        ]);

        return redirect()->back()->with('success', 'Tugas berhasil ditambahkan!');
    }

   public function updateStatus(Request $request, $id)
{
    $task = Task::findOrFail($id);
    
    // Pastikan hanya pemilik tugas atau admin yang bisa ubah status
    if (trim(Auth::user()->role) != 'admin' && $task->user_id != Auth::id()) {
        return redirect()->back()->with('error', 'Akses ditolak!');
    }

    $request->validate([
        'status' => 'required|in:pending,in_progress,completed',
    ]);

    // BILA STATUS DIUBAH JADI COMPLETED, BUKTI KERJA WAJIB DIUNGGAH
    if ($request->status == 'completed') {
        $request->validate([
            'bukti_kerja' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'bukti_kerja.required' => 'Wajib mengunggah foto bukti kerja untuk menyelesaikan tugas!',
            'bukti_kerja.image' => 'File bukti kerja harus berupa gambar (foto)!',
            'bukti_kerja.max' => 'Ukuran foto maksimal 2MB!',
        ]);
    }

    $data = ['status' => $request->status];

    // Simpan file bukti jika diunggah
    if ($request->hasFile('bukti_kerja')) {
        $file = $request->file('bukti_kerja');
        $nama_file = time() . '_' . $file->getClientOriginalName();
        $file->storeAs('public/bukti_tugas', $nama_file);
        $data['bukti_kerja'] = $nama_file;
    }

    if ($request->filled('catatan_selesai')) {
        $data['catatan_selesai'] = $request->catatan_selesai;
    }

    $task->update($data);

    return redirect()->back()->with('success', 'Status tugas berhasil diperbarui!');
}
    public function destroy($id)
    {
        $task = Task::findOrFail($id);

        if (trim(Auth::user()->role) != 'admin' && $task->user_id != Auth::id()) {
            return redirect()->back()->with('error', 'Akses ditolak!');
        }

        if ($task->bukti_kerja) {
            Storage::delete('public/bukti_tugas/' . $task->bukti_kerja);
        }

        $task->delete();

        return redirect()->back()->with('success', 'Tugas berhasil dihapus!');
    }
    
}