<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nama_faskes',
    'jenis',
    'kab_kota',
    'kecamatan',
    'alamat',
    'latitude',
    'longitude',
    'layanan_leptospirosis',
])]
class FaskesRujukan extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'layanan_leptospirosis' => 'array',
        ];
    }
}
