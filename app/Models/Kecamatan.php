<?php

namespace App\Models;

use Database\Factories\KecamatanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'kode_kecamatan',
    'nama_kecamatan',
    'tahun',
    'jumlah_tunarungu',
    'kategori_ringan',
    'kategori_sedang',
    'kategori_berat',
    'pengguna_abd',
    'pengguna_bisindo',
])]
class Kecamatan extends Model
{
    /** @use HasFactory<KecamatanFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'jumlah_tunarungu' => 'integer',
            'kategori_ringan' => 'integer',
            'kategori_sedang' => 'integer',
            'kategori_berat' => 'integer',
            'pengguna_abd' => 'integer',
            'pengguna_bisindo' => 'integer',
        ];
    }
}
