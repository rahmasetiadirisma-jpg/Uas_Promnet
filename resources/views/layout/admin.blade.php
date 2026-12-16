
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Admin') - Rumah Makan Kiara</title>

    <!-- SEO -->
    <meta name="description" content="Panel Administrasi Rumah Makan Kiara">
    <meta name="author" content="Rumah Makan Kiara">

    <!-- Favicon -->
    <link rel="icon" type="image/png"
        href="{{ asset('assetsAdmin/images/favicon.ico') }}">

    <!-- Bootstrap -->
    <link rel="stylesheet"
        href="{{ asset('assetsAdmin/libs/bootstrap/css/bootstrap.min.css') }}">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="{{ asset('assetsAdmin/libs/bootstrap-icons/bootstrap-icons.css') }}">

    <!-- ApexCharts -->
    <link rel="stylesheet"
        href="{{ asset('assetsAdmin/libs/apexcharts/apexcharts.css') }}">

    <!-- Flatpickr -->
    <link rel="stylesheet"
        href="{{ asset('assetsAdmin/libs/flatpickr/flatpickr.min.css') }}">

    <!-- Main CSS -->
    <link rel="stylesheet"
        href="{{ asset('assetsAdmin/css/main.css') }}">

    @stack('styles')
</head>

<body>

    <!-- SIDEBAR -->
    @include('layout.sidebar-admin')

    <div class="main-wrapper">

        <!-- NAVBAR -->
        <header class="navbar-custom">

            <!-- LEFT NAVBAR -->
            <div class="navbar-left">

                <!-- Toggle Desktop Sidebar -->
                <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
                    id="desktop-sidebar-toggle"
                    aria-label="Minimize Sidebar">

                    <i class="bi bi-chevron-bar-left"></i>
                </button>

                <!-- Toggle Mobile Sidebar -->
                <button class="sidebar-toggle-btn me-2"
                    id="sidebar-toggle"
                    aria-label="Toggle Navigation">

                    <i class="bi bi-list"></i>
                </button>

                <!-- Quick Actions -->
                <div class="dropdown ms-2">

                    <button class="btn-quick-action dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">

                        <i class="bi bi-plus-lg"></i>
                        <span>Menu Cepat</span>

                    </button>

                    <ul class="dropdown-menu dropdown-menu-quick-action">

                        <li class="dropdown-header">
                            Menu Rumah Makan Kiara
                        </li>

                        <li>
                            <a class="dropdown-item"
                                href="{{ route('admin.buku.create') }}">

                                <i class="bi bi-plus-circle"></i>
                                Tambah Menu
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                                href="{{ route('admin.penjualan.index') }}">

                                <i class="bi bi-receipt"></i>
                                Lihat Penjualan
                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <a class="dropdown-item"
                                href="{{ route('user.beranda') }}">

                                <i class="bi bi-shop"></i>
                                Lihat Website
                            </a>
                        </li>

                    </ul>

                </div>

            </div>

            <!-- RIGHT NAVBAR -->
            <div class="navbar-actions">

                <!-- Fullscreen -->
                <button class="navbar-action-btn me-1"
                    aria-label="Toggle Fullscreen"
                    id="btn-fullscreen">

                    <i class="bi bi-arrows-fullscreen"></i>

                </button>

                <!-- Profile Dropdown -->
                <div class="dropdown ms-2">

                    <button class="navbar-profile-btn dropdown-toggle"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        id="profile-dropdown">

                        <img src="{{ asset('assetsAdmin/images/avatar.png') }}"
                            alt="Profile Image"
                            class="navbar-profile-img">

                        <span class="navbar-profile-name d-none d-md-inline">
                            {{ auth()->user()->name ?? 'Administrator' }}
                        </span>

                        <i class="bi bi-chevron-down navbar-profile-caret"></i>

                    </button>

                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile"
                        aria-labelledby="profile-dropdown">

                        <li class="dropdown-header">
                            Selamat Datang!
                            <br>
                            <strong>
                                {{ auth()->user()->name ?? 'Administrator' }}
                            </strong>
                        </li>

                        <li>
                            <a class="dropdown-item"
                                href="{{ route('profile.edit') }}">

                                <i class="bi bi-person"></i>
                                Profil Saya

                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                                href="{{ route('admin.dashboard') }}">

                                <i class="bi bi-speedometer2"></i>
                                Dashboard

                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item"
                                href="{{ route('user.beranda') }}">

                                <i class="bi bi-house"></i>
                                Lihat Website

                            </a>
                        </li>

                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <!-- LOGOUT -->
                        <li class="px-2">

                            <form method="POST"
                                action="{{ route('logout') }}">

                                @csrf

                                <button type="submit"
                                    class="dropdown-item text-danger">

                                    <i class="bi bi-box-arrow-right"></i>
                                    Logout

                                </button>

                            </form>

                        </li>

                    </ul>

                </div>

            </div>

        </header>

        <!-- PAGE HEADER -->
        <div class="page-header">

            <div>
                <h1 class="page-title">
                    @yield('title')
                </h1>

                <p class="page-subtitle">
                    @yield('subtitle')
                </p>
            </div>

        </div>

        <!-- MAIN CONTENT -->
        <div class="card p-4 border-light shadow-sm">

            @yield('content')

        </div>

        <!-- FOOTER -->
        <footer class="footer-custom">

            <div class="footer-left">

                <span class="footer-logo">
                    <i class="bi bi-shop"></i>
                    Rumah Makan Kiara
                </span>

                <span class="footer-separator">|</span>

                <span>
                    Sistem Informasi Rumah Makan Kiara
                </span>

                <span class="footer-copy">
                    &copy; 2026 Rumah Makan Kiara.
                    All Rights Reserved.
                </span>

            </div>

            <div class="footer-right">

                <ul class="footer-links">

                    <li>
                        <a href="{{ route('admin.dashboard') }}"
                            class="footer-link">
                            Dashboard
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.penjualan.index') }}"
                            class="footer-link">
                            Penjualan
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('user.beranda') }}"
                            class="footer-link">
                            Website
                        </a>
                    </li>

                </ul>

            </div>

        </footer>

    </div>

    <!-- JAVASCRIPT -->
    <script src="{{ asset('assetsAdmin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ asset('assetsAdmin/libs/apexcharts/apexcharts.min.js') }}"></script>

    <script src="{{ asset('assetsAdmin/libs/flatpickr/flatpickr.min.js') }}"></script>

    <script src="{{ asset('assetsAdmin/js/dashboard.js') }}"></script>

    @stack('scripts')

</body>
</html>
