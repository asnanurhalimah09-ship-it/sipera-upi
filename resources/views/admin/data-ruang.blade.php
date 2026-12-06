@extends('layout.admin')

@section('title', 'Data Ruang')
@section('subtitle', 'Data ruangan kampus UPI yang dapat dipinjam')

@section('content')
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Data Ruang
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Ruang</th>
                            <th>Lokasi</th>
                            <th>Kategori</th>
                            <th>Kapasitas</th>
                            <th>Sisa Sesi</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ruang as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->nama_ruang }}</td>
                                <td>{{ $item->lokasi }}</td>
                                <td>{{ $item->kategori->nama_kategori }}</td>
                                <td>{{ $item->kapasitas }} orang</td>
                                <td>{{ $item->sisa_sesi }}</td>
                                <td>
                                    @if ($item->sisa_sesi > 0)
                                        <span class="badge bg-success">Tersedia</span>
                                    @else
                                        <span class="badge bg-danger">Penuh</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="#" class="btn btn-primary btn-sm">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                        <a href="#" class="btn btn-warning btn-sm">
                                            <i class="fas fa-pen"></i> Edit
                                        </a>
                                        <a href="#" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">Belum ada data ruang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>  

        </div> 
    </div> 
@endsection