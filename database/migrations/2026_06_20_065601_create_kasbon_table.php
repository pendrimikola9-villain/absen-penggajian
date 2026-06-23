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
    Schema::create('kasbon', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->decimal('jumlah', 15, 2);
        $table->integer('tenor_bulan'); // Contoh: 3 (untuk 3x cicilan)
        $table->decimal('cicilan_per_bulan', 15, 2);
        $table->integer('progress_cicilan')->default(0); // Dimulai dari 0, bertambah jika diangsur
        $table->text('alasan');
        $table->enum('status', ['pending', 'aktif', 'lunas', 'ditolak'])->default('pending');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('kasbon');
}
};
