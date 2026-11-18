<?php

namespace Database\Factories;

use App\Models\InventarisMaterial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InventarisMaterial>
 */
class InventarisMaterialFactory extends Factory
{
    protected $model = InventarisMaterial::class;

    public function definition(): array
    {
        return [
            'nama_material' => 'Material '.fake()->unique()->words(3, true),
            'satuan' => fake()->randomElement(['unit', 'sak', 'ton', 'meter', 'buah', 'liter']),
            'stok' => fake()->numberBetween(0, 100),
            'keterangan' => fake()->sentence(),
        ];
    }
}
