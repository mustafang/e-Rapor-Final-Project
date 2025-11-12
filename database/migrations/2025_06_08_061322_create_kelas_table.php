<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id('id_kelas');
            $table->unsignedBigInteger('id_program')->nullable(); // FK ke tabel program (nanti dibuat)
            $table->string('nama', 20);    // Nama kelas, contoh: Kelas 1A
            $table->string('kelas', 20)->nullable();   // Tipe kelas (opsional)
            $table->integer('kkm')->nullable();        // Kriteria Ketuntasan Minimal
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
