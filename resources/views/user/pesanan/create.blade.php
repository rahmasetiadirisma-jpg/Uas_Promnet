
@extends('layout.user')

@section('title', 'Checkout - Rumah Makan Kiara')

@section('content')

<section class="section-top">
    <div class="container">
        <div class="col-lg-10 offset-lg-1 text-center">
            <div class="section-top-title">
                <h1>Checkout Pesanan</h1>
                <ul>
                    <li><a href="{{ route('user.beranda') }}">Home</a></li>
                    <li> / Checkout</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-7">

                <div class="card shadow-sm border-0 p-4">

                    <h3 class="mb-4">Data Pemesanan</h3>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            Periksa kembali data pemesanan kamu.
                        </div>
                    @endif

                    <form action="{{ route('user.pesanan.store', $buku->id) }}"
                          method="POST">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Pelanggan</label>
                            <input type="text"
                                   name="nama_pelanggan"
                                   class="form-control"
                                   value="{{ old('nama_pelanggan') }}"
                                   placeholder="Masukkan nama lengkap"
                                   required>
                            @error('nama_pelanggan')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor WhatsApp</label>
                            <input type="text"
                                   name="no_hp"
                                   class="form-control"
                                   value="{{ old('no_hp') }}"
                                   placeholder="08xxxxxxxxxx"
                                   required>
                            @error('no_hp')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat Pengiriman</label>
                            <textarea name="alamat"
                                      class="form-control"
                                      rows="3"
                                      placeholder="Masukkan alamat lengkap"
                                      required>{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan Pesanan</label>
                            <textarea name="catatan"
                                      class="form-control"
                                      rows="2"
                                      placeholder="Catatan tambahan (opsional)">{{ old('catatan') }}</textarea>
                        </div>

                        <hr>

                        <h4 class="mb-3">Menu yang Dipesan</h4>

                        <div class="d-flex align-items-center gap-3 mb-3">

                            @if($buku->cover)
                                <img src="{{ asset('storage/'.$buku->cover) }}"
                                     width="100"
                                     height="100"
                                     style="object-fit:cover;border-radius:10px;">
                            @endif

                            <div>
                                <h5>{{ $buku->judul }}</h5>
                                <p class="text-muted mb-1">
                                    {{ $buku->kategori?->nama_kategori }}
                                </p>
                                <strong>
                                    Rp{{ number_format($buku->harga, 0, ',', '.') }}
                                </strong>
                            </div>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jumlah Pesanan</label>

                            <input type="number"
                                   name="jumlah"
                                   id="jumlah"
                                   class="form-control"
                                   value="{{ old('jumlah', 1) }}"
                                   min="1"
                                   max="{{ $buku->stok }}"
                                   required>

                            <small class="text-muted">
                                Stok tersedia: {{ $buku->stok }}
                            </small>

                            @error('jumlah')
                                <small class="text-danger d-block">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>

                        <div class="p-3 mb-4"
                             style="background:#f8f4ed;border-radius:10px;">

                            <div class="d-flex justify-content-between">
                                <span>Harga Satuan</span>
                                <strong>
                                    Rp{{ number_format($buku->harga, 0, ',', '.') }}
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between mt-2">
                                <span>Total Pembayaran</span>
                                <strong id="total-harga" style="color:#95613f;">
                                    Rp{{ number_format($buku->harga, 0, ',', '.') }}
                                </strong>
                            </div>

                        </div>

                        <button type="submit"
                                class="btn btn-dark w-100 py-3">
                            <i class="fa fa-shopping-cart"></i>
                            Buat Pesanan
                        </button>

                        <a href="{{ route('user.katalog-buku') }}"
                           class="btn btn-outline-secondary w-100 mt-2">
                            Kembali ke Menu
                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>
</section>

@endsection

@push('scripts')
<script>
    const hargaSatuan = {{ (int) $buku->harga }};
    const inputJumlah = document.getElementById('jumlah');
    const totalHarga = document.getElementById('total-harga');

    function hitungTotal() {
        let jumlah = parseInt(inputJumlah.value) || 0;
        let total = hargaSatuan * jumlah;

        totalHarga.textContent = 'Rp' +
            total.toLocaleString('id-ID');
    }

    inputJumlah.addEventListener('input', hitungTotal);
    hitungTotal();
</script>
@endpush
