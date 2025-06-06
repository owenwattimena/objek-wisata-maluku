<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'icon',
        'tipe',
    ];

    public function kamar()
    {
        return $this->belongsToMany(KamarHotel::class, 'fasilitas_kamars', 'fasilitas_id', 'kamar_hotel_id');
    }
}
