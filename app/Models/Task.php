<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'assigned_by',
        'judul_tugas',
        'deskripsi',
        'sumber',
        'prioritas',
        'status',
        'deadline',
        'bukti_kerja',
        'catatan_selesai',
    ];

    // Karyawan pemilik/penanggung jawab tugas
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Admin yang memberikan tugas (jika sumber = kantor)
    public function assigner()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}