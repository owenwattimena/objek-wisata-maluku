<?php

namespace App\Services;

use App\Models\Wisata;

class GeneticAlgorithmService
{
    protected $populationSize = 100;
    protected $mutationRate = 0.05;
    protected $crossoverRate = 0.6;
    protected $generations = 300;
    protected $wisatas;
    protected $tournamentSize = 5;

    public function __construct()
    {
        $this->wisatas = Wisata::all();
    }

    public function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $R = 6371; // Radius of the earth in km
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a =
            sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $d = $R * $c; // Distance in km
        return $d;
    }

    public function generateInitialPopulation()
    {
        $population = [];
        $wisataIds = $this->wisatas->pluck('id')->toArray();

        for ($i = 0; $i < $this->populationSize; $i++) {
            $individual = $wisataIds;
            shuffle($individual);
            $population[] = $individual;
        }
        return $population;
    }

    public function calculateFitness($route)
    {
        $totalDistance = 0;
        $n = count($route);

        for ($i = 0; $i < $n - 1; $i++) {
            $wisata1 = $this->wisatas->firstWhere('id', $route[$i]);
            $wisata2 = $this->wisatas->firstWhere('id', $route[$i + 1]);
            if ($wisata1 && $wisata2) {
                $totalDistance += $this->calculateDistance(
                    $wisata1->lat,
                    $wisata1->lng,
                    $wisata2->lat,
                    $wisata2->lng
                );
            }
        }
        return 1 / ($totalDistance + 1e-10);
    }

    public function selection($population, $fitnessScores)
    {
        $parent = [];
        $totalFitness = array_sum($fitnessScores);
        $n = count($population);

        if ($totalFitness > 0) {
            for ($i = 0; $i < $n; $i++) {
                $rand = (float) rand() / getrandmax();
                $cumulativeProbability = 0;
                for ($j = 0; $j < $n; $j++) {
                    $probability = $fitnessScores[$j] / $totalFitness;
                    $cumulativeProbability += $probability;
                    if ($rand <= $cumulativeProbability) {
                        $parent[] = $population[$j];
                        break;
                    }
                }
            }
        } else {
            // Jika total fitness 0 (mungkin di awal), pilih secara acak
            $parent = array_rand(array_flip($population), $n);
            $parent = array_map(function ($key) use ($population) {
                return $population[$key];
            }, $parent);
        }
        return $parent;
    }


    public function crossover($parent1, $parent2)
    {
        $n = count($parent1);
        $offspring = array_fill(0, $n, null);
        $start = rand(0, $n - 1);
        $end = rand($start, $n - 1);

        // Salin bagian dari parent1
        for ($i = $start; $i <= $end; $i++) {
            $offspring[$i] = $parent1[$i];
        }

        // Isi sisanya dengan urutan dari parent2
        $parent2Ptr = 0;
        for ($i = 0; $i < $n; $i++) {
            if ($offspring[$i] === null) {
                while (in_array($parent2[$parent2Ptr], $offspring)) {
                    $parent2Ptr++;
                    if ($parent2Ptr >= $n) {
                        $parent2Ptr = 0;
                    }
                }
                $offspring[$i] = $parent2[$parent2Ptr];
                $parent2Ptr++;
                if ($parent2Ptr >= $n) {
                    $parent2Ptr = 0;
                }
            }
        }
        return $offspring;
    }

    public function mutate($individual)
    {
        $n = count($individual);
        if ($n <= 1) {
            return $individual;
        }
        $i = rand(0, $n - 1);
        $j = rand(0, $n - 1);
        while ($i === $j) {
            $j = rand(0, $n - 1);
        }
        $mutatedIndividual = $individual;
        $temp = $mutatedIndividual[$i];
        $mutatedIndividual[$i] = $mutatedIndividual[$j];
        $mutatedIndividual[$j] = $temp;
        return $mutatedIndividual;
    }

     public function tournamentSelection($population, $fitnessScores)
    {
        $tournament = [];
        $n = count($population);
        $tournamentIndices = array_rand(range(0, $n - 1), $this->tournamentSize);
        foreach ($tournamentIndices as $index) {
            $tournament[] = ['individual' => $population[$index], 'fitness' => $fitnessScores[$index]];
        }

        // Urutkan turnamen berdasarkan fitness (tertinggi lebih baik)
        usort($tournament, function ($a, $b) {
            return $b['fitness'] <=> $a['fitness'];
        });

        // Pilih individu terbaik dari turnamen
        return $tournament[0]['individual'];
    }

    public function pmxCrossover($parent1, $parent2)
    {
        $n = count($parent1);
        $offspring1 = array_fill(0, $n, null);
        $offspring2 = array_fill(0, $n, null);
        $p1Map = [];
        $p2Map = [];

        $start = rand(0, $n - 1);
        $end = rand($start, $n - 1);

        // Copy the segment from parent1 to offspring1 and parent2 to offspring2
        for ($i = $start; $i <= $end; $i++) {
            $offspring1[$i] = $parent1[$i];
            $offspring2[$i] = $parent2[$i];
            $p1Map[$parent1[$i]] = $parent2[$i];
            $p2Map[$parent2[$i]] = $parent1[$i];
        }

        // Fill the remaining parts of offspring1
        for ($i = 0; $i < $n; $i++) {
            if ($offspring1[$i] === null) {
                $gene = $parent2[$i];
                while (isset($p1Map[$gene])) {
                    $gene = $p1Map[$gene];
                }
                $offspring1[$i] = $gene;
            }
        }

        // Fill the remaining parts of offspring2
        for ($i = 0; $i < $n; $i++) {
            if ($offspring2[$i] === null) {
                $gene = $parent1[$i];
                while (isset($p2Map[$gene])) {
                    $gene = $p2Map[$gene];
                }
                $offspring2[$i] = $gene;
            }
        }

        // For simplicity, we return only the first offspring
        return $offspring1;
    }

    public function evolvePopulation($population, $fitnessScores)
    {
        $nextGeneration = [];

        // Elitisme
        $bestFitnessIndex = array_keys($fitnessScores, max($fitnessScores))[0];
        $nextGeneration[] = $population[$bestFitnessIndex];

        while (count($nextGeneration) < $this->populationSize) {
            $parent1 = $this->tournamentSelection($population, $fitnessScores);
            $parent2 = $this->tournamentSelection($population, $fitnessScores);

            $offspring = $parent1;
            if (rand(0, 100) / 100 < $this->crossoverRate) {
                $offspring = $this->pmxCrossover($parent1, $parent2);
            }

            if (rand(0, 100) / 100 < $this->mutationRate) {
                $offspring = $this->mutate($offspring);
            }

            $nextGeneration[] = $offspring;
        }

        return $nextGeneration;
    }


    public function run()
    {
        $population = $this->generateInitialPopulation();

        for ($generation = 0; $generation < $this->generations; $generation++) {
            $fitnessScores = array_map([$this, 'calculateFitness'], $population);

            // Evolusi populasi (seleksi dan crossover)
            $population = $this->evolvePopulation($population, $fitnessScores);

            $bestFitnessIndex = array_keys($fitnessScores, max($fitnessScores))[0];
            echo "Generasi " . ($generation + 1) . " - Fitness Terbaik: " . max($fitnessScores) . "\n";
            // echo "Rute Terbaik: " . json_encode($population[$bestFitnessIndex]) . "\n";
        }

        $finalFitnessScores = array_map([$this, 'calculateFitness'], $population);
        $bestFinalIndex = array_keys($finalFitnessScores, max($finalFitnessScores))[0];
        return $population[$bestFinalIndex];
    }
}
