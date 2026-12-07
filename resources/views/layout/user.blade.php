<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these
tags -->
    <meta name="description" content="Sistem Peminjaman Ruangan Kampus UPI">
    <meta name="keywords" content="peminjaman, ruangan, upi, aula, kelas, sipera">
    <!-- SITE TITLE -->
    <title>@yield('title', 'SIPERA-UPI - Sistem Peminjaman Ruangan')</title>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assetsUser/assets/favicon.ico') }}">
    <!-- Core theme CSS Blog Home (sudah termasuk Bootstrap 5) -->
    <link href="{{ asset('assetsUser/css/styles.css') }}" rel="stylesheet">
    <!-- Font Awesome (ikon), disalin lokal supaya bisa offline -->
    <script src="{{ asset('assetsUser/libs/fontawesome/js/all.min.js') }}"></script>
    @stack('styles')
</head>

<body class="d-flex flex-column min-vh-100">

    <!-- START NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('user.beranda') }}">SIPERA-UPI</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('user.beranda') ? 'active' : '' }}" href="{{ route('user.beranda') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('user.daftar-ruang') ? 'active' : '' }}" href="{{ route('user.daftar-ruang') }}">Daftar Ruang</a></li>

                    {{-- Tampil hanya untuk tamu (belum login) --}}
                    @guest
                        <li class="nav-item ms-lg-3"><a class="nav-link" href="{{ route('login') }}">Sign In</a></li>
                        <li class="nav-item ms-lg-2"><a class="btn btn-primary btn-sm" href="{{ route('register') }}">Sign Up</a></li>
                    @endguest

                    {{-- Tampil hanya untuk yang sudah login --}}
                    @auth
                        @if (Auth::user()->isAdmin())
                            <li class="nav-item ms-lg-3"><a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a></li>
                        @else
                            <li class="nav-item ms-lg-3"><span class="navbar-text">Halo, {{ Str::before(Auth::user()->name, ' ') }}</span></li>
                        @endif
                        <li class="nav-item ms-lg-2">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <a href="{{ route('logout') }}" class="btn btn-outline-light btn-sm"
                                    onclick="event.preventDefault(); this.closest('form').submit();">Logout</a>
                            </form>
                        </li>
                    @endauth

                </ul>
            </div>
        </div>
    </nav>
    <!-- END NAVBAR -->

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
                    <a class="h5 text-white text-decoration-none" href="{{ route('user.beranda') }}">SIPERA-UPI</a>
                    <p class="mt-2">Sistem Peminjaman Ruangan Kampus UPI untuk memudahkan pengajuan dan pencatatan
                        peminjaman ruang.</p>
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
                        <li><a class="text-white-50" href="{{ route('user.beranda') }}">Home</a></li>
                        <li><a class="text-white-50" href="{{ route('user.daftar-ruang') }}">Daftar Ruang</a></li>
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
                    <p class="mb-1"><i class="fa-solid fa-location-dot me-2"></i>Universitas Pendidikan Indonesia</p>
                    <p class="mb-1"><i class="fa-solid fa-mobile-screen me-2"></i>(isi nomor kontak pengelola)</p>
                    <p class="mb-1"><i class="fa-solid fa-envelope me-2"></i>(isi email pengelola)</p>
                </div><!--- END COL -->
                <div class="col-lg-2 col-sm-6 mb-4">
                    <h5>Jam Layanan</h5>
                    <p>Senin - Jumat, 08.00 - 16.00 WIB (contoh, sesuaikan).</p>
                </div><!--- END COL -->
            </div><!--- END ROW -->

            <hr class="border-secondary">
            <!-- START FOOTER COPYRIGHT -->
            <p class="m-0 text-center text-white">&copy; 2026 SIPERA-UPI. All Rights Reserved.</p>
            <!-- END FOOTER COPYRIGHT -->
        </div>
    </footer>
    <!-- END FOOTER -->

    <!-- Bootstrap core JS (dropdown, navbar collapse, alert yang bisa ditutup) -->
    <script src="{{ asset('assetsUser/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Core theme JS Blog Home -->
    <script src="{{ asset('assetsUser/js/scripts.js') }}"></script>
    @stack('scripts')
</body>

</html>