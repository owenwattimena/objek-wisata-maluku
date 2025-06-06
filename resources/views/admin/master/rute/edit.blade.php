@extends('admin.templates.index')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Edit Rute Transportasi</h4>
        <a href="{{ route('master.rute.index') }}" class="btn btn-secondary mb-3">← Kembali ke Daftar Rute</a>
    </div>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('master.rute.update', $rute->id) }}" method="POST">
                @csrf
                @method('PUT')
                @include('admin.master.rute._form', [
                'submit' => 'Update',
                'rute' => $rute,
                'lokasi' => $lokasi,
                'transportasi' => $transportasi
                ])
            </form>
        </div>
    </div>
</div>
@endsection
