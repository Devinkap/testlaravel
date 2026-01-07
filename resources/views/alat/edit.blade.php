@extends('layouts.app')

@section('title', 'Edit Alat Medis')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-warning">
        <h5 class="mb-0">Edit Alat Medis</h5>
    </div>

    <div class="card-body">
        <form action="{{ route('alat.update', $alat->id_alat) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Alat</label>
                <input type="text" name="nama_alat" class="form-control"
                       value="{{ $alat->nama_alat }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Foto Alat</label>
                <input type="file" name="foto_alat" class="form-control">
            </div>

            @if($alat->foto_alat)
            <div class="mb-3">
                <label class="form-label">Foto Saat Ini</label><br>
                <img src="{{ asset('storage/'.$alat->foto_alat) }}" 
                     class="img-thumbnail"
                     width="150">
            </div>
            @endif

            <div class="d-flex justify-content-between">
                <a href="{{ route('alat.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
                <button class="btn btn-warning">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
