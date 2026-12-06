@extends('layout.admin')

@section('title', 'Detail Ruang')
@section('subtitle', 'Informasi lengkap satu ruang')

@section('content')
    <div class="card mb-4">
        <div class="card-body">
            <h4 class="mb-3">{{ $ruang->nama_ruang }}</h4>

            <img src="{{ $ruang->foto_url }}" alt="Foto {{ $ruang->nama_ruang }}" class="img-thumbnail mb-3"
                style="max-height: 220px;">

            <table class="table table-borderless" style="max-width: 560px;">
                <tr>
                    <th style="width: 160px;">Lokasi</th>
                    <td>{{ $ruang->lokasi }}</td>
                </tr>
                <tr>
                    <th>Fasilitas</th>
                    <td>{{ $ruang->fasilitas }}</td>
                </tr>
                <tr>
                    <th>Kategori</th>
                    <td>{{ $ruang->kategori->nama_kategori }}</td>
                </tr>
                <tr>
                    <th>Kapasitas</th>
                    <td>{{ $ruang->kapasitas }} orang</td>
                </tr>
                <tr>
                    <th>Sisa Sesi</th>
                    <td>{{ $ruang->sisa_sesi }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if ($ruang->sisa_sesi > 0)
                            <span class="badge bg-success">Tersedia</span>
                        @else
                            <span class="badge bg-danger">Penuh</span>
                        @endif
                    </td>
                </tr>
            </table>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.ruang.edit', $ruang) }}" class="btn btn-warning">
                    <i class="fas fa-pen"></i> Edit
                </a>
                <a href="{{ route('admin.ruang.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </div>
    </div>
@endsection