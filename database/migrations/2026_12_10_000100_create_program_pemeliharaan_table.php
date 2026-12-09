<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_pemeliharaan', function (Blueprint $table) {
            $table->id('id_program');
            $table->string('nama_program', 150);
            $table->text('deskripsi');
            $table->foreignId('id_wilayah')->nullable()->constrained('wilayah', 'id_wilayah')->nullOnDelete();
            $table->foreignId('id_fasilitas')->nullable()->constrained('fasilitas_kota', 'id_fasilitas')->nullOnDelete();
            $table->foreignId('id_unit')->constrained('unit_penanganan', 'id_unit')->restrictOnDelete();
            $table->foreignId('id_admin')->constrained('users', 'id_user')->restrictOnDelete();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->string('status', 30)->default('Terjadwal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_pemeliharaan');
    }
};
