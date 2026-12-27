<?php

namespace Tests\Feature;

use App\Models\KasusHivJateng;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminHivJatengControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withSession(['turnstile_verified' => true]);
    }

    public function test_non_admin_user_is_forbidden_from_the_admin_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/hiv')
            ->assertForbidden();
    }

    public function test_dashboard_filters_by_year_and_region_name(): void
    {
        $admin = $this->createAdmin();
        $this->createRecord('33.74', 2025, 1200, 24);
        $this->createRecord('33.22', 2025, 800, 8);
        $this->createRecord('33.74', 2026, 500, 5);

        $this->actingAs($admin)
            ->get('/admin/hiv?tahun=2025&q=Kota%20Semarang')
            ->assertOk()
            ->assertViewIs('admin.hiv.index')
            ->assertSee('Kota Semarang')
            ->assertDontSee('Kabupaten Semarang')
            ->assertSee('2.000')
            ->assertViewHas('cases', static fn ($cases): bool => $cases->total() === 1
                && $cases->first()?->tahun === 2025);
    }

    public function test_create_form_offers_all_35_jawa_tengah_regions(): void
    {
        $this->actingAs($this->createAdmin())
            ->get(route('admin.hiv.create'))
            ->assertOk()
            ->assertViewHas('regions', static fn (array $regions): bool => \count($regions) === 35)
            ->assertSee('33.01')
            ->assertSee('Kabupaten Cilacap')
            ->assertSee('33.76')
            ->assertSee('Kota Tegal');
    }

    public function test_creating_a_record_derives_region_name_and_calculates_positivity_rate(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.hiv.store'), [
                'kode_wilayah' => '33.74',
                'tahun' => '2025',
                'periode' => 'Tahunan 2025',
                'jumlah_tes_hiv' => '400',
                'odhiv_baru' => '20',
            ])
            ->assertRedirect(route('admin.hiv.index'));

        $this->assertDatabaseHas('kasus_hiv_jateng', [
            'kode_wilayah' => '33.74',
            'kab_kota' => 'Kota Semarang',
            'tahun' => 2025,
            'jumlah_tes_hiv' => 400,
            'odhiv_baru' => 20,
        ]);
        $this->assertSame('5.00', KasusHivJateng::query()->firstOrFail()->positivity_rate);
    }

    public function test_create_rejects_years_outside_the_supported_period(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->from(route('admin.hiv.create'))
            ->post(route('admin.hiv.store'), [
                'kode_wilayah' => '33.74',
                'tahun' => '2023',
                'periode' => 'Tahunan 2023',
                'jumlah_tes_hiv' => '400',
                'odhiv_baru' => '20',
            ])
            ->assertRedirect(route('admin.hiv.create'))
            ->assertInvalid(['tahun']);

        $this->assertDatabaseCount('kasus_hiv_jateng', 0);
    }

    public function test_edit_recalculates_rate_and_delete_removes_the_record(): void
    {
        $admin = $this->createAdmin();
        $case = $this->createRecord('33.74', 2025, 400, 20);

        $this->actingAs($admin)
            ->put(route('admin.hiv.update', $case), [
                'kode_wilayah' => '33.74',
                'tahun' => '2025',
                'periode' => 'Revisi 2025',
                'jumlah_tes_hiv' => '250',
                'odhiv_baru' => '25',
            ])
            ->assertRedirect(route('admin.hiv.index'));

        $this->assertSame('10.00', $case->refresh()->positivity_rate);

        $this->delete(route('admin.hiv.destroy', $case))
            ->assertRedirect(route('admin.hiv.index'));

        $this->assertDatabaseMissing('kasus_hiv_jateng', ['id' => $case->id]);
    }

    public function test_csv_export_and_template_use_the_required_headers(): void
    {
        $admin = $this->createAdmin();
        $this->createRecord('33.74', 2024, 500, 5);
        $this->createRecord('33.74', 2025, 400, 20);

        $response = $this->actingAs($admin)
            ->get(route('admin.hiv.export', ['tahun' => '2025']))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $lines = array_values(array_filter(explode("\n", trim($response->streamedContent()))));
        $this->assertSame([
            'kode_wilayah',
            'kab_kota',
            'tahun',
            'periode',
            'jumlah_tes_hiv',
            'odhiv_baru',
            'positivity_rate',
        ], str_getcsv(ltrim($lines[0], "\xEF\xBB\xBF")));
        $this->assertCount(2, $lines);
        $this->assertSame(['33.74', 'Kota Semarang', '2025', 'Tahunan', '400', '20', '5.00'], str_getcsv($lines[1]));

        $template = $this->get(route('admin.hiv.template'))->assertOk();
        $templateLines = array_values(array_filter(explode("\n", trim($template->streamedContent()))));
        $this->assertCount(1, $templateLines);
        $this->assertSame([
            'kode_wilayah',
            'kab_kota',
            'tahun',
            'periode',
            'jumlah_tes_hiv',
            'odhiv_baru',
            'positivity_rate',
        ], str_getcsv(ltrim($templateLines[0], "\xEF\xBB\xBF")));
    }

    public function test_csv_import_updates_existing_rows_and_creates_new_rows(): void
    {
        $admin = $this->createAdmin();
        $this->createRecord('33.74', 2026, 100, 1);
        $csv = "\xEF\xBB\xBFkode_wilayah,kab_kota,tahun,periode,jumlah_tes_hiv,odhiv_baru,positivity_rate\n"
            ."33.74,Kota Semarang,2026,Tahunan 2026,200,10,5.00\n"
            ."33.22,Kabupaten Semarang,2025,Tahunan 2025,100,5,5.00\n";

        $this->actingAs($admin)
            ->post(route('admin.hiv.import'), [
                'csv_file' => UploadedFile::fake()->createWithContent('data.csv', $csv),
            ])
            ->assertRedirect(route('admin.hiv.index'))
            ->assertSessionHas('status', '2 baris data CSV berhasil diproses.');

        $this->assertDatabaseCount('kasus_hiv_jateng', 2);
        $this->assertSame('5.00', KasusHivJateng::query()
            ->where('kode_wilayah', '33.74')
            ->where('tahun', 2026)
            ->firstOrFail()
            ->positivity_rate);
        $this->assertDatabaseHas('kasus_hiv_jateng', [
            'kode_wilayah' => '33.22',
            'tahun' => 2025,
            'jumlah_tes_hiv' => 100,
            'odhiv_baru' => 5,
        ]);
    }

    public function test_csv_import_rolls_back_all_rows_when_a_later_year_is_invalid(): void
    {
        $admin = $this->createAdmin();
        $csv = "kode_wilayah,kab_kota,tahun,periode,jumlah_tes_hiv,odhiv_baru,positivity_rate\n"
            ."33.74,Kota Semarang,2025,Tahunan 2025,200,10,5.00\n"
            ."33.22,Kabupaten Semarang,2023,Tahunan 2023,100,5,5.00\n";

        $this->actingAs($admin)
            ->from(route('admin.hiv.index'))
            ->post(route('admin.hiv.import'), [
                'csv_file' => UploadedFile::fake()->createWithContent('data.csv', $csv),
            ])
            ->assertRedirect(route('admin.hiv.index'))
            ->assertInvalid(['csv_file']);

        $this->assertDatabaseCount('kasus_hiv_jateng', 0);
    }

    public function test_csv_import_rejects_unexpected_headers(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->from(route('admin.hiv.index'))
            ->post(route('admin.hiv.import'), [
                'csv_file' => UploadedFile::fake()->createWithContent('data.csv', "kode,nama\n"),
            ])
            ->assertRedirect(route('admin.hiv.index'))
            ->assertInvalid(['csv_file']);

        $this->assertDatabaseCount('kasus_hiv_jateng', 0);
    }

    private function createAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        return $admin;
    }

    private function createRecord(string $code, int $year, int $tests, int $newOdhiv): KasusHivJateng
    {
        return KasusHivJateng::query()->create([
            'kode_wilayah' => $code,
            'kab_kota' => config('hiv_jateng.regions')[$code],
            'tahun' => $year,
            'periode' => 'Tahunan',
            'jumlah_tes_hiv' => $tests,
            'odhiv_baru' => $newOdhiv,
            'positivity_rate' => round(($newOdhiv / $tests) * 100, 2),
        ]);
    }
}
