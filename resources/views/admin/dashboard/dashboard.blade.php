@extends('admin.templates.index')

@section('content')
<div class="container mt-4">
    <h4 class="mb-4">Dashboard Admin</h4>

    {{-- Ringkasan Statistik --}}
    <div class="row">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h6 class="card-title">Total Rekomendasi</h6>
                    <h3>{{ $totalLogs }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h6 class="card-title">Rata-rata Jarak</h6>
                    <h4>{{ number_format($avgJarak, 2) }} km</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h6 class="card-title">Rata-rata Biaya</h6>
                    <h4>Rp {{ number_format($avgBiaya, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-secondary mb-3">
                <div class="card-body">
                    <h6 class="card-title">Rata-rata Proses</h6>
                    <h4>{{ number_format($avgWaktu, 3) }} s</h4>
                </div>
            </div>
        </div>
    </div>

    {{-- Grafik Placeholder --}}
    <div class="card mb-4">
        <div class="card-header">Grafik Tren Permintaan</div>
        <div class="card-body">
            <canvas id="logChart" height="100"></canvas>
        </div>
    </div>

    {{-- Tabel Log Terbaru --}}
    <div class="card">
        <div class="card-header">Log Rekomendasi Terbaru</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Budget</th>
                        <th>Total Biaya</th>
                        <th>Total Jarak</th>
                        <th>Waktu Proses</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestLogs as $log)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>Rp {{ number_format($log->budget, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($log->total_biaya, 0, ',', '.') }}</td>
                        <td>{{ number_format($log->total_jarak, 2) }} km</td>
                        <td>{{ number_format($log->waktu_proses, 3) }} s</td>
                        <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                        <td>
                            <a href="{{ route('log.detail', $log->id) }}" class="btn btn-sm btn-primary">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada log</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartCanvas = document.getElementById('logChart');
    if (chartCanvas) {
        const logCtx = chartCanvas.getContext('2d');
        new Chart(logCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    label: 'Jumlah Rekomendasi',
                    data: {!! json_encode($chartData) !!},
                    borderColor: 'blue',
                    fill: false,
                    tension: 0.1
                }]
            },
            options: {
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }
</script>
@endsection

