<?php

namespace App\Services\Algoritma;

class AlgoritmaGenetika
{
    protected array $populasi = [];
    protected array $lokasiWisata = [];
    protected float $budget;
    protected float $durasiMax;
    protected object $lokasiAwal;
    protected array $dataRuteAntarLokasi;
    protected float $crossoverRate = 0.8; // Probabilitas crossover
    protected float $mutationRate = 0.05; // Probabilitas mutasi
    protected int $elitismSize = 1; // Jumlah individu terbaik yang dipertahankan

    public function __construct(array $lokasiWisata, object $lokasiAwal, float $budget = 0, float $durasiMax, array $dataRuteAntarLokasi)
    {
        $this->lokasiWisata = $lokasiWisata;
        $this->lokasiAwal = $lokasiAwal;
        $this->budget = $budget;
        $this->durasiMax = $durasiMax;
        $this->dataRuteAntarLokasi = $dataRuteAntarLokasi;
    }

    public function inisialisasiPopulasi($jumlah = 20)
    {
        $this->populasi = [];
        for ($i = 0; $i < $jumlah; $i++) {
            $rute = $this->acakRute();
            $this->populasi[] = $rute;
        }
    }

    protected function acakRute(): array
    {
        $rute = $this->lokasiWisata;
        shuffle($rute);
        return $rute;
    }

    protected function getRuteData(string $asal, string $tujuan): ?array
    {
        $key1 = $asal . '_' . $tujuan;
        $key2 = $tujuan . '_' . $asal;
        if (isset($this->dataRuteAntarLokasi[$key1])) {
            return $this->dataRuteAntarLokasi[$key1];
        } elseif (isset($this->dataRuteAntarLokasi[$key2])) {
            return $this->dataRuteAntarLokasi[$key2];
        }
        return null;
    }

    protected function calculateRouteDetails(array $rute): array
    {
        $totalBiaya = 0;
        $totalDurasi = 0;
        $currentLocationName = $this->lokasiAwal->nama;

        if (!empty($rute)) {
            $firstWisataName = $rute[0]->nama;
            $ruteData = $this->getRuteData($currentLocationName, $firstWisataName);
            if ($ruteData) {
                $totalBiaya += $ruteData['biaya'];
                $totalDurasi += $ruteData['waktu'];
            } else {
                return ['totalBiaya' => PHP_FLOAT_MAX, 'totalDurasi' => PHP_FLOAT_MAX];
            }
        }

        for ($i = 0; $i < count($rute); $i++) {
            $wisata = $rute[$i];
            $totalBiaya += $wisata->biaya;
            $totalDurasi += $wisata->durasi;

            if ($i < count($rute) - 1) {
                $nextWisata = $rute[$i + 1];
                $ruteData = $this->getRuteData($wisata->nama, $nextWisata->nama);
                if ($ruteData) {
                    $totalBiaya += $ruteData['biaya'];
                    $totalDurasi += $ruteData['waktu'];
                } else {
                    return ['totalBiaya' => PHP_FLOAT_MAX, 'totalDurasi' => PHP_FLOAT_MAX];
                }
            }
        }

        return ['totalBiaya' => $totalBiaya, 'totalDurasi' => $totalDurasi];
    }

    public function fitness(array $rute): float
    {
        $details = $this->calculateRouteDetails($rute);
        $totalBiaya = $details['totalBiaya'];
        $totalDurasi = $details['totalDurasi'];

        if (($this->budget > 0 && $totalBiaya > $this->budget) || ($this->durasiMax > 0 && $totalDurasi > $this->durasiMax)) {
            return 0;
        }

        return 1 / ($totalBiaya + $totalDurasi + 1);
    }

    protected function tournamentSelection(array $evaluatedPopulasi, int $tournamentSize = 3): array
    {
        $tournament = [];
        $populasiSize = count($evaluatedPopulasi);
        for ($i = 0; $i < $tournamentSize; $i++) {
            $randomIndex = rand(0, $populasiSize - 1);
            $tournament[] = $evaluatedPopulasi[$randomIndex];
        }

        usort($tournament, fn($a, $b) => $b['fitness'] <=> $a['fitness']);
        return $tournament[0]['rute'];
    }

    public function crossover(array $parent1, array $parent2): array
    {
        if (rand(0, 100) / 100 > $this->crossoverRate) {
            return rand(0, 1) ? $parent1 : $parent2;
        }

        $length = count($parent1);
        if ($length < 2) return $parent1;

        $cut1 = rand(0, $length - 1);
        $cut2 = rand(0, $length - 1);
        if ($cut1 > $cut2) [$cut1, $cut2] = [$cut2, $cut1];
        if ($cut1 == $cut2 && $cut2 < $length - 1) $cut2++;
        if ($cut1 < 0) $cut1 = 0;
        if ($cut2 >= $length) $cut2 = $length - 1;

        $child = array_fill(0, $length, null);
        for ($i = $cut1; $i <= $cut2; $i++) {
            $child[$i] = $parent1[$i];
        }

        $parent2Index = 0;
        for ($i = 0; $i < $length; $i++) {
            if ($child[$i] === null) {
                while (in_array($parent2[$parent2Index], $child, false)) {
                    $parent2Index++;
                    if ($parent2Index >= $length) $parent2Index = 0; // Circular
                }
                $child[$i] = $parent2[$parent2Index];
                $parent2Index++;
                if ($parent2Index >= $length) $parent2Index = 0; // Circular
            }
        }
        return $child;
    }

    public function mutasi(array $rute): array
    {
        if (rand(0, 100) / 100 > $this->mutationRate) {
            return $rute;
        }

        $length = count($rute);
        if ($length < 2) return $rute;

        $i = rand(0, $length - 1);
        $j = rand(0, $length - 1);
        while ($i === $j) {
            $j = rand(0, $length - 1);
        }
        [$rute[$i], $rute[$j]] = [$rute[$j], $rute[$i]];
        return $rute;
    }

    public function run($generasi = 100, $populasiSize = 20): array
    {
        $this->inisialisasiPopulasi($populasiSize);
        $bestRute = [];
        $bestFitness = -1;

        for ($g = 0; $g < $generasi; $g++) {
            $evaluatedPopulasi = [];
            foreach ($this->populasi as $rute) {
                $fitness = $this->fitness($rute);
                $evaluatedPopulasi[] = ['rute' => $rute, 'fitness' => $fitness];
                if ($fitness > $bestFitness) {
                    $bestFitness = $fitness;
                    $bestRute = $rute;
                }
            }

            // Elitisme: Simpan individu terbaik
            usort($evaluatedPopulasi, fn($a, $b) => $b['fitness'] <=> $a['fitness']);
            $elitists = array_slice($evaluatedPopulasi, 0, $this->elitismSize);

            $newPopulasi = [];
            // Tambahkan elit
            foreach ($elitists as $elite) {
                $newPopulasi[] = $elite['rute'];
            }

            // Buat sisa populasi baru melalui seleksi, crossover, dan mutasi
            while (count($newPopulasi) < $populasiSize) {
                $parent1 = $this->tournamentSelection($evaluatedPopulasi);
                $parent2 = $this->tournamentSelection($evaluatedPopulasi);
                $child = $this->crossover($parent1, $parent2);
                $child = $this->mutasi($child);
                $newPopulasi[] = $child;
            }

            $this->populasi = $newPopulasi;
        }

        $bestRouteDetails = $this->calculateRouteDetails($bestRute);

        return [
            'rute' => $bestRute,
            'fitness' => $bestFitness,
            'total_biaya' => $bestRouteDetails['totalBiaya'],
            'total_durasi' => $bestRouteDetails['totalDurasi'],
        ];
    }
}
