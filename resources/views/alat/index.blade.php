@extends('layouts.app')

@section('title', 'Data Alat Medis')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Data Alat Medis</h5>
        <a href="{{ route('alat.create') }}" class="btn btn-light btn-sm">
            + Tambah Alat
        </a>
    </div>

    <div class="card-body">
<div class="table-responsive">
    <table class="table table-striped table-hover table-bordered align-middle text-center">
        <thead class="table-primary">
            <tr>
                <th width="5%">No</th>
                <th class="text-start">Nama Alat</th>
                <th width="18%">Foto</th>
                <th width="22%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($alat as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>

                <td class="text-start fw-semibold">
                    {{ $item->nama_alat }}
                </td>

                <td>
                    @if($item->foto_alat)
                        <img src="{{ asset('storage/'.$item->foto_alat) }}"
                             class="img-thumbnail rounded"
                             style="max-width: 90px">
                    @else
                        <span class="badge bg-secondary">Tidak ada</span>
                    @endif
                </td>

                <td>
                    <div class="d-flex justify-content-center gap-2">
                        <a href="{{ route('alat.edit', $item->id_alat) }}"
                           class="btn btn-warning btn-sm">
                            ✏️ Edit
                        </a>

                        <form action="{{ route('alat.destroy', $item->id_alat) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                🗑️ Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-muted py-4">
                    Data alat medis belum tersedia
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>


        <div class="d-flex justify-content-end">
            {{ $alat->links() }}
        </div>
    </div>
</div>
@endsection
