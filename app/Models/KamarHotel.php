<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KamarHotel extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id',
        'tipe_kamar',
        'harga_per_malam',
        'gambar',
    ];

    public function fasilitas()
    {
        return $this->belongsToMany(Fasilitas::class, 'fasilitas_kamars', 'kamar_hotel_id', 'fasilitas_id');
    }
}
