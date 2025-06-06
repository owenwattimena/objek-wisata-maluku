<?php

namespace App\Services\Algoritma;


class _AlgoritmaGenetika
{
    protected array $populasi = [];
    protected array $lokasiWisata = [];
    protected float $budget;
    protected float $durasiMax;
    protected object $lokasiAwal;

    protected array $dataRuteAntarLokasi;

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

    /**
     * Mengambil data rute antara dua lokasi.
     *
     * @param string $asal Nama lokasi asal (dari tabel lokasi_umum).
     * @param string $tujuan Nama lokasi tujuan (dari tabel lokasi_umum).
     * @return array|null Array asosiatif berisi 'biaya' dan 'waktu' rute, atau null jika tidak ditemukan.
     */
    protected function getRuteData(string $asal, string $tujuan): ?array
    {
        // Kunci untuk mencari rute bisa berupa kombinasi asal_tujuan atau tujuan_asal
        $key1 = $asal . '_' . $tujuan;
        $key2 = $tujuan . '_' . $asal; // Asumsi rute bisa dua arah dengan biaya/waktu yang sama

        if (isset($this->dataRuteAntarLokasi[$key1])) {
            return $this->dataRuteAntarLokasi[$key1];
        } elseif (isset($this->dataRuteAntarLokasi[$key2])) {
            return $this->dataRuteAntarLokasi[$key2];
        }
        return null; // Rute tidak ditemukan
    }

    /**
     * Menghitung total biaya dan durasi untuk sebuah rute.
     *
     * @param array $rute Array objek wisata dalam urutan kunjungan.
     * @return array Array asosiatif berisi 'totalBiaya' dan 'totalDurasi'.
     */
    protected function calculateRouteDetails(array $rute): array
    {
        $totalBiaya = 0;
        $totalDurasi = 0;
        $currentLocationName = $this->lokasiAwal->nama;

        // Tambahkan biaya dan durasi dari lokasi awal ke wisata pertama
        if (!empty($rute)) {
            $firstWisataName = $rute[0]->nama;
            $ruteData = $this->getRuteData($currentLocationName, $firstWisataName);
            if ($ruteData) {
                $totalBiaya += $ruteData['biaya'];
                $totalDurasi += $ruteData['waktu'];
            } else {
                // Jika rute tidak ditemukan, anggap biaya/waktu sangat tinggi atau rute tidak valid
                return ['totalBiaya' => PHP_FLOAT_MAX, 'totalDurasi' => PHP_FLOAT_MAX];
            }
        }

        // Iterasi melalui setiap wisata dalam rute
        for ($i = 0; $i < count($rute); $i++) {
            $wisata = $rute[$i];

            // Tambahkan biaya dan durasi dari wisata itu sendiri
            $totalBiaya += $wisata->biaya;
            $totalDurasi += $wisata->durasi;

            // Jika ada wisata selanjutnya, tambahkan biaya dan durasi perjalanan antar wisata
            if ($i < count($rute) - 1) {
                $nextWisata = $rute[$i + 1];
                $ruteData = $this->getRuteData($wisata->nama, $nextWisata->nama);
                if ($ruteData) {
                    $totalBiaya += $ruteData['biaya'];
                    $totalDurasi += $ruteData['waktu'];
                } else {
                    // Jika rute tidak ditemukan, anggap biaya/waktu sangat tinggi atau rute tidak valid
                    return ['totalBiaya' => PHP_FLOAT_MAX, 'totalDurasi' => PHP_FLOAT_MAX];
                }
            }
        }

        // Opsional: Tambahkan biaya dan durasi kembali ke lokasi awal/akhir jika diperlukan
        // Misalnya, dari wisata terakhir kembali ke lokasi awal:
        // if (!empty($rute)) {
        //     $lastWisataName = end($rute)->nama;
        //     $ruteData = $this->getRuteData($lastWisataName, $this->lokasiAwal->nama);
        //     if ($ruteData) {
        //         $totalBiaya += $ruteData['biaya'];
        //         $totalDurasi += $ruteData['waktu'];
        //     } else {
        //         return ['totalBiaya' => PHP_FLOAT_MAX, 'totalDurasi' => PHP_FLOAT_MAX];
        //     }
        // }

        return ['totalBiaya' => $totalBiaya, 'totalDurasi' => $totalDurasi];
    }

    public function fitness(array $rute): float
    {
        $details = $this->calculateRouteDetails($rute);
        $totalBiaya = $details['totalBiaya'];
        $totalDurasi = $details['totalDurasi'];

        // Penalti berat jika melebihi budget atau durasi

        // if ($this->budget != 0 || $this->durasiMax != 0) {
            if ($totalBiaya > $this->budget || $totalDurasi > $this->durasiMax) {
                return 0; // Rute tidak valid
            }
        // }

        // Semakin kecil biaya dan durasi, semakin tinggi fitness-nya
        // Tambahkan 1 untuk menghindari pembagian dengan nol jika totalBiaya dan totalDurasi sangat kecil
        return 1 / ($totalBiaya + $totalDurasi + 1);
    }

    public function crossover(array $parent1, array $parent2): array
    {
        $length = count($parent1);
        if ($length < 2)
            return $parent1; // Tidak bisa crossover jika kurang dari 2 gen

        // Pilih dua titik potong
        $cut1 = rand(0, $length - 1);
        $cut2 = rand(0, $length - 1);

        // Pastikan cut1 lebih kecil dari cut2
        if ($cut1 > $cut2) {
            $temp = $cut1;
            $cut1 = $cut2;
            $cut2 = $temp;
        }
        if ($cut1 == $cut2) { // Jika titik potong sama, geser salah satu
            if ($cut2 < $length - 1)
                $cut2++;
            else
                $cut1--;
        }
        if ($cut1 < 0)
            $cut1 = 0; // Pastikan tidak negatif
        if ($cut2 >= $length)
            $cut2 = $length - 1; // Pastikan tidak melebihi batas

        // Inisialisasi child dengan array kosong
        $child = array_fill(0, $length, null);

        // Salin segmen dari parent1 ke child
        for ($i = $cut1; $i <= $cut2; $i++) {
            $child[$i] = $parent1[$i];
        }

        // Isi sisa child dengan gen dari parent2, menghindari duplikasi
        $parent2Index = 0;
        for ($i = 0; $i < $length; $i++) {
            if ($child[$i] === null) {
                while (in_array($parent2[$parent2Index], $child, false)) {
                    $parent2Index++;
                }
                $child[$i] = $parent2[$parent2Index];
                $parent2Index++;
            }
        }

        return $child;
    }

    public function mutasi(array $rute): array
    {
        if (count($rute) < 2) {
            return $rute; // Tidak bisa mutasi jika kurang dari 2 gen
        }

        $i = rand(0, count($rute) - 1);
        $j = rand(0, count($rute) - 1);

        // Pastikan dua indeks berbeda
        while ($i === $j) {
            $j = rand(0, count($rute) - 1);
        }

        // Tukar posisi gen
        $temp = $rute[$i];
        $rute[$i] = $rute[$j];
        $rute[$j] = $temp;

        return $rute;
    }

    public function run($generasi = 100, $populasiSize = 20): array
    {
        $this->inisialisasiPopulasi($populasiSize);
        $bestRute = [];
        $bestFitness = -1; // Inisialisasi dengan nilai fitness yang sangat rendah

        for ($g = 0; $g < $generasi; $g++) {
            $evaluated = [];

            // Hitung fitness semua populasi
            foreach ($this->populasi as $rute) {
                $fitness = $this->fitness($rute);
                $evaluated[] = ['rute' => $rute, 'fitness' => $fitness];

                if ($fitness > $bestFitness) {
                    $bestFitness = $fitness;
                    $bestRute = $rute;
                }
            }

            // Seleksi: Tournament Selection (contoh sederhana: ambil 2 terbaik)
            // Untuk seleksi yang lebih robust, bisa implementasi Tournament Selection, Roulette Wheel, dll.
            usort($evaluated, fn($a, $b) => $b['fitness'] <=> $a['fitness']);

            // Pastikan ada cukup individu untuk seleksi
            if (count($evaluated) < 2) {
                // Handle kasus jika populasi terlalu kecil atau semua fitness 0
                // Bisa dengan mengulang inisialisasi atau menghentikan proses
                break;
            }
            $parent1 = $evaluated[0]['rute'];
            $parent2 = $evaluated[1]['rute'];

            // Buat populasi baru
            $newPopulasi = [];
            for ($i = 0; $i < $populasiSize; $i++) {
                $child = $this->crossover($parent1, $parent2);
                $child = $this->mutasi($child);
                $newPopulasi[] = $child;
            }
            $this->populasi = $newPopulasi; // Ganti populasi lama dengan yang baru
        }

        // Setelah selesai, hitung detail rute terbaik untuk ditampilkan
        $bestRouteDetails = $this->calculateRouteDetails($bestRute);

        return [
            'rute' => $bestRute,
            'fitness' => $bestFitness,
            'total_biaya' => $bestRouteDetails['totalBiaya'],
            'total_durasi' => $bestRouteDetails['totalDurasi'],
            // Anda bisa menambahkan 'total_jarak' jika Anda menghitungnya di calculateRouteDetails
        ];
    }


    // Lanjutkan dengan crossover(), mutasi(), dan run()
}
