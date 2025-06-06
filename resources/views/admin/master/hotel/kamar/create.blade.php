@extends('admin.templates.index')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Tambah Kamar untuk {{ $hotel->nama }}</h4>
        <a href="{{ route('master.hotel.kamar.index', $hotel->id) }}" class="btn btn-secondary mb-3">← Kembali</a>
    </div>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('master.hotel.kamar.store', $hotel->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.master.hotel.kamar._form', ['submit' => 'Simpan'])
            </form>
        </div>
    </div>
</div>
@endsection
