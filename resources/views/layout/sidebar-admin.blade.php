
<!-- SIDEBAR RUMAH MAKAN KIARA -->

<div class="sidebar-wrapper" id="sidebar">

    <!-- BRAND -->
    <a href="{{ route('admin.dashboard') }}"
        class="sidebar-brand">

        <i class="bi bi-shop"></i>
        <span>Admin RM Kiara</span>

    </a>

    <!-- NAVIGATION -->
    <div class="flex-grow-1 overflow-y-auto">

        <!-- MENU UTAMA -->
        <div class="sidebar-menu-section">

            <div class="sidebar-menu-title">
                MENU UTAMA
            </div>

            <ul class="sidebar-menu-list">

                <!-- DASHBOARD -->
                <li class="sidebar-menu-item">

                    <a href="{{ route('admin.dashboard') }}"
                        class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>

                    </a>

                </li>

                <!-- MANAJEMEN MENU -->
                <li class="sidebar-menu-item">

                    <a href="{{ route('admin.buku.index') }}"
                        class="sidebar-menu-link {{ request()->routeIs('admin.buku.*') ? 'active' : '' }}">

                        <i class="bi bi-egg-fried"></i>
                        <span>Manajemen Menu</span>

                    </a>

                </li>

                <!-- PENJUALAN -->
                <li class="sidebar-menu-item">

                    <a href="{{ route('admin.penjualan.index') }}"
                        class="sidebar-menu-link {{ request()->routeIs('admin.penjualan.*') ? 'active' : '' }}">

                        <i class="bi bi-receipt"></i>
                        <span>Manajemen Penjualan</span>

                    </a>

                </li>

            </ul>

        </div>

    </div>

    <!-- PROFILE ADMIN -->
    <div class="sidebar-profile">

        <img src="{{ asset('assetsAdmin/images/avatar.png') }}"
            alt="Foto Profil Admin"
            class="sidebar-profile-img">

        <div class="sidebar-profile-info">

            <div class="sidebar-profile-name">
                {{ auth()->user()->name ?? 'Administrator' }}
            </div>

            <div class="sidebar-profile-email">
                {{ auth()->user()->email ?? 'Admin Rumah Makan Kiara' }}
            </div>

        </div>

    </div>

</div>

<!-- END SIDEBAR -->
