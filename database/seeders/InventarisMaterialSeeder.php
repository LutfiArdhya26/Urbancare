<?php

namespace Database\Seeders;

use App\Models\InventarisMaterial;
use Illuminate\Database\Seeder;

class InventarisMaterialSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Aspal Hotmix', 'ton', 20, 'Untuk penambalan jalan berlubang'],
            ['Semen', 'sak', 50, 'Perbaikan trotoar dan saluran'],
            ['Lampu LED PJU 90W', 'unit', 4, 'Penggantian lampu penerangan jalan'],
            ['Pipa PVC 8 inci', 'meter', 120, 'Perbaikan drainase'],
            ['Bibit Tanaman Hias', 'buah', 3, 'Penataan ulang taman'],
        ];

        foreach ($data as [$nama, $satuan, $stok, $keterangan]) {
            InventarisMaterial::updateOrCreate(
                ['nama_material' => $nama],
                ['satuan' => $satuan, 'stok' => $stok, 'keterangan' => $keterangan],
            );
        }
    }
}
