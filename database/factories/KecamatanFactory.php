<?php

namespace Database\Factories;

use App\Models\Kecamatan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kecamatan>
 */
class KecamatanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jumlahTunarungu = fake()->numberBetween(30, 200);
        $kategoriRingan = (int) round($jumlahTunarungu * 0.5);
        $kategoriSedang = (int) round($jumlahTunarungu * 0.3);

        return [
            'kode_kecamatan' => fake()->unique()->numerify('3273##'),
            'nama_kecamatan' => fake()->unique()->citySuffix(),
            'tahun' => fake()->randomElement([2024, 2025, 2026]),
            'jumlah_tunarungu' => $jumlahTunarungu,
            'kategori_ringan' => $kategoriRingan,
            'kategori_sedang' => $kategoriSedang,
            'kategori_berat' => $jumlahTunarungu - $kategoriRingan - $kategoriSedang,
            'pengguna_abd' => fake()->numberBetween(0, $jumlahTunarungu),
            'pengguna_bisindo' => fake()->numberBetween(0, $jumlahTunarungu),
        ];
    }
}
