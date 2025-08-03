<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MatriksJarak extends Model
{
    use HasFactory;

    public function transportasi()
    {
        return $this->belongsTo(Transportasi::class, 'transportasi_id');
    }

    protected $fillable = [
        'asal_id',
        'tujuan_id',
        'transportasi_id',
        // 'biaya',
        'waktu',
        'jarak',
    ];

    public function asal()
    {
        return $this->belongsTo(\App\Models\Wisata::class, 'asal_id');
    }

    public function tujuan()
    {
        return $this->belongsTo(\App\Models\Wisata::class, 'tujuan_id');
    }



}
