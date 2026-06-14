@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="outfit fw-bold text-dark">Laporan Transaksi Servis & Pendapatan</h2>
                <p class="text-muted mb-0">Kelola pelaporan omset dan rekapitulasi transaksi bengkel.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('laporan.servis', ['export' => 'pdf', 'tgl_awal' => $tglAwal, 'tgl_akhir' => $tglAkhir, 'id_mekanik' => $idMekanik, 'plat_nomor' => $platNomor]) }}" class="btn btn-danger">
                    <i class="fa-solid fa-file-pdf me-2"></i>Export PDF
                </a>
                <a href="{{ route('laporan.servis', ['export' => 'excel', 'tgl_awal' => $tglAwal, 'tgl_akhir' => $tglAkhir, 'id_mekanik' => $idMekanik, 'plat_nomor' => $platNomor]) }}" class="btn btn-success">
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
            <form action="{{ route('laporan.servis') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="tgl_awal" class="form-label fw-medium">Dari Tanggal:</label>
                    <input type="date" class="form-control" name="tgl_awal" id="tgl_awal" value="{{ $tglAwal }}">
                </div>
                <div class="col-md-3">
                    <label for="tgl_akhir" class="form-label fw-medium">Sampai Tanggal:</label>
                    <input type="date" class="form-control" name="tgl_akhir" id="tgl_akhir" value="{{ $tglAkhir }}">
                </div>
                <div class="col-md-3">
                    <label for="id_mekanik" class="form-label fw-medium">Mekanik:</label>
                    <select class="form-select" name="id_mekanik" id="id_mekanik">
                        <option value="">-- Semua Mekanik --</option>
                        @foreach($mekaniks as $mekanik)
                            <option value="{{ $mekanik->id_mekanik }}" {{ $mekanik->id_mekanik == $idMekanik ? 'selected' : '' }}>
                                {{ $mekanik->nama_lengkap }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="plat_nomor" class="form-label fw-medium">Plat Nomor:</label>
                    <input type="text" class="form-control text-uppercase" name="plat_nomor" id="plat_nomor" value="{{ $platNomor }}" placeholder="Contoh: B 1234 ABC">
                </div>
                <div class="col-12 text-end">
                    <a href="{{ route('laporan.servis') }}" class="btn btn-light border me-1"><i class="fa-solid fa-sync me-1"></i>Reset</a>
                    <button type="submit" class="btn btn-indigo px-4"><i class="fa-solid fa-filter me-1"></i>Terapkan Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Income Summary Card -->
    <div class="card shadow-sm bg-indigo text-white mb-4" style="background-color: var(--primary-color);">
        <div class="card-body p-4 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="outfit fw-bold text-white-50 mb-1">Total Pendapatan Periode</h5>
                <h2 class="outfit fw-extrabold mb-0" style="font-size: 32px;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
            </div>
            <div class="fs-1 opacity-25">
                <i class="fa-solid fa-wallet"></i>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Plat Nomor</th>
                            <th>Pemilik</th>
                            <th>Mekanik</th>
                            <th>Deskripsi Servis</th>
                            <th>Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($servis as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->tanggal_servis->format('Y-m-d') }}</td>
                                <td class="fw-bold text-indigo outfit">{{ $item->plat_nomor }}</td>
                                <td>{{ $item->kendaraan?->pelanggan?->nama_lengkap ?? '-' }}</td>
                                <td>{{ $item->mekanik?->nama_lengkap ?? '-' }}</td>
                                <td class="text-truncate" style="max-width: 200px;">{{ $item->deskripsi }}</td>
                                <td class="fw-bold">Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Tidak ada transaksi servis yang sesuai dengan filter pencarian.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
