@extends('admin.templates.index')

@section('content')
<div class="container mt-4">
    <a href="{{ route('log.list') }}" class="btn btn-sm btn-secondary mb-3">← Kembali</a>

    <div class="card">
        <div class="card-header">
            <h5>Detail Log Rekomendasi</h5>
        </div>
        <div class="card-body">
            <table class="table table-borderless">
                <tr>
                    <th>Budget</th>
                    <td>Rp {{ number_format($log->budget, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Total Biaya</th>
                    <td>Rp {{ number_format($log->total_biaya, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Total Jarak</th>
                    <td>{{ number_format($log->total_jarak, 2) }} km</td>
                </tr>
                <tr>
                    <th>Waktu Proses</th>
                    <td>{{ number_format($log->waktu_proses, 3) }} detik</td>
                </tr>
                <tr>
                    <th>Tanggal</th>
                    <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                </tr>
            </table>

            <hr>

            <h6>Rute yang Direkomendasikan:</h6>
            <ol>
                @foreach($rute as $item)
                <li>
                    <strong>{{ $item->nama }}</strong><br>
                    <small class="text-muted">
                        Koordinat: {{ $item->lat }}, {{ $item->lng }}
                    </small>
                </li>
                @endforeach
            </ol>
        </div>
    </div>
</div>
@endsection
