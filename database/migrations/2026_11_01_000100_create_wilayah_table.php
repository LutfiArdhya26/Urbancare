<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wilayah', function (Blueprint $table) {
            $table->id('id_wilayah');
            $table->string('nama_wilayah', 100);
            $table->enum('tingkat', ['kecamatan', 'kelurahan']);
            $table->foreignId('id_induk')
                ->nullable()
                ->constrained('wilayah', 'id_wilayah')
                ->restrictOnDelete();
            $table->timestamps();

            $table->unique(['nama_wilayah', 'id_induk']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wilayah');
    }
};
