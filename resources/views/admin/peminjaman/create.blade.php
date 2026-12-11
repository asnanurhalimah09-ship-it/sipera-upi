@extends('layout.admin')

@section('title', 'Input Peminjaman Manual')
@section('subtitle', 'Untuk peminjam yang datang langsung dan dibantu admin')

@section('content')
    @include('admin._alert')
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.peminjaman.store') }}" method="POST">
                @csrf

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="user_id" class="form-label">Peminjam</label>
                        <select id="user_id" name="user_id" class="form-select @error('user_id') is-invalid @enderror">
                            <option value="">-- Pilih peminjam --</option>
                            @foreach ($pengguna as $item)
                                <option value="{{ $item->id }}" @selected(old('user_id') == $item->id)>
                                    {{ $item->name }} ({{ $item->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="ruang_id" class="form-label">Ruang</label>
                        <select id="ruang_id" name="ruang_id" class="form-select @error('ruang_id') is-invalid @enderror">
                            <option value="">-- Pilih ruang --</option>
                            @foreach ($ruang as $item)
                                <option value="{{ $item->id }}" @selected(old('ruang_id') == $item->id)>
                                    {{ $item->nama_ruang }} (sisa {{ $item->sisa_sesi }} sesi)
                                </option>
                            @endforeach
                        </select>
                        @error('ruang_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="nama_kegiatan" class="form-label">Nama Kegiatan</label>
                        <input type="text" id="nama_kegiatan" name="nama_kegiatan" value="{{ old('nama_kegiatan') }}"
                            class="form-control @error('nama_kegiatan') is-invalid @enderror">
                        @error('nama_kegiatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="tanggal_pakai" class="form-label">Tanggal Pakai</label>
                        <input type="date" id="tanggal_pakai" name="tanggal_pakai" value="{{ old('tanggal_pakai') }}"
                            class="form-control @error('tanggal_pakai') is-invalid @enderror">
                        @error('tanggal_pakai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="jam_mulai" class="form-label">Jam Mulai</label>
                        <input type="time" id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai') }}"
                            class="form-control @error('jam_mulai') is-invalid @enderror">
                        @error('jam_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="jam_selesai" class="form-label">Jam Selesai</label>
                        <input type="time" id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai') }}"
                            class="form-control @error('jam_selesai') is-invalid @enderror">
                        @error('jam_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Simpan
                    </button>
                    <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection