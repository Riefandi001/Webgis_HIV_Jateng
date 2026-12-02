<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use RuntimeException;

class KasusHivJatengSeeder extends Seeder
{
    use WithoutModelEvents;

    private const SOURCE_FILE = 'database/seeders/data/hiv_jateng_master_2024_2026.csv';

    /**
     * @var list<string>
     */
    private const HEADERS = [
        'kode_wilayah',
        'kab_kota',
        'tahun',
        'periode',
        'jumlah_tes_hiv',
        'odhiv_baru',
        'positivity_rate',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = base_path(self::SOURCE_FILE);

        if (! is_file($path) || ! is_readable($path)) {
            throw new RuntimeException("File data HIV tidak ditemukan atau tidak dapat dibaca: {$path}");
        }

        $file = fopen($path, 'rb');

        if ($file === false) {
            throw new RuntimeException("File data HIV tidak dapat dibuka: {$path}");
        }

        try {
            $headers = fgetcsv($file);

            if ($headers === false) {
                throw new RuntimeException("File data HIV kosong atau tidak memiliki header: {$path}");
            }

            $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]) ?? $headers[0];
            $headers = array_map(static fn ($header): string => trim((string) $header), $headers);

            if ($headers !== self::HEADERS) {
                throw new RuntimeException(
                    'Header CSV tidak sesuai. Urutan yang diharapkan: '.implode(',', self::HEADERS),
                );
            }

            $records = [];
            $rowKeys = [];
            $rowsPerYear = [2024 => 0, 2025 => 0, 2026 => 0];
            $lineNumber = 1;
            $timestamp = now();

            while (($values = fgetcsv($file)) !== false) {
                $lineNumber++;

                if (count($values) !== count(self::HEADERS)) {
                    throw new RuntimeException("Jumlah kolom CSV tidak valid pada baris {$lineNumber}.");
                }

                $record = array_combine(self::HEADERS, $values);
                $validator = Validator::make($record, [
                    'kode_wilayah' => ['required', 'string', 'max:255'],
                    'kab_kota' => ['required', 'string', 'max:255'],
                    'tahun' => ['required', 'integer', Rule::in([2024, 2025, 2026])],
                    'periode' => ['required', 'string', 'max:255'],
                    'jumlah_tes_hiv' => ['required', 'integer', 'min:0'],
                    'odhiv_baru' => ['required', 'integer', 'min:0'],
                    'positivity_rate' => ['required', 'numeric', 'between:0,100'],
                ]);

                if ($validator->fails()) {
                    throw new RuntimeException(
                        "Data CSV tidak valid pada baris {$lineNumber}: ".$validator->errors()->first(),
                    );
                }

                $validatedRecord = $validator->validated();
                $rowKey = $validatedRecord['kode_wilayah'].'|'.$validatedRecord['tahun'];

                if (isset($rowKeys[$rowKey])) {
                    throw new RuntimeException("Data CSV duplikat untuk kode wilayah dan tahun pada baris {$lineNumber}.");
                }

                $rowKeys[$rowKey] = true;
                $rowsPerYear[(int) $validatedRecord['tahun']]++;
                $records[] = [
                    ...$validatedRecord,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ];
            }

            if (count($records) !== 105 || $rowsPerYear !== [2024 => 35, 2025 => 35, 2026 => 35]) {
                throw new RuntimeException(
                    'CSV data HIV harus berisi 35 wilayah untuk masing-masing tahun 2024–2026 (105 baris); ditemukan '
                        .count($records).' baris.',
                );
            }
        } finally {
            fclose($file);
        }

        DB::table('kasus_hiv_jateng')->upsert(
            $records,
            ['kode_wilayah', 'tahun'],
            [
                'kab_kota',
                'periode',
                'jumlah_tes_hiv',
                'odhiv_baru',
                'positivity_rate',
                'updated_at',
            ],
        );
    }
}
