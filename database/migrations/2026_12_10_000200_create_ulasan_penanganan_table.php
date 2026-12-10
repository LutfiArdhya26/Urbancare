<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ulasan_penanganan', function (Blueprint $table) {
            $table->id('id_ulasan');
            $table->foreignId('id_laporan')
                ->unique()
                ->constrained('laporan', 'id_laporan')
                ->cascadeOnDelete();
            $table->foreignId('id_warga')
                ->constrained('users', 'id_user')
                ->restrictOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('komentar');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasan_penanganan');
    }
};
