@extends('admin.templates.index')

@section('content')
<div class="container mt-4">
    <h4>Edit Kamar - {{ $kamar->tipe_kamar }}</h4>
    <a href="{{ route('master.hotel.kamar.index', $hotel->id) }}" class="btn btn-secondary mb-3">← Kembali</a>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('master.hotel.kamar.update', [$hotel->id, $kamar->id]) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                @include('admin.master.hotel.kamar._form', ['submit' => 'Update', 'kamar' => $kamar])
            </form>
        </div>
    </div>
</div>
@endsection
