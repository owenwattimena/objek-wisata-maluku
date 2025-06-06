@extends('admin.templates.index')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Edit Fasilitas</h4>
        <a href="{{ route('referensi.fasilitas.index') }}" class="btn btn-secondary">← Kembali</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('referensi.fasilitas.update', $fasilitas->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Fasilitas</label>
                    <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $fasilitas->nama) }}" placeholder="Contoh: Kolam Berenang, Wifi, Sarapan">
                    @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="icon" class="form-label">Icon</label>
                    <input type="text" class="form-control @error('icon') is-invalid @enderror" id="icon" name="icon" value="{{ old('icon', $fasilitas->icon) }}" placeholder="Contoh: house, circle-user, image">
                    @error('icon')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="tipe" class="form-label">Tipe</label>
                    <div class="form-check">
                        <input class="form-check-input" readonly disabled id="hotel" type="radio" name="tipe" value="hotel" {{ old('tipe', $fasilitas->tipe) == 'hotel' ? 'checked' : '' }}>
                        <label class="form-check-label" for="hotel">Hotel</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" readonly disabled id="kamar" type="radio" name="tipe" value="kamar" {{ old('tipe', $fasilitas->tipe) == 'kamar' ? 'checked' : '' }}>
                        <label class="form-check-label" for="kamar">Kamar</label>
                    </div>
                    @error('icon')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Simpan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
