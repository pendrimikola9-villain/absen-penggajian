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
    Schema::create('cabang', function (Blueprint $table) {
        $table->id();
        $table->string('kode_cabang', 10)->unique(); // Contoh: BDG, HQ
        $table->string('nama_cabang', 100);
        $table->string('alamat');
        $table->string('koordinat'); // Contoh: -6.9175, 107.6191
        $table->integer('radius'); // Dalam satuan meter, contoh: 100
        $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('cabang');
}
};
