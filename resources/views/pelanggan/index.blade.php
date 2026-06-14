@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="outfit fw-bold text-dark">Data Pelanggan</h2>
                <p class="text-muted mb-0">Kelola informasi pelanggan bengkel Anda di sini.</p>
            </div>
            <a href="{{ route('pelanggan.create') }}" class="btn btn-indigo">
                <i class="fa-solid fa-plus-circle me-2"></i>Tambah Pelanggan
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
                            <th>Nomor Telepon</th>
                            <th>Jumlah Kendaraan</th>
                            <th style="width: 150px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pelanggans as $index => $pelanggan)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $pelanggan->nama_lengkap }}</td>
                                <td>{{ $pelanggan->nomor_telpon }}</td>
                                <td>
                                    <span class="badge badge-premium bg-primary-subtle text-primary">{{ $pelanggan->kendaraan_count }} Unit</span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('pelanggan.show', $pelanggan->id_pelanggan) }}" class="btn btn-sm btn-light border" title="Detail">
                                            <i class="fa-solid fa-eye text-primary"></i>
                                        </a>
                                        <a href="{{ route('pelanggan.edit', $pelanggan->id_pelanggan) }}" class="btn btn-sm btn-light border" title="Edit">
                                            <i class="fa-solid fa-edit text-warning"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-light border" title="Hapus" onclick="confirmDelete('{{ $pelanggan->id_pelanggan }}', 'delete-form-{{ $pelanggan->id_pelanggan }}')">
                                            <i class="fa-solid fa-trash text-danger"></i>
                                        </button>
                                        <form id="delete-form-{{ $pelanggan->id_pelanggan }}" action="{{ route('pelanggan.destroy', $pelanggan->id_pelanggan) }}" method="POST" class="d-none">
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
