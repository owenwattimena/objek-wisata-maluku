<?php

namespace App\Services\Algoritma;

class AlgoritmaGenetikaRute
{
    protected array $populasi = [];
    protected array $lokasiWisata = [];
    protected float $budget;
    protected float $durasiMax;
    protected object $lokasiAwal;
    protected array $dataRuteAntarLokasiById;

    public function __construct(array $lokasiWisata, object $lokasiAwal, float $budget, float $durasiMax, array $dataRuteAntarLokasiById)
    {
        $this->lokasiWisata = $lokasiWisata;
        $this->lokasiAwal = $lokasiAwal;
        $this->budget = $budget;
        $this->durasiMax = $durasiMax;
        $this->dataRuteAntarLokasiById = $dataRuteAntarLokasiById;
    }

    public function inisialisasiPopulasi($jumlah = 20)
    {
        for ($i = 0; $i < $jumlah; $i++) {
            $ruteWisata = $this->acakRuteWisata();
            $this->populasi[] = $ruteWisata;
        }
    }

    protected function acakRuteWisata(): array
    {
        $rute = $this->lokasiWisata;
        shuffle($rute);
        return $rute;
    }

    /**
     * Mendapatkan detail rute transportasi antara dua ID lokasi.
     *
     * @param int $asalId
     * @param int $tujuanId
     * @return array|null
     */
    protected function getRuteTransportasi(int $asalId, int $tujuanId): ?array
    {
        $key = $asalId . '_' . $tujuanId;
        return $this->dataRuteAntarLokasiById[$key] ?? null;
    }

    /**
     * Menghitung total biaya dan durasi perjalanan untuk urutan wisata tertentu,
     * termasuk pemilihan rute transportasi yang valid.
     *
     * @param array $urutanWisata
     * @return array Array berisi 'totalBiaya', 'totalDurasi', dan 'detailRutePerjalanan' atau null jika tidak valid.
     */
    protected function calculateTravelDetails(array $urutanWisata): ?array
    {
        $totalBiaya = 0;
        $totalDurasi = 0;
        $detailRutePerjalanan = [];
        $lokasiSaatIniId = $this->lokasiAwal->id;
        $lokasiSaatIniNama = $this->lokasiAwal->nama;
        $detailRutePerjalanan[] = [
            'id' => $lokasiSaatIniId,
            'nama' => $lokasiSaatIniNama,
            'tipe' => 'awal',
            'biaya_perjalanan' => 0,
            'waktu_perjalanan' => 0,
            'jarak_perjalanan' => 0,
            'transportasi_id' => null,
        ];

        foreach ($urutanWisata as $wisata) {
            $ruteTransportasiOptions = $this->getRuteTransportasi($lokasiSaatIniId, $wisata->id);
            if (!$ruteTransportasiOptions) {
                return null; // Tidak ada rute transportasi yang memungkinkan
            }

            $ruteTerbaikUntukSegmen = null;
            $biayaTerendahUntukSegmen = PHP_FLOAT_MAX;

            foreach ($ruteTransportasiOptions as $ruteOption) {
                $biayaSementara = $totalBiaya + $ruteOption['biaya'] + $wisata->biaya;
                $durasiSementara = $totalDurasi + $ruteOption['waktu'] + $wisata->durasi;

                // Pilih rute dengan biaya terendah yang masih memungkinkan dalam batasan (saat ini)
                if ($biayaSementara <= $this->budget) {
                    if ($ruteOption['biaya'] < $biayaTerendahUntukSegmen) {
                        $biayaTerendahUntukSegmen = $ruteOption['biaya'];
                        $ruteTerbaikUntukSegmen = $ruteOption;
                    }
                }
            }

            if (!$ruteTerbaikUntukSegmen) {
                return null; // Tidak ada rute transportasi yang sesuai untuk segmen ini
            }

            $totalBiaya += $ruteTerbaikUntukSegmen['biaya'] + $wisata->biaya;
            $totalDurasi += $ruteTerbaikUntukSegmen['waktu'] + $wisata->durasi;

            $detailRutePerjalanan[] = [
                'id' => $wisata->id,
                'nama' => $wisata->nama,
                'tipe' => 'wisata',
                'biaya_perjalanan' => $ruteTerbaikUntukSegmen['biaya'],
                'waktu_perjalanan' => $ruteTerbaikUntukSegmen['waktu'],
                'jarak_perjalanan' => $ruteTerbaikUntukSegmen['jarak'],
                'transportasi_id' => $ruteTerbaikUntukSegmen['transportasi_id'],
                'biaya_lokasi' => $wisata->biaya,
                'durasi_lokasi' => $wisata->durasi,
            ];

            $lokasiSaatIniId = $wisata->id;
            $lokasiSaatIniNama = $wisata->nama;
        }

        if ($totalBiaya > $this->budget || $totalDurasi > $this->durasiMax) {
            return null;
        }

        return [
            'totalBiaya' => $totalBiaya,
            'totalDurasi' => $totalDurasi,
            'detailRutePerjalanan' => $detailRutePerjalanan,
        ];
    }

    public function fitness(array $urutanWisata): float
    {
        $travelDetails = $this->calculateTravelDetails($urutanWisata);
        if (!$travelDetails) {
            return 0;
        }
        return 1 / ($travelDetails['totalBiaya'] + $travelDetails['totalDurasi'] + 1);
    }

    public function crossover(array $parent1, array $parent2): array
    {
        $length = count($parent1);
        if ($length < 2)
            return $parent1;
        $cut1 = rand(0, $length - 1);
        $cut2 = rand(0, $length - 1);
        if ($cut1 > $cut2)
            [$cut1, $cut2] = [$cut2, $cut1];
        $child = array_fill(0, $length, null);
        for ($i = $cut1; $i <= $cut2; $i++) {
            $child[$i] = $parent1[$i];
        }
        $parent2Index = 0;
        for ($i = 0; $i < $length; $i++) {
            if ($child[$i] === null) {
                while ($parent2Index < $length && in_array($parent2[$parent2Index], $child, false)) {
                    $parent2Index++;
                }
                if ($parent2Index < $length) {
                    $child[$i] = $parent2[$parent2Index];
                    $parent2Index++;
                }
            }
        }
        for ($i = 0; $i < $length; $i++) {
            if ($child[$i] === null) {
                for ($j = 0; $j < $length; $j++) {
                    if (!in_array($parent2[$j], $child, false)) {
                        $child[$i] = $parent2[$j];
                        break;
                    }
                }
            }
        }
        return $child;
    }

    public function mutasi(array $urutanWisata): array
    {
        $length = count($urutanWisata);
        if ($length < 2)
            return $urutanWisata;
        $i = rand(0, $length - 1);
        $j = rand(0, $length - 1);
        while ($i === $j)
            $j = rand(0, $length - 1);
        [$urutanWisata[$i], $urutanWisata[$j]] = [$urutanWisata[$j], $urutanWisata[$i]];
        return $urutanWisata;
    }

    public function run($generasi = 100, $populasiSize = 20): ?array
    {
        $this->inisialisasiPopulasi($populasiSize);
        $bestRuteWisata = [];
        $bestFitness = -1;
        $bestTravelDetails = null;

        for ($g = 0; $g < $generasi; $g++) {
            $evaluated = [];
            foreach ($this->populasi as $urutanWisata) {
                $fitness = $this->fitness($urutanWisata);
                $evaluated[] = ['urutan' => $urutanWisata, 'fitness' => $fitness];
                $travelDetails = $this->calculateTravelDetails($urutanWisata);
                if ($fitness > $bestFitness && $travelDetails) {
                    $bestFitness = $fitness;
                    $bestRuteWisata = $urutanWisata;
                    $bestTravelDetails = $travelDetails;
                }
            }

            usort($evaluated, fn($a, $b) => $b['fitness'] <=> $a['fitness']);

            if (count($evaluated) < 2 || $evaluated[0]['fitness'] <= 0) {
                break;
            }
            $parent1 = $evaluated[0]['urutan'];
            $parent2 = $evaluated[1]['urutan'];

            $newPopulasi = [];
            for ($i = 0; $i < $populasiSize; $i++) {
                $child = $this->crossover($parent1, $parent2);
                if (rand(0, 100) < 10) {
                    $child = $this->mutasi($child);
                }
                $newPopulasi[] = $child;
            }
            $this->populasi = $newPopulasi;
        }

        return $bestTravelDetails;
    }
}
