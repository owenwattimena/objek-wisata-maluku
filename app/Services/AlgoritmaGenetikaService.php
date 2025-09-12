<?php

namespace App\Services;

use App\Models\MatriksJarak;
use App\Models\LokasiUmum;
use App\Models\Wisata;

class AlgoritmaGenetikaService
{
    protected $lokasiWisata;
    protected $budget;
    protected $titik;

    protected $populasiSize = 20;
    protected $generasiMax = 10;
    protected $mutationRate = 0.1;

    public function __construct($budget, $titik)
    {
        $this->budget = $budget;
        $this->titik = $titik;
        $this->lokasiWisata = Wisata::all()->pluck('id')->toArray();
        // $wisataList = Wisata::with('biayaWisata.lokasiUmum')->get();

        // foreach ($wisataList as $wisata) {
        //     $totalBiaya = 0;
        //     foreach ($wisata->biayaWisata as $biaya) {
        //         if ($biaya->lokasiUmum && $biaya->lokasiUmum->tipe === 'hotel') {
        //             $hotel = \App\Models\Hotel::find($biaya->lokasiUmum->relasi_id);
        //             $totalBiaya += $hotel?->biaya_per_malam ?? 0;
        //         } else {
        //             $totalBiaya += $biaya->biaya ?? 0;
        //         }
        //     }
        //     $wisata->biaya = $totalBiaya;
        // }
        // $this->lokasiWista = $wisataList->pluck('id')->toArray();

        // dd($this->lokasiWisata);
    }

    public function run()
    {
        $populasi = $this->generatePopulasiAwal();

        for ($i = 0; $i < $this->generasiMax; $i++) {
            $fitness = $this->evaluasiFitness($populasi);
            $populasiBaru = $this->seleksiDanReproduksi($populasi, $fitness);
            $populasi = $this->mutasi($populasiBaru);
        }

        $fitness = $this->evaluasiFitness($populasi);
        $maksFitness = max($fitness);

        // Jika tidak ada rute yang memenuhi budget, kosongkan hasil
        if ($maksFitness == 0) {
            return [
                'rute' => [],
                'total_biaya' => 0,
                'total_jarak' => 0,
            ];
        }

        $indeksTerbaik = array_keys($fitness, $maksFitness)[0];

        return [
            'rute' => $populasi[$indeksTerbaik],
            'total_biaya' => $this->hitungTotalBiaya($populasi[$indeksTerbaik]),
            'total_jarak' => $this->hitungTotalJarak($populasi[$indeksTerbaik]),
        ];
    }

    protected function generatePopulasiAwal()
    {
        $populasi = [];
        $jumlah = count($this->lokasiWisata);

        for ($i = 0; $i < $this->populasiSize; $i++) {
            // Acak jumlah objek wisata yang dipilih (minimal 2 agar bisa dihitung jaraknya)
            $jumlahSubset = rand(2, $jumlah);
            $subset = array_slice(shuffle_assoc($this->lokasiWisata), 0, $jumlahSubset);
            $populasi[] = $subset;
        }
        return $populasi;
    }

    protected function evaluasiFitness($populasi)
    {
        $fitness = [];

        foreach ($populasi as $individu) {
            $biaya = $this->hitungTotalBiaya($individu);
            $jarak = $this->hitungTotalJarak($individu);

            if ($biaya <= $this->budget) {
                // dump(true);
                // Nilai fitness mempertimbangkan kedekatan dengan budget dan jarak
                $skorBiaya = 1 - abs($this->budget - $biaya) / $this->budget; // Semakin dekat ke budget, makin tinggi
                $skorJarak = 1 / (1 + $jarak); // Semakin pendek jarak, makin tinggi skor

                $fitness[] = $skorBiaya * $skorJarak;
            } else {
                // dump(false);
                $fitness[] = 0; // Tidak valid karena melebihi budget
            }
        }

        return $fitness;
    }

    // protected function evaluasiFitness($populasi)
    // {
    //     $fitness = [];
    //     foreach ($populasi as $individu) {
    //         $biaya = $this->hitungTotalBiaya($individu);
    //         if ($biaya <= $this->budget) {
    //             $fitness[] = 1 / (1 + $this->hitungTotalJarak($individu));
    //         } else {
    //             $fitness[] = 0;
    //         }
    //     }
    //     return $fitness;
    // }

    protected function seleksiDanReproduksi($populasi, $fitness)
    {
        $populasiBaru = [];
        while (count($populasiBaru) < $this->populasiSize) {
            $induk1 = $this->rouletteWheelSelection($populasi, $fitness);
            $induk2 = $this->rouletteWheelSelection($populasi, $fitness);
            $anak = $this->crossover($induk1, $induk2);
            $populasiBaru[] = $anak;
        }
        return $populasiBaru;
    }

    protected function rouletteWheelSelection($populasi, $fitness)
    {
        $totalFitness = array_sum($fitness);
        $rand = mt_rand() / mt_getrandmax() * $totalFitness;
        $runningSum = 0;
        foreach ($populasi as $i => $individu) {
            $runningSum += $fitness[$i];
            if ($runningSum >= $rand) {
                return $individu;
            }
        }
        return end($populasi);
    }

    protected function crossover($induk1, $induk2)
    {
        $start = rand(0, count($induk1) - 1);
        $length = rand(1, count($induk1) - $start);

        $subset = array_slice($induk1, $start, $length);
        $sisa = array_filter($induk2, fn($item) => !in_array($item, $subset));

        return array_values(array_merge($subset, $sisa));
    }

    protected function mutasi($populasi)
    {
        foreach ($populasi as &$individu) {
            if (mt_rand() / mt_getrandmax() < $this->mutationRate) {
                $i = rand(0, count($individu) - 1);
                $j = rand(0, count($individu) - 1);
                [$individu[$i], $individu[$j]] = [$individu[$j], $individu[$i]];
            }
        }
        return $populasi;
    }

    // protected function hitungTotalBiaya($rute)
    // {
    //     $total = 0;
    //     for ($i = 0; $i < count($rute) - 1; $i++) {
    //         $r = $this->ambilRute($rute[$i], $rute[$i + 1]);
    //         // dd($r);
    //         $total += $r?->biaya ?? 9999999;
    //     }
    //     // dump($total);
    //     return $total;
    // }

    // protected function hitungBiayaWisata($wisata_id)
    // {
    //     $biayas = \App\Models\BiayaWisata::with('lokasiUmum')
    //         ->where('wisata_id', $wisata_id)
    //         ->get();

    //     $total = 0;

    //     foreach ($biayas as $biaya) {
    //         if ($biaya->lokasiUmum && in_array(strtolower($biaya->lokasiUmum->tipe), ['hotel', 'penginapan'])) {
    //             $hotel = \App\Models\Hotel::find($biaya->lokasiUmum->relasi_id);
    //             $total += $hotel?->biaya_per_malam ?? 0;
    //         } else {
    //             $total += $biaya->biaya ?? 0;
    //         }
    //     }
    //     // dd($total);
    //     return $total;
    // }

    // protected function hitungBiayaWisata($wisata_id, &$ruteTerpakai = [])
    // {
    //     $biayas = \App\Models\BiayaWisata::with('lokasiUmum')
    //         ->where('wisata_id', $wisata_id)
    //         ->orderBy('urutan')
    //         ->get();

    //     $total = 0;

    //     foreach ($biayas as $biaya) {
    //         $lokasi_id = $biaya->lokasi_umum_id;

    //         // Cek apakah lokasi ini sudah dihitung sebelumnya
    //         if (in_array($lokasi_id, $ruteTerpakai)) {
    //             continue; // Skip jika sudah
    //         }

    //         // Tambahkan ke daftar yang sudah dihitung
    //         $ruteTerpakai[] = $lokasi_id;

    //         if ($biaya->lokasiUmum && in_array(strtolower($biaya->lokasiUmum->tipe), ['hotel', 'penginapan'])) {
    //             $hotel = \App\Models\Hotel::find($biaya->lokasiUmum->relasi_id);
    //             $total += $hotel?->biaya_per_malam ?? 0;
    //         } else {
    //             $total += $biaya->biaya ?? 0;
    //         }
    //     }

    //     return $total;
    // }

    /**
     * INI REVISI SEPTEMBER 2025
     */
    // protected function hitungBiayaWisata($wisata_id, &$ruteTerpakai = [])
    // {
    //     $biayas = \App\Models\BiayaWisata::with('lokasiUmum')
    //         ->where('wisata_id', $wisata_id)
    //         ->where('titik', $this->titik)
    //         ->orderBy('urutan')
    //         ->get();

    //     $total = 0;

    //     foreach ($biayas as $biaya) {
    //         if (!$biaya->lokasiUmum) {
    //             continue;
    //         }

    //         $tipe = strtolower($biaya->lokasiUmum->tipe);
    //         $lokasi_id = $biaya->lokasi_umum_id;

    //         if (in_array($tipe, ['hotel', 'penginapan'])) {
    //             $hotel = \App\Models\Hotel::find($biaya->lokasiUmum->relasi_id);
    //             $biayaHotel = $hotel?->biaya_per_malam ?? 0;
    //             $pair = [$lokasi_id, (float) $biayaHotel];

    //             if (in_array($pair, $ruteTerpakai)) {
    //                 continue;
    //             }

    //             $ruteTerpakai[] = $pair;
    //             $total += $biayaHotel;
    //         } else {
    //             $pair = [$lokasi_id, (float) ($biaya->biaya ?? 0)];

    //             if (in_array($pair, $ruteTerpakai)) {
    //                 continue;
    //             }

    //             $ruteTerpakai[] = $pair;
    //             $total += $biaya->biaya ?? 0;
    //         }
    //     }

    //     return $total;
    // }

    /**
     * INI REVISI SEPTEMBER 2025
     */
    // 
    protected function hitungBiayaWisata($wisata_id, &$ruteTerpakai = [])
    {
        $biayas = \App\Models\BiayaWisata::with('lokasiUmum')
            ->where('wisata_id', $wisata_id)
            ->where('titik', $this->titik)
            ->orderBy('urutan')
            ->get();

        $total = 0;

        // Group by urutan, lalu pilih random 1 dari tiap group
        $grouped = $biayas->groupBy('urutan');

        foreach ($grouped as $urutan => $items) {
            $biaya = $items->random(); // ambil random biaya dari group

            if (!$biaya->lokasiUmum) {
                continue;
            }

            $tipe = strtolower($biaya->lokasiUmum->tipe);
            $lokasi_id = $biaya->lokasi_umum_id;

            if (in_array($tipe, ['hotel', 'penginapan'])) {
                $hotel = \App\Models\Hotel::find($biaya->lokasiUmum->relasi_id);
                $biayaHotel = $hotel?->biaya_per_malam ?? 0;
                $pair = [$lokasi_id, (float) $biayaHotel];

                if (in_array($pair, $ruteTerpakai)) {
                    continue;
                }

                $ruteTerpakai[] = $pair;
                $total += $biayaHotel;
            } else {
                $pair = [$lokasi_id, (float) ($biaya->biaya ?? 0)];

                if (in_array($pair, $ruteTerpakai)) {
                    continue;
                }

                $ruteTerpakai[] = $pair;
                $total += $biaya->biaya ?? 0;
            }
        }

        return $total;
    }



    // protected function hitungTotalBiaya($rute)
    // {
    //     $total = 0;

    //     foreach ($rute as $wisata_id) {
    //         $total += $this->hitungBiayaWisata($wisata_id);
    //     }

    //     return $total;
    // }

    protected function hitungTotalBiaya($rute)
    {
        $total = 0;
        $ruteTerpakai = []; // untuk menyimpan lokasi_umum_id yang sudah dihitung

        foreach ($rute as $wisata_id) {
            $total += $this->hitungBiayaWisata($wisata_id, $ruteTerpakai);
        }
        return $total;
    }

    protected function hitungTotalJarak($rute)
    {
        $total = 0;
        for ($i = 0; $i < count($rute) - 1; $i++) {
            $r = $this->ambilRute($rute[$i], $rute[$i + 1]);
            $total += $r?->jarak ?? 999;
        }
        return $total;
    }

    protected function ambilRute($asal_id, $tujuan_id)
    {
        return MatriksJarak::where(function ($q) use ($asal_id, $tujuan_id) {
            $q->where('asal_id', $asal_id)->where('tujuan_id', $tujuan_id);
        })->orWhere(function ($q) use ($asal_id, $tujuan_id) {
            $q->where('asal_id', $tujuan_id)->where('tujuan_id', $asal_id);
        })->first();
    }
}

if (!function_exists('shuffle_assoc')) {
    function shuffle_assoc($array)
    {
        $keys = array_keys($array);
        shuffle($keys);
        $shuffled = [];
        foreach ($keys as $key) {
            $shuffled[] = $array[$key];
        }
        return $shuffled;
    }
}
