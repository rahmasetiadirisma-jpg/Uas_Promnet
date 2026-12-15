<div class="row g-3 mb-4">

    <div class="col-md-6">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="judul"
            value="{{ old('judul', $buku->judul) }}"
            class="form-control @error('judul') is-invalid @enderror">

        @error('judul')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Kategori Makanan</label>
        <select name="kategori_id" class="form-select">
            <option value="">-- Pilih kategori --</option>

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
            class="form-control">
    </div>

    <div class="col-md-6">
        <label class="form-label">Stok Produk</label>
        <input type="number" name="stok" min="0"
            value="{{ old('stok', $buku->stok) }}"
            class="form-control">
    </div>

    <div class="col-12">
        <label class="form-label">Deskripsi Produk</label>
        <textarea name="deskripsi" class="form-control"
            rows="3">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
    </div>

    <div class="col-12">
        <label class="form-label">Foto Produk</label>
        <input type="file" name="cover"
            accept="image/jpeg,image/png,image/webp"
            class="form-control">
        <small class="text-muted">Format JPG, PNG, WEBP. Maksimal 2 MB.</small>
    </div>

</div>