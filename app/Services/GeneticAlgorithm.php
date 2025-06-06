<?php

namespace App\Services;

use App\Models\LokasiUmum;
use App\Models\Rute;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Arr;
use Random\RandomException;

class GeneticAlgorithm
{
    protected $routes;
    protected $hotels;
    protected $startLocationId;
    protected $endLocationId;
    protected $populationSize = 50;
    protected $mutationRate = 0.01;
    protected $crossoverRate = 0.8;
    protected $numGenerations = 100;

    public function __construct(int $startLocationId, int $endLocationId)
    {
        $this->startLocationId = $startLocationId;
        $this->endLocationId = $endLocationId;
        $this->routes = $this->preprocessRoutes(Rute::all());
        $this->hotels = LokasiUmum::where('tipe', 'hotel')->get()->keyBy('id');
    }

    protected function preprocessRoutes(Collection $routes): array
    {
        $processed = [];
        foreach ($routes as $route) {
            $origin = $route->asal_id;
            $destination = $route->tujuan_id;
            $processed[$origin][$destination] = [
                'transportasi_id' => $route->transportasi_id,
                'biaya' => (float) $route->biaya,
                'waktu' => (float) $route->waktu,
                'jarak' => (float) $route->jarak,
            ];
        }
        return $processed;
    }

    protected function getRouteInfo(int $originId, int $destinationId): ?array
    {
        return $this->routes[$originId][$destinationId] ?? null;
    }

    protected function calculateFitness(array $chromosome): array
    {
        $totalBiaya = 0;
        $totalWaktu = 0;
        $totalJarak = 0;
        $validRoute = true;
        $routeSegments = [];

        for ($i = 0; $i < count($chromosome) - 1; $i++) {
            $originId = $chromosome[$i];
            $destinationId = $chromosome[$i + 1];
            $route = $this->getRouteInfo($originId, $destinationId);
            if ($route) {
                $totalBiaya += $route['biaya'];
                $totalWaktu += $route['waktu'];
                $totalJarak += $route['jarak'];
                $routeSegments[] = [
                    'asal' => $originId,
                    'tujuan' => $destinationId,
                    'info' => $route,
                ];
            } else {
                $validRoute = false;
                break;
            }
        }

        if (!$validRoute) {
            return [0, [], false];
        }

        $fitness = (1 / ($totalBiaya + 1e-6)) + (1 / ($totalWaktu + 1e-6));

        return [$fitness, $routeSegments, true];
    }

    protected function createInitialPopulation(array $possibleHotelIds, int $intermediateLocationId): array
    {
        $population = [];

        foreach ($possibleHotelIds as $hotelId) {
            $population[] = [$this->startLocationId, $hotelId, $intermediateLocationId, $this->endLocationId];
        }

        if (isset($this->routes[$this->startLocationId][$intermediateLocationId]) && isset($this->routes[$intermediateLocationId][$this->endLocationId])) {
            $population[] = [$this->startLocationId, $intermediateLocationId, $this->endLocationId];
        }

        while (count($population) < $this->populationSize) {
            $randomHotel = Arr::random($possibleHotelIds) ?? null;
            if ($randomHotel) {
                $population[] = [$this->startLocationId, $randomHotel, $intermediateLocationId, $this->endLocationId];
            } elseif (isset($this->routes[$this->startLocationId][$intermediateLocationId]) && isset($this->routes[$intermediateLocationId][$this->endLocationId])) {
                $population[] = [$this->startLocationId, $intermediateLocationId, $this->endLocationId];
            } else {
                $population[] = Arr::prepend([$intermediateLocationId, $this->endLocationId], $this->startLocationId);
            }
        }

        return array_slice($population, 0, $this->populationSize);
    }

    protected function selectParents(array $population, array $fitnessScores): array
    {
        $totalFitness = array_sum($fitnessScores);
        if ($totalFitness == 0) {
            return [Arr::random($population), Arr::random($population)];
        }
        $probabilities = [];
        foreach ($fitnessScores as $score) {
            $probabilities[] = $score / $totalFitness;
        }

        $parent1Index = $this->rouletteWheelSelection($probabilities);
        $parent2Index = $this->rouletteWheelSelection($probabilities);

        return [$population[$parent1Index], $population[$parent2Index]];
    }

    protected function rouletteWheelSelection(array $probabilities): int
    {
        $rand = lcg_value();
        $cumulativeProbability = 0;
        for ($i = 0; $i < count($probabilities); $i++) {
            $cumulativeProbability += $probabilities[$i];
            if ($rand < $cumulativeProbability) {
                return $i;
            }
        }
        return count($probabilities) - 1;
    }

    protected function crossover(array $parent1, array $parent2): array
    {
        if (lcg_value() < $this->crossoverRate) {
            $point = random_int(1, min(count($parent1), count($parent2)) - 1);
            $child1 = array_slice($parent1, 0, $point) + array_slice($parent2, $point);
            $child2 = array_slice($parent2, 0, $point) + array_slice($parent1, $point);
            return [$child1, $child2];
        }
        return [$parent1, $parent2];
    }

    protected function mutate(array $chromosome, array $possibleHotelIds, int $intermediateLocationId): array
    {
        $mutatedChromosome = $chromosome;
        for ($i = 0; $i < count($mutatedChromosome); $i++) {
            if (lcg_value() < $this->mutationRate) {
                if (count($mutatedChromosome) == 4 && in_array($i, [1, 2])) {
                    $mutatedChromosome[$i] = Arr::random(array_merge($possibleHotelIds, [$intermediateLocationId]));
                } elseif (count($mutatedChromosome) == 3 && $i == 1) {
                    $mutatedChromosome[$i] = Arr::random(array_merge($possibleHotelIds, [$intermediateLocationId]));
                }
                $mutatedChromosome[0] = $this->startLocationId;
                $mutatedChromosome[count($mutatedChromosome) - 1] = $this->endLocationId;
            }
        }
        return $mutatedChromosome;
    }

    public function evolve(array $possibleHotelIds, int $intermediateLocationId, array $locationNames): array
    {
        $population = $this->createInitialPopulation($possibleHotelIds, $intermediateLocationId);
        $bestFitness = -1;
        $bestRoute = null;
        $bestRouteSegments = [];

        for ($generation = 0; $generation < $this->numGenerations; $generation++) {
            $fitnessScores = [];
            $populationFitnessData = [];
            foreach ($population as $chromosome) {
                [$fitness, $segments, $valid] = $this->calculateFitness($chromosome);
                $fitnessScores[] = $fitness;
                $populationFitnessData[] = ['chromosome' => $chromosome, 'fitness' => $fitness, 'segments' => $segments, 'valid' => $valid];

                if ($valid && $fitness > $bestFitness) {
                    $bestFitness = $fitness;
                    $bestRoute = $chromosome;
                    $bestRouteSegments = $segments;
                }
            }

            $newPopulation = [];
            for ($i = 0; $i < $this->populationSize; $i += 2) {
                [$parent1, $parent2] = $this->selectParents($population, $fitnessScores);
                [$child1, $child2] = $this->crossover($parent1, $parent2);
                $newPopulation[] = $this->mutate($child1, $possibleHotelIds, $intermediateLocationId);
                if ($i + 1 < $this->populationSize) {
                    $newPopulation[] = $this->mutate($child2, $possibleHotelIds, $intermediateLocationId);
                }
            }
            $population = $newPopulation;
        }

        return $this->formatOutput($bestRoute, $bestRouteSegments, $locationNames);
    }

    protected function formatOutput(?array $bestRoute, array $bestRouteSegments, array $locationNames): array
    {
        if (!$bestRoute) {
            return ['message' => 'Rute tidak ditemukan.'];
        }

        $formattedRoute = [];
        $totalBiaya = 0;
        $totalWaktu = 0;
        $totalJarak = 0;

        foreach ($bestRoute as $index => $locationId) {
            $locationName = $locationNames[$locationId] ?? "ID_{$locationId}";
            $step = ['id' => $index + 1, 'titik' => $index, 'nama' => $locationName, 'jarak' => 0, 'waktu' => 0, 'biaya' => 0, 'transportasi' => null];
            if ($index < count($bestRoute) - 1) {
                $segment = Arr::first($bestRouteSegments, function ($seg) use ($bestRoute, $index) {
                    return $seg['asal'] == $bestRoute[$index] && $seg['tujuan'] == $bestRoute[$index + 1];
                });
                if ($segment) {
                    $step['jarak'] = $segment['info']['jarak'];
                    $step['waktu'] = $segment['info']['waktu'];
                    $step['biaya'] = $segment['info']['biaya'];
                    $transportasi = DB::table('transportasi')->find($segment['info']['transportasi_id']);
                    $step['transportasi'] = $transportasi ? $transportasi->nama : null;
                    $totalBiaya += $segment['info']['biaya'];
                    $totalWaktu += $segment['info']['waktu'];
                    $totalJarak += $segment['info']['jarak'];
                }
            }
            $formattedRoute[] = $step;
        }

        return [
            'rute' => $formattedRoute,
            'total' => [
                'rute' => count($formattedRoute),
                'jarak' => $totalJarak,
                'waktu' => $totalWaktu,
                'biaya' => $totalBiaya,
            ],
        ];
    }
}
