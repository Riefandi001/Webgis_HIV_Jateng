<?php

namespace App\Http\Controllers;

use App\Models\KasusHivJateng;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HivJatengController extends Controller
{
    /**
     * @var list<string>
     */
    private const YEARS = ['2024', '2025', '2026'];

    public function index(Request $request): View
    {
        $year = $this->validatedYear($request);
        $records = $this->recordsForYear($year);
        $districts = $this->summarizeDistricts($records);
        $summary = $this->summaryFor($records, $districts);
        $comparisonRows = $this->comparisonRows();

        return view('hiv-jateng.index', [
            'selectedYear' => $year,
            'districts' => $districts,
            'summary' => $summary,
            'annualTotals' => $this->annualTotals($comparisonRows),
            'topRegions' => $this->topRegions($comparisonRows, $year),
        ]);
    }

    public function analysis(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['sometimes', 'nullable', 'string', 'max:100'],
        ]);
        $search = trim((string) ($filters['q'] ?? ''));
        $comparisonRows = $this->comparisonRows();

        return view('hiv-jateng.analysis', [
            'rows' => $this->filterComparisonRows($comparisonRows, $search),
            'chartRegions' => $comparisonRows,
            'search' => $search,
        ]);
    }

    public function downloadComparisonCsv(Request $request): StreamedResponse
    {
        $filters = $request->validate([
            'q' => ['sometimes', 'nullable', 'string', 'max:100'],
        ]);
        $rows = $this->filterComparisonRows(
            $this->comparisonRows(),
            trim((string) ($filters['q'] ?? '')),
        );

        return response()->streamDownload(function () use ($rows): void {
            $stream = fopen('php://output', 'wb');

            if ($stream === false) {
                throw new \RuntimeException('Tidak dapat membuka aliran unduhan CSV.');
            }

            fwrite($stream, "\xEF\xBB\xBF");
            fputcsv($stream, [
                'kode_wilayah',
                'kab_kota',
                'odhiv_baru_2024',
                'odhiv_baru_2025',
                'perubahan_2024_2026_persen',
                'odhiv_baru_2026',
                'positivity_rate_2026',
            ], ',', '"', '');

            foreach ($rows as $row) {
                fputcsv($stream, [
                    $row['kode_wilayah'],
                    $row['kab_kota'],
                    $row['tahun']['2024']['odhiv_baru'],
                    $row['tahun']['2025']['odhiv_baru'],
                    $row['perubahan_2024_2026_persen'],
                    $row['tahun']['2026']['odhiv_baru'],
                    $row['tahun']['2026']['positivity_rate'],
                ], ',', '"', '');
            }

            fclose($stream);
        }, 'perbandingan-hiv-jateng-2024-2026.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function regions(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['sometimes', 'nullable', 'string', 'max:100'],
            'jenis' => ['sometimes', 'required', Rule::in(['semua', 'kabupaten', 'kota'])],
            'kode' => ['sometimes', 'required', Rule::in(array_keys($this->regionNames()))],
        ]);
        $search = trim((string) ($filters['q'] ?? ''));
        $selectedType = (string) ($filters['jenis'] ?? 'semua');
        $allRegions = $this->comparisonRows();
        $regions = array_values(array_filter($allRegions, static function (array $region) use ($search, $selectedType): bool {
            $matchesSearch = $search === ''
                || Str::contains(Str::lower($region['kab_kota']), Str::lower($search))
                || Str::contains($region['kode_wilayah'], $search);
            $matchesType = $selectedType === 'semua'
                || $selectedType === 'kota' && Str::startsWith($region['kab_kota'], 'Kota ')
                || $selectedType === 'kabupaten' && Str::startsWith($region['kab_kota'], 'Kabupaten ');

            return $matchesSearch && $matchesType;
        }));
        $detail = null;

        if (isset($filters['kode'])) {
            foreach ($allRegions as $region) {
                if ($region['kode_wilayah'] === $filters['kode']) {
                    $detail = $region;

                    break;
                }
            }
        }

        return view('hiv-jateng.regions', [
            'regions' => $regions,
            'search' => $search,
            'selectedType' => $selectedType,
            'detail' => $detail,
            'provinceAverages' => $this->provinceAverages($allRegions),
            'detailRank' => $detail === null ? null : $this->rankFor2026($allRegions, $detail),
        ]);
    }

    public function api(Request $request): JsonResponse
    {
        $year = $this->validatedYear($request);
        $records = $this->recordsForYear($year);
        $districts = $this->summarizeDistricts($records);

        return response()->json([
            'tahun' => $year === 'semua' ? $year : (int) $year,
            'data' => $districts->values(),
            'summary' => $this->summaryFor($records, $districts),
            'metadata' => [
                'sumber' => 'Dinas Kesehatan Provinsi Jawa Tengah',
                'periode' => '2024–2026',
            ],
        ]);
    }

    public function downloadCsv(Request $request): StreamedResponse
    {
        $year = $this->validatedYear($request);
        $records = $this->recordsForYear($year);

        return response()->streamDownload(function () use ($records): void {
            $stream = fopen('php://output', 'wb');

            if ($stream === false) {
                throw new \RuntimeException('Tidak dapat membuka aliran unduhan CSV.');
            }

            fwrite($stream, "\xEF\xBB\xBF");
            fputcsv($stream, [
                'Kode Wilayah',
                'Kabupaten/Kota',
                'Tahun',
                'Periode',
                'Jumlah Tes HIV',
                'ODHIV Baru',
                'Positivity Rate (%)',
            ], ',', '"', '');

            foreach ($records as $record) {
                fputcsv($stream, [
                    $record->kode_wilayah,
                    $record->kab_kota,
                    $record->tahun,
                    $record->periode,
                    $record->jumlah_tes_hiv,
                    $record->odhiv_baru,
                    $record->positivity_rate,
                ], ',', '"', '');
            }

            fclose($stream);
        }, "hiv-jateng-{$year}.csv", [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function downloadExcel(Request $request): StreamedResponse
    {
        $year = $this->validatedYear($request);
        $records = $this->recordsForYear($year);

        return response()->streamDownload(function () use ($records): void {
            echo "\xEF\xBB\xBF";
            echo '<table><thead><tr>';

            foreach ([
                'Kode Wilayah',
                'Kabupaten/Kota',
                'Tahun',
                'Periode',
                'Jumlah Tes HIV',
                'ODHIV Baru',
                'Positivity Rate (%)',
            ] as $heading) {
                echo '<th>'.e($heading).'</th>';
            }

            echo '</tr></thead><tbody>';

            foreach ($records as $record) {
                echo '<tr>';

                foreach ([
                    $record->kode_wilayah,
                    $record->kab_kota,
                    $record->tahun,
                    $record->periode,
                    $record->jumlah_tes_hiv,
                    $record->odhiv_baru,
                    $record->positivity_rate,
                ] as $value) {
                    echo '<td>'.e((string) $value).'</td>';
                }

                echo '</tr>';
            }

            echo '</tbody></table>';
        }, "hiv-jateng-{$year}.xls", [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }

    private function validatedYear(Request $request): string
    {
        $validated = $request->validate([
            'tahun' => ['sometimes', 'required', Rule::in(['2024', '2025', '2026', 'semua'])],
        ]);

        return (string) ($validated['tahun'] ?? '2026');
    }

    /**
     * @return EloquentCollection<int, KasusHivJateng>
     */
    private function recordsForYear(string $year): EloquentCollection
    {
        $query = KasusHivJateng::query()
            ->orderBy('kab_kota')
            ->orderBy('kode_wilayah');

        if ($year !== 'semua') {
            $query->where('tahun', (int) $year);
        }

        return $query->get([
            'kode_wilayah',
            'kab_kota',
            'tahun',
            'periode',
            'jumlah_tes_hiv',
            'odhiv_baru',
            'positivity_rate',
        ]);
    }

    /**
     * @param  EloquentCollection<int, KasusHivJateng>  $records
     * @return Collection<int, array{kode_wilayah: string, kab_kota: string, jumlah_tes_hiv: int, odhiv_baru: int, positivity_rate: float}>
     */
    private function summarizeDistricts(EloquentCollection $records): Collection
    {
        $regionNames = $this->regionNames();

        return $records->groupBy('kode_wilayah')
            ->map(static function (Collection $regionRecords) use ($regionNames): array {
                $firstRecord = $regionRecords->first();

                return [
                    'kode_wilayah' => $firstRecord->kode_wilayah,
                    'kab_kota' => $regionNames[$firstRecord->kode_wilayah] ?? $firstRecord->kab_kota,
                    'jumlah_tes_hiv' => (int) $regionRecords->sum('jumlah_tes_hiv'),
                    'odhiv_baru' => (int) $regionRecords->sum('odhiv_baru'),
                    'positivity_rate' => round(
                        (float) $regionRecords->avg(
                            static fn (KasusHivJateng $record): float => (float) $record->positivity_rate,
                        ),
                        2,
                    ),
                ];
            })
            ->values();
    }

    /**
     * @param  EloquentCollection<int, KasusHivJateng>  $records
     * @param  Collection<int, array{kode_wilayah: string, kab_kota: string, jumlah_tes_hiv: int, odhiv_baru: int, positivity_rate: float}>  $districts
     * @return array{total_tes_hiv: int, total_odhiv_baru: int, positivity_rate_rata_rata: float, wilayah_kasus_tertinggi: string, odhiv_tertinggi: int}
     */
    private function summaryFor(EloquentCollection $records, Collection $districts): array
    {
        $highestDistrict = $districts->sortByDesc('odhiv_baru')->first();

        return [
            'total_tes_hiv' => (int) $records->sum('jumlah_tes_hiv'),
            'total_odhiv_baru' => (int) $records->sum('odhiv_baru'),
            'positivity_rate_rata_rata' => $records->isEmpty()
                ? 0.0
                : round((float) $records->avg(
                    static fn (KasusHivJateng $record): float => (float) $record->positivity_rate,
                ), 2),
            'wilayah_kasus_tertinggi' => $highestDistrict['kab_kota'] ?? 'Belum tersedia',
            'odhiv_tertinggi' => $highestDistrict['odhiv_baru'] ?? 0,
        ];
    }

    /**
     * @return array<string, string>
     */
    private function regionNames(): array
    {
        return config('hiv_jateng.regions', []);
    }

    /**
     * @return list<array{
     *     kode_wilayah: string,
     *     kab_kota: string,
     *     tahun: array<string, array{jumlah_tes_hiv: ?int, odhiv_baru: ?int, positivity_rate: ?float}>,
     *     perubahan_2024_2026_persen: ?float
     * }>
     */
    private function comparisonRows(): array
    {
        $recordsByRegion = KasusHivJateng::query()
            ->get([
                'kode_wilayah',
                'tahun',
                'jumlah_tes_hiv',
                'odhiv_baru',
                'positivity_rate',
            ])
            ->groupBy('kode_wilayah');
        $rows = [];

        foreach ($this->regionNames() as $code => $name) {
            $recordsByYear = $recordsByRegion->get($code, collect())->keyBy('tahun');
            $yearlyData = [];

            foreach (self::YEARS as $year) {
                $record = $recordsByYear->get((int) $year);
                $yearlyData[$year] = [
                    'jumlah_tes_hiv' => $record === null ? null : (int) $record->jumlah_tes_hiv,
                    'odhiv_baru' => $record === null ? null : (int) $record->odhiv_baru,
                    'positivity_rate' => $record === null ? null : (float) $record->positivity_rate,
                ];
            }

            $baseline = $yearlyData['2024']['odhiv_baru'];
            $latest = $yearlyData['2026']['odhiv_baru'];
            $change = $baseline === null || $latest === null || $baseline === 0
                ? null
                : round((($latest - $baseline) / $baseline) * 100, 2);

            $rows[] = [
                'kode_wilayah' => $code,
                'kab_kota' => $name,
                'tahun' => $yearlyData,
                'perubahan_2024_2026_persen' => $change,
            ];
        }

        return $rows;
    }

    /**
     * @param  list<array{
     *     kode_wilayah: string,
     *     kab_kota: string,
     *     tahun: array<string, array{jumlah_tes_hiv: ?int, odhiv_baru: ?int, positivity_rate: ?float}>,
     *     perubahan_2024_2026_persen: ?float
     * }>  $rows
     * @return list<array{total_odhiv_baru: int, total_tes_hiv: int}>
     */
    private function annualTotals(array $rows): array
    {
        $totals = [];

        foreach (self::YEARS as $year) {
            $totals[$year] = [
                'total_odhiv_baru' => 0,
                'total_tes_hiv' => 0,
            ];

            foreach ($rows as $row) {
                $totals[$year]['total_odhiv_baru'] += $row['tahun'][$year]['odhiv_baru'] ?? 0;
                $totals[$year]['total_tes_hiv'] += $row['tahun'][$year]['jumlah_tes_hiv'] ?? 0;
            }
        }

        return $totals;
    }

    /**
     * @param  list<array{
     *     kode_wilayah: string,
     *     kab_kota: string,
     *     tahun: array<string, array{jumlah_tes_hiv: ?int, odhiv_baru: ?int, positivity_rate: ?float}>,
     *     perubahan_2024_2026_persen: ?float
     * }>  $rows
     * @return list<array{kode_wilayah: string, kab_kota: string, odhiv_baru: int}>
     */
    private function topRegions(array $rows, string $year): array
    {
        $rows = array_values(array_filter($rows, static function (array $row) use ($year): bool {
            if ($year !== 'semua') {
                return $row['tahun'][$year]['odhiv_baru'] !== null;
            }

            foreach (self::YEARS as $annualYear) {
                if ($row['tahun'][$annualYear]['odhiv_baru'] !== null) {
                    return true;
                }
            }

            return false;
        }));
        $topRegions = array_map(static function (array $row) use ($year): array {
            $newOdhiv = $year === 'semua'
                ? array_sum(array_map(
                    static fn (string $annualYear): int => $row['tahun'][$annualYear]['odhiv_baru'] ?? 0,
                    self::YEARS,
                ))
                : ($row['tahun'][$year]['odhiv_baru'] ?? 0);

            return [
                'kode_wilayah' => $row['kode_wilayah'],
                'kab_kota' => $row['kab_kota'],
                'odhiv_baru' => $newOdhiv,
            ];
        }, $rows);

        usort($topRegions, static fn (array $first, array $second): int => $second['odhiv_baru'] <=> $first['odhiv_baru']
            ?: strcmp($first['kab_kota'], $second['kab_kota']));

        return \array_slice($topRegions, 0, 10);
    }

    /**
     * @param  list<array{
     *     kode_wilayah: string,
     *     kab_kota: string,
     *     tahun: array<string, array{jumlah_tes_hiv: ?int, odhiv_baru: ?int, positivity_rate: ?float}>,
     *     perubahan_2024_2026_persen: ?float
     * }>  $rows
     * @return list<array{
     *     kode_wilayah: string,
     *     kab_kota: string,
     *     tahun: array<string, array{jumlah_tes_hiv: ?int, odhiv_baru: ?int, positivity_rate: ?float}>,
     *     perubahan_2024_2026_persen: ?float
     * }>
     */
    private function filterComparisonRows(array $rows, string $search): array
    {
        if ($search === '') {
            return $rows;
        }

        return array_values(array_filter($rows, static fn (array $row): bool => Str::contains(
            Str::lower($row['kab_kota']),
            Str::lower($search),
        ) || Str::contains($row['kode_wilayah'], $search)));
    }

    /**
     * @param  list<array{
     *     kode_wilayah: string,
     *     kab_kota: string,
     *     tahun: array<string, array{jumlah_tes_hiv: ?int, odhiv_baru: ?int, positivity_rate: ?float}>,
     *     perubahan_2024_2026_persen: ?float
     * }>  $rows
     * @return array<string, array{odhiv_baru: ?float, recorded_regions: int}>
     */
    private function provinceAverages(array $rows): array
    {
        $averages = [];

        foreach (self::YEARS as $year) {
            $values = array_values(array_filter(
                array_map(static fn (array $row): ?int => $row['tahun'][$year]['odhiv_baru'], $rows),
                static fn (?int $value): bool => $value !== null,
            ));

            $averages[$year] = [
                'odhiv_baru' => $values === [] ? null : round(array_sum($values) / \count($values), 2),
                'recorded_regions' => \count($values),
            ];
        }

        return $averages;
    }

    /**
     * @param  list<array{
     *     kode_wilayah: string,
     *     kab_kota: string,
     *     tahun: array<string, array{jumlah_tes_hiv: ?int, odhiv_baru: ?int, positivity_rate: ?float}>,
     *     perubahan_2024_2026_persen: ?float
     * }>  $rows
     */
    private function rankFor2026(array $rows, array $detail): ?int
    {
        $value = $detail['tahun']['2026']['odhiv_baru'];

        if ($value === null) {
            return null;
        }

        $rank = 1;

        foreach ($rows as $row) {
            $otherValue = $row['tahun']['2026']['odhiv_baru'];

            if ($otherValue !== null && $otherValue > $value) {
                $rank++;
            }
        }

        return $rank;
    }
}
