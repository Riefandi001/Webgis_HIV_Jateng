<?php

namespace App\Console\Commands;

use App\Models\KasusLeptospirosis;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use JsonException;
use RuntimeException;

#[Signature('leptospirosis:sync')]
#[Description('Sinkronisasi data kasus dan prakiraan cuaca Semarang Raya')]
class SyncDataLeptospirosis extends Command
{
    private const SUPPORTED_YEARS = ['2024', '2025', '2026'];

    private const REQUIRED_COLUMNS = [
        'kode_kec',
        'tahun',
        'jumlah_kasus',
        'jumlah_meninggal',
        'status_risiko_banjir',
    ];

    private const WEATHER_CODES = [
        0 => 'Cerah',
        1 => 'Cerah berawan',
        2 => 'Cerah berawan',
        3 => 'Berawan',
        4 => 'Berawan tebal',
        5 => 'Udara kabur',
        10 => 'Asap',
        45 => 'Kabut',
        60 => 'Hujan ringan',
        61 => 'Hujan sedang',
        63 => 'Hujan lebat',
        80 => 'Hujan lokal',
        95 => 'Hujan petir',
        97 => 'Hujan petir',
    ];

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $externalUrl = config('services.leptospirosis.external_csv_url');

        if (
            ! is_string($externalUrl)
            || filter_var($externalUrl, FILTER_VALIDATE_URL) === false
            || strtolower((string) parse_url($externalUrl, PHP_URL_SCHEME)) !== 'https'
        ) {
            $this->error('Atur LEPTO_EXTERNAL_CSV_URL ke URL HTTPS publik berformat CSV atau JSON CKAN.');

            return self::FAILURE;
        }

        $weatherSynced = false;

        try {
            $weatherAlert = $this->fetchWeatherAlert();
            Cache::put(
                config('services.leptospirosis.cache_keys.weather_alert'),
                $weatherAlert,
                now()->addHours(12),
            );
            $weatherSynced = true;
            $this->info('Indikator kewaspadaan cuaca BMKG diperbarui: '.$weatherAlert['level'].'.');
        } catch (ConnectionException|RequestException|JsonException|RuntimeException $exception) {
            $this->error('Sinkronisasi cuaca BMKG gagal: '.$this->syncErrorMessage($exception));
        }

        try {
            $records = $this->fetchCaseRecords($externalUrl);
            $importedCount = $this->storeCaseRecords($records);
        } catch (ConnectionException|RequestException|JsonException|RuntimeException $exception) {
            $this->error('Sinkronisasi data kasus gagal: '.$this->syncErrorMessage($exception));

            return self::FAILURE;
        }

        $this->info("Data kasus diperbarui: {$importedCount} baris.");

        if (! $weatherSynced) {
            $this->error('Sinkronisasi parsial; waktu sinkronisasi lengkap tidak diperbarui.');

            return self::FAILURE;
        }

        Cache::forever(
            config('services.leptospirosis.cache_keys.last_synced_at'),
            now()->toIso8601String(),
        );

        $this->info('Sinkronisasi data leptospirosis selesai.');

        return self::SUCCESS;
    }

    /**
     * @return array{level: string, summary: string, max_rainfall_mm: float|null, checked_at: string}
     */
    private function fetchWeatherAlert(): array
    {
        $adm4Codes = config('services.leptospirosis.bmkg.adm4_codes', []);

        if (! is_array($adm4Codes) || $adm4Codes === []) {
            throw new RuntimeException('LEPTO_BMKG_ADM4_CODES belum berisi kode wilayah BMKG.');
        }

        $highestRisk = 0;
        $conditions = [];
        $maximumRainfall = null;

        foreach ($adm4Codes as $adm4Code) {
            if (! is_string($adm4Code) || preg_match('/^\d{2}\.\d{2}\.\d{2}\.\d{4}$/', $adm4Code) !== 1) {
                throw new RuntimeException('Kode adm4 BMKG tidak valid: '.(string) $adm4Code);
            }

            $payload = Http::connectTimeout(5)
                ->timeout(20)
                ->withHeaders(['Accept' => 'application/json'])
                ->get(config('services.leptospirosis.bmkg.url'), ['adm4' => $adm4Code])
                ->throw()
                ->json();

            if (! is_array($payload)) {
                throw new RuntimeException("Respons BMKG untuk {$adm4Code} bukan JSON yang valid.");
            }

            $forecastItems = $this->forecastItems($payload);

            if ($forecastItems === []) {
                throw new RuntimeException("Prakiraan cuaca BMKG untuk {$adm4Code} tidak ditemukan.");
            }

            $location = $payload['lokasi'] ?? $payload['data'][0]['lokasi'] ?? [];
            $locationName = is_array($location)
                ? trim((string) ($location['kotkab'] ?? $location['kecamatan'] ?? 'Semarang Raya'))
                : 'Semarang Raya';

            foreach ($forecastItems as $forecast) {
                $condition = $this->weatherCondition($forecast);
                $rainfall = $this->rainfallValue($forecast['tp'] ?? $forecast['rainfall_mm'] ?? null);
                $highestRisk = max($highestRisk, $this->weatherRisk($condition, $rainfall));
                $conditions[] = $locationName.': '.$condition;

                if ($rainfall !== null) {
                    $maximumRainfall = max($maximumRainfall ?? 0, $rainfall);
                }
            }
        }

        $uniqueConditions = array_values(array_unique($conditions));
        $level = match ($highestRisk) {
            2 => 'Tinggi',
            1 => 'Sedang',
            default => 'Rendah',
        };

        return [
            'level' => $level,
            'summary' => implode(' · ', array_slice($uniqueConditions, 0, 4)),
            'max_rainfall_mm' => $maximumRainfall === null ? null : round($maximumRainfall, 1),
            'checked_at' => now()->toIso8601String(),
        ];
    }

    /**
     * @param  array<string|int, mixed>  $payload
     * @return array<int, array<string, mixed>>
     */
    private function forecastItems(array $payload): array
    {
        if (
            array_key_exists('weather_desc', $payload)
            || array_key_exists('weather_desc_en', $payload)
            || array_key_exists('weather', $payload)
            || array_key_exists('tp', $payload)
            || array_key_exists('rainfall_mm', $payload)
        ) {
            return [$payload];
        }

        $items = [];

        foreach ($payload as $value) {
            if (is_array($value)) {
                array_push($items, ...$this->forecastItems($value));
            }
        }

        return $items;
    }

    /**
     * @param  array<string, mixed>  $forecast
     */
    private function weatherCondition(array $forecast): string
    {
        foreach (['weather_desc', 'weather_desc_en'] as $key) {
            $description = trim((string) ($forecast[$key] ?? ''));

            if ($description !== '') {
                return $description;
            }
        }

        $weatherCode = $forecast['weather'] ?? null;

        if (is_string($weatherCode) && ! is_numeric($weatherCode) && trim($weatherCode) !== '') {
            return trim($weatherCode);
        }

        if (is_numeric($weatherCode) && isset(self::WEATHER_CODES[(int) $weatherCode])) {
            return self::WEATHER_CODES[(int) $weatherCode];
        }

        throw new RuntimeException('Data prakiraan BMKG tidak memiliki deskripsi atau kode cuaca yang dikenal.');
    }

    /**
     * @param  array<string, mixed>  $forecast
     */
    private function rainfallValue(mixed $value): ?float
    {
        if (is_int($value) || is_float($value) || (is_string($value) && is_numeric(trim($value)))) {
            return max(0, (float) $value);
        }

        if (is_string($value) && preg_match('/\d+(?:[.,]\d+)?/', $value, $matches) === 1) {
            return (float) str_replace(',', '.', $matches[0]);
        }

        return null;
    }

    private function weatherRisk(string $condition, ?float $rainfall): int
    {
        $normalizedCondition = mb_strtolower($condition);

        if (
            ($rainfall !== null && $rainfall >= 50)
            || preg_match('/petir|thunder|hujan lebat|heavy rain|extreme/', $normalizedCondition) === 1
        ) {
            return 2;
        }

        if (
            ($rainfall !== null && $rainfall >= 20)
            || preg_match('/hujan|rain|gerimis|drizzle/', $normalizedCondition) === 1
        ) {
            return 1;
        }

        return 0;
    }

    /**
     * @return array<int, array<string, mixed>>
     *
     * @throws JsonException
     */
    private function fetchCaseRecords(string $url): array
    {
        $query = str_ends_with((string) parse_url($url, PHP_URL_PATH), '/datastore_search')
            ? ['limit' => 10000]
            : [];
        $body = Http::connectTimeout(5)
            ->timeout(30)
            ->withHeaders(['Accept' => 'text/csv, application/json'])
            ->get($url, $query)
            ->throw()
            ->body();

        $trimmedBody = ltrim($body, "\xEF\xBB\xBF \t\n\r");
        $firstCharacter = substr($trimmedBody, 0, 1);

        if ($firstCharacter === '{' || $firstCharacter === '[') {
            $payload = json_decode($trimmedBody, true, flags: JSON_THROW_ON_ERROR);

            if (! is_array($payload)) {
                throw new RuntimeException('Payload JSON sumber data kasus tidak valid.');
            }

            if (array_key_exists('success', $payload) && $payload['success'] !== true) {
                throw new RuntimeException('API CKAN melaporkan permintaan data tidak berhasil.');
            }

            $records = array_is_list($payload)
                ? $payload
                : ($payload['result']['records'] ?? $payload['records'] ?? $payload['data'] ?? null);

            if (! is_array($records) || ! array_is_list($records)) {
                throw new RuntimeException('JSON sumber harus berupa daftar data atau berisi result.records/records/data.');
            }

            $totalRecords = $payload['result']['total'] ?? null;

            if (is_numeric($totalRecords) && (int) $totalRecords > count($records)) {
                throw new RuntimeException('CKAN hanya mengembalikan sebagian data; tingkatkan limit pada URL sumber.');
            }

            return $this->normalizeCaseRecords($records);
        }

        return $this->normalizeCaseRecords($this->parseCsv($body));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function parseCsv(string $body): array
    {
        $stream = fopen('php://temp', 'r+');

        if ($stream === false || fwrite($stream, $body) === false) {
            throw new RuntimeException('CSV sumber data kasus tidak dapat dibaca.');
        }

        rewind($stream);
        $header = fgetcsv($stream, null, ',', '"', '');

        if (! is_array($header)) {
            fclose($stream);

            throw new RuntimeException('CSV sumber data kasus tidak memiliki header.');
        }

        $headers = array_map(
            static fn (mixed $column): string => mb_strtolower(trim(ltrim((string) $column, "\xEF\xBB\xBF"))),
            $header,
        );

        if (count(array_unique($headers)) !== count($headers)) {
            fclose($stream);

            throw new RuntimeException('CSV sumber data kasus memiliki nama kolom duplikat.');
        }

        $rows = [];

        try {
            while (($values = fgetcsv($stream, null, ',', '"', '')) !== false) {
                if (count($values) === 1 && trim((string) $values[0]) === '') {
                    continue;
                }

                if (count($values) !== count($headers)) {
                    throw new RuntimeException('Jumlah kolom pada CSV tidak konsisten dengan header.');
                }

                $row = array_combine($headers, $values);

                if ($row === false) {
                    throw new RuntimeException('Baris CSV sumber data kasus tidak dapat dipetakan.');
                }

                $rows[] = $row;
            }
        } finally {
            fclose($stream);
        }

        return $rows;
    }

    /**
     * @param  array<int, mixed>  $rows
     * @return array<int, array{kode_kec: string, tahun: string, jumlah_kasus: int, jumlah_meninggal: int, status_risiko_banjir: string}>
     */
    private function normalizeCaseRecords(array $rows): array
    {
        if ($rows === []) {
            throw new RuntimeException('Sumber data kasus tidak mengembalikan baris data.');
        }

        $normalizedRecords = [];
        $uniqueRecords = [];
        $riskLabels = [
            'tinggi' => 'Tinggi',
            'sedang' => 'Sedang',
            'rendah' => 'Rendah',
        ];

        foreach ($rows as $index => $row) {
            if (! is_array($row)) {
                throw new RuntimeException('Baris data kasus ke-'.($index + 1).' bukan objek/record.');
            }

            $attributes = [];

            foreach ($row as $key => $value) {
                if (is_string($key)) {
                    $attributes[mb_strtolower(trim($key))] = $value;
                }
            }

            foreach (self::REQUIRED_COLUMNS as $column) {
                if (! array_key_exists($column, $attributes) || ! is_scalar($attributes[$column])) {
                    throw new RuntimeException("Kolom {$column} wajib tersedia pada baris data ke-".($index + 1).'.');
                }
            }

            $districtCode = trim((string) $attributes['kode_kec']);
            $year = trim((string) $attributes['tahun']);
            $caseCount = filter_var(trim((string) $attributes['jumlah_kasus']), FILTER_VALIDATE_INT);
            $deathCount = filter_var(trim((string) $attributes['jumlah_meninggal']), FILTER_VALIDATE_INT);
            $riskLabel = $riskLabels[mb_strtolower(trim((string) $attributes['status_risiko_banjir']))] ?? null;

            if ($districtCode === '') {
                throw new RuntimeException('kode_kec tidak boleh kosong pada baris data ke-'.($index + 1).'.');
            }

            if (! in_array($year, self::SUPPORTED_YEARS, true)) {
                throw new RuntimeException("Tahun {$year} tidak valid; hanya 2024, 2025, dan 2026 yang diterima.");
            }

            if ($caseCount === false || $caseCount < 0 || $deathCount === false || $deathCount < 0) {
                throw new RuntimeException('Jumlah kasus dan meninggal harus berupa bilangan bulat non-negatif.');
            }

            if ($deathCount > $caseCount) {
                throw new RuntimeException('Jumlah meninggal tidak boleh melebihi jumlah kasus.');
            }

            if ($riskLabel === null) {
                throw new RuntimeException('status_risiko_banjir harus Tinggi, Sedang, atau Rendah.');
            }

            $uniqueKey = $districtCode.'-'.$year;

            if (isset($uniqueRecords[$uniqueKey])) {
                throw new RuntimeException("Data kecamatan {$districtCode} tahun {$year} muncul lebih dari sekali.");
            }

            $uniqueRecords[$uniqueKey] = true;
            $normalizedRecords[] = [
                'kode_kec' => $districtCode,
                'tahun' => $year,
                'jumlah_kasus' => $caseCount,
                'jumlah_meninggal' => $deathCount,
                'status_risiko_banjir' => $riskLabel,
            ];
        }

        return $normalizedRecords;
    }

    /**
     * @param  array<int, array{kode_kec: string, tahun: string, jumlah_kasus: int, jumlah_meninggal: int, status_risiko_banjir: string}>  $records
     */
    private function storeCaseRecords(array $records): int
    {
        $districts = KasusLeptospirosis::query()
            ->whereIn('kode_kec', array_unique(array_column($records, 'kode_kec')))
            ->get(['kode_kec', 'nama_kecamatan', 'kab_kota', 'kepadatan_penduduk'])
            ->keyBy('kode_kec');

        foreach ($records as $record) {
            if (! $districts->has($record['kode_kec'])) {
                throw new RuntimeException(
                    "Kecamatan {$record['kode_kec']} tidak dikenal. Jalankan seeder kecamatan sebelum sinkronisasi.",
                );
            }
        }

        DB::transaction(function () use ($records, $districts): void {
            foreach ($records as $record) {
                $district = $districts->get($record['kode_kec']);

                KasusLeptospirosis::query()->updateOrCreate(
                    [
                        'kode_kec' => $record['kode_kec'],
                        'tahun' => $record['tahun'],
                    ],
                    [
                        'nama_kecamatan' => $district->nama_kecamatan,
                        'kab_kota' => $district->kab_kota,
                        'jumlah_kasus' => $record['jumlah_kasus'],
                        'jumlah_meninggal' => $record['jumlah_meninggal'],
                        'status_risiko_banjir' => $record['status_risiko_banjir'],
                        'kepadatan_penduduk' => $district->kepadatan_penduduk,
                    ],
                );
            }
        });

        return count($records);
    }

    private function syncErrorMessage(
        ConnectionException|RequestException|JsonException|RuntimeException $exception,
    ): string {
        return match (true) {
            $exception instanceof RequestException => 'HTTP '.$exception->response->status().' dari sumber.',
            $exception instanceof ConnectionException => 'koneksi ke sumber tidak berhasil.',
            default => $exception->getMessage(),
        };
    }
}
