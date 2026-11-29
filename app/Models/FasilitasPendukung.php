<?php

namespace App\Models;

use Database\Factories\FasilitasPendukungFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nama_fasilitas',
    'jenis',
    'alamat',
    'latitude',
    'longitude',
    'aksesibilitas',
])]
class FasilitasPendukung extends Model
{
    /** @use HasFactory<FasilitasPendukungFactory> */
    use HasFactory;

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
        ];
    }
}
