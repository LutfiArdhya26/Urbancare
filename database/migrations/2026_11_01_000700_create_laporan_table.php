<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id('id_laporan');
            $table->foreignId('id_pelapor')->constrained('users', 'id_user')->cascadeOnDelete();
            $table->foreignId('id_kategori')->constrained('kategori_masalah', 'id_kategori')->restrictOnDelete();
            $table->foreignId('id_wilayah')->constrained('wilayah', 'id_wilayah')->restrictOnDelete();
            $table->foreignId('id_fasilitas')->nullable()->constrained('fasilitas_kota', 'id_fasilitas')->nullOnDelete();
            $table->foreignId('id_status')->default(1)->constrained('status_laporan', 'id_status')->restrictOnDelete();
            $table->foreignId('id_prioritas')->nullable()->constrained('prioritas', 'id_prioritas')->nullOnDelete();
            $table->foreignId('id_unit')->nullable()->constrained('unit_penanganan', 'id_unit')->nullOnDelete();
            $table->foreignId('id_petugas')->nullable()->constrained('users', 'id_user')->nullOnDelete();
            $table->string('judul', 150);
            $table->text('deskripsi');
            $table->string('alamat_lokasi', 255);
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->text('alasan_penolakan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
