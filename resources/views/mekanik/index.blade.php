@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="outfit fw-bold text-dark">Data Mekanik</h2>
                <p class="text-muted mb-0">Kelola daftar tim mekanik / teknisi bengkel Anda.</p>
            </div>
            <a href="{{ route('mekanik.create') }}" class="btn btn-indigo">
                <i class="fa-solid fa-plus-circle me-2"></i>Tambah Mekanik
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable align-middle">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Nama Lengkap</th>
                            <th>Spesialisasi</th>
                            <th>Nomor Telepon</th>
                            <th style="width: 150px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mekaniks as $index => $mekanik)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $mekanik->nama_lengkap }}</td>
                                <td>
                                    <span class="badge badge-premium bg-info-subtle text-info">{{ $mekanik->spesialis }}</span>
                                </td>
                                <td>{{ $mekanik->nomor_telpon }}</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('mekanik.show', $mekanik->id_mekanik) }}" class="btn btn-sm btn-light border" title="Detail">
                                            <i class="fa-solid fa-eye text-primary"></i>
                                        </a>
                                        <a href="{{ route('mekanik.edit', $mekanik->id_mekanik) }}" class="btn btn-sm btn-light border" title="Edit">
                                            <i class="fa-solid fa-edit text-warning"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-light border" title="Hapus" onclick="confirmDelete('{{ $mekanik->id_mekanik }}', 'delete-form-{{ $mekanik->id_mekanik }}')">
                                            <i class="fa-solid fa-trash text-danger"></i>
                                        </button>
                                        <form id="delete-form-{{ $mekanik->id_mekanik }}" action="{{ route('mekanik.destroy', $mekanik->id_mekanik) }}" method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
