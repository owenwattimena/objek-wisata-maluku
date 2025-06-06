<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WisataController extends Controller
{
    public function getWisata()
    {
        // Ambil data wisata dari database
        $wisata = \App\Models\LokasiUmum::where('tipe', 'wisata')->get();

        // Format data untuk response
        $data = $wisata->map(function ($item) {
            return [
                'id' => $item->id,
                'nama' => $item->nama,
                'tipe' => $item->tipe,
                'lat' => $item->lat,
                'lng' => $item->lng,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Daftar objek wisata berhasil diambil.',
            'data' => $data
        ]);
    }
}
