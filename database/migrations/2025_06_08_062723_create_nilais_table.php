<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('nilais', function (Blueprint $table) {
            $table->id('id_nilai');
            $table->unsignedBigInteger('id_jenisnilai');
            $table->unsignedBigInteger('id_siswa');
            $table->unsignedBigInteger('id_teacher');
            $table->integer('nilai');
            $table->text('feedback')->nullable();
            $table->timestamps();

            $table->foreign('id_jenisnilai')->references('id_jenisnilai')->on('jenis_nilais')->onDelete('cascade');
            $table->foreign('id_siswa')->references('id_siswa')->on('siswas')->onDelete('cascade');
            $table->foreign('id_teacher')->references('id_teacher')->on('teachers')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('nilais');
    }
};
