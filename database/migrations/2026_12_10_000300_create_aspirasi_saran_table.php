<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aspirasi_saran', function (Blueprint $table) {
            $table->id('id_aspirasi');
            $table->foreignId('id_warga')->constrained('users', 'id_user')->restrictOnDelete();
            $table->foreignId('id_wilayah')->nullable()->constrained('wilayah', 'id_wilayah')->nullOnDelete();
            $table->string('judul', 150);
            $table->string('jenis', 40)->default('Aspirasi');
            $table->text('isi');
            $table->string('status', 30)->default('Baru');
            $table->text('tanggapan_admin')->nullable();
            $table->foreignId('id_admin_penanggap')->nullable()->constrained('users', 'id_user')->nullOnDelete();
            $table->timestamp('ditanggapi_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aspirasi_saran');
    }
};
