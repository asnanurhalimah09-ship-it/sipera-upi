@extends('layout.user')

@section('title', 'Daftar Ruang - SIPERA-UPI')

@push('styles')
    <style>
        .paging-bawah nav > div.d-sm-flex { flex-direction: column-reverse; }
        .paging-bawah nav p.small { margin-bottom: 0; text-align: center; }
    </style>
@endpush

@section('content')
    <!-- START SECTION TOP -->
    <header class="py-5 bg-light border-bottom mb-4">
        <div class="container">
            <div class="text-center my-4">
                <h1 class="fw-bolder">Daftar Ruang</h1>
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('user.beranda') }}">Beranda</a></li>
                    <li class="breadcrumb-item active">Daftar Ruang</li>
                </ol>
            </div>
        </div>
    </header>
    <!-- END SECTION TOP -->

    <!-- START DAFTAR RUANG -->
    <div class="container">
        @include('admin._alert')
        <form action="{{ route('user.daftar-ruang') }}" method="GET" class="d-flex gap-2 mb-4">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama ruang...">
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>

        <div class="row">
            @forelse ($ruang as $item)
                <div class="col-lg-4 col-md-6">
                    <div class="card mb-4 h-100">
                        <img src="{{ $item->foto_url }}" class="card-img-top" alt="{{ $item->nama_ruang }}"
                            style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <div class="small text-muted">{{ $item->kategori->nama_kategori }}</div>
                            <h2 class="card-title h4">{{ $item->nama_ruang }}</h2>
                            <p class="card-text mb-1"><i class="fas fa-location-dot"></i> {{ $item->lokasi }}</p>
                            <p class="card-text mb-1"><i class="fas fa-user"></i> Kapasitas {{ $item->kapasitas }} orang</p>
                            <p class="card-text"><i class="fas fa-square-check"></i> {{ $item->fasilitas }}</p>
                            @if ($item->sisa_sesi > 0)
                                <div class="fw-bold">Sisa sesi - {{ $item->sisa_sesi }}</div>
                            @else
                                <div class="fw-bold text-danger">Penuh</div>
                            @endif

                            {{-- Tombol pilih hanya untuk peminjam (role user) dan ruang yang masih tersedia --}}
                            @auth
                                @if (!Auth::user()->isAdmin() && $item->sisa_sesi > 0)
                                    <form action="{{ route('peminjam.keranjang.store') }}" method="POST" class="mt-3">
                                        @csrf
                                        <input type="hidden" name="ruang_id" value="{{ $item->id }}">
                                        <button type="submit" class="btn btn-primary">Pilih Ruang</button>
                                    </form>
                                @endif
                            @endauth

                            @guest
                                <div class="mt-3">
                                    <a href="{{ route('login') }}" class="btn btn-primary">Login untuk meminjam</a>
                                </div>
                            @endguest
                        </div>
                    </div>
                </div><!-- END COL -->
            @empty
                <div class="col-12 text-center">
                    <p>Ruang tidak ditemukan.</p>
                </div>
            @endforelse
        </div><!-- END ROW -->

        <div class="paging-bawah d-flex justify-content-center mb-4">
            {{ $ruang->links() }}
        </div>

    </div><!-- END CONTAINER -->
    <!-- END DAFTAR RUANG -->
@endsection