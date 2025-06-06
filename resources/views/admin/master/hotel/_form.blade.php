<div class="mb-3">
    <label for="nama" class="form-label">Nama Hotel</label>
    <input type="text" name="nama"
        value="{{ old('nama', $hotel->nama ?? '') }}"
        class="form-control @error('nama') is-invalid @enderror"
        placeholder="Contoh: Hotel Santika Premiere Ambon"
        required>
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="alamat" class="form-label">Alamat</label>
    <textarea name="alamat" rows="2"
        class="form-control @error('alamat') is-invalid @enderror"
        placeholder="Masukkan alamat lengkap hotel" required>{{ old('alamat', $hotel->alamat ?? '') }}</textarea>
    @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="lat" class="form-label">Latitude</label>
        <input type="text" name="lat"
            value="{{ old('lat', $hotel->lat ?? '') }}"
            class="form-control @error('lat') is-invalid @enderror"
            placeholder="-3.710450"
            required>
        @error('lat') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="lng" class="form-label">Longitude</label>
        <input type="text" name="lng"
            value="{{ old('lng', $hotel->lng ?? '') }}"
            class="form-control @error('lng') is-invalid @enderror"
            placeholder="128.174320"
            required>
        @error('lng') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label for="biaya_per_malam" class="form-label">Biaya per Malam (Rp)</label>
    <input type="number" name="biaya_per_malam"
        value="{{ old('biaya_per_malam', $hotel->biaya_per_malam ?? '') }}"
        class="form-control @error('biaya_per_malam') is-invalid @enderror"
        placeholder="Contoh: 750000"
        required>
    @error('biaya_per_malam') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="rating" class="form-label">Rating</label>
        <input type="number" step="0.1" name="rating"
            value="{{ old('rating', $hotel->rating ?? '') }}"
            class="form-control @error('rating') is-invalid @enderror"
            placeholder="Contoh: 4.5"
            required>
        @error('rating') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="jumlah_ulasan" class="form-label">Jumlah Ulasan</label>
        <input type="number" name="jumlah_ulasan"
            value="{{ old('jumlah_ulasan', $hotel->jumlah_ulasan ?? '') }}"
            class="form-control @error('jumlah_ulasan') is-invalid @enderror"
            placeholder="Contoh: 1250"
            required>
        @error('jumlah_ulasan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label for="kelas_hotel" class="form-label">Kelas Hotel</label>
    <input type="text" name="kelas_hotel"
        value="{{ old('kelas_hotel', $hotel->kelas_hotel ?? '') }}"
        class="form-control @error('kelas_hotel') is-invalid @enderror"
        placeholder="Contoh: Hotel Bintang 4">
    @error('kelas_hotel') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="nomor_telepon" class="form-label">Nomor Telepon</label>
    <input type="text" name="nomor_telepon"
        value="{{ old('nomor_telepon', $hotel->nomor_telepon ?? '') }}"
        class="form-control @error('nomor_telepon') is-invalid @enderror"
        placeholder="Contoh: 0911-123456">
    @error('nomor_telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="google_maps_url" class="form-label">Google Maps URL</label>
    <input type="url" name="google_maps_url"
        value="{{ old('google_maps_url', $hotel->google_maps_url ?? '') }}"
        class="form-control @error('google_maps_url') is-invalid @enderror"
        placeholder="Contoh: https://maps.google.com/....">
    @error('google_maps_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="gambar" class="form-label">Gambar Hotel</label>
    <input type="file" name="gambar"
        class="form-control @error('gambar') is-invalid @enderror"
        accept="image/*">
    @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    @if(isset($hotel->gambar))
        <img src="{{ asset('storage/' . $hotel->gambar) }}" class="img-thumbnail mt-2" width="200">
    @endif
</div>

<div class="mb-3">
    <label class="form-label">Fasilitas Hotel</label>
    <div class="row">
        @foreach($fasilitasHotel as $fasilitas)
        <div class="col-md-4">
            <div class="form-check">
                <input
                    class="form-check-input"
                    type="checkbox"
                    name="fasilitas[]"
                    value="{{ $fasilitas->id }}"
                    id="fasilitas-{{ $fasilitas->id }}"
                    {{ (isset($hotel) && $hotel->fasilitas->contains($fasilitas->id)) ? 'checked' : '' }}
                >
                <label class="form-check-label" for="fasilitas-{{ $fasilitas->id }}">
                    <i class="fa-solid fa-{{ $fasilitas->icon }}"></i> {{ $fasilitas->nama }}
                </label>
            </div>
        </div>
        @endforeach
    </div>
</div>


<button class="btn btn-success">{{ $submit }}</button>
