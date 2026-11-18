<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventaris_material', function (Blueprint $table) {
            $table->id('id_material');
            $table->string('nama_material', 100)->unique();
            $table->string('satuan', 20);
            $table->unsignedInteger('stok')->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventaris_material');
    }
};
