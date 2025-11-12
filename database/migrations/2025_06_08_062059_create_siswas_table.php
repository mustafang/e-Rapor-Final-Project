<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('siswas', function (Blueprint $table) {
            $table->id('id_siswa');
            $table->unsignedBigInteger('id_kelas');
            $table->string('nama', 50);
            $table->string('temlahir', 50)->nullable();
            $table->date('tanglahir')->nullable();
            $table->string('jenis_kelamin', 2)->nullable(); // L/P
            $table->timestamps();

            $table->foreign('id_kelas')->references('id_kelas')->on('kelas')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('siswas');
    }
};
