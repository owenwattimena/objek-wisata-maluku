<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LokasiUmum;
use Illuminate\Http\Request;
use App\Services\AlgoritmaGenetikaService;
use Illuminate\Http\JsonResponse;

class RekomendasiController extends Controller
{
    /**
     * Handle request untuk mendapatkan rute rekomendasi wisata berdasarkan budget.
     */
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'budget' => 'required|numeric|min:1'
        ]);

        $budget = $request->input('budget');
        $algoritma = new AlgoritmaGenetikaService($budget);
        $hasil = $algoritma->run();

        // Ambil data lokasi dari rute
        $ruteLengkap = LokasiUmum::whereIn('id', $hasil['rute'])->get()->map(function ($lokasi) {
            return [
                'id' => $lokasi->id,
                'nama' => $lokasi->nama,
                'tipe' => $lokasi->tipe,
                'lat' => $lokasi->lat,
                'lng' => $lokasi->lng,
                'relasi_id' => $lokasi->relasi_id,
            ];
        });

        if (empty($hasil['rute'])) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ditemukan objek wisata yang sesuai dengan budget Anda.',
                'data' => null
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Rekomendasi objek wisata berdasarkan budget ditemukan.',
            'data' => [
                'rute' => $ruteLengkap,
                'total_biaya' => $hasil['total_biaya'],
                'total_jarak' => $hasil['total_jarak'],
            ]
        ]);
    }
}
