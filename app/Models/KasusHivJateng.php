<?php

namespace App\Models;

use Database\Factories\KasusHivJatengFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'kode_wilayah',
    'kab_kota',
    'tahun',
    'periode',
    'jumlah_tes_hiv',
    'odhiv_baru',
    'positivity_rate',
])]
class KasusHivJateng extends Model
{
    /** @use HasFactory<KasusHivJatengFactory> */
    use HasFactory;

    protected $table = 'kasus_hiv_jateng';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'jumlah_tes_hiv' => 'integer',
            'odhiv_baru' => 'integer',
            'positivity_rate' => 'decimal:2',
        ];
    }
}
