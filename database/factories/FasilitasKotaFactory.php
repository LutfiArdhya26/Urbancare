<?php

namespace Database\Factories;

use App\Models\FasilitasKota;
use App\Models\Wilayah;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FasilitasKota>
 */
class FasilitasKotaFactory extends Factory
{
    protected $model = FasilitasKota::class;

    public function definition(): array
    {
        return [
            'id_wilayah' => Wilayah::factory()->kelurahan(),
            'jenis' => fake()->randomElement(FasilitasKota::DAFTAR_JENIS),
            'nama_fasilitas' => fake()->unique()->words(3, true),
            'alamat' => fake()->streetAddress(),
        ];
    }
}
