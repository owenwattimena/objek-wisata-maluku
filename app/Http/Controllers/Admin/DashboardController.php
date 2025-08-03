<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RekomendasiLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalLogs = RekomendasiLog::count();
    $avgJarak = RekomendasiLog::avg('total_jarak');
    $avgBiaya = RekomendasiLog::avg('total_biaya');
    $avgWaktu = RekomendasiLog::avg('waktu_proses');

    $latestLogs = RekomendasiLog::latest()->take(10)->get();

    // Contoh grafik tren per tanggal
    $logsPerDay = RekomendasiLog::selectRaw('DATE(created_at) as tanggal, COUNT(*) as jumlah')
        ->groupBy('tanggal')
        ->orderBy('tanggal', 'asc')
        ->get();

    $chartLabels = $logsPerDay->pluck('tanggal')->toArray();
    $chartData = $logsPerDay->pluck('jumlah')->toArray();

    // dd($chartData );
        
    return view('admin.dashboard.dashboard', compact(
        'totalLogs',
        'avgJarak',
        'avgBiaya',
        'avgWaktu',
        'latestLogs',
        'chartLabels',
        'chartData'
    ));
    }
}
