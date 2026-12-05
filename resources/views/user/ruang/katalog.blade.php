@extends('layout.user')

@section('title', 'Daftar Ruang - SIPERA-UPI')

@section('content')
    <!-- START SECTION TOP -->
    <header class="py-5 bg-light border-bottom mb-4">
        <div class="container">
            <div class="text-center my-4">
                <h1 class="fw-bolder">Daftar Ruang</h1>
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('user.beranda') }}">Home</a></li>
                    <li class="breadcrumb-item active">Daftar Ruang</li>
                </ol>
            </div>
        </div>
    </header>
    <!-- END SECTION TOP -->

    <!-- START DAFTAR RUANG -->
    <div class="container">
        <div class="row">
            <!-- Ruang 1: Aula Barat -->
            <div class="col-lg-4 col-md-6">
                <div class="card mb-4 h-100">
                    <img src="{{ asset('assetsUser/img/course/1.png') }}" class="card-img-top" alt="Aula Barat"
                        style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <div class="small text-muted">Aula</div>
                        <h2 class="card-title h4">Aula Barat (Albar)</h2>
                        <p class="card-text mb-1"><i class="fas fa-location-dot"></i> Kampus UPI</p>
                        <p class="card-text"><i class="fas fa-user"></i> Kapasitas 500 orang</p>
                        <div class="fw-bold">Sisa sesi - 3</div>
                    </div>
                </div>
            </div><!-- END COL -->
            
            <!-- Ruang 2: Barjad -->
            <div class="col-lg-4 col-md-6">
                <div class="card mb-4 h-100">
                    <img src="{{ asset('assetsUser/img/course/4.png') }}" class="card-img-top" alt="Barjad"
                        style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <div class="small text-muted">Area Terbuka</div>
                        <h2 class="card-title h4">Barjad (depan Normal School)</h2>
                        <p class="card-text mb-1"><i class="fas fa-location-dot"></i> Kampus UPI</p>
                        <p class="card-text"><i class="fas fa-user"></i> Kapasitas 300 orang</p>
                        <div class="fw-bold text-danger">Penuh</div>
                    </div>
                </div>
            </div><!-- END COL -->
        </div><!-- END ROW -->
    </div><!-- END CONTAINER -->
    <!-- END DAFTAR RUANG -->
@endsection