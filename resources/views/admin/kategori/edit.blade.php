@extends('layout.admin')

@section('title', 'Ubah Kategori')
@section('subtitle', 'Perbarui nama kategori yang dipilih')

@section('content')
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.kategori.update', $kategori) }}" method="POST">
                @csrf
                @method('PUT')
                
                @include('admin.kategori._form')
                
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection