@extends('layouts.app')

@section('title', 'Tambah Alat Medis')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Tambah Alat Medis</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('alat.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Alat</label>
                <input type="text" name="nama_alat" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Foto Alat</label>
                <input type="file" name="foto_alat" class="form-control">
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('alat.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
                <button class="btn btn-success">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
