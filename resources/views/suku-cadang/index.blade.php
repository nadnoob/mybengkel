@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="outfit fw-bold text-dark">Data Suku Cadang (Sparepart)</h2>
                <p class="text-muted mb-0">Kelola inventori ketersediaan suku cadang bengkel Anda.</p>
            </div>
            <a href="{{ route('suku-cadang.create') }}" class="btn btn-indigo">
                <i class="fa-solid fa-plus-circle me-2"></i>Tambah Sparepart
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
                            <th>Nama Suku Cadang</th>
                            <th>Harga Satuan</th>
                            <th>Stok</th>
                            <th>Status Stok</th>
                            <th style="width: 200px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sukucadangs as $index => $part)
                            <tr class="{{ $part->stok < 5 ? 'table-warning' : '' }}">
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $part->nama_suku_cadang }}</td>
                                <td class="fw-bold">Rp {{ number_format($part->harga_satuan, 0, ',', '.') }}</td>
                                <td>
                                    <span class="fw-bold {{ $part->stok < 5 ? 'text-danger' : 'text-dark' }}">{{ $part->stok }} Unit</span>
                                </td>
                                <td>
                                    @if($part->stok == 0)
                                        <span class="badge bg-danger-subtle text-danger px-3 py-2" style="border-radius: 30px;"><i class="fa-solid fa-circle-xmark me-1"></i>Habis</span>
                                    @elseif($part->stok < 5)
                                        <span class="badge bg-warning-subtle text-warning px-3 py-2" style="border-radius: 30px;"><i class="fa-solid fa-circle-exclamation me-1"></i>Stok Rendah</span>
                                    @else
                                        <span class="badge bg-success-subtle text-success px-3 py-2" style="border-radius: 30px;"><i class="fa-solid fa-circle-check me-1"></i>Tersedia</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('suku-cadang.tambah-stok.form', $part->id_suku_cadang) }}" class="btn btn-sm btn-light border text-success" title="Tambah Stok">
                                            <i class="fa-solid fa-plus-square"></i> <span class="small fw-semibold">Stok</span>
                                        </a>
                                        <a href="{{ route('suku-cadang.edit', $part->id_suku_cadang) }}" class="btn btn-sm btn-light border" title="Edit">
                                            <i class="fa-solid fa-edit text-warning"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-light border" title="Hapus" onclick="confirmDelete('{{ $part->id_suku_cadang }}', 'delete-form-{{ $part->id_suku_cadang }}')">
                                            <i class="fa-solid fa-trash text-danger"></i>
                                        </button>
                                        <form id="delete-form-{{ $part->id_suku_cadang }}" action="{{ route('suku-cadang.destroy', $part->id_suku_cadang) }}" method="POST" class="d-none">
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
