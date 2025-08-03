<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekomendasiLog extends Model
{
    use HasFactory;

    protected $fillable = [
        "budget",
        "total_biaya",
        "total_jarak",
        "hasil_rute",
        "waktu_proses",
    ];
}
