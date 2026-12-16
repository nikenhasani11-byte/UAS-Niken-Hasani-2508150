<!-- SIDEBAR CUSTOMER AKTIF -->
<link rel="stylesheet" href="{{ asset('assetsAdmin/css/main.css') }}">
<div class="sidebar-wrapper" id="sidebar">

    <!-- Brand Logo -->
    <a href="{{ route('user.dashboard') }}" class="sidebar-brand">
        <i class="bi bi-asterisk"></i>
        <span>RupaKa</span>
    </a>

    <!-- Navigation Menu -->
    <div class="flex-grow-1 overflow-y-auto">

        <div class="sidebar-menu-section">

            <div class="sidebar-menu-title">Menu</div>

            <!-- Dashboard Customer -->
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('user.dashboard') }}"
                       class="sidebar-menu-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}"
                       id="menu-overview"
                       title="Dashboard">

                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
            </ul>

            <!-- Katalog Desain -->
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('user.products') }}"
                       class="sidebar-menu-link {{ request()->routeIs('user.products') || request()->routeIs('katalog.*') ? 'active' : '' }}"
                       id="menu-katalog"
                       title="Katalog Desain">

                        <i class="bi bi-palette"></i>
                        <span>Katalog Desain</span>
                    </a>
                </li>
            </ul>

            <!-- Keranjang -->
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('cart.index') }}"
                    class="sidebar-menu-link {{ request()->routeIs('cart.*') ? 'active' : '' }}"
                    id="menu-keranjang"
                    title="Keranjang">

                        <i class="bi bi-cart3"></i>
                        <span>Keranjang</span>

                        @php
                            $jumlahKeranjang = collect(session('cart', []))
                                ->sum('jumlah');
                        @endphp

                        @if($jumlahKeranjang > 0)
                            <span class="badge bg-success rounded-pill ms-auto">
                                {{ $jumlahKeranjang }}
                            </span>
                        @endif

                    </a>
                </li>
            </ul>

            <!-- Pesanan Saya -->
            <ul class="sidebar-menu-list">
                <li class="sidebar-menu-item">
                    <a href="{{ route('user.pesanan.index') }}"
                       class="sidebar-menu-link {{ request()->routeIs('user.pesanan.*') ? 'active' : '' }}"
                       id="menu-pesanan"
                       title="Pesanan Saya">

                        <i class="bi bi-bag-check"></i>
                        <span>Pesanan Saya</span>
                    </a>
                </li>
            </ul>

        </div>
    </div>

    <!-- Customer Profile -->
    <div class="sidebar-profile">

        <img src="{{ asset('assetsAdmin/images/avatar.png') }}"
             alt="Customer"
             class="sidebar-profile-img">

        <div class="sidebar-profile-info">

            <div class="sidebar-profile-name">
                {{ Auth::user()->nama }}
            </div>

            <div class="sidebar-profile-email">
                {{ Auth::user()->email }}
            </div>

        </div>
    </div>

</div>

<!-- ==========================================
     END: Customer Sidebar Component
     ========================================== -->
