<div class="mb-3">
    <label for="nama" class="form-label">Nama Lokasi</label>
    <input type="text" name="nama"
        {{ isset($lokasi) && $lokasi->tipe == 'hotel' ? 'readonly disabled' : '' }}
        class="form-control @error('nama') is-invalid @enderror"
        value="{{ old('nama', $lokasi->nama ?? '') }}"
        placeholder="Contoh: Bandara Pattimura" required>
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
@if (!isset($lokasi) || $lokasi->tipe != 'hotel' )
<div class="mb-3">
    <label for="tipe" class="form-label">Tipe Lokasi</label>
    <select name="tipe"
        {{ isset($lokasi) && $lokasi->tipe != 'umum' ? 'readonly disabled' : '' }}
        class="form-control @error('nama') is-invalid @enderror"
        value="{{ old('nama', $lokasi->nama ?? '') }}"
        placeholder="Contoh: Bandara Pattimura" required>
        @foreach ($tipe as $item)
            
        <option value="{{ $item->nama }}">{{ $item->nama }}</option>
        @endforeach
    </select>
    @error('tipe') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
    
@endif

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="lat" class="form-label">Latitude</label>
        <input type="text" name="lat"
         {{ isset($lokasi) && $lokasi->tipe != 'umum' ? 'readonly disabled' : '' }}
            class="form-control @error('lat') is-invalid @enderror"
            value="{{ old('lat', $lokasi->lat ?? '') }}" required>
        @error('lat') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="lng" class="form-label">Longitude</label>
        <input type="text" name="lng"
        {{ isset($lokasi) && $lokasi->tipe != 'umum' ? 'readonly disabled' : '' }}
            class="form-control @error('lng') is-invalid @enderror"
            value="{{ old('lng', $lokasi->lng ?? '') }}" required>
        @error('lng') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
@if(!isset($lokasi) || $lokasi->tipe == 'umum' )
<button type="submit" class="btn btn-success">{{ $submit }}</button>
@endif
