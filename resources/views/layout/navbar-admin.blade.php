<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin RupaKa</title>

  <!-- SEO Optimization -->
  <meta name="description" content="Admin RupaKa - Dashboard and Management System">
  <meta name="author" content="Admin RupaKa">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="{{asset ('assetsAdmin/images/favicon.ico')}}">

  <!-- Local Third-Party Libraries (100% Offline Compatible) -->
  <link rel="stylesheet" href="{{asset ('assetsAdmin/libs/bootstrap/css/bootstrap.min.css')}}">
  <link rel="stylesheet" href="{{asset ('assetsAdmin/libs/bootstrap-icons/bootstrap-icons.css') }}">
  <link rel="stylesheet" href="{{ asset ('assetsAdmin/libs/apexcharts/apexcharts.css') }}">
  <link rel="stylesheet" href="{{ asset ('assetsAdmin/libs/flatpickr/flatpickr.min.css') }}">

  <!-- Main Design System & Custom Stylesheet -->
  <link rel="stylesheet" href="{{ asset ('assetsAdmin/css/main.css') }}">
  @stack('styles')
</head>

<body>

  @include('layout.sidebar-admin')


  <!-- ==========================================
         START: Main Content Area
         ========================================== -->
  <div class="main-wrapper">

    <!-- START: Top Navbar Component -->
    <header class="navbar-custom">
      <div class="navbar-left">
        <!-- Desktop sidebar toggle (visible on large screens only) -->
        <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
          id="desktop-sidebar-toggle" aria-label="Minimize Sidebar">
          <i class="bi bi-chevron-bar-left"></i>
        </button>
        <!-- Mobile sidebar toggle -->
        <button class="sidebar-toggle-btn me-2" id="sidebar-toggle" aria-label="Toggle Navigation">
          <i class="bi bi-list"></i>
        </button>

      <!-- Mid navbar: search pill -->
      <div class="navbar-search-wrapper">
        <input type="text" class="navbar-search-input" placeholder="Search anything in RupaKa..." id="main-search">
        <button class="navbar-search-btn" aria-label="Search">
          <i class="bi bi-search"></i>
        </button>
      </div>

      <!-- Right actions -->
      <div class="navbar-actions">
        </div>

        <!-- Profile Dropdown -->
        <div class="dropdown ms-2">
          <button class="navbar-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
            aria-expanded="false" id="profile-dropdown">
            <img src="{{ asset('assetsAdmin/images/avatar.png') }}" alt="Profile Image" class="navbar-profile-img">
            <span class="navbar-profile-name d-none d-md-inline">{{ Auth::user()->name }}</span>
            <i class="bi bi-chevron-down navbar-profile-caret"></i>
          </button>
          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile" aria-labelledby="profile-dropdown">
            <li class="dropdown-header">Halo, {{ Auth::user()->name }}</li>
            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person"></i> Profil Saya</a></li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li>
              <form action="{{ route('logout') }}" method="POST">
                @csrf
                <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                  onclick="event.preventDefault(); this.closest('form').submit();">
                  <i class="bi bi-box-arrow-right"></i> Logout
                </a>
              </form>
            </li>
          </ul>
        </div>
      </div>
    </header>
    <!-- END: Top Navbar Component -->

        <!-- START: Page Header Banner -->
    <div class="page-header">
      <div>
        <h1 class="page-title"> @yield('title') </h1>
        <p class="page-subtitle"> @yield('subtitle') </p>
      </div>
    </div>
    <!-- END: Page Header Banner -->

    <!-- START: Blank Page Content Area -->
    <div class="card p-4 border-light shadow-sm text-center">
      @yield('content')
    </div>
    <!-- END: Blank Page Content Area -->

    <!-- START: Footer Component -->
    <footer class="footer-custom">
      <div class="footer-left">
        <span class="footer-logo">
          <i class="bi bi-asterisk"></i> RupaKa Admin
        </span>
        <span class="footer-separator">|</span>
        <span class="footer-text">• Distributed by <a
            href="https://www.themewagon.com/" target="_blank">ThemeWagon</a> </span>
      </div>  
    </footer>
    <!-- END: Footer Component -->

  </div>
  <!-- ==========================================
         END: Main Content Area
         ========================================== -->

  <!-- Local Third-Party Libraries Script dependencies -->
  <script src="{{ asset ('assetsAdmin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset ('assetsAdmin/libs/apexcharts/apexcharts.min.js') }}"></script>
  <script src="{{ asset ('assetsAdmin/libs/flatpickr/flatpickr.min.js') }}"></script>

  <!-- Local dashboard interactions controller -->
  <script src="{{ asset ('assetsAdmin/js/dashboard.js') }}"></script>
  @stack('scripts')
</body>

</html>