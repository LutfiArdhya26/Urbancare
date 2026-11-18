<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_penanganan', function (Blueprint $table) {
            $table->id('id_unit');
            $table->foreignId('id_kategori')->nullable()
                ->constrained('kategori_masalah', 'id_kategori')->nullOnDelete();
            $table->string('nama_unit', 100)->unique();
            $table->string('kontak', 50)->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_penanganan');
    }
};
