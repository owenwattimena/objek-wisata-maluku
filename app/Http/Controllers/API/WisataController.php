<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Helpers\ApiResponse;
use App\Models\BiayaWisata;
use App\Models\Hotel;
use App\Models\Wisata;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http; // pastikan ini di atas

class WisataController extends Controller
{
    public function getWisata(Request $request)
    {


        // Ambil data wisata dari database
        $wisata = \App\Models\Wisata::with('kategori')->get();

        // Format data untuk response
        $data = $wisata->map(function ($item) use ($request) {
            $totalBiaya = 0;



            foreach ($item->biayaWisata->where('titik', $request->input('titik')) as $biaya) {
                if ($biaya->lokasiUmum && $biaya->lokasiUmum->tipe === 'hotel') {
                    $hotel = \App\Models\Hotel::find($biaya->lokasiUmum->relasi_id);
                    $totalBiaya += $hotel?->biaya_per_malam ?? 0;
                } else {
                    $totalBiaya += $biaya->biaya ?? 0;
                }
            }
            $item->total_biaya = $totalBiaya;

            return [
                'id' => $item->id,
                'nama' => $item->nama,
                'deskripsi' => $item->deskripsi,
                'jenis' => $item->kategori->nama,
                'lokasi' => $item->lokasi,
                'lat' => $item->lat,
                'lng' => $item->lng,
                'gambar' => url('storage/' . $item->gambar), // <- ini penting
                'totalBiaya' => $item->total_biaya
            ];
        });

        return ApiResponse::success('Daftar objek wisata berhasil diambil.', $data);
    }

    // public function getRuteNonLuar($idWisata)
    // {
    //     $rute = BiayaWisata::with('lokasiUmum')->where('wisata_id', $idWisata)->orderBy('urutan')->get();
    //     // dd($rute);
    //     $data = $rute->map(function ($item) {
    //         // if (!$item->lokasi_umum) return null;
    //         $biaya = $item->biaya;
    //         if($item->lokasiUmum->tipe == 'hotel' && $biaya == null)
    //         {
    //             $hotel = Hotel::findOrFail($item->lokasiUmum->relasi_id);
    //             $biaya = $hotel->biaya_per_malam;
    //         }

    //         return [
    //             'id' => $item->id,
    //             'nama' => $item->lokasiUmum->nama,
    //             'tipe' => $item->lokasiUmum->tipe,
    //             'keterangan' => $item->keterangan,
    //             'lat' => $item->lokasiUmum->lat,
    //             'lng' => $item->lokasiUmum->lng,
    //             'biaya' => $biaya,
    //             'urutan' => $item->urutan
    //         ];
    //     })->filter(); //

    //     return ApiResponse::success('Rute wisata berhasil diambil.', $data);
    // }

    public function getRuteNonLuar($idWisata, Request $request)
    {
        $wisata = Wisata::findOrFail($idWisata);
        $latTujuan = $wisata->lat;
        $lngTujuan = $wisata->lng;
        $budgetPerUrutan = $request->input('budget_per_urutan', null); // opsional

        $rute = BiayaWisata::with('lokasiUmum')
            ->where('wisata_id', $idWisata)
            ->where('titik', $request->input('titik'))
            ->orderBy('urutan')
            ->get();

        // Proses pemetaan data
        $mapped = $rute->map(function ($item) {
            $biaya = $item->biaya;
            if ($item->lokasiUmum->tipe === 'hotel' && $biaya === null) {
                $hotel = Hotel::wuth('kamarHotel')->find($item->lokasiUmum->relasi_id);
                $biaya = $hotel?->biaya_per_malam ?? 0;
            }

            return [
                'id' => $item->id,
                'nama' => $item->lokasiUmum->nama,
                'tipe' => $item->lokasiUmum->tipe,
                'keterangan' => $item->keterangan,
                'lat' => $item->lokasiUmum->lat,
                'lng' => $item->lokasiUmum->lng,
                'biaya' => floatval($biaya),
                'urutan' => $item->urutan,
            ];
        })->filter();

        // Kelompokkan berdasarkan urutan
        $grouped = $mapped->groupBy('urutan');

        // Ambil 1 random dari setiap urutan yang sesuai budget (jika ada)
        $result = $grouped->map(function ($group) use ($budgetPerUrutan) {
            if ($budgetPerUrutan !== null) {
                $group = $group->filter(fn($item) => $item['biaya'] <= $budgetPerUrutan);
            }

            return $group->isNotEmpty() ? $group->random() : null;
        })->filter()->values(); // hapus null dan reset indeks

        $final = $result->values()->map(function ($item, $index) use ($result, $latTujuan, $lngTujuan) {
            $next = $result->get($index + 1);

            if ($next) {
                $jarakData = $this->getMapboxDistanceDuration(
                    $item['lat'],
                    $item['lng'],
                    $next['lat'],
                    $next['lng']
                );

                $item['jarak'] = number_format($jarakData['jarak_m'] / 1000, 1);
                $item['waktu'] = round($jarakData['durasi_detik'] / 60);
            } else {
                // Hitung ke objek wisata jika ini rute terakhir
                $jarakData = $this->getMapboxDistanceDuration($item['lat'], $item['lng'], $latTujuan, $lngTujuan);
                // $item['jarak'] = null;
                // $item['waktu'] = null;
                $item['jarak'] = number_format($jarakData['jarak_m'] / 1000, 1);
                $item['waktu'] = round($jarakData['durasi_detik'] / 60);
            }

            // Hitung ulang biaya jika bukan hotel/ferry
            $biayaBaru = $this->hitungBiayaTransportasi($item['tipe'], $item['jarak']);
            if ($biayaBaru !== null) {
                if ($item['nama'] != 'Ojek Masika') {
                    $item['biaya'] = round($biayaBaru);
                }
            }

            return $item;
        });

        return ApiResponse::success('Rute terbaik berhasil dipilih.', $final);
    }

    public function getRute($idWisata, Request $request)
    {
        $wisata = Wisata::findOrFail($idWisata);
        $latTujuan = $wisata->lat;
        $lngTujuan = $wisata->lng;

        if ($request->input('titik') != 'luar') {
            return $this->getRuteNonLuar($idWisata, $request);
        }

        $budgetPerUrutan = $request->input('budget_per_urutan', null); // opsional
        $mode = $request->input('mode', 'random'); // 'min' atau 'random'

        $rute = BiayaWisata::with('lokasiUmum')
            ->where('wisata_id', $idWisata)
            ->orderBy('urutan')
            ->get();

        if ($request->input('titik')) {
            $rute = $rute->where('titik', $request->titik);
        }

        // Proses pemetaan data
        $mapped = $rute->map(function ($item) {
            $biaya = $item->biaya;
            $kamar = [];

            if ($item->lokasiUmum->tipe === 'hotel') {
                $hotel = Hotel::with('kamarHotels')->find($item->lokasiUmum->relasi_id);
                if ($hotel) {
                    // dd($hotel);
                    $kamar = $hotel->kamarHotels;
                    if ($biaya === null) {
                        $biaya = $hotel->biaya_per_malam ?? 0;
                    }
                }
            }

            return [
                'id' => $item->id,
                'nama' => $item->lokasiUmum->nama,
                'tipe' => $item->lokasiUmum->tipe,
                'kamar' => $kamar,
                'keterangan' => $item->keterangan,
                'lat' => $item->lokasiUmum->lat,
                'lng' => $item->lokasiUmum->lng,
                'biaya' => floatval($biaya),
                'urutan' => $item->urutan,
                'waktu' => $item->waktu,
                'jarak' => $item->jarak,
                'titik' => $item->titik,
            ];
        })->filter();

        // Kelompokkan berdasarkan urutan
        $grouped = $mapped->groupBy('urutan');
        $result = collect();

        // Urutan 1
        $opsi1 = $grouped->get(1, collect());
        $rute1 = self::pilihOpsi($opsi1, $budgetPerUrutan, $mode);
        if ($rute1)
            $result->push($rute1);

        // Urutan 2 (hotel)
        $opsi2 = $grouped->get(2, collect());
        $rute2 = self::pilihOpsi($opsi2, $budgetPerUrutan, $mode);
        if ($rute2)
            $result->push($rute2);

        // Urutan 3, filter berdasarkan nama hotel yang dipilih sebelumnya
        $opsi3 = $grouped->get(3, collect());
        // dump($rute2); dd($opsi3);
        $filtered3 = ($rute2)
            ? $opsi3->filter(fn($item) => Str::contains($item['nama'], $rute2['nama']))
            : collect();

        $rute3 = self::pilihOpsi($filtered3, $budgetPerUrutan, $mode);
        if ($rute3)
            $result->push($rute3);

        // Urutan 4 & 5 tetap
        foreach ([4, 5, 6, 7, 8, 9, 10] as $u) {
            $opsi = $grouped->get($u, collect());
            $r = self::pilihOpsi($opsi, $budgetPerUrutan, $mode);
            if ($r)
                $result->push($r);
        }

        $final = $result->values()->map(function ($item, $index) use ($result, $latTujuan, $lngTujuan) {
            $next = $result->get($index + 1);

            if ($next) {
                $jarakData = $this->getMapboxDistanceDuration(
                    $item['lat'],
                    $item['lng'],
                    $next['lat'],
                    $next['lng']
                );

                $item['jarak'] = number_format($jarakData['jarak_m'] / 1000, 1);
                $item['waktu'] = round($jarakData['durasi_detik'] / 60);
            } else {
                // Hitung ke objek wisata jika ini rute terakhir
                $jarakData = $this->getMapboxDistanceDuration($item['lat'], $item['lng'], $latTujuan, $lngTujuan);
                // $item['jarak'] = null;
                // $item['waktu'] = null;
                $item['jarak'] = number_format($jarakData['jarak_m'] / 1000, 1);
                $item['waktu'] = round($jarakData['durasi_detik'] / 60);
            }

            // Hitung ulang biaya jika bukan hotel/ferry
            $biayaBaru = $this->hitungBiayaTransportasi($item['tipe'], $item['jarak']);
            if ($biayaBaru !== null) {
                if ($item['nama'] != 'Ojek Masika') {
                    $item['biaya'] = round($biayaBaru);
                }
            }

            return $item;
        });

        return ApiResponse::success('Rute terbaik berhasil dipilih.', $final);
    }

    private function hitungBiayaTransportasi($tipe, $jarakKm)
    {
        switch (strtolower($tipe)) {
            case 'maxim motor':
                return $jarakKm * 2625;
            case 'maxim mobil':
                return $jarakKm * 4792;
            case 'angkutan umum':
                if ($jarakKm <= 3) {
                    return 5000;
                } elseif ($jarakKm <= 10) {
                    return 8000;
                } elseif ($jarakKm <= 20) {
                    return 10000;
                } elseif ($jarakKm <= 26) {
                    return 25000;
                } elseif ($jarakKm <= 38) {
                    return 30000;
                } elseif ($jarakKm <= 40) {
                    return 50000;
                } elseif ($jarakKm <= 67) {
                    return 100000;
                } elseif ($jarakKm <= 70) {
                    return 120000;
                } else {
                    return 150000;
                }
            case 'ojek':
                $tarif = $jarakKm * 2500;
                return ceil(max(15000, $tarif) / 1000) * 1000;
            default:
                return null; // hotel atau ferry/kapal biayanya tetap
        }
    }

    /**
     * Utility untuk memilih satu opsi (random atau min) dari satu grup
     */
    private static function pilihOpsi($group, $budget, $mode = 'random')
    {
        if ($budget !== null) {
            $group = $group->filter(fn($item) => $item['biaya'] <= $budget);
        }

        if ($group->isEmpty()) {
            return null;
        }

        return $mode === 'min'
            ? $group->sortBy('biaya')->first()
            : $group->random();
    }

    private function getMapboxDistanceDuration($fromLat, $fromLng, $toLat, $toLng)
    {
        $accessToken = env('MAPBOX_ACCESS_TOKEN', 'pk.eyJ1Ijoid2VudG94IiwiYSI6ImNtYnl5ajZ2ZjB2MXIybG9xNHFmN29lY3EifQ.G5QJ6Ku5qkelEuv0f0w5IA'); // simpan token di file .env
        $url = "https://api.mapbox.com/directions/v5/mapbox/driving/{$fromLng},{$fromLat};{$toLng},{$toLat}"
            . "?geometries=geojson&access_token={$accessToken}";

        $response = Http::get($url);

        if ($response->successful()) {
            $data = $response->json();
            $route = $data['routes'][0] ?? null;
            return [
                'jarak_m' => $route['distance'] ?? 0,
                'durasi_detik' => $route['duration'] ?? 0,
            ];
        }

        return [
            'jarak_m' => 0,
            'durasi_detik' => 0,
        ];
    }

}
