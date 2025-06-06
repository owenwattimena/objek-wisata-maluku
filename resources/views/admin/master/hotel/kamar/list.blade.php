@extends('admin.templates.index')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Kamar Hotel: {{ $hotel->nama }}</h4>
        <a href="{{ route('master.hotel.index') }}" class="btn btn-secondary">← Kembali ke Daftar Hotel</a>
    </div>
    <a href="{{ route('master.hotel.kamar.create', $hotel->id) }}" class="btn btn-primary mb-3">+ Tambah Kamar</a>



    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tipe Kamar</th>
                        <th>Harga/Malam</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kamar as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->tipe_kamar }}</td>
                            <td>Rp {{ number_format($item->harga_per_malam, 0, ',', '.') }}</td>
                            <td>
                                @if($item->gambar)
                                    <img src="{{ asset('storage/' . $item->gambar) }}" width="100" class="img-thumbnail">
                                @else
                                    <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('master.hotel.kamar.edit', [$hotel->id, $item->id]) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('master.hotel.kamar.destroy', [$hotel->id, $item->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kamar ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus ' + {{ $item->tipe_kamar }} + '?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Belum ada kamar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
