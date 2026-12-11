@extends('layout.admin')

@section('title', 'Data Ruang')
@section('subtitle', 'Data ruangan kampus UPI yang dapat dipinjam')

@push('styles')
    <style>
        .paging-bawah nav > div.d-sm-flex { flex-direction: column-reverse; }
        .paging-bawah nav p.small { margin-bottom: 0; text-align: center; }
    </style>
@endpush

@section('content')
    @include('admin._alert')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <form action="{{ route('admin.ruang.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama ruang...">
            <button type="submit" class="btn btn-primary text-nowrap">
                <i class="fas fa-search"></i> Cari
            </button>
        </form>

        <a href="{{ route('admin.ruang.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Ruang
        </a>
    </div>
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
                                <td>{{ $ruang->firstItem() + $loop->index }}</td>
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
                                        <a href="{{ route('admin.ruang.show', $item) }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                        <a href="{{ route('admin.ruang.edit', $item) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-pen"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.ruang.destroy', $item) }}" method="POST"
                                            onsubmit="return confirm('Hapus ruang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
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
           
            <div class="paging-bawah mt-3 d-flex justify-content-center">
                {{ $ruang->links() }}
            </div>
        </div>
    </div>
@endsection