<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambahkan kolom penanda profil karyawan jika belum ada
            if (!Schema::hasColumn('users', 'id_karyawan')) {
                $table->string('id_karyawan', 20)->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('users', 'posisi')) {
                $table->string('posisi', 100)->nullable()->after('role'); // Contoh: Staff IT, Marketing
            }

            // Tambahkan kolom Relasi FK (boleh kosong/nullable agar tidak merusak data lama)
            $table->foreignId('cabang_id')->nullable()->after('posisi')->constrained('cabang')->onDelete('set null');
            $table->foreignId('jadwal_id')->nullable()->after('cabang_id')->constrained('jadwal_kerja')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['cabang_id']);
            $table->dropForeign(['jadwal_id']);
            $table->dropColumn(['id_karyawan', 'posisi', 'cabang_id', 'jadwal_id']);
        });
    }
};