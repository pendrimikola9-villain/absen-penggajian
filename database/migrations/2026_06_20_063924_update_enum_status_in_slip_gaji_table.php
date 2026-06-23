<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Kita gunakan query SQL murni agar proses modifikasi enum berjalan aman di MySQL
        DB::statement("ALTER TABLE slip_gaji MODIFY COLUMN status_karyawan ENUM('pending', 'disetujui', 'disanggah', 'ditolak') DEFAULT 'pending'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE slip_gaji MODIFY COLUMN status_karyawan ENUM('pending', 'disetujui') DEFAULT 'pending'");
    }
};