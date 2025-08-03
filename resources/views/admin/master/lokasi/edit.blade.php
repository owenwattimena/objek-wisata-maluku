@extends('admin.templates.index')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4>Edit Lokasi: {{ $lokasi->nama }}</h4>
        <a href="{{ route('master.lokasi.index') }}" class="btn btn-secondary mb-3">← Kembali</a>
    </div>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('master.lokasi.update', $lokasi->id) }}" method="POST">
                @csrf @method('PUT')
                @include('admin.master.lokasi._form', ['submit' => 'Update', 'lokasi' => $lokasi, 'tipe' => $tipe ?? []])
            </form>
        </div>
    </div>
</div>
@endsection
