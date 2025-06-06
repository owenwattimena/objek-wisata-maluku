@extends('admin.templates.index')

@section('content')
<div class="container mt-4">
    <h4>Edit Wisata</h4>
    <a href="{{ route('master.wisata.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('master.wisata.update', $wisata->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('admin.master.wisata._form', ['submit' => 'Update', 'wisata' => $wisata])

            </form>
        </div>
    </div>
</div>
@endsection
