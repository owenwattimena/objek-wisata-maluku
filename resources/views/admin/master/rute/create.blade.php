@extends('admin.templates.index')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Tambah Rute Transportasi</h4>
        <a href="{{ route('master.rute.index') }}" class="btn btn-secondary mb-3">← Kembali</a>
    </div>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('master.rute.store') }}" method="POST">
                @csrf
                @include('admin.master.rute._form', ['submit' => 'Simpan'])
            </form>
        </div>
    </div>
</div>
@endsection
