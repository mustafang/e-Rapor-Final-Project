<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('siswas', function (Blueprint $table) {
            $table->unsignedBigInteger('wali_id')->nullable()->after('kelas_id');

            $table->foreign('wali_id')->references('id_walimurid')->on('wali_murids')->onDelete('set null');
        });
    }

    public function down(): void {
        Schema::table('siswas', function (Blueprint $table) {
            $table->dropForeign(['wali_id']);
            $table->dropColumn('wali_id');
        });
    }
};
