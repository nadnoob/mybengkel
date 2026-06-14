@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="outfit fw-bold text-dark">Data Transaksi Servis</h2>
                <p class="text-muted mb-0">Kelola riwayat pengerjaan servis dan invoice pelanggan.</p>
            </div>
            <a href="{{ route('servis.create') }}" class="btn btn-indigo">
                <i class="fa-solid fa-plus-circle me-2"></i>Buat Servis Baru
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
                            <th>Tanggal</th>
                            <th>Plat Nomor</th>
                            <th>Pemilik</th>
                            <th>Mekanik</th>
                            <th>Total Biaya</th>
                            <th style="width: 150px; text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($servis as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->tanggal_servis->format('Y-m-d') }}</td>
                                <td class="fw-bold text-indigo outfit">{{ $item->plat_nomor }}</td>
                                <td>{{ $item->kendaraan?->pelanggan?->nama_lengkap ?? '-' }}</td>
                                <td>{{ $item->mekanik?->nama_lengkap ?? '-' }}</td>
                                <td class="fw-bold">Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('servis.show', $item->id_servis) }}" class="btn btn-sm btn-light border" title="Detail / Invoice">
                                            <i class="fa-solid fa-file-invoice text-primary"></i> <span class="small fw-semibold">Detail</span>
                                        </a>
                                        <a href="{{ route('servis.edit', $item->id_servis) }}" class="btn btn-sm btn-light border" title="Edit Data">
                                            <i class="fa-solid fa-edit text-warning"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-light border" title="Hapus" onclick="confirmDelete('{{ $item->id_servis }}', 'delete-form-{{ $item->id_servis }}')">
                                            <i class="fa-solid fa-trash text-danger"></i>
                                        </button>
                                        <form id="delete-form-{{ $item->id_servis }}" action="{{ route('servis.destroy', $item->id_servis) }}" method="POST" class="d-none">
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
