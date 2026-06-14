@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="outfit fw-bold text-dark">Laporan Suku Cadang (Sparepart)</h2>
                <p class="text-muted mb-0">Halaman laporan ketersediaan stok dan inventori suku cadang.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('laporan.sparepart', ['export' => 'pdf', 'filter' => $filter]) }}" class="btn btn-danger">
                    <i class="fa-solid fa-file-pdf me-2"></i>Export PDF
                </a>
                <a href="{{ route('laporan.sparepart', ['export' => 'excel', 'filter' => $filter]) }}" class="btn btn-success">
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
            <form action="{{ route('laporan.sparepart') }}" method="GET" class="row g-3">
                <div class="col-md-9">
                    <label for="filter" class="form-label fw-medium">Filter Status Inventori:</label>
                    <select class="form-select" name="filter" id="filter">
                        <option value="" {{ $filter == '' ? 'selected' : '' }}>-- Semua Suku Cadang --</option>
                        <option value="habis" {{ $filter == 'habis' ? 'selected' : '' }}>Barang Habis (Stok 0)</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-indigo w-100"><i class="fa-solid fa-filter me-1"></i>Terapkan Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <!-- Main Stock table -->
        <div class="col-12 col-lg-8 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="outfit fw-bold mb-0 text-dark"><i class="fa-solid fa-cubes text-indigo me-2"></i>Status Ketersediaan Barang</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Suku Cadang</th>
                                    <th>Harga Satuan</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($parts as $part)
                                    <tr>
                                        <td>#{{ $part->id_suku_cadang }}</td>
                                        <td class="fw-semibold">{{ $part->nama_suku_cadang }}</td>
                                        <td>Rp {{ number_format($part->harga_satuan, 0, ',', '.') }}</td>
                                        <td class="fw-bold {{ $part->stok < 5 ? 'text-danger' : 'text-dark' }}">{{ $part->stok }} Pcs</td>
                                        <td>
                                            @if($part->stok == 0)
                                                <span class="badge bg-danger-subtle text-danger px-3 py-2" style="border-radius: 30px;">Habis</span>
                                            @elseif($part->stok < 5)
                                                <span class="badge bg-warning-subtle text-warning px-3 py-2" style="border-radius: 30px;">Hampir Habis</span>
                                            @else
                                                <span class="badge bg-success-subtle text-success px-3 py-2" style="border-radius: 30px;">Tersedia</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Tidak ada data sparepart.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Best sellers rankings -->
        <div class="col-12 col-lg-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="outfit fw-bold mb-0 text-dark"><i class="fa-solid fa-fire text-danger me-2"></i>Peringkat Barang Terlaris</h5>
                </div>
                <div class="card-body">
                    <ol class="list-group list-group-numbered list-group-flush">
                        @forelse($bestSellers as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-3">
                                <div class="ms-2 me-auto">
                                    <div class="fw-bold text-dark">{{ $item->sukuCadang?->nama_suku_cadang ?? 'Unknown Part' }}</div>
                                    <small class="text-muted">ID: #{{ $item->id_suku_cadang }}</small>
                                </div>
                                <span class="badge bg-indigo rounded-pill text-white py-2 px-3 fw-bold" style="background-color: var(--primary-color);">{{ $item->total_qty }} Unit</span>
                            </li>
                        @empty
                            <div class="text-center py-5 text-muted">Belum ada transaksi pengerjaan servis.</div>
                        @endforelse
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
