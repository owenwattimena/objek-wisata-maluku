<?php

namespace App\Helpers;

use App\Models\LokasiUmum;
use Illuminate\Support\Facades\DB;

class LokasiHelper
{
    /**
     * Ambil lokasi_umum terdekat dari koordinat user
     */
    public static function getLokasiAwalTerdekat(float $lat, float $lng): ?LokasiUmum
    {
        return LokasiUmum::select('*', DB::raw("ST_Distance_Sphere(POINT(lng, lat), POINT($lng, $lat)) as jarak"))
            ->orderBy('jarak')
            ->first();
    }
}
