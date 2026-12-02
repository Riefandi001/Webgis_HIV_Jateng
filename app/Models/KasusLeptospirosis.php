<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'kode_kec',
    'nama_kecamatan',
    'kab_kota',
    'tahun',
    'jumlah_kasus',
    'jumlah_meninggal',
    'status_risiko_banjir',
    'kepadatan_penduduk',
])]
class KasusLeptospirosis extends Model
{
    protected $table = 'kasus_leptospirosis';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'jumlah_kasus' => 'integer',
            'jumlah_meninggal' => 'integer',
            'kepadatan_penduduk' => 'float',
        ];
    }
}
