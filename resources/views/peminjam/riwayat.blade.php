@extends('layout.user')

@section('title', 'Riwayat Saya - SIPERA-UPI')

@section('content')
    <!-- START SECTION TOP -->
    <header class="py-5 bg-light border-bottom mb-4">
        <div class="container">
            <div class="text-center my-4">
                <h1 class="fw-bolder">Riwayat Saya</h1>
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('user.beranda') }}">Beranda</a></li>
                    <li class="breadcrumb-item active">Riwayat Saya</li>
                </ol>
            </div>
        </div>
    </header>
    <!-- END SECTION TOP -->

    <!-- START RIWAYAT -->
    <div class="container">
        @include('admin._alert')

        <div class="card mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Ruang</th>
                                <th>Kegiatan</th>
                                <th>Tanggal Pakai</th>
                                <th>Jam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($peminjaman as $item)
                                <tr>
                                    <td>{{ $peminjaman->firstItem() + $loop->index }}</td>
                                    <td>{{ $item->ruang->nama_ruang }}</td>
                                    <td>{{ $item->nama_kegiatan }}</td>
                                    <td>{{ $item->tanggal_pakai }}</td>
                                    <td>{{ $item->jam_mulai }} - {{ $item->jam_selesai }}</td>
                                    <td>
                                        <strong>{{ $item->status_label }}</strong>
                                        @if ($item->status_label == 'Terlambat')
                                            <div class="small text-danger">Tanggal pakai sudah lewat. Segera laporkan selesai ke admin.</div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada pengajuan peminjaman.</td>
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

        <div class="card mb-4">
            <div class="card-header">Ketentuan Peminjaman</div>
            <div class="card-body">
                <ul class="mb-0">
                    <li>Ajukan paling lambat H-5 sebelum tanggal pakai, durasi maksimal 1 hari.</li>
                    <li>Status <strong>Menunggu</strong> berarti pengajuan belum diproses admin.</li>
                    <li>Setelah selesai dipakai, kirim dan laporkan bukti berupa foto ruangan (sebelum dan sesudah dipakai) ke <a href="https://wa.me/628656274673" target="_blank" rel="noopener">08656274673</a> (Sipera-upi), setelah konfirmasi admin agar status menjadi <strong>Selesai</strong>.</li>
                    <li><strong>Ingat!</strong> Jika tanggal pakai sudah lewat dan belum dilaporkan selesai, status menjadi
                        <strong>Terlambat</strong>. Sanksi: Teguran dan sanksi lanjutan oleh pengurus.
                    </li>
                    </ul>
            </div>
        </div>
    </div>
    <!-- END RIWAYAT -->
@endsection