<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prioritas', function (Blueprint $table) {
            $table->id('id_prioritas');
            $table->string('nama_prioritas', 30)->unique();
            $table->text('kriteria')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prioritas');
    }
};
