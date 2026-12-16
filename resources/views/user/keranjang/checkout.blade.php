
@extends('layout.user')

@section('title', 'Checkout - Rumah Makan Kiara')

@section('content')

<section class="section-top">
    <div class="container text-center">
        <div class="section-top-title">
            <h1>Checkout Pesanan</h1>
            <ul>
                <li><a href="{{ route('user.beranda') }}">Home</a></li>
                <li> / Checkout</li>
            </ul>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">

        <div class="text-center mb-5">
            <h2>Selesaikan Pesanan Kamu</h2>
            <p>Isi data pelanggan dan periksa kembali pesananmu.</p>
        </div>

        <div class="row justify-content-center">

            <div class="col-lg-7">

                <div class="card border-0 shadow-sm p-4">

                    <h4 class="mb-4">Data Pelanggan</h4>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('user.keranjang.prosesCheckout') }}"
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
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nomor WhatsApp</label>
                            <input type="text"
                                name="no_hp"
                                class="form-control"
                                value="{{ old('no_hp') }}"
                                placeholder="08xxxxxxxxxx"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat Pengiriman</label>
                            <textarea name="alamat"
                                class="form-control"
                                rows="3"
                                placeholder="Masukkan alamat lengkap"
                                required>{{ old('alamat') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Catatan Pesanan</label>
                            <textarea name="catatan"
                                class="form-control"
                                rows="2"
                                placeholder="Catatan tambahan (opsional)">{{ old('catatan') }}</textarea>
                        </div>

                        <hr>

                        <h4 class="mb-3">Ringkasan Pesanan</h4>

                        @foreach($items as $item)

                            <div class="d-flex justify-content-between
                                        align-items-center mb-3">

                                <div>
                                    <strong>
                                        {{ $item['buku']->judul }}
                                    </strong>

                                    <small class="d-block text-muted">
                                        {{ $item['jumlah'] }} x
                                        Rp{{ number_format($item['buku']->harga, 0, ',', '.') }}
                                    </small>
                                </div>

                                <strong>
                                    Rp{{ number_format($item['subtotal'], 0, ',', '.') }}
                                </strong>

                            </div>

                        @endforeach

                        <hr>

                        <div class="d-flex justify-content-between mb-4">
                            <h5>Total Pembayaran</h5>

                            <h5 style="color:#95613f;">
                                Rp{{ number_format($total, 0, ',', '.') }}
                            </h5>
                        </div>

                        <button type="submit"
                            class="btn w-100 py-3"
                            style="background:#063525;
                                   color:white;
                                   border-radius:8px;
                                   font-weight:600;">

                            <i class="fa fa-check-circle"></i>
                            Konfirmasi Pesanan

                        </button>

                        <a href="{{ route('user.keranjang.index') }}"
                            class="btn btn-outline-secondary w-100 mt-2">

                            Kembali ke Keranjang

                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>
</section>

@endsection
