<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('programs', function (Blueprint $table) {
            $table->id('id_program');
            $table->string('program', 50);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('programs');
    }
};
