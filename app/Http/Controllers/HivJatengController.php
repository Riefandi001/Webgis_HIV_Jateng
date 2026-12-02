<?php

namespace App\Http\Controllers;

use App\Models\KasusHivJateng;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HivJatengController extends Controller
{
    public function index(Request $request): View
    {
        $year = $this->validatedYear($request);
        $records = $this->recordsForYear($year);
        $districts = $this->summarizeDistricts($records);
        $summary = $this->summaryFor($records, $districts);

        return view('hiv-jateng.index', [
            'selectedYear' => $year,
            'districts' => $districts,
            'summary' => $summary,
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
        return $records->groupBy('kode_wilayah')
            ->map(static function (Collection $regionRecords): array {
                $firstRecord = $regionRecords->first();

                return [
                    'kode_wilayah' => $firstRecord->kode_wilayah,
                    'kab_kota' => $firstRecord->kab_kota,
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
}
