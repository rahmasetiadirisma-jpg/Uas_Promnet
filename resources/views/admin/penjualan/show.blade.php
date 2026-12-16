
@extends('layout.admin')

@section('title', 'Detail Penjualan')
@section('subtitle', 'Informasi lengkap transaksi Rumah Makan Kiara')

@section('content')

<div class="card border-0 shadow-sm p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Detail Transaksi</h4>
            <strong style="color:#95613f;">
                {{ $kodePesanan }}
            </strong>
        </div>

        <a href="{{ route('admin.penjualan.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <hr>

    <h5>Informasi Pelanggan</h5>

    <div class="row mt-3">
        <div class="col-md-6 mb-3">
            <small class="text-muted">Nama Pelanggan</small>
            <p><strong>{{ $pelanggan->nama_pelanggan }}</strong></p>
        </div>

        <div class="col-md-6 mb-3">
            <small class="text-muted">Nomor WhatsApp</small>
            <p><strong>{{ $pelanggan->no_hp }}</strong></p>
        </div>

        <div class="col-md-6 mb-3">
            <small class="text-muted">Tanggal Pemesanan</small>
            <p>{{ $pelanggan->created_at->format('d/m/Y H:i') }}</p>
        </div>

        <div class="col-md-6 mb-3">
            <small class="text-muted">Status Pesanan</small>
            <p><strong>{{ $pelanggan->status }}</strong></p>
        </div>

        <div class="col-12 mb-3">
            <small class="text-muted">Alamat Pelanggan</small>
            <p>{{ $pelanggan->alamat }}</p>
        </div>

        <div class="col-12 mb-3">
            <small class="text-muted">Catatan Pesanan</small>
            <p>{{ $pelanggan->catatan ?: 'Tidak ada catatan.' }}</p>
        </div>
    </div>

    <hr>

    <h5 class="mb-3">Daftar Menu Pesanan</h5>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Menu</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach($items as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_menu }}</td>
                    <td>
                        Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}
                    </td>
                    <td>{{ $item->jumlah }}</td>
                    <td>
                        Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                    </td>
                </tr>
                @endforeach
            </tbody>

            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">
                        Total Pembayaran
                    </th>
                    <th style="color:#95613f;">
                        Rp{{ number_format($totalPerTransaksi, 0, ',', '.') }}
                    </th>
                </tr>
            </tfoot>
        </table>
    </div>

</div>

@endsection
