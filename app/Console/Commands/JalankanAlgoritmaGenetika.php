<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class JalankanAlgoritmaGenetika extends Command
{
    protected $signature = 'algoritma:genetika';
    protected $description = 'Menjalankan algoritma genetika untuk rekomendasi rute wisata';

    public function handle()
    {
        // Ambil data wisata dari DB
        $wisatas = DB::table('wisatas')->get();

        // Buat array id wisata
        $wisataIds = $wisatas->pluck('id')->toArray();

        // Generate populasi awal (10 kromosom)
        $populasi = [];
        for ($i = 0; $i < 10; $i++) {
            $kromosom = $wisataIds;
            shuffle($kromosom);
            $populasi[] = $kromosom;
        }

        // Tampilkan populasi awal dengan fitnessnya
        foreach ($populasi as $index => $kromosom) {
            $jarak = $this->fitness($kromosom, $wisatas);
            $this->line("Kromosom " . ($index + 1) . ": " . implode(', ', $kromosom));
            $this->line("Total Jarak: " . round($jarak, 2) . " km");
            $this->line("---");
        }

        // Jalankan evolusi selama 100 generasi
        for ($gen = 0; $gen < 100; $gen++) {
            $populasi = $this->evolve($populasi, $wisatas);
            if (($gen + 1) % 10 === 0) {
                $this->line("=== Generasi " . ($gen + 1) . " ===");
            }
        }

        // Ambil rute terbaik dari generasi terakhir
        $fitnesses = [];
        foreach ($populasi as $kromosom) {
            $fitnesses[] = $this->fitness($kromosom, $wisatas);
        }
        $bestKey = array_keys($fitnesses, min($fitnesses))[0];
        $bestRoute = $populasi[$bestKey];

        $this->info("=== RUTE TERBAIK ===");
        $this->info("Rute: " . implode(', ', $bestRoute));
        $this->info("Total Jarak: " . round($fitnesses[$bestKey], 2) . " km");
    }

    // Hitung total jarak rute
    private function fitness($kromosom, $wisatas)
    {
        $jarakTotal = 0;
        $mapWisata = $wisatas->keyBy('id');

        for ($i = 0; $i < count($kromosom) - 1; $i++) {
            $w1 = $mapWisata[$kromosom[$i]];
            $w2 = $mapWisata[$kromosom[$i + 1]];
            $jarakTotal += $this->haversine($w1->lat, $w1->lng, $w2->lat, $w2->lng);
        }

        return $jarakTotal;
    }

    // Haversine formula untuk jarak titik koordinat
    private function haversine($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // km

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    // Evolusi populasi
    private function evolve($populasi, $wisatas)
    {
        // Hitung fitness
        $fitnesses = [];
        foreach ($populasi as $kromosom) {
            $fitnesses[] = $this->fitness($kromosom, $wisatas);
        }

        // Seleksi 2 terbaik
        $selected = $this->selection($populasi, $fitnesses);

        // Generate populasi baru dari hasil crossover (10 anak)

        $newPopulasi = [];
        for ($i = 0; $i < count($populasi); $i++) {
            $child = $this->crossover($selected[0], $selected[1]);

            // Mutasi tiap anak dengan peluang 10%
            $child = $this->mutate($child, 0.1);

            $newPopulasi[] = $child;
        }

        return $newPopulasi;
    }

    // Seleksi 2 kromosom terbaik (jarak terkecil)
    private function selection($populasi, $fitnesses)
    {
        asort($fitnesses);
        $keys = array_keys($fitnesses);
        return [$populasi[$keys[0]], $populasi[$keys[1]]];
    }

    // Crossover Order Crossover (OX)
    private function crossover($parent1, $parent2)
    {
        $size = count($parent1);
        $start = rand(0, $size - 2);
        $end = rand($start + 1, $size - 1);

        $child = array_fill(0, $size, null);

        // Salin sebagian dari parent1
        for ($i = $start; $i <= $end; $i++) {
            $child[$i] = $parent1[$i];
        }

        // Isi sisanya dari parent2 urut, tanpa duplikat
        $p2Index = 0;
        for ($i = 0; $i < $size; $i++) {
            if ($child[$i] === null) {
                while (in_array($parent2[$p2Index], $child)) {
                    $p2Index++;
                }
                $child[$i] = $parent2[$p2Index];
            }
        }

        return $child;
    }

    private function mutate($kromosom, $mutationRate = 0.1)
    {
        if (mt_rand() / mt_getrandmax() < $mutationRate) {
            $size = count($kromosom);
            $pos1 = rand(0, $size - 1);
            $pos2 = rand(0, $size - 1);

            // Tukar posisi
            $temp = $kromosom[$pos1];
            $kromosom[$pos1] = $kromosom[$pos2];
            $kromosom[$pos2] = $temp;
        }
        return $kromosom;
    }

}
