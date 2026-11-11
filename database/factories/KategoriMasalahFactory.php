<?php

namespace Database\Factories;

use App\Models\KategoriMasalah;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<KategoriMasalah>
 */
class KategoriMasalahFactory extends Factory
{
    protected $model = KategoriMasalah::class;

    public function definition(): array
    {
        return [
            'nama_kategori' => fake()->unique()->words(3, true),
            'deskripsi' => fake()->sentence(),
        ];
    }
}
