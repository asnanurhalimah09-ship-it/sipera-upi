<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="nama_ruang" class="form-label">Nama Ruang</label>
        <input type="text" id="nama_ruang" name="nama_ruang" value="{{ old('nama_ruang', $ruang->nama_ruang) }}"
            class="form-control @error('nama_ruang') is-invalid @enderror">
        @error('nama_ruang')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="kategori_id" class="form-label">Kategori</label>
        <select id="kategori_id" name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror">
            <option value="">-- Pilih kategori --</option>
            @foreach ($kategori as $item)
                <option value="{{ $item->id }}" @selected(old('kategori_id', $ruang->kategori_id) == $item->id)>
                    {{ $item->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="lokasi" class="form-label">Lokasi</label>
        <input type="text" id="lokasi" name="lokasi" value="{{ old('lokasi', $ruang->lokasi) }}"
            class="form-control @error('lokasi') is-invalid @enderror">
        @error('lokasi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="fasilitas" class="form-label">Fasilitas</label>
        <input type="text" id="fasilitas" name="fasilitas" value="{{ old('fasilitas', $ruang->fasilitas) }}"
            class="form-control @error('fasilitas') is-invalid @enderror">
        @error('fasilitas')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="kapasitas" class="form-label">Kapasitas (orang)</label>
        <input type="number" id="kapasitas" name="kapasitas" min="1" value="{{ old('kapasitas', $ruang->kapasitas) }}"
            class="form-control @error('kapasitas') is-invalid @enderror">
        @error('kapasitas')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="sisa_sesi" class="form-label">Status Ketersediaan</label>
        <select id="sisa_sesi" name="sisa_sesi" class="form-select @error('sisa_sesi') is-invalid @enderror">
            <option value="1" @selected((int) old('sisa_sesi', $ruang->sisa_sesi ?? 1) === 1)>
                Tersedia (sisa sesi 1)
            </option>
            <option value="0" @selected((int) old('sisa_sesi', $ruang->sisa_sesi ?? 1) === 0)>
                Penuh (sisa sesi 0)
            </option>
        </select>
        @error('sisa_sesi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="foto" class="form-label">Foto Ruang (opsional, JPG/PNG maks 2 MB)</label>
        <input type="file" id="foto" name="foto" accept="image/png,image/jpeg"
            class="form-control @error('foto') is-invalid @enderror">
        @error('foto')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($ruang->exists)
            <img src="{{ $ruang->foto_url }}" alt="Foto {{ $ruang->nama_ruang }}"
                class="img-thumbnail mt-2" style="max-height: 120px;">
        @endif
    </div>
</div>