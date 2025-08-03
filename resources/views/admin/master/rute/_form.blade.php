<div class="mb-3">
    <label for="asal_id" class="form-label">Asal</label>
    <select name="asal_id" class="form-select @error('asal_id') is-invalid @enderror" required>
        <option disabled selected>-- Pilih Lokasi Asal --</option>
        @foreach($lokasi as $l)
            <option value="{{ $l->id }}" {{ old('asal_id', $rute->asal_id ?? '') == $l->id ? 'selected' : '' }} {{ $l->nama == request('asal') ? 'selected' : '' }}>
                {{ ucfirst($l->tipe) }} - {{ $l->nama }}
            </option>
        @endforeach
    </select>
    @error('asal_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="tujuan_id" class="form-label">Tujuan</label>
    <select name="tujuan_id" class="form-select @error('tujuan_id') is-invalid @enderror" required>
        <option disabled selected>-- Pilih Lokasi Tujuan --</option>
        @foreach($lokasi as $l)
            <option value="{{ $l->id }}" {{ old('tujuan_id', $rute->tujuan_id ?? '') == $l->id ? 'selected' : '' }} {{ $l->nama == request('tujuan') ? 'selected' : '' }}>
                {{ ucfirst($l->tipe) }} - {{ $l->nama }}
            </option>
        @endforeach
    </select>
    @error('tujuan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

{{-- <div class="mb-3">
    <label for="transportasi_id" class="form-label">Jenis Transportasi</label>
    <select name="transportasi_id" class="form-select @error('transportasi_id') is-invalid @enderror" required>
        <option disabled selected>-- Pilih Jenis Transportasi --</option>
        @foreach($transportasi as $t)
            <option value="{{ $t->id }}" {{ old('transportasi_id', $rute->transportasi_id ?? '') == $t->id ? 'selected' : '' }}>
                {{ $t->nama }}
            </option>
        @endforeach
    </select>
    @error('transportasi_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div> --}}

<div class="row">
    {{-- <div class="col-md-4 mb-3">
        <label for="biaya" class="form-label">Biaya (Rp)</label>
        <input type="number" name="biaya" value="{{ old('biaya', $rute->biaya ?? '') }}"
            class="form-control @error('biaya') is-invalid @enderror" required>
        @error('biaya') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div> --}}
    <div class="col-md-4 mb-3">
        <label for="waktu" class="form-label">Waktu (menit)</label>
        <input type="number" name="waktu" value="{{ old('waktu', $rute->waktu ?? '') }}"
            class="form-control @error('waktu') is-invalid @enderror" required>
        @error('waktu') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label for="jarak" class="form-label">Jarak (km)</label>
        <input type="number" step="0.1" name="jarak" value="{{ old('jarak', $rute->jarak ?? '') }}"
            class="form-control @error('jarak') is-invalid @enderror" required>
        @error('jarak') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<button type="submit" class="btn btn-success">{{ $submit }}</button>
