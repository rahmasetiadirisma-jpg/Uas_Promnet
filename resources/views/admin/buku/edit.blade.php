
@extends('layout.admin')

@section('title', 'Edit Menu')
@section('subtitle', 'Perbarui informasi menu Rumah Makan Kiara')

@section('content')

<div class="text-start">

    <form action="{{ route('admin.buku.update', $buku->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="row g-3 mb-4">

            <div class="col-md-6">
                <label class="form-label">Nama Menu</label>
                <input type="text" name="judul"
                    value="{{ old('judul', $buku->judul) }}"
                    class="form-control @error('judul') is-invalid @enderror">
                @error('judul')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Kategori Menu</label>
                <select name="kategori_id"
                    class="form-select @error('kategori_id') is-invalid @enderror">

                    <option value="">-- Pilih Kategori --</option>

                    @foreach($kategori as $item)
                        <option value="{{ $item->id }}"
                            @selected(old('kategori_id', $buku->kategori_id) == $item->id)>
                            {{ $item->nama_kategori }}
                        </option>
                    @endforeach

                </select>
                @error('kategori_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="harga" min="0"
                    value="{{ old('harga', $buku->harga) }}"
                    class="form-control @error('harga') is-invalid @enderror">
                @error('harga')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" min="0"
                    value="{{ old('stok', $buku->stok) }}"
                    class="form-control @error('stok') is-invalid @enderror">
                @error('stok')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Deskripsi Menu</label>
                <textarea name="deskripsi" rows="4"
                    class="form-control">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label">Foto Menu</label>

                @if($buku->cover)
                    <div class="mb-3">
                        <img src="{{ asset('storage/'.$buku->cover) }}"
                            width="120" height="120"
                            style="object-fit:cover;border-radius:10px;">
                        <p class="text-muted mt-2">Foto saat ini</p>
                    </div>
                @endif

                <input type="file" name="cover"
                    class="form-control @error('cover') is-invalid @enderror"
                    accept="image/*">

                @error('cover')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti foto.
                    Maksimal 5 MB.
                </small>
            </div>

        </div>

        <div class="d-flex gap-2">

            <button type="submit" class="btn-custom btn-custom-primary">
                <i class="bi bi-check-lg"></i> Simpan Perubahan
            </button>

            <a href="{{ route('admin.buku.index') }}"
                class="btn-custom btn-custom-secondary">
                Batal
            </a>

        </div>

    </form>

</div>

@endsection
