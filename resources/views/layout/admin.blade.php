<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin SIPERA-UPI</title>

    <!-- SEO Optimization -->
    <meta name="description" content="Admin Sistem Peminjaman Ruangan Kampus UPI">
    <meta name="author" content="Admin SIPERA">

    <!-- SB Admin (Start Bootstrap): CSS sudah termasuk Bootstrap 5 -->
    <link href="{{ asset('assetsAdmin/css/styles.css') }}" rel="stylesheet">
    <!-- Font Awesome (ikon bawaan SB Admin), disalin lokal supaya bisa offline -->
    <script src="{{ asset('assetsAdmin/libs/fontawesome/js/all.min.js') }}"></script>
    @stack('styles')
</head>

<body class="sb-nav-fixed">

    <!-- START: Top Navbar Component -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand -->
        <a class="navbar-brand ps-3" href="{{ route('admin.dashboard') }}">Admin SIPERA</a>

        <!-- Sidebar Toggle -->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" type="button"
            aria-label="Toggle Navigation">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Profile Dropdown -->
        <ul class="navbar-nav ms-auto me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="profile-dropdown" href="#" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user fa-fw"></i>
                    <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profile-dropdown">
                    <li class="dropdown-header">Halo, {{ Auth::user()->name }}</li>
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-user fa-fw"></i>
                            Profil Saya</a></li>
                    <li><a class="dropdown-item" href="{{ route('user.beranda') }}"><i class="fas fa-house fa-fw"></i>
                            Lihat Website</a></li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                <i class="fas fa-right-from-bracket fa-fw"></i> Logout
                            </a>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
    <!-- END: Top Navbar Component -->

    <div id="layoutSidenav">

        @include('layout.sidebar-admin')

        <!-- ==========================================
           START: Main Content Area
           ========================================== -->
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">

                    <!-- START: Page Header -->
                    <h1 class="mt-4"> @yield('title') </h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active"> @yield('subtitle') </li>
                    </ol>
                    <!-- END: Page Header -->

                    <!-- START: Page Content Area -->
                    @yield('content')
                    <!-- END: Page Content Area -->

                </div>
            </main>

            <!-- START: Footer Component -->
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">&copy; 2026 SIPERA-UPI. All Rights Reserved.</div>
                    </div>
                </div>
            </footer>
            <!-- END: Footer Component -->
        </div>
        <!-- ==========================================
           END: Main Content Area
           ========================================== -->
    </div>

    <!-- Bootstrap 5 bundle (dropdown, alert yang bisa ditutup) + script SB Admin -->
    <script src="{{ asset('assetsAdmin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assetsAdmin/js/scripts.js') }}"></script>
    @stack('scripts')
</body>

</html>