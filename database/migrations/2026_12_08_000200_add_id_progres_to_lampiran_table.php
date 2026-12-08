<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lampiran', function (Blueprint $table) {
            $table->foreignId('id_progres')
                ->nullable()
                ->after('id_laporan')
                ->constrained('progres_penanganan', 'id_progres')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('lampiran', function (Blueprint $table) {
            $table->dropConstrainedForeignId('id_progres');
        });
    }
};
