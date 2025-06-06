<div class="mb-3">
    <label for="tipe_kamar" class="form-label">Tipe Kamar</label>
    <input type="text" name="tipe_kamar"
        class="form-control @error('tipe_kamar') is-invalid @enderror"
        value="{{ old('tipe_kamar', $kamar->tipe_kamar ?? '') }}"
        placeholder="Contoh: Deluxe King" required>
    @error('tipe_kamar') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="harga_per_malam" class="form-label">Harga per Malam (Rp)</label>
    <input type="number" name="harga_per_malam"
        class="form-control @error('harga_per_malam') is-invalid @enderror"
        value="{{ old('harga_per_malam', $kamar->harga_per_malam ?? '') }}"
        placeholder="Contoh: 750000" required>
    @error('harga_per_malam') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="gambar" class="form-label">Gambar Kamar</label>
    <input type="file" name="gambar"
        class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
    @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror

    @if(isset($kamar->gambar))
        <img src="{{ asset('storage/' . $kamar->gambar) }}" class="img-thumbnail mt-2" width="200">
    @endif
</div>

<div class="mb-3">
    <label class="form-label">Fasilitas Kamar</label>
    <div class="row">
        @foreach($fasilitasKamar as $fasilitas)
        <div class="col-md-4">
            <div class="form-check">
                <input
                    class="form-check-input"
                    type="checkbox"
                    name="fasilitas[]"
                    value="{{ $fasilitas->id }}"
                    id="fasilitas-{{ $fasilitas->id }}"
                    {{ (isset($kamar) && $kamar->fasilitas->contains($fasilitas->id)) ? 'checked' : '' }}
                >
                <label class="form-check-label" for="fasilitas-{{ $fasilitas->id }}">
                    <i class="fa-solid fa-{{ $fasilitas->icon }}"></i> {{ $fasilitas->nama }}
                </label>
            </div>
        </div>
        @endforeach
    </div>
</div>


<button type="submit" class="btn btn-success">{{ $submit }}</button>
