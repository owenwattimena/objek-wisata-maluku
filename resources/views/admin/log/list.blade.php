@extends('admin.templates.index')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Log Rekomendasi Algoritma Genetika</h4>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Budget</th>
                        <th>Total Biaya</th>
                        <th>Total Jarak (km)</th>
                        <th>Waktu Proses (detik)</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>Rp {{ number_format($log->budget, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($log->total_biaya, 0, ',', '.') }}</td>
                        <td>{{ number_format($log->total_jarak, 2) }} km</td>
                        <td>{{ number_format($log->waktu_proses, 3) }} detik</td>
                        <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                        <td>
                            <a href="{{ route('log.detail', $log->id) }}" class="btn btn-sm btn-primary">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada log rekomendasi</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
