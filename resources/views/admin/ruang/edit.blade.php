@extends('layout.admin')

@section('title', 'Ubah Ruang')
@section('subtitle', 'Perbarui data ruang yang dipilih')

@section('content')
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.ruang.update', $ruang) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('admin.ruang._form')

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.ruang.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection