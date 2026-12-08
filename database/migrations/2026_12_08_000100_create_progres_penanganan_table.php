<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progres_penanganan', function (Blueprint $table) {
            $table->id('id_progres');
            $table->foreignId('id_laporan')->constrained('laporan', 'id_laporan')->cascadeOnDelete();
            $table->foreignId('id_petugas')->constrained('users', 'id_user')->restrictOnDelete();
            $table->foreignId('id_status')->constrained('status_laporan', 'id_status')->restrictOnDelete();
            $table->text('catatan');
            $table->text('hasil_penanganan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progres_penanganan');
    }
};
