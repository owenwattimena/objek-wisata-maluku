<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BiayaWisata extends Model
{

    protected $fillable = [
        'wisata_id',
        'lokasi_umum_id',
        'biaya',
        'keterangan',
        'urutan',
        'titik',
    ];

    use HasFactory;

    public function lokasiUmum()
    {
        return $this->belongsTo(LokasiUmum::class, 'lokasi_umum_id');
    }

}
