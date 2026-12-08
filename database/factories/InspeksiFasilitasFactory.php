<?php

namespace Database\Factories;

use App\Models\FasilitasKota;
use App\Models\InspeksiFasilitas;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InspeksiFasilitas>
 */
class InspeksiFasilitasFactory extends Factory
{
    protected $model = InspeksiFasilitas::class;

    public function definition(): array
    {
        return [
            'id_fasilitas' => FasilitasKota::factory(),
            'id_petugas' => User::factory()->petugas(),
            'tanggal_inspeksi' => fake()->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
            'kondisi' => fake()->randomElement(InspeksiFasilitas::DAFTAR_KONDISI),
            'catatan' => 'Hasil pemeriksaan fisik di lapangan: '.fake()->sentence(10),
        ];
    }

    public function baik(): static
    {
        return $this->state(fn () => ['kondisi' => InspeksiFasilitas::KONDISI_BAIK]);
    }

    public function perluPemeliharaan(): static
    {
        return $this->state(fn () => ['kondisi' => InspeksiFasilitas::KONDISI_PERLU_PEMELIHARAAN]);
    }

    public function rusakRingan(): static
    {
        return $this->state(fn () => ['kondisi' => InspeksiFasilitas::KONDISI_RUSAK_RINGAN]);
    }

    public function rusakBerat(): static
    {
        return $this->state(fn () => ['kondisi' => InspeksiFasilitas::KONDISI_RUSAK_BERAT]);
    }
}
