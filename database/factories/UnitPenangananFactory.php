<?php

namespace Database\Factories;

use App\Models\KategoriMasalah;
use App\Models\UnitPenanganan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UnitPenanganan>
 */
class UnitPenangananFactory extends Factory
{
    protected $model = UnitPenanganan::class;

    public function definition(): array
    {
        return [
            'id_kategori' => KategoriMasalah::factory(),
            'nama_unit' => 'Unit '.fake()->unique()->words(3, true),
            'kontak' => fake()->numerify('022-#######'),
            'keterangan' => fake()->sentence(),
        ];
    }
}
