@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="outfit fw-bold text-dark">Detail Pelanggan</h2>
                <p class="text-muted mb-0">Informasi lengkap profil pelanggan dan kendaraan terdaftar.</p>
            </div>
            <div>
                <a href="{{ route('pelanggan.index') }}" class="btn btn-light border me-1">
                    <i class="fa-solid fa-arrow-left me-2"></i>Kembali
                </a>
                <a href="{{ route('pelanggan.edit', $pelanggan->id_pelanggan) }}" class="btn btn-indigo">
                    <i class="fa-solid fa-edit me-2"></i>Edit Profil
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Customer Info Card -->
        <div class="col-12 col-lg-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="outfit fw-bold mb-0 text-dark"><i class="fa-solid fa-user text-indigo me-2"></i>Profil Pelanggan</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold mx-auto mb-3" style="width: 70px; height: 70px; font-size: 28px;">
                            {{ strtoupper(substr($pelanggan->nama_depan, 0, 1)) }}
                        </div>
                        <h4 class="outfit fw-bold mb-1">{{ $pelanggan->nama_lengkap }}</h4>
                        <span class="text-muted small">Pelanggan #{{ $pelanggan->id_pelanggan }}</span>
                    </div>

                    <table class="table table-borderless small mb-0">
                        <tbody>
                            <tr>
                                <td class="text-muted fw-medium py-2" style="width: 120px;">Nama Depan:</td>
                                <td class="text-dark py-2">{{ $pelanggan->nama_depan }}</td>
                            </tr>
                            @if($pelanggan->nama_tengah)
                            <tr>
                                <td class="text-muted fw-medium py-2">Nama Tengah:</td>
                                <td class="text-dark py-2">{{ $pelanggan->nama_tengah }}</td>
                            </tr>
                            @endif
                            <tr>
                                <td class="text-muted fw-medium py-2">Nama Belakang:</td>
                                <td class="text-dark py-2">{{ $pelanggan->nama_belakang }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted fw-medium py-2">No. Telpon:</td>
                                <td class="text-dark py-2">
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $pelanggan->nomor_telpon) }}" target="_blank" class="text-decoration-none">
                                        <i class="fa-brands fa-whatsapp text-success me-1"></i>{{ $pelanggan->nomor_telpon }}
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Vehicles owned by Customer Card -->
        <div class="col-12 col-lg-8 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="outfit fw-bold mb-0 text-dark"><i class="fa-solid fa-car text-indigo me-2"></i>Daftar Kendaraan Terdaftar</h5>
                    <a href="{{ route('kendaraan.create', ['id_pelanggan' => $pelanggan->id_pelanggan]) }}" class="btn btn-sm btn-indigo">
                        <i class="fa-solid fa-plus-circle me-1"></i>Tambah Kendaraan
                    </a>
                </div>
                <div class="card-body">
                    @if($pelanggan->kendaraan->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="fa-solid fa-car-rear fs-1 mb-3"></i>
                            <p class="mb-0">Belum ada kendaraan terdaftar untuk pelanggan ini.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Plat Nomor</th>
                                        <th>Merk & Tipe</th>
                                        <th>Tahun</th>
                                        <th style="width: 120px; text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pelanggan->kendaraan as $kendaraan)
                                        <tr>
                                            <td class="fw-bold text-indigo">{{ $kendaraan->plat_nomor }}</td>
                                            <td>{{ $kendaraan->merk }} {{ $kendaraan->tipe }}</td>
                                            <td>{{ $kendaraan->tahun }}</td>
                                            <td>
                                                <div class="d-flex justify-content-center gap-1">
                                                    <a href="{{ route('kendaraan.show', $kendaraan->plat_nomor) }}" class="btn btn-sm btn-light border" title="Detail">
                                                        <i class="fa-solid fa-eye text-primary"></i>
                                                    </a>
                                                    <a href="{{ route('kendaraan.edit', $kendaraan->plat_nomor) }}" class="btn btn-sm btn-light border" title="Edit">
                                                        <i class="fa-solid fa-edit text-warning"></i>
                                                    </a>
                                                </div>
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
