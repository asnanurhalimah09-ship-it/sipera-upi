@extends('layout.admin')

@section('title', 'Data Peminjaman')
@section('subtitle', 'Halaman transaksi: semua pengajuan dan peminjaman ruang')

@section('content')
    @include('admin._alert')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <form action="{{ route('admin.peminjaman.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama kegiatan...">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                <option value="menunggu" @selected(request('status') == 'menunggu')>Menunggu</option>
                <option value="dipakai" @selected(request('status') == 'dipakai')>Dipakai</option>
                <option value="selesai" @selected(request('status') == 'selesai')>Selesai</option>
                <option value="ditolak" @selected(request('status') == 'ditolak')>Ditolak</option>
            </select>
            <button type="submit" class="btn btn-primary text-nowrap">
                <i class="fas fa-search"></i> Cari
            </button>
        </form>
        <a href="{{ route('admin.peminjaman.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Input Manual
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Data Peminjaman
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Peminjam</th>
                            <th>Ruang</th>
                            <th>Kegiatan</th>
                            <th>Tanggal &amp; Jam</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peminjaman as $item)
                                        <tr>
                                            <td>{{ $peminjaman->firstItem() + $loop->index }}</td>
                                            <td>
                                                {{ $item->user->name }}
                                                @if ($item->dibuat_oleh_admin)
                                                    <small class="text-muted">(manual)</small>
                                                @endif
                                            </td>
                                            <td>{{ $item->ruang->nama_ruang }}</td>
                                            <td>{{ $item->nama_kegiatan }}</td>
                                            <td>{{ $item->tanggal_pakai }}, {{ $item->jam_mulai }} - {{ $item->jam_selesai }}</td>
                                            <td><span class="badge {{ match ($item->status_kelas) { 'pending' => 'bg-warning text-dark',
                            'success' => 'bg-success', default => 'bg-danger'} }}">{{ $item->status_label }}</span></td>
                                            <td>
                                                <div class="d-flex justify-content-center gap-2">
                                                    <a href="{{ route('admin.peminjaman.show', $item) }}" class="btn btn-primary btn-sm">
                                                        <i class="fas fa-eye"></i> Detail
                                                    </a>
                                                    @if (in_array($item->status, ['menunggu', 'dipakai']))
                                                        <a href="{{ route('admin.peminjaman.edit', $item) }}" class="btn btn-warning btn-sm">
                                                            <i class="fas fa-pen"></i> Proses
                                                        </a>
                                                    @endif
                                                    <form action="{{ route('admin.peminjaman.destroy', $item) }}" method="POST"
                                                        onsubmit="return confirm('Hapus data peminjaman ini?')">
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
                                <td colspan="7" class="text-center">Belum ada data peminjaman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3 d-flex justify-content-center">
                {{ $peminjaman->links() }}
            </div>
        </div>
    </div>
@endsection