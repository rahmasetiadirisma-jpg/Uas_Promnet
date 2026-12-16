@extends('layout.user')

@section('title', 'Menu - Rumah Makan Kiara')

@section('content')

<!-- SECTION TOP -->
<section class="section-top">
	<div class="container">
		<div class="col-lg-10 offset-lg-1 text-center">
			<div class="section-top-title wow fadeInRight"
				data-wow-duration="1s"
				data-wow-delay="0.3s"
				data-wow-offset="0">

				<h1>Menu Rumah Makan Kiara</h1>

				<ul>
					<li><a href="{{ route('user.beranda') }}">Home</a></li>
					<li> / Menu</li>
				</ul>

			</div>
		</div>
	</div>
</section>

<!-- KATALOG MENU -->
<section class="section-padding">
	<div class="container">

		<div class="text-center mb-5">
			<h2>Menu Pilihan Kami</h2>
			<p>Nikmati kehangatan cita rasa Sunda dalam setiap sajian.</p>
		</div>

		<div class="row">

			@forelse ($buku as $item)

			<div class="col-lg-4 col-md-6 col-sm-6 mb-4 d-flex">

				<div class="single_course w-100 d-flex flex-column"
					style="height:100%;">

					<!-- FOTO MENU -->
					<div class="single_c_img">

						@if($item->cover)
						<img
							src="{{ asset('storage/'.$item->cover) }}"
							class="img-fluid"
							alt="{{ $item->judul }}"
							style="width:100%; height:230px; object-fit:cover;">
						@else
						<div style="height:230px;
                                background:#f5eee4;
                                display:flex;
                                align-items:center;
                                justify-content:center;">

							<i class="fa fa-cutlery"
								style="font-size:55px;color:#95613f;"></i>
						</div>
						@endif

						<span>Menu #{{ $loop->iteration }}</span>

					</div>

					<!-- INFORMASI MENU -->
					<div class="p-3 text-center">

						<h4 style="margin-top:10px;">
							{{ $item->judul }}
						</h4>

						<p class="mb-2">
							<i class="fa fa-list"></i>
							{{ $item->kategori?->nama_kategori ?? 'Menu' }}
						</p>

						@if($item->deskripsi)
						<p style="min-height:120px;">
							{{ $item->deskripsi }}
						</p>
						@endif

					</div>

					<!-- HARGA -->
					<div class="price text-center" style="margin-top:auto;">
						Rp{{ number_format($item->harga ?? 0, 0, ',', '.') }}
					</div>

					<!-- STATUS STOK -->
					<div class="text-center mt-3 mb-3">

						@if($item->stok > 0)

						<span class="text-success">
							<i class="fa fa-check-circle"></i>
							Tersedia
						</span>

						@else

						<span class="text-danger">
							<i class="fa fa-times-circle"></i>
							Habis
						</span>

						@endif

					</div>

					<!-- TOMBOL PESAN -->
					
<div class="p-3 pt-0">

    @if($item->stok > 0)

        <form action="{{ route('user.keranjang.tambah', $item->id) }}"
              method="POST">

            @csrf

            <button type="submit"
                class="btn w-100"
                style="background:#063525;
                       color:white;
                       border-radius:8px;
                       padding:12px;
                       font-weight:600;">

                <i class="fa fa-cart-plus"></i>
                Tambah ke Keranjang

            </button>

        </form>

    @else

        <button class="btn w-100"
            style="background:#999;color:white;"
            disabled>

            Menu Habis

        </button>

    @endif

</div>


					</div>

				</div>


			@empty

			<div class="col-12 text-center">

				<div class="p-5">

					<i class="fa fa-cutlery"
						style="font-size:50px;color:#b77d54;"></i>

					<h4 class="mt-3">Menu Belum Tersedia</h4>

					<p>
						Mohon maaf, belum ada menu yang ditambahkan.
						Silakan kunjungi kembali nanti.
					</p>

				</div>

			</div>

			@endforelse

		</div>

</section>

@endsection