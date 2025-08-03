@extends('admin.templates.index')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Daftar Rute Biaya Wisata - {{ $wisata->nama }}</h4>
        <a href="{{ route('master.wisata.biaya.create', ['wisataId' => $wisata->id]) }}" class="btn btn-primary">+ Tambah Rute</a>
    </div>

    <div class="alert alert-info">
        <strong>Total Biaya :</strong> <span id="total_biaya"></span>
    </div>

    <div class="card">
        @php $totalBiaya = 0; @endphp

        <div class="card-body table-responsive">
            @if($biayaFlattened->isEmpty())
                <p class="text-muted">Belum ada data biaya wisata.</p>
            @else
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Rute Ke-</th>
                            <th>Nama Lokasi / Transportasi</th>
                            <th>Biaya</th>
                            <th>Keterangan</th>
                            <th>Titik</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($biayaFlattened as $index => $biaya)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>#{{ $biaya->urutan }}</td>
                                <td>{{ $biaya->lokasiUmum->nama . ' - ' . $biaya->lokasiUmum->tipe ?? 'Transportasi' }}</td>
                                <td>
                                    @if($biaya->lokasiUmum && $biaya->lokasiUmum->tipe === 'hotel')
                                        @php
                                            $hotel = \App\Models\Hotel::find($biaya->lokasiUmum->relasi_id);
                                            $biayaHotel = $hotel?->biaya_per_malam ?? 0;
                                            $totalBiaya += $biayaHotel;
                                        @endphp
                                        Rp{{ number_format($biayaHotel, 0, ',', '.') }}
                                    @else
                                        @php $totalBiaya += $biaya->biaya; @endphp
                                        Rp{{ number_format($biaya->biaya, 0, ',', '.') }}
                                    @endif
                                </td>
                                <td>{{ $biaya->keterangan }}</td>
                                {{-- <td>{{ $biaya->waktu }}</td>
                                <td>{{ $biaya->jarak }}</td> --}}
                                <td>{{ $biaya->titik }}</td>
                                <td>
                                    <form action="{{ route('master.wisata.biaya.destroy', [$wisata->id, $biaya->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let totalBiaya = `{{ number_format($totalBiaya, 0, ',', '.') }}`;
        document.getElementById('total_biaya').textContent = totalBiaya;
    });
</script>
@endsection
