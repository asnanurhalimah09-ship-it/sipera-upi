<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <meta name="description" content="Sistem Peminjaman Ruangan Kampus UPI">
    <meta name="keywords" content="peminjaman, ruangan, upi, aula, kelas, sipera">
    <!-- SITE TITLE -->
    <title>@yield('title', 'SIPERA-UPI - Sistem Peminjaman Ruangan')</title>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assetsUser/assets/favicon.ico') }}">
    <!-- Core theme CSS Blog Home  -->
    <link href="{{ asset('assetsUser/css/styles.css') }}" rel="stylesheet">
    <!-- Font Awesome (ikon), disalin lokal supaya bisa offline -->
    <script src="{{ asset('assetsUser/libs/fontawesome/js/all.min.js') }}"></script>
    @stack('styles')
</head>

<style>
    .sp-topbar {
        position: sticky;
        top: 0;
        z-index: 1030;
    }

    .sp-wrap {
        display: flex;
        flex: 1;
    }

    .sp-sidebar {
        width: 225px;
        flex-shrink: 0;
        background: #212529;
        display: flex;
        flex-direction: column;
        transition: margin .15s;
    }

    .sp-heading {
        padding: 1.75rem 1rem .75rem;
        font-size: .75rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #6c757d;
    }

    .sp-link {
        display: block;
        padding: .75rem 1rem;
        color: rgba(255, 255, 255, .5);
        text-decoration: none;
    }

    .sp-link i {
        width: 1.5rem;
        color: rgba(255, 255, 255, .25);
    }

    .sp-link:hover,
    .sp-link.active {
        color: #fff;
    }

    .sp-link.active i {
        color: #fff;
    }

    .sp-foot {
        margin-top: auto;
        padding: .75rem 1rem;
        background: #343a40;
        color: #fff;
        font-size: .85rem;
    }

    .sp-content {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
    }

    body.sp-toggled .sp-sidebar {
        margin-left: -225px;
    }

    @media (max-width: 991.98px) {
        .sp-sidebar {
            margin-left: -225px;
        }

        body.sp-toggled .sp-sidebar {
            margin-left: 0;
        }
    }
</style>

<body class="d-flex flex-column min-vh-100">

    <!-- START TOPBAR -->
    <nav class="sp-topbar navbar navbar-dark bg-dark px-3">
        <div class="d-flex align-items-center">
            <a class="navbar-brand me-3" href="{{ route('user.beranda') }}">
                <img src="{{ asset('assetsUser/img/logo-sipera.svg') }}" alt="SIPERA-UPI" height="40"></a>
            <button class="btn btn-link btn-sm text-white-50" type="button" aria-label="Buka tutup menu"
                onclick="document.body.classList.toggle('sp-toggled')"><i class="fas fa-bars"></i></button>
        </div>

        <ul class="navbar-nav flex-row align-items-center ms-auto gap-2">
            @guest
                <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Sign In</a></li>
                <li class="nav-item"><a class="btn btn-primary btn-sm" href="{{ route('register') }}">Sign Up</a></li>
            @endguest

            @auth
                @if (Auth::user()->isAdmin())
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a></li>
                @else
                    <li class="nav-item"><span class="navbar-text">Halo, {{ Str::before(Auth::user()->name, ' ') }}</span></li>
                @endif
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <a href="{{ route('logout') }}" class="btn btn-outline-light btn-sm"
                            onclick="event.preventDefault(); this.closest('form').submit();">Logout</a>
                    </form>
                </li>
            @endauth
        </ul>
    </nav>
    <!-- END TOPBAR -->

    <div class="sp-wrap">

        <!-- START SIDEBAR -->
        <aside class="sp-sidebar">
            <div class="sp-heading">Menu</div>

            <a class="sp-link {{ request()->routeIs('user.beranda') ? 'active' : '' }}"
                href="{{ route('user.beranda') }}">
                <i class="fas fa-house"></i> Beranda</a>
            <a class="sp-link {{ request()->routeIs('user.daftar-ruang') ? 'active' : '' }}"
                href="{{ route('user.daftar-ruang') }}">
                <i class="fas fa-door-open"></i> Daftar Ruang</a>

            @auth
                @if (!Auth::user()->isAdmin())
                    <a class="sp-link {{ request()->routeIs('peminjam.keranjang.*') ? 'active' : '' }}"
                        href="{{ route('peminjam.keranjang.index') }}">
                        <i class="fas fa-cart-shopping"></i> Ruang Pilihan</a>
                    <a class="sp-link {{ request()->routeIs('peminjam.pengajuan.*') ? 'active' : '' }}"
                        href="{{ route('peminjam.pengajuan.index') }}">
                        <i class="fas fa-clock-rotate-left"></i> Riwayat Saya</a>
                @endif
                <a class="sp-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                    <i class="fas fa-user"></i> Profil</a>

                <div class="sp-foot">
                    <div>{{ Auth::user()->name }}</div>
                    {{ Auth::user()->email }}
                </div>
            @endauth
        </aside>
        <!-- END SIDEBAR -->

        <div class="sp-content">

            <!-- START MAIN CONTENT -->
            <main class="flex-grow-1">
                @yield('content')
            </main>
            <!-- END MAIN CONTENT -->

            <!-- START FOOTER -->
            <footer class="py-5 bg-dark text-white mt-4">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-3 col-sm-6 mb-4">
                            <a class="h5 text-white text-decoration-none"
                                href="{{ route('user.beranda') }}">SIPERA-UPI</a>
                            <p class="mt-2">Sistem Peminjaman Ruangan Kampus UPI untuk memudahkan pengajuan dan
                                pencatatan peminjaman ruang.</p>
                            <div class="d-flex gap-3">
                                <a class="text-white" href="#"><i class="fa-solid fa-x"></i></a>
                                <a class="text-white" href="#"><i class="fa-brands fa-facebook-f"></i></a>
                                <a class="text-white" href="#"><i class="fa-brands fa-instagram"></i></a>
                                <a class="text-white" href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                            </div>
                        </div><!--- END COL -->
                        <div class="col-lg-2 col-sm-6 mb-4">
                            <h5>Navigasi</h5>
                            <ul class="list-unstyled mb-0">
                                <li><a class="text-white-50" href="{{ route('user.beranda') }}">Beranda</a></li>
                                <li><a class="text-white-50" href="{{ route('user.daftar-ruang') }}">Daftar Ruang</a>
                                </li>
                                @auth
                                    @if (Auth::user()->isAdmin())
                                        <li><a class="text-white-50" href="{{ route('admin.dashboard') }}">Admin</a></li>
                                    @endif
                                @endauth
                            </ul>
                        </div><!--- END COL -->
                        <div class="col-lg-2 col-sm-6 mb-4">
                            <h5>Kategori Ruang</h5>
                            <ul class="list-unstyled mb-0">
                                <li><a class="text-white-50" href="#">Aula</a></li>
                                <li><a class="text-white-50" href="#">Kelas</a></li>
                                <li><a class="text-white-50" href="#">Area Terbuka</a></li>
                                <li><a class="text-white-50" href="#">Ruang Rapat</a></li>
                            </ul>
                        </div><!--- END COL -->
                        <div class="col-lg-3 col-sm-6 mb-4">
                            <h5>Info Kontak</h5>
                            <p class="mb-1"><i class="fa-solid fa-location-dot me-2"></i>Jl. Veteran No. 8, Purwakarta.
                            </p>
                            <p class="mb-1"><i class="fa-solid fa-mobile-screen me-2"></i>(0264)200395</p>
                            <p class="mb-1"><i class="fa-solid fa-envelope me-2"></i>kampus_purwakarta@upi.edu</p>
                        </div><!--- END COL -->
                        <div class="col-lg-2 col-sm-6 mb-4">
                            <h5>Jam Layanan</h5>
                            <p>Senin - Jumat, 08.00 - 16.00 WIB.</p>
                        </div><!--- END COL -->
                    </div><!--- END ROW -->

                    <hr class="border-secondary">
                    <!-- START FOOTER COPYRIGHT -->
                    <p class="m-0 text-center text-white">&copy; 2026 SIPERA-UPI. All Rights Reserved.</p>
                    <!-- END FOOTER COPYRIGHT -->
                </div>
            </footer>
        </div><!-- tutup sp-content -->
    </div><!-- tutup sp-wrap -->
    <!-- END FOOTER -->

    <!-- Bootstrap core JS (dropdown, navbar collapse, alert yang bisa ditutup) -->
    <script src="{{ asset('assetsUser/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Core theme JS Blog Home -->
    <script src="{{ asset('assetsUser/js/scripts.js') }}"></script>
    @stack('scripts')
</body>

</html>