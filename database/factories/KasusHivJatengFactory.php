<?php

namespace Database\Factories;

use App\Models\KasusHivJateng;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<KasusHivJateng>
 */
class KasusHivJatengFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode_wilayah' => fake()->unique()->numerify('33.##'),
            'kab_kota' => fake()->unique()->city(),
            'tahun' => 2026,
            'periode' => 'Tahunan',
            'jumlah_tes_hiv' => 1000,
            'odhiv_baru' => 10,
            'positivity_rate' => '1.00',
        ];
    }
}
