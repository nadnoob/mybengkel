@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="outfit fw-bold text-dark">Data Kendaraan</h2>
                <p class="text-muted mb-0">Kelola unit kendaraan pelanggan yang terdaftar.</p>
            </div>
            <a href="{{ route('kendaraan.create') }}" class="btn btn-indigo">
                <i class="fa-solid fa-plus-circle me-2"></i>Tambah Kendaraan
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
                            <th>Plat Nomor</th>
                            <th>Pemilik</th>
                            <th>Merk / Brand</th>
                            <th>Tipe</th>
                            <th>Tahun</th>
                            <th style="width: 150px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kendaraans as $index => $kendaraan)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-bold text-indigo outfit">{{ $kendaraan->plat_nomor }}</td>
                                <td>
                                    @if($kendaraan->pelanggan)
                                        <a href="{{ route('pelanggan.show', $kendaraan->id_pelanggan) }}" class="text-decoration-none fw-semibold">
                                            {{ $kendaraan->pelanggan->nama_lengkap }}
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $kendaraan->merk }}</td>
                                <td>{{ $kendaraan->tipe }}</td>
                                <td>{{ $kendaraan->tahun }}</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('kendaraan.show', $kendaraan->plat_nomor) }}" class="btn btn-sm btn-light border" title="Detail">
                                            <i class="fa-solid fa-eye text-primary"></i>
                                        </a>
                                        <a href="{{ route('kendaraan.edit', $kendaraan->plat_nomor) }}" class="btn btn-sm btn-light border" title="Edit">
                                            <i class="fa-solid fa-edit text-warning"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-light border" title="Hapus" onclick="confirmDelete('{{ $kendaraan->plat_nomor }}', 'delete-form-{{ str_replace(' ', '-', $kendaraan->plat_nomor) }}')">
                                            <i class="fa-solid fa-trash text-danger"></i>
                                        </button>
                                        <form id="delete-form-{{ str_replace(' ', '-', $kendaraan->plat_nomor) }}" action="{{ route('kendaraan.destroy', $kendaraan->plat_nomor) }}" method="POST" class="d-none">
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
