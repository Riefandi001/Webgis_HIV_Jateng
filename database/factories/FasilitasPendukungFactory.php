<?php

namespace Database\Factories;

use App\Models\FasilitasPendukung;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FasilitasPendukung>
 */
class FasilitasPendukungFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_fasilitas' => fake()->company(),
            'jenis' => fake()->randomElement(['Poli THT', 'RSUD', 'SLB-B', 'Layanan JBI']),
            'alamat' => fake()->address(),
            'latitude' => fake()->latitude(-6.98, -6.85),
            'longitude' => fake()->longitude(107.55, 107.75),
            'aksesibilitas' => fake()->sentence(),
        ];
    }
}
