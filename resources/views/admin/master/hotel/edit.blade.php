@extends('admin.templates.index')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4>Edit Hotel</h4>
        <a href="{{ route('master.hotel.index') }}" class="btn btn-secondary mb-3">← Kembali</a>
    </div>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('master.hotel.update', $hotel->id) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')

                @include('admin.master.hotel._form', ['submit' => 'Update', 'hotel' => $hotel])

            </form>
        </div>
    </div>
</div>
@endsection
