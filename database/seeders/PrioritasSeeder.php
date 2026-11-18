<?php

namespace Database\Seeders;

use App\Models\Prioritas;
use Illuminate\Database\Seeder;

class PrioritasSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Rendah' => 'Tidak mengganggu aktivitas dan tidak membahayakan pengguna.',
            'Sedang' => 'Mengganggu aktivitas warga namun tidak langsung membahayakan.',
            'Tinggi' => 'Membahayakan keselamatan atau mengganggu akses utama warga.',
        ];

        foreach ($data as $nama => $kriteria) {
            Prioritas::updateOrCreate(
                ['nama_prioritas' => $nama],
                ['kriteria' => $kriteria],
            );
        }
    }
}
