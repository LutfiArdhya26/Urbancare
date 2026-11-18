<?php

namespace Database\Factories;

use App\Models\Prioritas;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Prioritas>
 */
class PrioritasFactory extends Factory
{
    protected $model = Prioritas::class;

    public function definition(): array
    {
        return [
            'nama_prioritas' => fake()->unique()->lexify('Prioritas ????????'),
            'kriteria' => fake()->sentence(),
        ];
    }
}
