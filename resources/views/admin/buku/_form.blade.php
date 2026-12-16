
<div class="row g-3 mb-4">

    <div class="col-md-6">
        <label class="form-label">Nama Menu</label>
        <input type="text" name="judul"
               value="{{ old('judul', $buku->judul) }}"
               class="form-control @error('judul') is-invalid @enderror"
               required>
        @error('judul')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Kategori Menu</label>
        <select name="kategori_id" class="form-select" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach ($kategori as $item)
                <option value="{{ $item->id }}"
                    @selected(old('kategori_id', $buku->kategori_id) == $item->id)>
                    {{ $item->nama_kategori }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" name="harga" min="0"
               value="{{ old('harga', $buku->harga) }}"
               class="form-control" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" min="0"
               value="{{ old('stok', $buku->stok) }}"
               class="form-control" required>
    </div>

    <div class="col-12">
        <label class="form-label">Deskripsi Menu</label>
        <textarea name="deskripsi" class="form-control"
                  rows="4">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
    </div>

    <div class="col-12">
        <label class="form-label">Foto Menu</label>
        <input type="file" name="cover"
               class="form-control"
               accept="image/*">
        @error('cover')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

</div>
