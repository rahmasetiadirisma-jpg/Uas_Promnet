@extends('layout.user')

@section('title', 'Beranda - Rumah Makan Kiara')

@push('styles')
<style>
    .hero-kiara {
        padding: 110px 0 90px;
        background:
            linear-gradient(90deg, rgba(255, 249, 242, 0.96), rgba(255, 255, 255, 0.78)),
            url('{{ asset('assetsUser/img/bg/home-bg.jpg') }}');
        background-size: cover;
        background-position: center;
    }

    .hero-badge {
        display: inline-block;
        background: #f5e7d8;
        color: #8b5e3c;
        padding: 10px 18px;
        border-radius: 999px;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .hero-title {
        font-size: 58px;
        line-height: 1.1;
        color: #3b271c;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .hero-title span {
        display: block;
        font-size: 22px;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: #c18358;
        margin-bottom: 12px;
    }

    .hero-desc {
        font-size: 18px;
        line-height: 1.8;
        color: #66574d;
        max-width: 540px;
        margin-bottom: 30px;
    }

    .hero-actions {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
    }

    .hero-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 24px;
        border-radius: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.3s ease;
    }

    .hero-btn-primary {
        background: #063525;
        color: #fff;
    }

    .hero-btn-primary:hover {
        background: #0b4c37;
        color: #fff;
    }

    .hero-btn-secondary {
        background: #fff;
        color: #6b4b35;
        border: 1px solid #d9c5b4;
    }

    .hero-btn-secondary:hover {
        background: #f9f1ea;
        color: #6b4b35;
    }

    .hero-image-card {
        background: #fff;
        border-radius: 28px;
        padding: 18px;
        box-shadow: 0 18px 45px rgba(0, 0, 0, 0.10);
        position: relative;
        overflow: hidden;
    }

    .hero-image-card img {
        width: 100%;
        max-height: 520px;
        object-fit: contain;
        border-radius: 20px;
    }

    .hero-floating-box {
        position: absolute;
        left: 20px;
        bottom: 20px;
        background: #fff;
        padding: 16px 18px;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
        max-width: 260px;
    }

    .hero-floating-box h5 {
        margin-bottom: 6px;
        color: #3b271c;
        font-size: 18px;
    }

    .hero-floating-box p {
        margin-bottom: 0;
        font-size: 14px;
        color: #6f6257;
        line-height: 1.6;
    }

    .hero-top-label {
        position: absolute;
        top: 18px;
        right: 18px;
        background: #c18358;
        color: #fff;
        padding: 10px 16px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
    }

    .stats-kiara {
        padding: 0 0 90px;
        margin-top: -35px;
    }

    .stat-card {
        background: #fff;
        border-radius: 20px;
        padding: 28px 22px;
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.08);
        text-align: center;
        height: 100%;
    }

    .stat-card .icon {
        width: 68px;
        height: 68px;
        border-radius: 50%;
        margin: 0 auto 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        background: #f5e7d8;
        color: #8b5e3c;
    }

    .stat-card h3 {
        font-size: 34px;
        color: #3b271c;
        margin-bottom: 8px;
        font-weight: 700;
    }

    .stat-card p {
        margin: 0;
        color: #6f6257;
        line-height: 1.6;
    }

    @media (max-width: 991px) {
        .hero-kiara {
            padding: 80px 0 60px;
        }

        .hero-title {
            font-size: 42px;
        }

        .stats-kiara {
            margin-top: 0;
            padding-top: 20px;
        }
    }

    @media (max-width: 576px) {
        .hero-title {
            font-size: 34px;
        }

        .hero-desc {
            font-size: 16px;
        }

        .hero-floating-box {
            position: static;
            margin-top: 15px;
            max-width: 100%;
        }
    }
</style>
@endpush

@section('content')

<section class="hero-kiara">
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6 col-md-12">
                <span class="hero-badge">
                    <i class="fa fa-map-marker-alt"></i>
                    Rumah Makan Sunda • Hangat • Ramah Keluarga
                </span>

                <h1 class="hero-title">
                    <span>RM KIARA</span>
                    Kehangatan Rasa dalam Setiap Sajian
                </h1>

                <p class="hero-desc">
                    Selamat datang di Rumah Makan Kiara. Nikmati aneka hidangan khas Sunda
                    dengan cita rasa rumahan, suasana nyaman, dan pelayanan yang ramah
                    untuk keluarga, teman, maupun acara spesial kamu.
                </p>

                <div class="hero-actions">
                    <a href="{{ route('user.katalog-buku') }}" class="hero-btn hero-btn-primary">
                        <i class="fa fa-cutlery"></i>
                        Lihat Menu
                    </a>

                    </a>
                </div>
            </div>

            <div class="col-lg-6 col-md-12">
                <div class="hero-image-card">
                    <span class="hero-top-label">Masakan Sunda Favorit</span>

                    <img src="{{ asset('assetsUser/img/home.png') }}" alt="Rumah Makan Kiara">

                    <div class="hero-floating-box">
                        <h5>Suasana Nyaman</h5>
                        <p>
                            Cocok untuk makan bersama keluarga, bersantai, dan menikmati
                            sajian khas dengan suasana hangat.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="stats-kiara">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-sm-6">
                <div class="stat-card">
                    <div class="icon">
                        <i class="fa fa-users"></i>
                    </div>
                    <h3>2500+</h3>
                    <p>Pelanggan yang telah menikmati hidangan kami.</p>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="stat-card">
                    <div class="icon">
                        <i class="fa fa-cutlery"></i>
                    </div>
                    <h3>30+</h3>
                    <p>Pilihan menu makanan dan minuman favorit.</p>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="stat-card">
                    <div class="icon">
                        <i class="fa fa-star"></i>
                    </div>
                    <h3>4.9</h3>
                    <p>Penilaian kepuasan pelanggan terhadap pelayanan kami.</p>
                </div>
            </div>

            <div class="col-lg-3 col-sm-6">
                <div class="stat-card">
                    <div class="icon">
                        <i class="fa fa-refresh"></i>
                    </div>
                    <h3>1000+</h3>
                    <p>Pelanggan setia yang kembali memesan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection