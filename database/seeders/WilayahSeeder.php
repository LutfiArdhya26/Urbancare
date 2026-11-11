<?php

namespace Database\Seeders;

use App\Models\Wilayah;
use Illuminate\Database\Seeder;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Coblong' => ['Dago', 'Lebakgede'],
            'Sukajadi' => ['Pasteur', 'Sukagalih'],
            'Bandung Wetan' => ['Citarum', 'Tamansari'],
        ];

        foreach ($data as $namaKecamatan => $daftarKelurahan) {
            $kecamatan = Wilayah::updateOrCreate(
                ['nama_wilayah' => $namaKecamatan, 'id_induk' => null],
                ['tingkat' => Wilayah::TINGKAT_KECAMATAN],
            );

            foreach ($daftarKelurahan as $namaKelurahan) {
                Wilayah::updateOrCreate(
                    ['nama_wilayah' => $namaKelurahan, 'id_induk' => $kecamatan->id_wilayah],
                    ['tingkat' => Wilayah::TINGKAT_KELURAHAN],
                );
            }
        }
    }
}
