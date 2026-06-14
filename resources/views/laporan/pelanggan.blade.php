@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="outfit fw-bold text-dark">Laporan Data Pelanggan</h2>
                <p class="text-muted mb-0">Halaman laporan profil pelanggan bengkel.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('laporan.pelanggan', ['export' => 'pdf']) }}" class="btn btn-danger">
                    <i class="fa-solid fa-file-pdf me-2"></i>Export PDF
                </a>
                <a href="{{ route('laporan.pelanggan', ['export' => 'excel']) }}" class="btn btn-success">
                    <i class="fa-solid fa-file-excel me-2"></i>Export Excel
                </a>
                <button type="button" class="btn btn-light border" onclick="window.print();">
                    <i class="fa-solid fa-print me-2"></i>Print
                </button>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th style="width: 80px;">ID</th>
                            <th>Nama Lengkap</th>
                            <th>Nomor Telepon</th>
                            <th>Jumlah Kendaraan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelanggans as $pelanggan)
                            <tr>
                                <td>#{{ $pelanggan->id_pelanggan }}</td>
                                <td class="fw-bold">{{ $pelanggan->nama_lengkap }}</td>
                                <td>{{ $pelanggan->nomor_telpon }}</td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary">{{ $pelanggan->kendaraan_count }} Unit</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Tidak ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
