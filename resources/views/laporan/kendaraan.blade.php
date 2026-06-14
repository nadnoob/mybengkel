@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="outfit fw-bold text-dark">Laporan Data Kendaraan</h2>
                <p class="text-muted mb-0">Halaman laporan ketersediaan unit kendaraan pelanggan.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('laporan.kendaraan', ['export' => 'pdf', 'merk' => $merk, 'tahun' => $tahun]) }}" class="btn btn-danger">
                    <i class="fa-solid fa-file-pdf me-2"></i>Export PDF
                </a>
                <a href="{{ route('laporan.kendaraan', ['export' => 'excel', 'merk' => $merk, 'tahun' => $tahun]) }}" class="btn btn-success">
                    <i class="fa-solid fa-file-excel me-2"></i>Export Excel
                </a>
                <button type="button" class="btn btn-light border" onclick="window.print();">
                    <i class="fa-solid fa-print me-2"></i>Print
                </button>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('laporan.kendaraan') }}" method="GET" class="row g-3">
                <div class="col-md-5">
                    <label for="merk" class="form-label fw-medium">Filter Merk:</label>
                    <select class="form-select" name="merk" id="merk">
                        <option value="">-- Semua Merk --</option>
                        @foreach($merks as $m)
                            <option value="{{ $m }}" {{ $m == $merk ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label for="tahun" class="form-label fw-medium">Filter Tahun:</label>
                    <select class="form-select" name="tahun" id="tahun">
                        <option value="">-- Semua Tahun --</option>
                        @foreach($tahuns as $t)
                            <option value="{{ $t }}" {{ $t == $tahun ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-indigo w-100"><i class="fa-solid fa-filter me-1"></i>Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Plat Nomor</th>
                            <th>Merk</th>
                            <th>Tipe</th>
                            <th>Tahun</th>
                            <th>Pemilik</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kendaraans as $kendaraan)
                            <tr>
                                <td class="fw-bold text-indigo outfit">{{ $kendaraan->plat_nomor }}</td>
                                <td>{{ $kendaraan->merk }}</td>
                                <td>{{ $kendaraan->tipe }}</td>
                                <td>{{ $kendaraan->tahun }}</td>
                                <td>{{ $kendaraan->pelanggan?->nama_lengkap ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Tidak ada data kendaraan yang cocok dengan filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
