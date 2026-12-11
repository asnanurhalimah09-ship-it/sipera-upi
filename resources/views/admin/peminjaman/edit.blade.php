@extends('layout.admin')

@section('title', 'Proses Peminjaman')
@section('subtitle', 'Setujui, tolak, atau tandai selesai')

@section('content')
    <div class="card mb-4">
        <div class="card-body">
            <p class="mb-1"><strong>{{ $peminjaman->nama_kegiatan }}</strong></p>
            <p class="mb-4">
                {{ $peminjaman->user->name }} &middot; {{ $peminjaman->ruang->nama_ruang }} &middot;
                {{ $peminjaman->tanggal_pakai }}, {{ $peminjaman->jam_mulai }} - {{ $peminjaman->jam_selesai }}
            </p>

            <form action="{{ route('admin.peminjaman.update', $peminjaman) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4" style="max-width: 320px;">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="menunggu" @selected(old('status', $peminjaman->status) == 'menunggu')>Menunggu</option>
                        <option value="dipakai" @selected(old('status', $peminjaman->status) == 'dipakai')>Dipakai (setujui)</option>
                        <option value="ditolak" @selected(old('status', $peminjaman->status) == 'ditolak')>Ditolak</option>
                        <option value="selesai" @selected(old('status', $peminjaman->status) == 'selesai')>Selesai</option>
                        <option value="terlambat" @selected(old('status', $peminjaman->status) == 'terlambat')>Terlambat</option>
                    </select>
                    
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection