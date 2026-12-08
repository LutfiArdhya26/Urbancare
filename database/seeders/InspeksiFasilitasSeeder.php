<?php

namespace Database\Seeders;

use App\Models\FasilitasKota;
use App\Models\InspeksiFasilitas;
use App\Models\User;
use App\Models\Wilayah;
use Illuminate\Database\Seeder;

class InspeksiFasilitasSeeder extends Seeder
{
    /**
     * Membutuhkan UserSeeder, WilayahSeeder, dan FasilitasKotaSeeder.
     */
    public function run(): void
    {
        if (User::where('role', User::ROLE_PETUGAS)->count() === 0) {
            $this->call(UserSeeder::class);
        }

        if (Wilayah::count() === 0) {
            $this->call(WilayahSeeder::class);
        }

        if (FasilitasKota::count() === 0) {
            $this->call(FasilitasKotaSeeder::class);
        }

        $petugasSatu = User::where('email', 'petugas@urbancare.test')->first()
            ?? User::where('role', User::ROLE_PETUGAS)->firstOrFail();
        $petugasDua = User::where('email', 'petugas2@urbancare.test')->first()
            ?? $petugasSatu;

        $data = [
            [
                'Jalan Ir. H. Juanda',
                $petugasSatu->id_user,
                now()->subDays(1)->toDateString(),
                InspeksiFasilitas::KONDISI_RUSAK_BERAT,
                'Ditemukan lubang berdiameter 1 meter sedalam 12 cm di lajur kiri depan Dago Plaza yang membahayakan pengendara roda dua.',
            ],
            [
                'Lampu PJU Simpang Dago',
                $petugasSatu->id_user,
                now()->subDays(2)->toDateString(),
                InspeksiFasilitas::KONDISI_RUSAK_RINGAN,
                'Dua titik lampu LED PJU padam akibat konektor kabel longgar pada panel tiang sisi utara persimpangan.',
            ],
            [
                'Trotoar Jalan Dipatiukur',
                $petugasSatu->id_user,
                now()->subDays(4)->toDateString(),
                InspeksiFasilitas::KONDISI_RUSAK_RINGAN,
                'Sekitar 15 ubin paving dan jalur pemandu disabilitas terangkat oleh akar pohon peneduh jalan.',
            ],
            [
                'Drainase Jalan Pasteur',
                $petugasDua->id_user,
                now()->subDays(5)->toDateString(),
                InspeksiFasilitas::KONDISI_PERLU_PEMELIHARAAN,
                'Endapan sedimen lumpur dan sampah plastik menutup setengah penampang gorong-gorong, perlu pengerukan berkala.',
            ],
            [
                'Taman Sukajadi',
                $petugasDua->id_user,
                now()->subDays(6)->toDateString(),
                InspeksiFasilitas::KONDISI_PERLU_PEMELIHARAAN,
                'Tiga dudukan kayu bangku taman mulai lapuk dan area rumput sisi barat memerlukan penanaman ulang.',
            ],
            [
                'Taman Lansia',
                $petugasSatu->id_user,
                now()->subDays(8)->toDateString(),
                InspeksiFasilitas::KONDISI_BAIK,
                'Jalur jalan kaki, lampu taman, dan fasilitas kursi istirahat berada dalam kondisi baik dan layak pakai.',
            ],
            [
                'Jalan Diponegoro',
                $petugasDua->id_user,
                now()->subDays(10)->toDateString(),
                InspeksiFasilitas::KONDISI_RUSAK_BERAT,
                'Permukaan aspal mengalami penurunan sekitar 8 cm sepanjang 3 meter dan menimbulkan genangan saat hujan.',
            ],
            [
                'Halte Tamansari',
                $petugasSatu->id_user,
                now()->subDays(12)->toDateString(),
                InspeksiFasilitas::KONDISI_RUSAK_RINGAN,
                'Lembaran atap polikarbonat halte retak sepanjang 60 cm sehingga air hujan merembes ke kursi tunggu penumpang.',
            ],
        ];

        foreach ($data as [$namaFasilitas, $idPetugas, $tanggal, $kondisi, $catatan]) {
            $fasilitas = FasilitasKota::where('nama_fasilitas', $namaFasilitas)->first();
            if (! $fasilitas) {
                continue;
            }

            InspeksiFasilitas::updateOrCreate(
                [
                    'id_fasilitas' => $fasilitas->id_fasilitas,
                    'id_petugas' => $idPetugas,
                    'kondisi' => $kondisi,
                ],
                [
                    'tanggal_inspeksi' => $tanggal,
                    'catatan' => $catatan,
                ],
            );
        }
    }
}
