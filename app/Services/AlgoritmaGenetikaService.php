<?php

namespace App\Services;

use App\Models\Rute;
use App\Models\LokasiUmum;

class AlgoritmaGenetikaService
{
    protected $lokasiWisata;
    protected $budget;

    protected $populasiSize = 20;
    protected $generasiMax = 100;
    protected $mutationRate = 0.1;

    public function __construct($budget)
    {
        $this->budget = $budget;
        $this->lokasiWisata = LokasiUmum::where('tipe', 'wisata')->pluck('id')->toArray();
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
        // if ($maksFitness == 0) {
        //     return [
        //         'rute' => [],
        //         'total_biaya' => 0,
        //         'total_jarak' => 0,
        //     ];
        // }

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
                // Nilai fitness mempertimbangkan kedekatan dengan budget dan jarak
                $skorBiaya = 1 - abs($this->budget - $biaya) / $this->budget; // Semakin dekat ke budget, makin tinggi
                $skorJarak = 1 / (1 + $jarak); // Semakin pendek jarak, makin tinggi skor

                $fitness[] = $skorBiaya * $skorJarak;
            } else {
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

    protected function hitungTotalBiaya($rute)
    {
        $total = 0;
        for ($i = 0; $i < count($rute) - 1; $i++) {
            $r = $this->ambilRute($rute[$i], $rute[$i + 1]);
            $total += $r?->biaya ?? 9999999;
        }
        // dump($total);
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
        return Rute::where(function ($q) use ($asal_id, $tujuan_id) {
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
