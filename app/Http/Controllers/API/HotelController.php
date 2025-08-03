<?php

namespace App\Http\Controllers\API;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function getHotel()
    {
        $data = \App\Models\Hotel::all()->map(function ($item) {
            return [
                'id' => $item->id,
                'nama' => $item->nama,
                'lat' => $item->lat,
                'lng' => $item->lng,
                'rating' => $item->rating,
                'nomor_telepon' => $item->nomor_telepon,
                'alamat' => $item->alamat,
                'kelas_hotel' => $item->kelas_hotel,
                'jumlah_ulasan' => $item->jumlah_ulasan,
                'gambar' => url('storage/' . $item->gambar), // <- ini penting
            ];
        });

        return ApiResponse::success('Daftar hotel berhasil diambil.', $data);
    }
}
