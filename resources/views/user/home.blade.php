@extends('layout.user')

@section('content')
    <!-- START HOME -->
    <header class="py-5 bg-light border-bottom mb-4">
        <div class="container">
            <div class="text-center my-5">
                <h1 class="fw-bolder"><span class="text-primary">SIPERA-UPI</span> Pinjam Ruang Kampus Jadi Lebih
                    Mudah</h1>
                <p class="lead mb-0">Lihat ruangan yang tersedia, pilih ruangan, lalu ajukan peminjaman.</p>
                <p class="mt-3 mb-0 text-muted"><i class="fas fa-user"></i> <strong>{{ $totalRuang }}</strong> Ruang terdaftar</p>
            </div>
        </div>
    </header>
    <!-- END HOME -->

    <div class="container">
        <div class="row">
            <!-- START COUNTER -->
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card mb-4 text-center">
                            <div class="card-body">
                                <i class="fas fa-house fa-2x text-primary mb-2"></i>
                                <h2 class="card-title">{{ $totalRuang }}</h2>
                                <p class="card-text">Total Ruang</p>
                            </div>
                        </div>
                    </div><!-- END COL -->
                    <div class="col-md-4">
                        <div class="card mb-4 text-center">
                            <div class="card-body">
                                <i class="fas fa-square-check fa-2x text-success mb-2"></i>
                                <h2 class="card-title">{{ $ruangTersedia }}</h2>
                                <p class="card-text">Ruang Tersedia</p>
                            </div>
                        </div>
                    </div><!-- END COL -->
                    <div class="col-md-4">
                        <div class="card mb-4 text-center">
                            <div class="card-body">
                                <i class="fas fa-table-columns fa-2x text-warning mb-2"></i>
                                <h2 class="card-title">{{ $totalKategori }}</h2>
                                <p class="card-text">Kategori Ruang</p>
                            </div>
                        </div>
                    </div><!-- END COL -->
                </div><!--- END ROW -->
            </div>
            <!-- END COUNTER -->

            <!-- Side widgets -->
            <div class="col-lg-4">
                <!-- Search widget -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form action="{{ route('user.daftar-ruang') }}" method="GET">
                            <div class="input-group">
                                <input type="text" name="q" class="form-control" placeholder="Cari nama ruang di sini"
                                    required="required">
                                <button type="submit" class="btn btn-primary">Search <i class="fas fa-paper-plane"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div><!--- END ROW -->
    </div><!--- END CONTAINER -->
@endsection