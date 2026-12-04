<?php

namespace Database\Seeders;

use App\Models\KategoriMasalah;
use App\Models\UnitPenanganan;
use Illuminate\Database\Seeder;

class UnitPenangananSeeder extends Seeder
{
    /**
     * Membutuhkan KategoriMasalahSeeder dijalankan lebih dulu.
     */
    public function run(): void
    {
        if (KategoriMasalah::count() === 0) {
            $this->call(KategoriMasalahSeeder::class);
        }

        $data = [
            [
                'Dinas Pekerjaan Umum dan Penataan Ruang (PUPR)',
                'Jalan Rusak',
                '022-7207111',
                'Penanganan utama pengaspalan, perbaikan jalan berlubang, dan jalan amblas.',
            ],
            [
                'Dinas PUPR — Bidang Trotoar',
                'Trotoar Bermasalah',
                '022-7207112',
                'Perbaikan ubin trotoar rusak, jalur pemandu disabilitas, dan kanstin pedestrian.',
            ],
            [
                'Dinas PUPR — Bidang Drainase',
                'Drainase Bermasalah',
                '022-7207113',
                'Normalisasi saluran air, pengerukan sedimen gorong-gorong, dan penanganan genangan.',
            ],
            [
                'Dinas Perhubungan',
                'Lampu Penerangan Mati',
                '022-7208555',
                'Pemeliharaan lampu penerangan jalan umum (PJU), rambu lalu lintas, dan marka jalan.',
            ],
            [
                'Dinas Lingkungan Hidup dan Pertamanan',
                'Taman Kurang Terawat',
                '022-7271434',
                'Perawatan taman kota, pemangkasan pohon rawan tumbang, dan penataan ruang terbuka hijau.',
            ],
            [
                'UPT Fasilitas Umum',
                'Fasilitas Umum Lainnya',
                '022-4231921',
                'Pemeliharaan halte angkutan umum, jembatan penyeberangan orang (JPO), dan fasilitas publik.',
            ],
            [
                'UPTD Pemeliharaan Jalan Wilayah Utara',
                'Jalan Rusak',
                '022-7207210',
                'Unit reaksi cepat penambalan jalan rusak di kawasan wilayah utara kota.',
            ],
            [
                'UPTD Pemeliharaan Jalan Wilayah Selatan',
                'Jalan Rusak',
                '022-7207211',
                'Unit reaksi cepat penambalan jalan rusak di kawasan wilayah selatan kota.',
            ],
            [
                'UPTD Penerangan Jalan Umum (PJU)',
                'Lampu Penerangan Mati',
                '022-7208560',
                'Tim teknis perbaikan jaringan kabel, panel listrik, dan penggantian lampu PJU padam.',
            ],
            [
                'Satgas Pengendalian Banjir dan Drainase',
                'Drainase Bermasalah',
                '022-7207315',
                'Tim siaga penanganan saluran tersumbat sampah dan luapan air saat hujan deras.',
            ],
            [
                'UPTD Pengelolaan Taman dan Penghijauan',
                'Taman Kurang Terawat',
                '022-7271440',
                'Perbaikan bangku taman, fasilitas area bermain anak, serta penyiraman tanaman hias kota.',
            ],
            [
                'Dinas Perumahan dan Kawasan Permukiman',
                'Trotoar Bermasalah',
                '022-7319732',
                'Penataan prasarana lingkungan permukiman, jalur pejalan kaki, dan aksesibilitas warga.',
            ],
        ];

        foreach ($data as [$namaUnit, $namaKategori, $kontak, $keterangan]) {
            $kategori = KategoriMasalah::where('nama_kategori', $namaKategori)->firstOrFail();

            UnitPenanganan::updateOrCreate(
                ['nama_unit' => $namaUnit],
                [
                    'id_kategori' => $kategori->id_kategori,
                    'kontak' => $kontak,
                    'keterangan' => $keterangan,
                ],
            );
        }
    }
}
