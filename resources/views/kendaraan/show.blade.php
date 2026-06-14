@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="outfit fw-bold text-dark">Detail Kendaraan</h2>
                <p class="text-muted mb-0">Informasi spesifikasi unit dan riwayat transaksi servis.</p>
            </div>
            <div>
                <a href="{{ route('kendaraan.index') }}" class="btn btn-light border me-1">
                    <i class="fa-solid fa-arrow-left me-2"></i>Kembali
                </a>
                <a href="{{ route('kendaraan.edit', $kendaraan->plat_nomor) }}" class="btn btn-indigo">
                    <i class="fa-solid fa-edit me-2"></i>Edit Detail
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Vehicle Info -->
        <div class="col-12 col-lg-5 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="outfit fw-bold mb-0 text-dark"><i class="fa-solid fa-car text-indigo me-2"></i>Spesifikasi Unit</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="bg-primary text-white rounded-3 d-inline-block px-4 py-2 fw-extrabold outfit fs-3 border border-dark border-2 mb-3">
                            {{ $kendaraan->plat_nomor }}
                        </div>
                        <h4 class="outfit fw-bold mb-1">{{ $kendaraan->merk }} {{ $kendaraan->tipe }}</h4>
                        <span class="text-muted small">Tahun Pembuatan: {{ $kendaraan->tahun }}</span>
                    </div>

                    <table class="table table-borderless small mb-0">
                        <tbody>
                            <tr>
                                <td class="text-muted fw-medium py-2" style="width: 140px;">Merk / Brand:</td>
                                <td class="text-dark py-2">{{ $kendaraan->merk }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted fw-medium py-2">Tipe / Model:</td>
                                <td class="text-dark py-2">{{ $kendaraan->tipe }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted fw-medium py-2">Tahun:</td>
                                <td class="text-dark py-2">{{ $kendaraan->tahun }}</td>
                            </tr>
                            <tr class="border-top">
                                <td class="text-muted fw-medium py-3">Nama Pemilik:</td>
                                <td class="py-3">
                                    @if($kendaraan->pelanggan)
                                        <a href="{{ route('pelanggan.show', $kendaraan->id_pelanggan) }}" class="text-decoration-none fw-bold">
                                            {{ $kendaraan->pelanggan->nama_lengkap }}
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @if($kendaraan->pelanggan)
                            <tr>
                                <td class="text-muted fw-medium py-2">No. Telp Pemilik:</td>
                                <td class="text-dark py-2">{{ $kendaraan->pelanggan->nomor_telpon }}</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Service History -->
        <div class="col-12 col-lg-7 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="outfit fw-bold mb-0 text-dark"><i class="fa-solid fa-history text-indigo me-2"></i>Riwayat Servis Kendaraan</h5>
                    <a href="{{ route('servis.create', ['plat_nomor' => $kendaraan->plat_nomor]) }}" class="btn btn-sm btn-indigo">
                        <i class="fa-solid fa-plus-circle me-1"></i>Buat Servis Baru
                    </a>
                </div>
                <div class="card-body">
                    @if($kendaraan->servis->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="fa-solid fa-tools fs-1 mb-3"></i>
                            <p class="mb-0">Belum ada riwayat servis untuk kendaraan ini.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Mekanik</th>
                                        <th>Deskripsi</th>
                                        <th>Biaya</th>
                                        <th style="width: 80px; text-align: center;">Detail</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($kendaraan->servis as $servis)
                                        <tr>
                                            <td>{{ $servis->tanggal_servis->format('Y-m-d') }}</td>
                                            <td>{{ $servis->mekanik?->nama_lengkap ?? '-' }}</td>
                                            <td class="text-truncate" style="max-width: 180px;">{{ $servis->deskripsi }}</td>
                                            <td class="fw-bold">Rp {{ number_format($servis->total_biaya, 0, ',', '.') }}</td>
                                            <td class="text-center">
                                                <a href="{{ route('servis.show', $servis->id_servis) }}" class="btn btn-sm btn-light border">
                                                    <i class="fa-solid fa-eye text-primary"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
