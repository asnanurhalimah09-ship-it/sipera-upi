@extends('layout.admin')

@section('title', 'Tambah Ruang')
@section('subtitle', 'Isi formulir berikut untuk menambah ruang baru')

@section('content')
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.ruang.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @include('admin.ruang._form')

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Simpan
                    </button>
                    <a href="{{ route('admin.ruang.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection