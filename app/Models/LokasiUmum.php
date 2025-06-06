<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LokasiUmum extends Model
{
    use HasFactory;

    protected $fillable = [
        'relasi_type', // Tipe relasi, misal: 'App\Models\Hotel' atau 'App\Models\Wisata'
        'relasi_id', // ID region atau wilayah
        'nama',
        'tipe', // misal: 'wisata', 'hotel', 'restoran', dll
        'lat',
        'lng',
    ];

    public function relasi()
    {
        return $this->morphTo();
    }
}
