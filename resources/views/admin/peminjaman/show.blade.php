@extends('layout.admin')

@section('title', 'Detail Peminjaman')
@section('subtitle', 'Informasi lengkap satu peminjaman')

@section('content')
    <div class="card mb-4">
        <div class="card-body">
            <h4 class="mb-3">{{ $peminjaman->nama_kegiatan }}</h4>

            <table class="table table-borderless" style="max-width: 560px;">
                <tr>
                    <th style="width: 160px;">Peminjam</th>
                    <td>{{ $peminjaman->user->name }} ({{ $peminjaman->user->email }})</td>
                </tr>
                <tr>
                    <th>Program Studi</th>
                    <td>{{ $peminjaman->prodi ?? '-' }}</td>
                </tr>
                <tr>
                    <th>NIM / NIP</th>
                    <td>{{ $peminjaman->nim ?? '-' }}</td>
                </tr>
                <tr>
                    <th>No. WhatsApp</th>
                    <td>{{ $peminjaman->no_whatsapp ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Penyelenggara</th>
                    <td>{{ $peminjaman->penyelenggara ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Ruang</th>
                    <td>{{ $peminjaman->ruang->nama_ruang }}, {{ $peminjaman->ruang->lokasi }}</td>
                </tr>
                <tr>
                    <th>Tanggal pakai</th>
                    <td>{{ $peminjaman->tanggal_pakai }}</td>
                </tr>
                <tr>
                    <th>Jam</th>
                    <td>{{ $peminjaman->jam_mulai }} - {{ $peminjaman->jam_selesai }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td><span class="badge {{ match ($peminjaman->status_kelas) {'pending' => 'bg-warning text-dark', 'success' => 'bg-success', default => 'bg-danger',} }}">{{ $peminjaman->status_label }}</span></td>
                </tr>
                <tr>
                    <th>Diajukan</th>
                    <td>{{ $peminjaman->created_at }}</td>
                </tr>
                <tr>
                    <th>Cara input</th>
                    <td>
                        @if ($peminjaman->dibuat_oleh_admin)
                            Input manual oleh admin
                        @else
                            Diajukan lewat website
                        @endif
                    </td>
                </tr>
            </table>

            <div class="d-flex gap-2">
                @if (in_array($peminjaman->status, ['menunggu', 'dipakai']))
                    <a href="{{ route('admin.peminjaman.edit', $peminjaman) }}" class="btn btn-warning">
                        <i class="fas fa-pen"></i> Proses </a>
                @endif
                <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-secondary"> Kembali</a>
            </div>
        </div>
    </div>
@endsection