<?php

namespace App\Services\Algoritma;

class Gen
{
    public int $id;
    public string $nama;
    public float $lat;
    public float $lng;
    public float $biaya;
    public float $durasi;

    public function __construct($id, $nama, $lat, $lng, $biaya, $durasi)
    {
        $this->id = $id;
        $this->nama = $nama;
        $this->lat = (float) ($lat ?? 0);
        $this->lng = (float) ($lng ?? 0);
        $this->biaya = (float) ($biaya ?? 0);
        $this->durasi = (float) ($durasi ?? 0);
    }
}
