<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KasusHivJateng;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HivJatengController extends Controller
{
    /**
     * @var list<string>
     */
    private const CSV_HEADERS = [
        'kode_wilayah',
        'kab_kota',
        'tahun',
        'periode',
        'jumlah_tes_hiv',
        'odhiv_baru',
        'positivity_rate',
    ];

    /**
     * @var list<string>
     */
    private const YEARS = ['2024', '2025', '2026'];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'tahun' => ['sometimes', 'required', Rule::in([...self::YEARS, 'semua'])],
            'q' => ['sometimes', 'nullable', 'string', 'max:100'],
        ]);
        $selectedYear = (string) ($filters['tahun'] ?? 'semua');
        $search = (string) ($filters['q'] ?? '');

        $annualRecords = KasusHivJateng::query()
            ->selectRaw('tahun, SUM(jumlah_tes_hiv) AS total_tes_hiv, SUM(odhiv_baru) AS total_odhiv_baru')
            ->groupBy('tahun')
            ->get()
            ->keyBy('tahun');
        $annualSummaries = [];

        foreach (self::YEARS as $year) {
            $record = $annualRecords->get((int) $year);
            $annualSummaries[$year] = [
                'total_tes_hiv' => (int) ($record?->getAttribute('total_tes_hiv') ?? 0),
                'total_odhiv_baru' => (int) ($record?->getAttribute('total_odhiv_baru') ?? 0),
            ];
        }

        $casesQuery = KasusHivJateng::query()
            ->when($selectedYear !== 'semua', fn (Builder $query): Builder => $query->where('tahun', (int) $selectedYear))
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('kab_kota', 'like', "%{$search}%")
                        ->orWhere('kode_wilayah', 'like', "%{$search}%");
                });
            })
            ->orderBy('tahun')
            ->orderBy('kab_kota')
            ->orderBy('kode_wilayah');

        return view('admin.hiv.index', [
            'annualSummaries' => $annualSummaries,
            'cases' => $casesQuery->paginate(20)->withQueryString(),
            'search' => $search,
            'selectedYear' => $selectedYear,
        ]);
    }

    public function create(): View
    {
        return view('admin.hiv.form', [
            'case' => null,
            'regions' => $this->regions(),
            'years' => self::YEARS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        KasusHivJateng::query()->create($this->validatedRecord($request));

        return redirect()->route('admin.hiv.index')->with('status', 'Data HIV berhasil ditambahkan.');
    }

    public function edit(KasusHivJateng $hiv): View
    {
        return view('admin.hiv.form', [
            'case' => $hiv,
            'regions' => $this->regions(),
            'years' => self::YEARS,
        ]);
    }

    public function update(Request $request, KasusHivJateng $hiv): RedirectResponse
    {
        $hiv->update($this->validatedRecord($request, $hiv));

        return redirect()->route('admin.hiv.index')->with('status', 'Data HIV berhasil diperbarui.');
    }

    public function destroy(KasusHivJateng $hiv): RedirectResponse
    {
        $hiv->delete();

        return redirect()->route('admin.hiv.index')->with('status', 'Data HIV berhasil dihapus.');
    }

    public function downloadCsv(Request $request): StreamedResponse
    {
        $year = $this->selectedYear($request);
        $cases = $this->casesForYear($year);

        return response()->streamDownload(function () use ($cases): void {
            $stream = fopen('php://output', 'wb');

            if ($stream === false) {
                throw new RuntimeException('Tidak dapat membuka aliran unduhan CSV.');
            }

            fwrite($stream, "\xEF\xBB\xBF");
            fputcsv($stream, self::CSV_HEADERS, ',', '"', '');

            foreach ($cases as $case) {
                fputcsv($stream, [
                    $case->kode_wilayah,
                    $case->kab_kota,
                    $case->tahun,
                    $case->periode,
                    $case->jumlah_tes_hiv,
                    $case->odhiv_baru,
                    $case->positivity_rate,
                ], ',', '"', '');
            }

            fclose($stream);
        }, "data-hiv-jateng-{$year}.csv", [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function downloadTemplate(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $stream = fopen('php://output', 'wb');

            if ($stream === false) {
                throw new RuntimeException('Tidak dapat membuka aliran unduhan template CSV.');
            }

            fwrite($stream, "\xEF\xBB\xBF");
            fputcsv($stream, self::CSV_HEADERS, ',', '"', '');
            fclose($stream);
        }, 'template-data-hiv-jateng.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function importCsv(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'extensions:csv', 'max:2048'],
        ]);
        $file = $validated['csv_file'];

        if (! $file instanceof UploadedFile) {
            throw new RuntimeException('File CSV yang diunggah tidak valid.');
        }

        $path = $file->getRealPath();

        if ($path === false || ($stream = fopen($path, 'rb')) === false) {
            throw new RuntimeException('File CSV tidak dapat dibuka.');
        }

        try {
            $headers = fgetcsv($stream, null, ',', '"', '');

            if ($headers === false) {
                throw ValidationException::withMessages([
                    'csv_file' => 'File CSV kosong atau tidak memiliki header.',
                ]);
            }

            $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $headers[0]) ?? (string) $headers[0];
            $headers = array_map(static fn ($header): string => trim((string) $header), $headers);

            if (
                \count($headers) !== \count(self::CSV_HEADERS)
                || \count(array_unique($headers)) !== \count(self::CSV_HEADERS)
                || array_diff(self::CSV_HEADERS, $headers) !== []
                || array_diff($headers, self::CSV_HEADERS) !== []
            ) {
                throw ValidationException::withMessages([
                    'csv_file' => 'Header CSV harus memuat seluruh kolom template.',
                ]);
            }

            $imported = DB::transaction(function () use ($stream, $headers): int {
                $lineNumber = 1;
                $imported = 0;
                $seenKeys = [];
                $regions = $this->regions();

                while (($values = fgetcsv($stream, null, ',', '"', '')) !== false) {
                    $lineNumber++;
                    $values = array_map(static fn ($value): string => trim((string) $value), $values);

                    if (array_filter($values, static fn (string $value): bool => $value !== '') === []) {
                        continue;
                    }

                    if (\count($values) !== \count($headers)) {
                        throw ValidationException::withMessages([
                            'csv_file' => "Jumlah kolom tidak valid pada baris {$lineNumber}.",
                        ]);
                    }

                    $row = array_combine($headers, $values);

                    $regionName = $regions[$row['kode_wilayah']] ?? '';
                    $rowValidator = validator($row, [
                        'kode_wilayah' => ['required', 'string', Rule::in(array_keys($regions))],
                        'kab_kota' => ['required', 'string', 'max:255', Rule::in([$regionName])],
                        'tahun' => ['required', 'integer', Rule::in(self::YEARS)],
                        'periode' => ['required', 'string', 'max:255', 'not_regex:/^\s*[=+\-@]/u'],
                        'jumlah_tes_hiv' => ['required', 'integer', 'min:1'],
                        'odhiv_baru' => ['required', 'integer', 'min:0', 'lte:jumlah_tes_hiv'],
                        'positivity_rate' => ['required', 'numeric', 'between:0,100'],
                    ]);

                    if ($rowValidator->fails()) {
                        throw ValidationException::withMessages([
                            'csv_file' => "Data tidak valid pada baris {$lineNumber}: ".$rowValidator->errors()->first(),
                        ]);
                    }

                    $record = $rowValidator->validated();
                    $recordKey = $record['kode_wilayah'].'|'.$record['tahun'];

                    if (isset($seenKeys[$recordKey])) {
                        throw ValidationException::withMessages([
                            'csv_file' => "Data berulang untuk kode wilayah dan tahun pada baris {$lineNumber}.",
                        ]);
                    }

                    $seenKeys[$recordKey] = true;
                    $tests = (int) $record['jumlah_tes_hiv'];
                    $newOdhiv = (int) $record['odhiv_baru'];

                    KasusHivJateng::query()->updateOrCreate(
                        [
                            'kode_wilayah' => $record['kode_wilayah'],
                            'tahun' => (int) $record['tahun'],
                        ],
                        [
                            'kab_kota' => $record['kab_kota'],
                            'periode' => $record['periode'],
                            'jumlah_tes_hiv' => $tests,
                            'odhiv_baru' => $newOdhiv,
                            'positivity_rate' => round(($newOdhiv / $tests) * 100, 2),
                        ],
                    );

                    $imported++;
                }

                if ($imported === 0) {
                    throw ValidationException::withMessages([
                        'csv_file' => 'File CSV tidak berisi data untuk diimpor.',
                    ]);
                }

                return $imported;
            });
        } finally {
            fclose($stream);
        }

        return redirect()->route('admin.hiv.index')
            ->with('status', "{$imported} baris data CSV berhasil diproses.");
    }

    /**
     * @return array<string, string>
     */
    private function regions(): array
    {
        return config('hiv_jateng.regions', []);
    }

    private function selectedYear(Request $request): string
    {
        $validated = $request->validate([
            'tahun' => ['sometimes', 'required', Rule::in([...self::YEARS, 'semua'])],
        ]);

        return (string) ($validated['tahun'] ?? 'semua');
    }

    /**
     * @return Collection<int, KasusHivJateng>
     */
    private function casesForYear(string $year): Collection
    {
        return KasusHivJateng::query()
            ->when($year !== 'semua', fn (Builder $query): Builder => $query->where('tahun', (int) $year))
            ->orderBy('tahun')
            ->orderBy('kode_wilayah')
            ->get(self::CSV_HEADERS);
    }

    /**
     * @return array{
     *     kode_wilayah: string,
     *     kab_kota: string,
     *     tahun: int,
     *     periode: string,
     *     jumlah_tes_hiv: int,
     *     odhiv_baru: int,
     *     positivity_rate: float
     * }
     */
    private function validatedRecord(Request $request, ?KasusHivJateng $case = null): array
    {
        $regions = $this->regions();
        $uniqueCode = Rule::unique('kasus_hiv_jateng', 'kode_wilayah')
            ->where(fn (\Illuminate\Database\Query\Builder $query) => $query->where('tahun', $request->input('tahun')));

        if ($case !== null) {
            $uniqueCode->ignore($case->getKey());
        }

        $validated = $request->validate([
            'kode_wilayah' => ['required', 'string', Rule::in(array_keys($regions)), $uniqueCode],
            'tahun' => ['required', 'integer', Rule::in(self::YEARS)],
            'periode' => ['required', 'string', 'max:255', 'not_regex:/^\s*[=+\-@]/u'],
            'jumlah_tes_hiv' => ['required', 'integer', 'min:1'],
            'odhiv_baru' => ['required', 'integer', 'min:0', 'lte:jumlah_tes_hiv'],
        ]);

        $tests = (int) $validated['jumlah_tes_hiv'];
        $newOdhiv = (int) $validated['odhiv_baru'];

        return [
            'kode_wilayah' => $validated['kode_wilayah'],
            'kab_kota' => $regions[$validated['kode_wilayah']],
            'tahun' => (int) $validated['tahun'],
            'periode' => $validated['periode'],
            'jumlah_tes_hiv' => $tests,
            'odhiv_baru' => $newOdhiv,
            'positivity_rate' => round(($newOdhiv / $tests) * 100, 2),
        ];
    }
}
