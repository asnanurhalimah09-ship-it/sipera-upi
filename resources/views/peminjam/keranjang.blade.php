@extends('layout.user')

@section('title', 'Ruang Pilihan - SIPERA-UPI')

@section('content')
    <!-- START SECTION TOP -->
    <header class="py-5 bg-light border-bottom mb-4">
        <div class="container">
            <div class="text-center my-4">
                <h1 class="fw-bolder">Ruang Pilihan</h1>
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('user.beranda') }}">Beranda</a></li>
                    <li class="breadcrumb-item active">Ruang Pilihan</li>
                </ol>
            </div>
        </div>
    </header>
    <!-- END SECTION TOP -->

    <!-- START RUANG PILIHAN -->
    <div class="container">
        @include('admin._alert')

        <div class="row g-4">
            <div class="col-lg-12">
                <div class="card mb-4">
                    <div class="card-header">Ruang yang Dipilih</div>
                    <div class="card-body">
                        <div class="table-responsive"></div>
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Ruang</th>
                                    <th>Lokasi</th>
                                    <th>Sisa Sesi</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($keranjang as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->ruang->nama_ruang }}</td>
                                        <td>{{ $item->ruang->lokasi }}</td>
                                        <td>{{ $item->ruang->sisa_sesi }}</td>
                                        <td class="text-center">
                                            <form action="{{ route('peminjam.keranjang.destroy', $item) }}" method="POST"
                                                onsubmit="return confirm('Hapus ruang ini dari Ruang Pilihan?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            Belum ada ruang yang dipilih. <a href="{{ route('user.daftar-ruang') }}">Pilih
                                                ruang</a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>


            <div class="col-lg-12">
                <div class="card mb-4">
                    <div class="card-header">Ajukan Peminjaman</div>
                    <div class="card-body">
                        <form action="{{ route('peminjam.pengajuan.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="nama_kegiatan" class="form-label">Nama Kegiatan</label>
                                <input type="text" id="nama_kegiatan" name="nama_kegiatan"
                                    value="{{ old('nama_kegiatan') }}"
                                    class="form-control @error('nama_kegiatan') is-invalid @enderror">
                                @error('nama_kegiatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="prodi" class="form-label">Program Studi (Prodi)</label>
                                    <input type="text" id="prodi" name="prodi" value="{{ old('prodi') }}"
                                        class="form-control @error('prodi') is-invalid @enderror">
                                    @error('prodi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="nim" class="form-label">NIM / NIP</label>
                                    <input type="text" id="nim" name="nim" value="{{ old('nim') }}"
                                        class="form-control @error('nim') is-invalid @enderror">
                                    @error('nim')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="no_whatsapp" class="form-label">Nomor WhatsApp</label>
                                    <input type="text" id="no_whatsapp" name="no_whatsapp" value="{{ old('no_whatsapp') }}"
                                        placeholder="Contoh: 081234567890"
                                        class="form-control @error('no_whatsapp') is-invalid @enderror">
                                    @error('no_whatsapp')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            <div class="mb-3">
                                <label for="penyelenggara" class="form-label">Penyelenggara / Organisasi (opsional)</label>
                                <input type="text" id="penyelenggara" name="penyelenggara"
                                    value="{{ old('penyelenggara') }}" placeholder="Contoh: HIMA PSTI"
                                    class="form-control @error('penyelenggara') is-invalid @enderror">
                                @error('penyelenggara')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="tanggal_pakai" class="form-label">Tanggal Pakai</label>
                                <input type="date" id="tanggal_pakai" name="tanggal_pakai"
                                    value="{{ old('tanggal_pakai') }}"
                                    class="form-control @error('tanggal_pakai') is-invalid @enderror">
                                @error('tanggal_pakai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label for="jam_mulai" class="form-label">Jam Mulai</label>
                                    <input type="time" id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai') }}"
                                        class="form-control @error('jam_mulai') is-invalid @enderror">
                                    @error('jam_mulai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label for="jam_selesai" class="form-label">Jam Selesai</label>
                                    <input type="time" id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai') }}"
                                        class="form-control @error('jam_selesai') is-invalid @enderror">
                                    @error('jam_selesai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <p id="pesan-jam" class="text-danger small"></p>

                            <button type="submit" id="btn-ajukan" class="btn btn-primary">Ajukan Peminjaman</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END RUANG PILIHAN -->
@endsection

@push('scripts')
    <script>
        // Validasi jam dengan JavaScript DOM 
        const jamMulai = document.getElementById("jam_mulai");
        const jamSelesai = document.getElementById("jam_selesai");
        const pesanJam = document.getElementById("pesan-jam");
        const btnAjukan = document.getElementById("btn-ajukan");

        btnAjukan.addEventListener("click", function (event) {
            if (jamMulai.value !== "" && jamSelesai.value !== "" && jamSelesai.value <= jamMulai.value) {
                event.preventDefault(); // batalkan pengiriman form
                pesanJam.innerText = "Jam selesai harus lebih besar dari jam mulai.";
            } else {
                pesanJam.innerText = "";
            }
        });
    </script>
@endpush