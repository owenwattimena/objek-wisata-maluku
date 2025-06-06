<?php

namespace App\Http\Controllers\API;

use App\Models\LokasiUmum;
use App\Models\Rute;
use App\Services\Algoritma\AlgoritmaGenetika;
use App\Http\Controllers\Controller;
use App\Services\Algoritma\AlgoritmaGenetikaRute;
use App\Services\Algoritma\Gen;
use App\Helpers\LokasiHelper;
use App\Services\GeneticAlgorithm;
use App\Services\GeneticAlgorithmService;
use Illuminate\Http\Request;
use App\Models\Wisata;

class _RekomendasiController extends Controller
{
    public function rekomendasi($latUser, $lngUser, $budget, $durasi)
    {


        $lokasiAwal = LokasiHelper::getLokasiAwalTerdekat($latUser, $lngUser);
        // Jika lokasi awal tidak ditemukan, kembalikan error atau default
        if (!$lokasiAwal) {
            return response()->json(['error' => 'Lokasi awal tidak ditemukan.'], 404);
        }

        $lokasiWisata = Wisata::all()->map(
            fn($w) =>
            new Gen($w->id, $w->nama, $w->lat, $w->lng, $w->biaya, $w->durasi)
        )->toArray();

        // Jika tidak ada lokasi wisata, kembalikan error
        if (empty($lokasiWisata)) {
            return response()->json(['error' => 'Tidak ada lokasi wisata yang tersedia.'], 404);
        }

        // 3. Muat data rute antar lokasi dari database
        // Kita perlu memetakan ID lokasi_umum ke nama lokasi untuk memudahkan pencarian rute.
        $lokasiUmumMap = LokasiUmum::all()->pluck('nama', 'id')->toArray();
        // dd($lokasiUmumMap);
        $ruteDbData = Rute::all();
        $dataRuteAntarLokasi = [];

        foreach ($ruteDbData as $ruteItem) {
            \Log::info('ada Asal Nama: ' . isset($ruteItem->asal) . ', Tipe: ' . gettype($ruteItem->asal));
            \Log::info('Rute Item Tujuan: ' . $ruteItem->tujuan . ', Tipe: ' . gettype($ruteItem->tujuan));
            // Dapatkan nama lokasi asal dan tujuan dari map lokasi_umum menggunakan ID
            $asalNama = $lokasiUmumMap[$ruteItem->asal_id] ?? null;
            $tujuanNama = $lokasiUmumMap[$ruteItem->tujuan_id] ?? null;

            if ($asalNama && $tujuanNama) {
                $key = $asalNama . '_' . $tujuanNama;
                $dataRuteAntarLokasi[$key] = [
                    'biaya' => (float) $ruteItem->biaya, // Pastikan tipe data float
                    'waktu' => (float) $ruteItem->waktu, // Pastikan tipe data float
                    'jarak' => (float) $ruteItem->jarak, // Jika ingin menggunakan jarak
                ];
                // Asumsi rute bisa dua arah dengan biaya/waktu yang sama
                $keyReverse = $tujuanNama . '_' . $asalNama;
                if (!isset($dataRuteAntarLokasi[$keyReverse])) {
                    $dataRuteAntarLokasi[$keyReverse] = $dataRuteAntarLokasi[$key];
                }
            }
        }
        $algoritma = new AlgoritmaGenetika($lokasiWisata, $lokasiAwal, $budget, $durasi, $dataRuteAntarLokasi);
        $hasil = $algoritma->run();
        return response()->json(['lokasi_awal'=>$lokasiAwal, 'lokasi_wisata' => $lokasiWisata, 'rute_lokasi'=> $dataRuteAntarLokasi, 'rekomendasi' => $hasil]);
        // return response()->json([$hasil, $lokasiAwal, $lokasiWisata]);

        return response()->json($hasil);
    }

    public function rekomendasiRute($latUser, $lngUser, $budget, $durasi)
    {
        $lokasiAwal = LokasiHelper::getLokasiAwalTerdekat($latUser, $lngUser);
        if (!$lokasiAwal) {
            return response()->json(['error' => 'Lokasi awal tidak ditemukan.'], 404);
        }

        // Ambil semua lokasi umum bertipe 'wisata'
        $lokasiWisataData = LokasiUmum::where('tipe', 'wisata')->get();
        $lokasiWisataGen = $lokasiWisataData->map(function ($lokasi) {
            // Kita perlu mengambil data biaya dan durasi dari tabel 'wisata' berdasarkan relasi_id
            $wisata = Wisata::find($lokasi->relasi_id);
            return new Gen(
                $lokasi->id,
                $lokasi->nama,
                $lokasi->lat,
                $lokasi->lng,
                $wisata ? $wisata->biaya : 0, // Default 0 jika data wisata tidak ditemukan
                $wisata ? $wisata->durasi : 0
            );
        })->toArray();

        if (empty($lokasiWisataGen)) {
            return response()->json(['error' => 'Tidak ada lokasi wisata yang tersedia.'], 404);
        }

        // Muat data rute antar lokasi dari database
        $ruteDbData = Rute::all();
        $dataRuteAntarLokasiById = [];
        foreach ($ruteDbData as $ruteItem) {
            $asalId = $ruteItem->asal;
            $tujuanId = $ruteItem->tujuan;
            $key = $asalId . '_' . $tujuanId;
            $dataRuteAntarLokasiById[$key][] = [
                'biaya' => (float) $ruteItem->biaya,
                'waktu' => (float) $ruteItem->waktu,
                'jarak' => (float) $ruteItem->jarak,
                'transportasi_id' => $ruteItem->master_transportasi_id,
            ];
        }

        $algoritma = new AlgoritmaGenetikaRute($lokasiWisataGen, (object) [
            'id' => $lokasiAwal->id,
            'nama' => $lokasiAwal->nama,
        ], $budget, $durasi, $dataRuteAntarLokasiById);
        $hasil = $algoritma->run();
        return response()->json($hasil);
    }

    public function generateOptimalRoute(float $latPosisiUser, float $lngPosisiUser, int $idObjekWisata)
    {
        // 1. Cari lokasi umum terdekat berdasarkan koordinat pengguna
        $lokasiAwal = LokasiUmum::query()
            ->selectRaw('*, ST_Distance_Sphere(POINT(lng, lat), POINT(?, ?)) AS distance', [$lngPosisiUser, $latPosisiUser])
            ->orderBy('distance')
            ->first();

        if (!$lokasiAwal) {
            return response()->json(['message' => 'Lokasi awal tidak ditemukan.'], 404);
        }

        // 2. Cari lokasi umum untuk objek wisata target
        $objekWisata = LokasiUmum::where('relasi_id', $idObjekWisata)
            ->where('relasi_type', Wisata::class)
            ->first();

        if (!$objekWisata) {
            return response()->json(['message' => 'Objek wisata tidak ditemukan.'], 404);
        }

        // 3. Ambil ID lokasi awal dan akhir
        $startLocationId = $lokasiAwal->id;
        $endLocationId = $objekWisata->id;

        // 4. Ambil ID lokasi dermaga (asumsi ID 29)
        $dermagaId = 29;
        $intermediateLocationId = $dermagaId;

        // 5. Ambil ID semua hotel
        $hotelLocations = LokasiUmum::where('tipe', 'hotel')->get();
        $possibleHotelIds = $hotelLocations->pluck('id')->toArray();

        // 6. Ambil nama-nama lokasi untuk output
        $locationNames = LokasiUmum::pluck('nama', 'id')->toArray();

        // 7. Inisialisasi dan jalankan service Algoritma Genetika
        $gaService = new GeneticAlgorithm($startLocationId, $endLocationId);
        $bestRoute = $gaService->evolve($possibleHotelIds, $intermediateLocationId, $locationNames);

        return response()->json($bestRoute);
    }

     public function recommendRoute()
    {
        $gaService = new GeneticAlgorithmService();
        $bestRoute = $gaService->run();

        // Anda bisa mengolah $bestRoute di sini untuk menampilkan nama-nama wisata
        $wisatasInRoute = [];
        $wisataData = \App\Models\Wisata::whereIn('id', $bestRoute)->get();
        foreach ($bestRoute as $wisataId) {
            $wisata = $wisataData->firstWhere('id', $wisataId);
            if ($wisata) {
                $wisatasInRoute[] = $wisata->nama;
            }
        }

        dd(['best_route_ids' => $bestRoute, 'best_route_names' => $wisatasInRoute]);
    }
}
