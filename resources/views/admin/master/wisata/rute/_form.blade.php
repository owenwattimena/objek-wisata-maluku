<input type="hidden" name="wisata_id" value="{{ $wisata->id }}">

<div class="mb-3" id="lokasi_umum_wrapper">
    <label for="lokasi_umum_id" class="form-label">Pilih Lokasi Umum</label>
    <select name="lokasi_umum_id" id="lokasi_umum_id" class="form-select">
        <option value="">-- Pilih Lokasi Umum --</option>
        @foreach($lokasiUmum as $lokasi)
            <option value="{{ $lokasi->id }}">{{ ucfirst($lokasi->tipe) }} - {{ $lokasi->nama }}</option>
        @endforeach
    </select>
</div>


<div class="mb-3" id="biaya_wrapper">
    <label for="biaya" class="form-label">Biaya</label>
    <input type="number" step="0.01" class="form-control" name="biaya" id="biaya">
</div>

<div class="mb-3">
    <label for="keterangan" class="form-label">Keterangan</label>
    <input type="text" class="form-control" name="keterangan" id="keterangan">
</div>

<div class="mb-3">
    <label for="urutan" class="form-label">Urutan / Rute ke-</label>
    <input type="number" class="form-control" name="urutan" id="urutan" value="{{ old('urutan', $nextUrutan ?? 1) }}" required>
</div>
<div class="mb-3">
    <label for="titik" class="form-label">Titik</label>
    <select class="form-control" name="titik" id="titik" required>
        <option value="luar">Luar</option>
        <option value="dalam_kota">Dalam Kota</option>
        <option value="passo">Passo</option>
    </select>
</div>

<button class="btn btn-primary" type="submit">Simpan</button>
<a href="{{ route('master.wisata.biaya', $wisata->id) }}" class="btn btn-secondary">Kembali</a>
