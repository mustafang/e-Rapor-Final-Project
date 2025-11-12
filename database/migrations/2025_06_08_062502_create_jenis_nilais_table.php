<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('jenis_nilais', function (Blueprint $table) {
            $table->id('id_jenisnilai');
            $table->unsignedBigInteger('id_siswa');
            $table->string('tipe', 50);          // contoh: Tugas, Proyek, dll
            $table->string('keterangan', 100);   // contoh: Proyek Akhir
            $table->integer('bobot');            // misal 30, 40, dst
            $table->timestamps();

            $table->foreign('id_siswa')->references('id_siswa')->on('siswas')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('jenis_nilais');
    }
};
