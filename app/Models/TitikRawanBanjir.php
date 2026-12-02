<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nama_lokasi',
    'kecamatan',
    'kab_kota',
    'jenis_genangan',
    'latitude',
    'longitude',
    'radius_risiko_meter',
])]
class TitikRawanBanjir extends Model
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
            'radius_risiko_meter' => 'integer',
        ];
    }
}
