<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wisata extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori_id',
        'nama',
        'deskripsi',
        'lokasi',
        'biaya',
        'durasi',
        'lat',
        'lng',
        'gambar'
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriWisata::class, 'kategori_id');
    }

    public function getGambarUrlAttribute()
    {
        return $this->gambar ? asset('storage/' . $this->gambar) : null;
    }

    public function lokasi()
    {
        return $this->morphOne(LokasiUmum::class, 'relasi');
    }

     public function biayaWisata()
    {
        return $this->hasMany(\App\Models\BiayaWisata::class);
    }
}
