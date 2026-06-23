<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slip_gaji', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('periode'); // Contoh: "Januari 2026"
            $table->decimal('gaji_bersih', 15, 2);
            $table->integer('total_hadir')->default(0);
            $table->integer('total_terlambat')->default(0);
            $table->decimal('tunjangan_lembur', 15, 2)->default(0);
            $table->decimal('total_potongan', 15, 2)->default(0);
            $table->enum('status_karyawan', ['pending', 'disetujui'])->default('pending'); // Tombol "Setujui" di gambar
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slip_gaji');
    }
};