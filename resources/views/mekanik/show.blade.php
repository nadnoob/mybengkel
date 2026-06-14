@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="outfit fw-bold text-dark">Detail Profil Mekanik</h2>
                <p class="text-muted mb-0">Informasi profil mekanik beserta seluruh riwayat pengerjaan servis.</p>
            </div>
            <div>
                <a href="{{ route('mekanik.index') }}" class="btn btn-light border me-1">
                    <i class="fa-solid fa-arrow-left me-2"></i>Kembali
                </a>
                <a href="{{ route('mekanik.edit', $mekanik->id_mekanik) }}" class="btn btn-indigo">
                    <i class="fa-solid fa-edit me-2"></i>Edit Detail
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Profile Card -->
        <div class="col-12 col-lg-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center py-5">
                    <div class="bg-indigo text-white rounded-circle d-flex align-items-center justify-content-center fw-bold mx-auto mb-4" style="width: 80px; height: 80px; font-size: 32px; background-color: var(--primary-color);">
                        <i class="fa-solid fa-user-gear"></i>
                    </div>
                    <h3 class="outfit fw-bold mb-2 text-dark">{{ $mekanik->nama_lengkap }}</h3>
                    <span class="badge badge-premium bg-info-subtle text-info mb-4 fs-6">{{ $mekanik->spesialis }}</span>
                    
                    <div class="border-top pt-4 text-start">
                        <table class="table table-borderless small mb-0">
                            <tbody>
                                <tr>
                                    <td class="text-muted fw-medium py-2" style="width: 100px;">ID Mekanik:</td>
                                    <td class="text-dark py-2">#{{ $mekanik->id_mekanik }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted fw-medium py-2">No. Telpon:</td>
                                    <td class="text-dark py-2">{{ $mekanik->nomor_telpon }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted fw-medium py-2">Total Servis:</td>
                                    <td class="text-dark py-2 fw-bold">{{ $mekanik->servis->count() }} Kali</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- History of Servis handled -->
        <div class="col-12 col-lg-8 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="outfit fw-bold mb-0 text-dark"><i class="fa-solid fa-clipboard-check text-indigo me-2"></i>Riwayat Pekerjaan Servis</h5>
                </div>
                <div class="card-body">
                    @if($mekanik->servis->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="fa-solid fa-list-check fs-1 mb-3"></i>
                            <p class="mb-0">Mekanik ini belum pernah menangani pengerjaan servis apapun.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Kendaraan</th>
                                        <th>Deskripsi Servis</th>
                                        <th>Biaya</th>
                                        <th style="width: 80px; text-align: center;">Detail</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($mekanik->servis as $servis)
                                        <tr>
                                            <td>{{ $servis->tanggal_servis->format('Y-m-d') }}</td>
                                            <td class="fw-bold text-indigo">{{ $servis->plat_nomor }}</td>
                                            <td class="text-truncate" style="max-width: 200px;">{{ $servis->deskripsi }}</td>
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
