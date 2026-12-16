@extends('layout.admin')

@section('title', 'Manajemen Penjualan')
@section('subtitle', 'Kelola dan pantau transaksi Rumah Makan Kiara')

@section('content')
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

<!-- RINGKASAN PENJUALAN -->
<div class="row g-3 mb-4 text-start">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Transaksi</p>
                    <h3 class="mb-0">{{ $totalTransaksi }}</h3>
                </div>
                <i class="bi bi-receipt"
                    style="font-size:35px;color:#95613f;"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Pesanan Menunggu</p>
                    <h3 class="mb-0">{{ $totalMenunggu }}</h3>
                </div>
                <i class="bi bi-clock-history"
                    style="font-size:35px;color:#d69e36;"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Nilai Penjualan</p>
                    <h3 class="mb-0" style="font-size:22px;">
                        Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
                    </h3>
                </div>
                <i class="bi bi-cash-stack"
                    style="font-size:35px;color:#198754;"></i>
            </div>
        </div>
    </div>

</div>

<!-- DAFTAR PENJUALAN -->
<div class="card border-0 shadow-sm p-3">

    <div class="d-flex justify-content-between align-items-center
                flex-wrap gap-3 mb-4">

        <div>
            <h5 class="mb-1">Daftar Transaksi Penjualan</h5>
            <small class="text-muted">
                Seluruh transaksi pemesanan pelanggan.
            </small>
        </div>

        <!-- SEARCH -->
        <form action="{{ route('admin.penjualan.index') }}"
            method="GET"
            class="d-flex gap-2">

            <input type="text"
                name="search"
                class="form-control"
                placeholder="Cari kode / pelanggan..."
                value="{{ $search }}"
                style="min-width:220px;">

            <button type="submit" class="btn btn-dark">
                <i class="bi bi-search"></i>
            </button>

            @if($search)
            <a href="{{ route('admin.penjualan.index') }}"
                class="btn btn-outline-secondary">
                Reset
            </a>
            @endif

        </form>

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kode Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Detail Menu</th>
                    <th>Total Harga</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($transaksi as $kode => $items)

                @php
                $pelanggan = $items->first();
                $totalPerTransaksi = $items->sum('total_harga');
                @endphp

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <!-- KODE PESANAN -->
                    <td>
                        <strong style="color:#95613f;">
                            {{ $kode }}
                        </strong>
                    </td>

                    <!-- PELANGGAN -->
                    <td>
                        <strong>{{ $pelanggan->nama_pelanggan }}</strong>

                        <small class="d-block text-muted">
                            {{ $pelanggan->no_hp }}
                        </small>
                    </td>

                    <!-- DETAIL MENU -->
                    <td>
                        @foreach($items as $item)

                        <div class="mb-1">
                            {{ $item->nama_menu }}
                            <span class="text-muted">
                                ({{ $item->jumlah }}x)
                            </span>
                        </div>

                        @endforeach
                    </td>

                    <!-- TOTAL -->
                    <td>
                        <strong>
                            Rp{{ number_format($totalPerTransaksi, 0, ',', '.') }}
                        </strong>
                    </td>

                    <!-- TANGGAL -->
                    <td>
                        {{ $pelanggan->created_at->format('d/m/Y') }}

                        <small class="d-block text-muted">
                            {{ $pelanggan->created_at->format('H:i') }}
                        </small>
                    </td>

                    <!-- STATUS -->

                    <td>
                        <form action="{{ route('admin.penjualan.updateStatus', $kode) }}"
                            method="POST">

                            @csrf
                            @method('PATCH')

                            <select name="status"
                                class="form-select form-select-sm mb-2">

                                <option value="Menunggu"
                                    {{ $pelanggan->status == 'Menunggu' ? 'selected' : '' }}>
                                    Menunggu
                                </option>

                                <option value="Diproses"
                                    {{ $pelanggan->status == 'Diproses' ? 'selected' : '' }}>
                                    Diproses
                                </option>

                                <option value="Selesai"
                                    {{ $pelanggan->status == 'Selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>

                                <option value="Dibatalkan"
                                    {{ $pelanggan->status == 'Dibatalkan' ? 'selected' : '' }}>
                                    Dibatalkan
                                </option>

                            </select>

                            <button type="submit"
                                class="btn btn-sm btn-dark w-100">
                                Simpan
                            </button>

                        </form>
                    </td>
                    <td>
                        <a href="{{ route('admin.penjualan.show', $kode) }}"
                            class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i>
                            Detail
                        </a>
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="8" class="text-center py-5">

                        <i class="bi bi-receipt"
                            style="font-size:45px;color:#b77d54;"></i>

                        <h5 class="mt-3">
                            Belum Ada Transaksi
                        </h5>

                        <p class="text-muted mb-0">
                            Data penjualan akan muncul setelah pelanggan
                            melakukan checkout.
                        </p>

                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection