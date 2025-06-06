@extends('admin.templates.index')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4>Tambah Wisata</h4>
        <a href="{{ route('master.wisata.index') }}" class="btn btn-secondary mb-3">← Kembali</a>
    </div>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('master.wisata.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @include('admin.master.wisata._form', ['submit' => 'Simpan'])

            </form>
        </div>
    </div>
</div>
@endsection
