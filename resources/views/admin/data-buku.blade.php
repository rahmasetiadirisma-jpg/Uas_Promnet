
@extends('layout.admin')

@section('title', 'Manajemen Menu')
@section('subtitle', 'Kelola daftar menu Rumah Makan Kiara')

@section('content')
@include('admin.buku.alert')

<div class="d-flex justify-content-end mb-4">
    <a href="{{ route('admin.buku.create') }}"
       class="btn-custom btn-custom-primary">
        <i class="bi bi-plus-lg"></i> Tambah Menu
    </a>
</div>

<div class="table-card-custom">
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($buku as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        @if($item->cover)
                            <img src="{{ asset('storage/'.$item->cover) }}"
                                 width="55" height="55"
                                 style="object-fit:cover;border-radius:8px;">
                        @else
                            <span>-</span>
                        @endif
                    </td>

                    <td class="table-product-name">
                        {{ $item->judul }}
                    </td>

                    <td>
                        {{ $item->kategori?->nama_kategori ?? '-' }}
                    </td>

                    <td>
                        Rp{{ number_format($item->harga ?? 0, 0, ',', '.') }}
                    </td>

                    <td>{{ $item->stok }}</td>

                    <td>
                        @if ($item->stok > 0)
                            <span class="badge-table success">Tersedia</span>
                        @else
                            <span class="badge-table failed">Habis</span>
                        @endif
                    </td>

                   
<td>
    <div class="d-flex justify-content-center gap-2">

        <a href="{{ route('admin.buku.edit', $item->id) }}"
           class="btn-custom btn-custom-warning btn-custom-sm">
            <i class="bi bi-pencil"></i> Edit
        </a>

        <form action="{{ route('admin.buku.destroy', $item->id) }}"
              method="POST"
              onsubmit="return confirm('Yakin ingin menghapus menu ini?')">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="btn-custom btn-custom-danger btn-custom-sm">
                <i class="bi bi-trash"></i> Hapus
            </button>

        </form>

    </div>
</td>

                </tr>

                @empty
                <tr>
                    <td colspan="8" class="text-center">
                        Belum ada menu yang ditambahkan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
