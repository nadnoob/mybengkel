@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="outfit fw-bold text-dark">Dashboard</h2>
            <p class="text-muted">Selamat datang kembali di panel administrasi MyBengkel.</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <!-- Pelanggan -->
        <div class="col-12 col-sm-6 col-lg-4 col-xl-2 mb-4">
            <div class="card h-100 border-start border-primary border-4 shadow-sm">
                <div class="card-body d-flex flex-column justify-content-between py-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-bold text-uppercase">Pelanggan</span>
                        <div class="bg-primary-subtle text-primary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fa-solid fa-users fs-5"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="outfit fw-bold mb-0 text-dark">{{ $counts['pelanggan'] }}</h3>
                        <span class="text-muted small">Orang</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kendaraan -->
        <div class="col-12 col-sm-6 col-lg-4 col-xl-2 mb-4">
            <div class="card h-100 border-start border-success border-4 shadow-sm">
                <div class="card-body d-flex flex-column justify-content-between py-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-bold text-uppercase">Kendaraan</span>
                        <div class="bg-success-subtle text-success rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fa-solid fa-car fs-5"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="outfit fw-bold mb-0 text-dark">{{ $counts['kendaraan'] }}</h3>
                        <span class="text-muted small">Unit</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mekanik -->
        <div class="col-12 col-sm-6 col-lg-4 col-xl-2 mb-4">
            <div class="card h-100 border-start border-info border-4 shadow-sm">
                <div class="card-body d-flex flex-column justify-content-between py-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-bold text-uppercase">Mekanik</span>
                        <div class="bg-info-subtle text-info rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fa-solid fa-user-gear fs-5"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="outfit fw-bold mb-0 text-dark">{{ $counts['mekanik'] }}</h3>
                        <span class="text-muted small">Orang</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Suku Cadang -->
        <div class="col-12 col-sm-6 col-lg-4 col-xl-2 mb-4">
            <div class="card h-100 border-start border-warning border-4 shadow-sm">
                <div class="card-body d-flex flex-column justify-content-between py-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-bold text-uppercase">Sparepart</span>
                        <div class="bg-warning-subtle text-warning rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fa-solid fa-gears fs-5"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="outfit fw-bold mb-0 text-dark">{{ $counts['suku_cadang'] }}</h3>
                        <span class="text-muted small">Item</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Servis -->
        <div class="col-12 col-sm-6 col-lg-4 col-xl-2 mb-4">
            <div class="card h-100 border-start border-danger border-4 shadow-sm">
                <div class="card-body d-flex flex-column justify-content-between py-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-bold text-uppercase">Total Servis</span>
                        <div class="bg-danger-subtle text-danger rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                            <i class="fa-solid fa-clipboard-list fs-5"></i>
                        </div>
                    </div>
                    <div>
                        <h3 class="outfit fw-bold mb-0 text-dark">{{ $counts['servis'] }}</h3>
                        <span class="text-muted small">Transaksi</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pendapatan -->
        <div class="col-12 col-sm-6 col-lg-4 col-xl-2 mb-4">
            <div class="card h-100 border-start border-dark border-4 shadow-sm">
                <div class="card-body d-flex flex-column justify-content-between py-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-bold text-uppercase">Pendapatan</span>
                        <div class="bg-light text-dark rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border: 1px solid #cbd5e1;">
                            <i class="fa-solid fa-wallet fs-5"></i>
                        </div>
                    </div>
                    <div>
                        <h4 class="outfit fw-bold mb-0 text-dark text-truncate">Rp {{ number_format($counts['pendapatan'], 0, ',', '.') }}</h4>
                        <span class="text-muted small">Total Kas</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row">
        <!-- Revenue Line Chart -->
        <div class="col-12 col-lg-8 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center py-3">
                    <h5 class="outfit fw-bold mb-0 text-dark"><i class="fa-solid fa-money-bill-wave text-accent me-2"></i>Tren Pendapatan Bulanan</h5>
                    <span class="badge bg-light text-dark border">12 Bulan Terakhir</span>
                </div>
                <div class="card-body">
                    <div style="position: relative; height: 320px;">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Service Volume Bar Chart -->
        <div class="col-12 col-lg-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center py-3">
                    <h5 class="outfit fw-bold mb-0 text-dark"><i class="fa-solid fa-wrench text-accent me-2"></i>Volume Servis</h5>
                    <span class="badge bg-light text-dark border">Bulanan</span>
                </div>
                <div class="card-body">
                    <div style="position: relative; height: 320px;">
                        <canvas id="serviceChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Best Selling Spareparts Donut Chart -->
        <div class="col-12 col-lg-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header py-3">
                    <h5 class="outfit fw-bold mb-0 text-dark"><i class="fa-solid fa-cubes text-accent me-2"></i>5 Sparepart Terlaris</h5>
                </div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <div style="position: relative; height: 260px;">
                                <canvas id="sparepartChart"></canvas>
                            </div>
                        </div>
                        <div class="col-md-5 mt-3 mt-md-0">
                            <ul class="list-group list-group-flush" id="sparepartList">
                                <!-- Filled dynamically by JS -->
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Info / Logged in profile details -->
        <div class="col-12 col-lg-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3">
                    <h5 class="outfit fw-bold mb-0 text-dark"><i class="fa-solid fa-info-circle text-accent me-2"></i>Sistem Informasi Bengkel</h5>
                </div>
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <p class="mb-3">Aplikasi ini dirancang untuk memudahkan manajemen dan pelaporan transaksi servis, sparepart, mekanik, serta pelanggan di bengkel secara real-time.</p>
                        <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3 mb-3">
                            <div class="bg-indigo text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: var(--primary-color);">
                                <i class="fa-solid fa-shield-halved fs-5"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold outfit">Status Keamanan</h6>
                                <small class="text-muted">Menggunakan Enkripsi Laravel default & Breeze auth.</small>
                            </div>
                        </div>
                    </div>
                    <div class="text-end">
                        <a href="{{ route('servis.create') }}" class="btn btn-indigo"><i class="fa-solid fa-plus-circle me-1"></i>Buat Servis Baru</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var cc = getBengkelChartColors();
        // --- 1. Revenue Line Chart ---
        const revCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(revCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartMonths) !!},
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: {!! json_encode($chartRevenue) !!},
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245, 158, 11, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: '#f59e0b',
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: cc.gridColor },
                        ticks: {
                            color: cc.textColor,
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: cc.textColor }
                    }
                }
            }
        });

        // --- 2. Service Volume Bar Chart ---
        const svcCtx = document.getElementById('serviceChart').getContext('2d');
        const serviceChart = new Chart(svcCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartMonths) !!},
                datasets: [{
                    label: 'Jumlah Servis',
                    data: {!! json_encode($chartServisCount) !!},
                    backgroundColor: '#10b981',
                    borderRadius: 6,
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: cc.gridColor },
                        ticks: { stepSize: 1, color: cc.textColor }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: cc.textColor }
                    }
                }
            }
        });

        // --- 3. Sparepart Donut Chart ---
        const spCtx = document.getElementById('sparepartChart').getContext('2d');
        const labels = {!! json_encode($chartSparepartLabels) !!};
        const qty = {!! json_encode($chartSparepartQty) !!};
        const colors = ['#f59e0b', '#10b981', '#fbbf24', '#ef4444', '#06b6d4'];

        const sparepartChart = new Chart(spCtx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: qty,
                    backgroundColor: colors,
                    borderWidth: 2,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                cutout: '65%'
            }
        });

        // Populate legends list manually
        const listContainer = document.getElementById('sparepartList');
        if (labels.length === 0) {
            listContainer.innerHTML = '<li class="list-group-item text-muted text-center py-3">Tidak ada data transaksi.</li>';
        } else {
            labels.forEach((label, index) => {
                const item = document.createElement('li');
                item.className = 'list-group-item d-flex justify-content-between align-items-center py-2 px-0 border-0 bg-transparent';
                item.innerHTML = `
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-circle d-inline-block" style="width: 12px; height: 12px; background-color: ${colors[index]};"></span>
                        <span class="text-truncate small" style="max-width: 140px;">${label}</span>
                    </div>
                    <span class="badge bg-light text-dark border small">${qty[index]} pcs</span>
                `;
                listContainer.appendChild(item);
            });
        }
    });
</script>
@endpush
