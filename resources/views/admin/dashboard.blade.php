@extends('layout.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang di halaman dashboard admin SIPERA-UPI')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card bg-primary text-white h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small">Total Ruang</div>
                        <div class="fs-2 fw-bold">{{ $totalRuang }}</div>
                    </div>
                    <i class="fas fa-door-open fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small">Ruang Tersedia</div>
                        <div class="fs-2 fw-bold">{{ $ruangTersedia }}</div>
                    </div>
                    <i class="fas fa-circle-check fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card bg-danger text-white h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small">Ruang Penuh</div>
                        <div class="fs-2 fw-bold">{{ $ruangPenuh }}</div>
                    </div>
                    <i class="fas fa-circle-xmark fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card bg-warning text-white h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small">Total Kategori</div>
                        <div class="fs-2 fw-bold">{{ $totalKategori }}</div>
                    </div>
                    <i class="fas fa-clock-rotate-left fa-3x opacity-50"></i>
                </div>
            </div>
        </div>

    </div>
@endsection