<?php

namespace Database\Seeders;

use App\Models\InventarisMaterial;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Aspal Hotmix', 'ton', 25, 'Campuran aspal panas untuk penambalan jalan berlubang dan pengaspalan ulang.'],
            ['Semen', 'sak', 60, 'Bahan pengikat utama perbaikan trotoar, pasangan batu, dan saluran drainase.'],
            ['Lampu LED PJU 90W', 'unit', 4, 'Lampu hemat energi untuk penggantian lampu penerangan jalan umum yang mati.'],
            ['Pipa PVC 8 inci', 'meter', 120, 'Pipa saluran pembuangan air hujan dan perbaikan jaringan drainase warga.'],
            ['Bibit Tanaman Hias', 'buah', 3, 'Tanaman perdu dan bunga untuk penataan ulang taman kota yang kurang terawat.'],
            ['Paving Block Segi Enam', 'buah', 850, 'Bata beton pengunci untuk perbaikan permukaan trotoar dan jalur pejalan kaki.'],
            ['Cat Marka Jalan Thermoplastic', 'kg', 0, 'Cat reflektif khusus pengecatan ulang marka jalan dan zebra cross.'],
            ['Kabel Listrik NYY 4x16mm', 'meter', 45, 'Kabel bawah tanah dan udara untuk instalasi jaringan listrik lampu PJU.'],
            ['Besi Beton Ulir 12mm', 'batang', 5, 'Besi tulangan untuk pembuatan tutup gorong-gorong dan grill drainase.'],
            ['Pasir Pasang Ayak', 'm3', 18, 'Material campuran adukan semen untuk pemasangan ubin trotoar dan kirmir.'],
            ['Batu Split Ukuran 2/3', 'm3', 0, 'Agregat kasar untuk pengecoran beton dan pemadatan pondasi jalan amblas.'],
            ['Kanstin Beton Trotoar', 'buah', 2, 'Pembatas beton antara badan jalan dengan jalur trotoar pejalan kaki.'],
        ];

        foreach ($data as [$nama, $satuan, $stok, $keterangan]) {
            InventarisMaterial::updateOrCreate(
                ['nama_material' => $nama],
                [
                    'satuan' => $satuan,
                    'stok' => $stok,
                    'keterangan' => $keterangan,
                ],
            );
        }
    }
}
