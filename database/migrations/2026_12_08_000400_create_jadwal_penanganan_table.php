<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_penanganan', function (Blueprint $table) {
            $table->id('id_jadwal');
            $table->foreignId('id_laporan')->constrained('laporan', 'id_laporan')->cascadeOnDelete();
            $table->foreignId('id_petugas')->constrained('users', 'id_user')->restrictOnDelete();
            $table->date('tanggal_kunjungan');
            $table->time('waktu_mulai')->nullable();
            $table->date('estimasi_selesai')->nullable();
            $table->text('rencana_tindakan');
            $table->string('status', 30)->default('Terjadwal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_penanganan');
    }
};
