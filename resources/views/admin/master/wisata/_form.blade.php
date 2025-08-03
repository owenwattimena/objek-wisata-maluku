<div class="mb-3">
    <label for="kategori_id" class="form-label">Kategori</label>
    <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror">
        <option disabled selected>-- Pilih Kategori --</option>
        @foreach($kategori as $item)
        <option value="{{ $item->id }}" {{ old('kategori_id', $wisata->kategori_id ?? '') == $item->id ? 'selected' : '' }}>
            {{ $item->nama }}
        </option>
        @endforeach
    </select>
    @error('kategori_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="nama" class="form-label">Nama Wisata</label>
    <input required type="text" name="nama" placeholder="Contoh: Allang Asaude" value="{{ old('nama', $wisata->nama ?? '') }}" class="form-control @error('nama') is-invalid @enderror">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="lokasi" class="form-label">Lokasi</label>
    <input required type="text" name="lokasi" placeholder="Contoh: Kecamatan Leihitu Barat, Kabupaten Maluku Tengah, Provinsi Maluku, Indonesia." value="{{ old('lokasi', $wisata->lokasi ?? '') }}" class="form-control @error('lokasi') is-invalid @enderror">
    @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea required name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $wisata->deskripsi ?? '') }}</textarea>
    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

{{-- <div class="row">
    <div class="col-md-6 mb-3">
        <label for="biaya" class="form-label">Biaya (Rp)</label>
        <input required type="number" name="biaya" value="{{ old('biaya', $wisata->biaya ?? '') }}" class="form-control @error('biaya') is-invalid @enderror">
        @error('biaya') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="durasi" class="form-label">Durasi (jam)</label>
        <input required type="number" step="0.1" name="durasi" value="{{ old('durasi', $wisata->durasi ?? '') }}" class="form-control @error('durasi') is-invalid @enderror">
        @error('durasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div> --}}

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="lat" class="form-label">Latitude</label>
        <input required type="text" name="lat" value="{{ old('lat', $wisata->lat ?? '') }}" class="form-control @error('lat') is-invalid @enderror">
        @error('lat') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="lng" class="form-label">Longitude</label>
        <input required type="text" name="lng" value="{{ old('lng', $wisata->lng ?? '') }}" class="form-control @error('lng') is-invalid @enderror">
        @error('lng') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label for="gambar" class="form-label">Gambar</label>
    <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror">
    @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    @if(isset($wisata->gambar))
    <img src="{{ asset('storage/' . $wisata->gambar) }}" class="img-thumbnail mt-2" width="200">
    @endif
</div>

<button class="btn btn-success">{{ $submit }}</button>
