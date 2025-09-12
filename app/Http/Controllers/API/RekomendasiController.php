<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RekomendasiLog;
use App\Models\Wisata;
use Illuminate\Http\Request;
use App\Services\AlgoritmaGenetikaService;
use Illuminate\Http\JsonResponse;
use App\Helpers\ApiResponse;

class RekomendasiController extends Controller
{
    /**
     * Handle request untuk mendapatkan rute rekomendasi wisata berdasarkan budget.
     */
    public function index(Request $request): JsonResponse
    {

        $request->validate([
            'budget' => 'required|numeric|min:1',
            'titik' => 'required|string|in:luar,dalam_kota,passo'
        ]);

        $budget = $request->input('budget');
        $titik = $request->input('titik');
        // Mulai timer proses
        $startTime = microtime(true);
        $algoritma = new AlgoritmaGenetikaService($budget, $titik);
        $hasil = $algoritma->run();
        // Hitung waktu proses

        // Ambil data lokasi dari rute
        // Ambil data lokasi dari rute
        $ruteLengkap = Wisata::with(['biayaWisata.lokasiUmum', 'kategori'])
            ->whereIn('id', $hasil['rute'])
            ->get()
            ->map(function ($lokasi) use ($titik) {
                $totalBiaya = 0;

                // Filter biaya sesuai titik
                $biayas = $lokasi->biayaWisata->where('titik', $titik);

                // Group by urutan
                $grouped = $biayas->groupBy('urutan');

                foreach ($grouped as $urutan => $group) {
                    // Pilih 1 random biaya dari group ini
                    $biaya = $group->random();

                    if ($biaya->lokasiUmum && strtolower($biaya->lokasiUmum->tipe) === 'hotel') {
                        $hotel = \App\Models\Hotel::find($biaya->lokasiUmum->relasi_id);
                        $totalBiaya += $hotel?->biaya_per_malam ?? 0;
                    } else {
                        $totalBiaya += $biaya->biaya ?? 0;
                    }
                }

                $lokasi->total_biaya = $totalBiaya;

                return [
                    'id' => $lokasi->id,
                    'nama' => $lokasi->nama,
                    'deskripsi' => $lokasi->deskripsi,
                    'jenis' => $lokasi->kategori->nama,
                    'lokasi' => $lokasi->lokasi,
                    'lat' => $lokasi->lat,
                    'lng' => $lokasi->lng,
                    'gambar' => url('storage/' . $lokasi->gambar),
                    'totalBiaya' => $lokasi->total_biaya
                ];
            });

        if (empty($hasil['rute'])) {
            $data = [
                'rute' => [],
                'total_biaya' => 0,
                'total_jarak' => 0,
                'budget' => 0,
            ];
            return ApiResponse::success("Rekomendasi tidak ditemukan, coba naikan budget anda!", $data);
        }

        $data = [
            'rute' => $ruteLengkap,
            'total_biaya' => $hasil['total_biaya'],
            'total_jarak' => $hasil['total_jarak'],
            'budget' => $request->budget

        ];
        $waktuProses = round(microtime(true) - $startTime, 5);

        RekomendasiLog::create([
            'budget' => $budget,
            'total_biaya' => $hasil['total_biaya'],
            'total_jarak' => $hasil['total_jarak'],
            'hasil_rute' => json_encode($ruteLengkap),
            'waktu_proses' => $waktuProses,
        ]);

        return ApiResponse::success("Rekomendasi berhasil diambil.", $data);
    }
}
