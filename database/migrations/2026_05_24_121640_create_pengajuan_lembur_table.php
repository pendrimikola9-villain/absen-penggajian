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
    Schema::create('pengajuan_lembur', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->date('tgl_lembur');
        $table->string('waktu_mulai'); // Contoh: 17:00
        $table->string('waktu_selesai'); // Contoh: 20:00
        $table->integer('durasi_menit'); // Kita simpan dalam menit agar mudah dihitung total jamnya nanti
        $table->decimal('rate_lembur', 15, 2)->default(0); // Cadangan nominal bonus kalau ada
        $table->text('deskripsi');
        $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_lembur');
    }
};
