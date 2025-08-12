<?php

namespace Database\Factories;

use App\Models\Poli;
use Illuminate\Database\Eloquent\Factories\Factory;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Poli>
 */
class PoliFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Poli::class;
    public function definition(): array
    {
        return [
            'nama' => $this->faker->randomElement(['Poli Umum', 'Poli Gigi', 'Poli Anak', 'Poli Kandungan', ]),
            'biaya' => 'Rp ' . number_format($this->faker->numberBetween(50000, 200000), 0, ',', '.'),
            'keterangan' => $this->faker->optional()->sentence(),
        ];
    }
}
