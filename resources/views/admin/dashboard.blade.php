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
            <div class="card bg-warning text-white h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small">Pengajuan Menunggu</div>
                        <div class="fs-2 fw-bold">{{ $pengajuanMenunggu }}</div>
                    </div>
                    <i class="fas fa-hourglass-half fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card bg-danger text-white h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small">Sedang Dipakai</div>
                        <div class="fs-2 fw-bold">{{ $sedangDipakai }}</div>
                    </div>
                    <i class="fas fa-clock-rotate-left fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Pengajuan Terbaru
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Peminjam</th>
                            <th>Ruang</th>
                            <th>Tanggal Pakai</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($terbaru as $item)
                             <tr>
                                  <td>{{ $item->user->name }}</td>
                                  <td>{{ $item->ruang->nama_ruang }}</td>
                                  <td>{{ $item->tanggal_pakai }}</td>
                                  <td><span class="badge {{ match ($item->status_kelas) { 'pending' => 'bg-warning text-dark', 'success' => 'bg-success', default => 'bg-danger'} }}">{{ $item->status_label }}</span></td>
                             </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Belum ada pengajuan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection