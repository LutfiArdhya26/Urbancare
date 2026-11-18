<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fasilitas_kota', function (Blueprint $table) {
            $table->id('id_fasilitas');
            $table->foreignId('id_wilayah')->constrained('wilayah', 'id_wilayah')->restrictOnDelete();
            $table->string('jenis', 50);
            $table->string('nama_fasilitas', 100);
            $table->string('alamat', 255);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fasilitas_kota');
    }
};
