@extends('admin.templates.index')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Daftar Wisata</h4>
        <a href="{{ route('master.wisata.create') }}" class="btn btn-primary">+ Tambah Wisata</a>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        {{-- <<th>Durasi</th> --}}
                        <th>Lokasi</th>
                        <th>Biaya</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($wisata as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                {{-- <img src="" width="100" alt="" srcset=""> --}}
                                <a href="{{ $item->gambarUrl }}" target="_blank">
                                    {{ $item->nama }}</td>
                                </a>
                            <td>{{ $item->kategori->nama ?? '-' }}</td>
                            {{-- <td>Rp {{ number_format($item->biaya, 0, ',', '.') }}</td>
                            <td>{{ $item->durasi }} jam</td> --}}
                            <td>{{ $item->lokasi }}</td>
                            <td>Rp{{ number_format($item->total_biaya ?? 0, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('master.wisata.biaya', $item->id) }}" class="btn btn-xs btn-dark">Atur Rute & Biaya</a>
                                <a href="{{ route('master.wisata.edit', $item->id) }}" class="btn btn-xs btn-warning">Edit</a>
                                <form action="{{ route('master.wisata.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-xs btn-danger" onclick="return confirm('Yakin ingin menghapus ' + {{ $item->nama }} + '?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">Belum ada data wisata</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
