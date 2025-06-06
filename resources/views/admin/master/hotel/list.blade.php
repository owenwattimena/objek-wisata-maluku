@extends('admin.templates.index')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Daftar Hotel</h4>
        <a href="{{ route('master.hotel.create') }}" class="btn btn-primary">+ Tambah Hotel</a>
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
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Alamat</th>
                        <th>Rating</th>
                        <th>Biaya/Malam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($hotels as $hotel)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $hotel->nama }}</td>
                        <td>{{ $hotel->kelas_hotel ?? '-' }}</td>
                        <td>{{ $hotel->alamat }}</td>
                        <td>{{ $hotel->rating }} ⭐ ({{ $hotel->jumlah_ulasan }} ulasan)</td>
                        <td>Rp {{ number_format($hotel->biaya_per_malam, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('master.hotel.edit', $hotel->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <a href="{{ route('master.hotel.kamar.index', $hotel->id) }}" class="btn btn-sm btn-info">Kamar</a>
                            <form action="{{ route('master.hotel.destroy', $hotel->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus ' + {{ $hotel->nama }} + '?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada data hotel</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
