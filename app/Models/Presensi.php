<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{
    protected $fillable = [
        'user_id',
        'tgl_presensi',
        'jam_in',
        'foto_in',
        'lokasi_in',
        'catatan'
    ];
}