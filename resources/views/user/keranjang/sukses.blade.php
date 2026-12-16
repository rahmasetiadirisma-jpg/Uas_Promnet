
@extends('layout.user')

@section('title', 'Pesanan Berhasil - Rumah Makan Kiara')

@section('content')

<section class="section-top">
    <div class="container text-center">
        <div class="section-top-title">
            <h1>Konfirmasi Pesanan</h1>
            <ul>
                <li><a href="{{ route('user.beranda') }}">Home</a></li>
                <li> / Pesanan Berhasil</li>
            </ul>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-7">

                <div class="card border-0 shadow-sm p-4 p-md-5">

                    <div class="text-center mb-4">

                        <i class="fa fa-check-circle"
                           style="font-size:75px;color:#198754;"></i>

                        <h2 class="mt-3">Pesanan Berhasil!</h2>

                        <p class="text-muted">
                            Terima kasih telah memesan di Rumah Makan Kiara.
                            Pesanan kamu berhasil kami terima.
                        </p>

                    </div>

                    <div class="p-3 mb-4"
                         style="background:#f5eee4;border-radius:10px;">

                        <div class="d-flex justify-content-between mb-2">
                            <span>Kode Pesanan</span>
                            <strong>{{ $pesanan['kode_pesanan'] }}</strong>
                        </div>

                        <div class="d-flex justify-content-between">
                            <span>Nama Pelanggan</span>
                            <strong>{{ $pesanan['nama_pelanggan'] }}</strong>
                        </div>

                    </div>

                    <h4 class="mb-3">Detail Pesanan</h4>

                    @foreach($pesanan['items'] as $item)

                        <div class="d-flex justify-content-between mb-3">

                            <div>
                                <strong>{{ $item['nama_menu'] }}</strong>

                                <small class="d-block text-muted">
                                    {{ $item['jumlah'] }} x
                                    Rp{{ number_format($item['harga_satuan'], 0, ',', '.') }}
                                </small>
                            </div>

                            <strong>
                                Rp{{ number_format($item['subtotal'], 0, ',', '.') }}
                            </strong>

                        </div>

                    @endforeach

                    <hr>

                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total Pembayaran</strong>

                        <strong style="color:#95613f;font-size:21px;">
                            Rp{{ number_format($pesanan['total'], 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="alert alert-warning text-center">
                        <strong>Status: Menunggu</strong>
                        <br>
                        <small>Pesanan telah tercatat di sistem.</small>
                    </div>

                    <a href="{{ route('user.katalog-buku') }}"
                       class="btn w-100 py-3"
                       style="background:#063525;color:white;border-radius:8px;">

                        <i class="fa fa-cutlery"></i>
                        Kembali ke Menu

                    </a>

                </div>

            </div>
        </div>

    </div>
</section>

@endsection
