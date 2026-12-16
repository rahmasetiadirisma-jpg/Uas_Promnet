
@extends('layout.admin')

@section('title', 'Dashboard Rumah Makan Kiara')
@section('subtitle', 'Selamat datang di halaman dashboard Rumah Makan Kiara')

@section('content')

<div class="row g-4">

    <!-- TOTAL MENU -->
    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="card-title">Total Menu</h6>
                    <h3 class="card-value">{{ $totalMenu }}</h3>
                </div>

                <i class="bi bi-cup-hot card-icon text-primary"></i>
            </div>
        </div>
    </div>

    <!-- MENU TERSEDIA -->
    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="card-title">Menu Tersedia</h6>
                    <h3 class="card-value">{{ $menuTersedia }}</h3>
                </div>

                <i class="bi bi-check-circle card-icon text-success"></i>
            </div>
        </div>
    </div>

    <!-- MENU HABIS -->
    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="card-title">Menu Habis</h6>
                    <h3 class="card-value">{{ $menuHabis }}</h3>
                </div>

                <i class="bi bi-x-circle card-icon text-danger"></i>
            </div>
        </div>
    </div>

    <!-- TOTAL KATEGORI -->
    <div class="col-sm-6 col-lg-3">
        <div class="card card-custom card-hover-shadow h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="card-title">Kategori Menu</h6>
                    <h3 class="card-value">{{ $totalKategori }}</h3>
                </div>

                <i class="bi bi-tags card-icon text-warning"></i>
            </div>
        </div>
    </div>

</div>

@endsection
