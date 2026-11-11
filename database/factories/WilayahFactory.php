<?php

namespace Database\Factories;

use App\Models\Wilayah;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Wilayah>
 */
class WilayahFactory extends Factory
{
    protected $model = Wilayah::class;

    public function definition(): array
    {
        return [
            'nama_wilayah' => fake()->unique()->city(),
            'tingkat' => Wilayah::TINGKAT_KECAMATAN,
            'id_induk' => null,
        ];
    }

    public function kelurahan(?Wilayah $kecamatan = null): static
    {
        return $this->state(fn () => [
            'tingkat' => Wilayah::TINGKAT_KELURAHAN,
            'id_induk' => ($kecamatan ?? Wilayah::factory()->create())->id_wilayah,
        ]);
    }
}
