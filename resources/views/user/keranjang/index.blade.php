@extends('layout.user')

@section('title', 'Keranjang Belanja - Rumah Makan Kiara')

@section('content')

<section class="section-top">
    <div class="container">
        <div class="col-lg-10 offset-lg-1 text-center">
            <div class="section-top-title">
                <h1>Keranjang Belanja</h1>
                <ul>
                    <li><a href="{{ route('user.beranda') }}">Home</a></li>
                    <li> / Keranjang</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">

        <div class="text-center mb-5">
            <h2>Pesanan Kamu</h2>
            <p>Periksa kembali menu sebelum melanjutkan pemesanan.</p>
        </div>

        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif

        @if(count($items) > 0)

        <div class="row">

            <!-- DAFTAR MENU -->
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm p-3">

                    <div class="table-responsive">

                        <table class="table align-middle">

                            <thead>
                                <tr>
                                    <th>Menu</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($items as $item)

                                <tr class="baris-keranjang">

                                    <!-- FOTO DAN NAMA -->
                                    <td>
                                        <div class="d-flex align-items-center gap-2">

                                            @if($item['buku']->cover)
                                            <img
                                                src="{{ asset('storage/'.$item['buku']->cover) }}"
                                                width="65"
                                                height="65"
                                                style="object-fit:cover;border-radius:8px;">
                                            @else
                                            <div style="width:65px;height:65px;
                                                    background:#f5eee4;
                                                    display:flex;
                                                    align-items:center;
                                                    justify-content:center;
                                                    border-radius:8px;">
                                                <i class="fa fa-cutlery"
                                                    style="color:#95613f;"></i>
                                            </div>
                                            @endif

                                            <div>
                                                <strong>
                                                    {{ $item['buku']->judul }}
                                                </strong>

                                                <small class="d-block text-muted">
                                                    {{ $item['buku']->kategori?->nama_kategori ?? 'Menu' }}
                                                </small>
                                            </div>

                                        </div>
                                    </td>

                                    <!-- HARGA SATUAN -->
                                    <td class="harga-satuan"
                                        data-harga="{{ (int) $item['buku']->harga }}">

                                        Rp{{ number_format($item['buku']->harga, 0, ',', '.') }}

                                    </td>

                                    <!-- JUMLAH -->
                                    <td>
                                        <form
                                            action="{{ route('user.keranjang.update', $item['buku']->id) }}"
                                            method="POST"
                                            class="d-flex align-items-center gap-1">

                                            @csrf
                                            @method('PATCH')

                                            <input
                                                type="number"
                                                name="jumlah"
                                                value="{{ $item['jumlah'] }}"
                                                min="1"
                                                max="{{ $item['buku']->stok }}"
                                                class="form-control jumlah-keranjang"
                                                style="width:70px;"
                                                required>

                                            <button type="submit"
                                                class="btn btn-sm btn-outline-success"
                                                title="Simpan perubahan jumlah">
                                                <i class="fa fa-refresh"></i> Update
                                            </button>
                                            <small class="text-muted">
                                                Klik Update untuk menyimpan jumlah.
                                            </small>
                                        </form>
                                    </td>

                                    <!-- SUBTOTAL -->
                                    <td>
                                        <strong class="subtotal-item">
                                            Rp{{ number_format($item['subtotal'], 0, ',', '.') }}
                                        </strong>
                                    </td>

                                    <!-- HAPUS -->
                                    <td>
                                        <form
                                            action="{{ route('user.keranjang.hapus', $item['buku']->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Hapus menu ini dari keranjang?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="btn btn-sm btn-outline-danger">
                                                <i class="fa fa-trash"></i>
                                            </button>

                                        </form>
                                    </td>

                                </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

                <a href="{{ route('user.katalog-buku') }}"
                    class="btn btn-outline-secondary mt-3">
                    <i class="fa fa-arrow-left"></i>
                    Kembali ke Menu
                </a>

            </div>

            <!-- RINGKASAN BELANJA -->
            <div class="col-lg-4 mt-4 mt-lg-0">

                <div class="card border-0 shadow-sm p-4">

                    <h4 class="mb-4">Ringkasan Belanja</h4>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Total Item</span>
                        <strong>{{ count($items) }} menu</strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-4">
                        <strong>Total Harga</strong>

                        <strong id="total-keranjang"
                            style="color:#95613f;font-size:20px;"
                            data-total="{{ $total }}">

                            Rp{{ number_format($total, 0, ',', '.') }}

                        </strong>
                    </div>

                    <a href="{{ route('user.keranjang.checkout') }}"
                        class="btn w-100 py-3"
                        style="background:#063525;
                               color:white;
                               border-radius:8px;
                               font-weight:600;
                               text-align:center;">

                        <i class="fa fa-shopping-bag"></i>
                        Lanjut Checkout

                    </a>

                </div>

            </div>

        </div>

        @else

        <!-- KERANJANG KOSONG -->
        <div class="card border-0 shadow-sm text-center p-5">

            <i class="fa fa-shopping-cart"
                style="font-size:65px;color:#b77d54;"></i>

            <h3 class="mt-4">Keranjang Kamu Masih Kosong</h3>

            <p class="text-muted">
                Yuk, pilih makanan dan minuman favoritmu
                dari Rumah Makan Kiara.
            </p>

            <div>
                <a href="{{ route('user.katalog-buku') }}"
                    class="btn btn-dark px-4 py-3">
                    <i class="fa fa-cutlery"></i>
                    Lihat Menu
                </a>
            </div>

        </div>

        @endif

    </div>
</section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        const rows = document.querySelectorAll('.baris-keranjang');
        const totalElement = document.getElementById('total-keranjang');

        function formatRupiah(angka) {
            return 'Rp' + angka.toLocaleString('id-ID');
        }

        function hitungTotal() {

            let total = 0;

            rows.forEach(function(row) {

                const hargaElement = row.querySelector('.harga-satuan');
                const input = row.querySelector('.jumlah-keranjang');
                const subtotalElement = row.querySelector('.subtotal-item');

                const harga = Number(hargaElement.dataset.harga);
                const jumlah = Math.max(
                    1,
                    Math.min(
                        parseInt(input.value) || 1,
                        parseInt(input.max)
                    )
                );

                const subtotal = harga * jumlah;

                subtotalElement.textContent = formatRupiah(subtotal);

                total += subtotal;

            });

            totalElement.textContent = formatRupiah(total);

        }

        document.querySelectorAll('.jumlah-keranjang')
            .forEach(function(input) {

                input.addEventListener('input', hitungTotal);

            });

        hitungTotal();

    });
</script>
@endpush