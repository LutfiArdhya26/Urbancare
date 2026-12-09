<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspeksi_fasilitas', function (Blueprint $table) {
            $table->id('id_inspeksi');
            $table->foreignId('id_fasilitas')->constrained('fasilitas_kota', 'id_fasilitas')->restrictOnDelete();
            $table->foreignId('id_petugas')->constrained('users', 'id_user')->restrictOnDelete();
            $table->date('tanggal_inspeksi');
            $table->string('kondisi', 30);
            $table->text('catatan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspeksi_fasilitas');
    }
};
