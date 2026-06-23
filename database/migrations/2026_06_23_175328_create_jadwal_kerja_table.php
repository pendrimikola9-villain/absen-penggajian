<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('jadwal_kerja', function (Blueprint $table) {
        $table->id();
        $table->string('nama_jadwal', 100); // Contoh: Jam Kerja Reguler
        $table->string('kode_jadwal', 20)->unique(); // Contoh: REG-01
        $table->time('jam_masuk');
        $table->time('jam_pulang');
        $table->time('istirahat_mulai');
        $table->time('istirahat_selesai');
        $table->integer('toleransi_terlambat'); // Dalam satuan menit, contoh: 15
        $table->string('hari_kerja'); // Menyimpan array/string hari, contoh: "Senin,Selasa,Rabu"
        $table->string('keterangan')->nullable();
        $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('jadwal_kerja');
}
};
