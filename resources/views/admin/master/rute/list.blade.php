@extends('admin.templates.index')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>

            <h4>Matriks Jarak</h4>
            <p>Matrik jarak antara objek wisata</p>
        </div>
        <a href="{{ route('master.rute.create') }}" class="btn btn-primary">+ Tambah Rute</a>
    </div>
    {{-- @if(session('success')) --}}
    @if ($ruteKosong)
    <h6 class="text-danger mb-3">Perhatian: Beberapa rute tidak memiliki asal atau tujuan yang valid.</h6>
    @foreach ($ruteKosong as $item)
    <div class="alert alert-warning">{{ $item['asal'] }} - {{ $item['tujuan'] }} <a href="{{ route('master.rute.create', ['asal' => $item['asal'], 'tujuan' => $item['tujuan']]) }}" class="float-right">Tambah Rute</a> </div>
    @endforeach
    @endif
    {{-- @endif --}}

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Asal</th>
                        <th>Tujuan</th>
                        {{-- <th>Transportasi</th> --}}
                        {{-- <th>Estimasi Biaya</th> --}}
                        <th>Waktu (mnt)</th>
                        <th>Jarak (km)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rute as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->asal->nama }}</td>
                        <td>{{ $item->tujuan->nama }}</td>
                        {{-- <td>{{ $item->transportasi->nama }}</td> --}}
                        {{-- <td>Rp {{ number_format($item->biaya, 0, ',', '.') }}</td> --}}
                        <td>{{ $item->waktu }} menit</td>
                        <td>{{ $item->jarak }} km</td>
                        <td>
                            <a href="{{ route('master.rute.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('master.rute.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus rute ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Belum ada data master.rute.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
