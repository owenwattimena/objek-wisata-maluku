<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'alamat',
        'lat',
        'lng',
        'biaya_per_malam',
        'rating',
        'jumlah_ulasan',
        'kelas_hotel',
        'nomor_telepon',
        'gambar',
        'google_maps_url'
    ];

    public function fasilitas()
    {
        return $this->belongsToMany(Fasilitas::class, 'fasilitas_hotels', 'hotel_id', 'fasilitas_id');
    }

    public function kamarHotels()
    {
        return $this->hasMany(KamarHotel::class);
    }

    public function lokasi()
    {
        return $this->morphOne(LokasiUmum::class, 'relasi');
    }
}
