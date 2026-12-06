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
            @forelse ($ruang as $item)
                <div class="col-lg-4 col-md-6">
                    <div class="card mb-4 h-100">
                        <img src="{{ asset('assetsUser/img/' . $item->foto) }}" class="card-img-top"
                            alt="{{ $item->nama_ruang }}" style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <div class="small text-muted">{{ $item->kategori->nama_kategori }}</div>
                            <h2 class="card-title h4">{{ $item->nama_ruang }}</h2>
                            <p class="card-text mb-1"><i class="fas fa-location-dot"></i> {{ $item->lokasi }}</p>
                            <p class="card-text mb-1"><i class="fas fa-user"></i> Kapasitas {{ $item->kapasitas }}orang</p>
                            <p class="card-text"><i class="fas fa-square-check"></i> {{ $item->fasilitas }}</p>
                            @if ($item->sisa_sesi > 0)
                                <div class="fw-bold">Sisa sesi - {{ $item->sisa_sesi }}</div>
                            @else
                                <div class="fw-bold text-danger">Penuh</div>
                            @endif
                        </div>
                    </div>
                </div><!-- END COL -->
            @empty
                <div class="col-12 text-center">
                    <p>Ruang tidak ditemukan.</p>
                </div>
            @endforelse
        </div><!-- END ROW -->
    </div><!-- END CONTAINER -->
    <!-- END DAFTAR RUANG -->
@endsection