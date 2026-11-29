<?php

namespace Tests\Feature;

use App\Models\FasilitasPendukung;
use App\Models\Kecamatan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebGisDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_create_three_years_of_consistent_kecamatan_data_and_facilities(): void
    {
        $this->seed();

        $this->assertSame(90, Kecamatan::count());
        $this->assertSame(30, Kecamatan::where('tahun', 2024)->count());
        $this->assertSame(30, Kecamatan::where('tahun', 2025)->count());
        $this->assertSame(30, Kecamatan::where('tahun', 2026)->count());
        $this->assertSame(
            0,
            Kecamatan::query()
                ->whereRaw('jumlah_tunarungu != kategori_ringan + kategori_sedang + kategori_berat')
                ->count(),
        );

        $this->assertSame(10, FasilitasPendukung::count());
        $this->assertSame(
            0,
            FasilitasPendukung::query()
                ->whereNotIn('jenis', ['Poli THT', 'RSUD', 'SLB-B', 'Layanan JBI'])
                ->count(),
        );
    }
}
