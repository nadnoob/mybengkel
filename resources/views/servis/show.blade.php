@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="outfit fw-bold text-dark">Detail Transaksi Servis #{{ $servi->id_servis }}</h2>
                <p class="text-muted mb-0">Rincian invoice pengerjaan servis dan suku cadang.</p>
            </div>
            <div>
                <a href="{{ route('servis.index') }}" class="btn btn-light border me-1">
                    <i class="fa-solid fa-arrow-left me-2"></i>Kembali
                </a>
                <button type="button" class="btn btn-light border me-1" onclick="window.print();">
                    <i class="fa-solid fa-print me-2"></i>Cetak
                </button>
                <a href="{{ route('servis.edit', $servi->id_servis) }}" class="btn btn-indigo">
                    <i class="fa-solid fa-edit me-2"></i>Edit Informasi
                </a>
            </div>
        </div>
    </div>

    <!-- Invoice Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="outfit text-muted uppercase fw-bold mb-3">Bengkel Kendaraan</h5>
                            <h3 class="outfit fw-extrabold text-primary mb-1">MyBengkel</h3>
                            <p class="text-muted small mb-0">Rincian Invoice Pengerjaan Servis</p>
                        </div>
                        <div class="col-md-6 text-md-end mt-4 mt-md-0">
                            <h5 class="outfit text-muted uppercase fw-bold mb-3">Info Invoice</h5>
                            <p class="mb-1"><strong>No. Invoice:</strong> INV/SRV/{{ $servi->id_servis }}</p>
                            <p class="mb-0"><strong>Tanggal:</strong> {{ $servi->tanggal_servis->format('d F Y') }}</p>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="row">
                        <!-- Vehicle & Owner Info -->
                        <div class="col-md-4 mb-3 mb-md-0">
                            <h6 class="text-muted fw-bold mb-2">Unit Kendaraan:</h6>
                            <h5 class="outfit fw-bold mb-1">{{ $servi->plat_nomor }}</h5>
                            <p class="text-dark mb-0">{{ $servi->kendaraan?->merk }} {{ $servi->kendaraan?->tipe }}</p>
                            @if($servi->kendaraan?->pelanggan)
                                <p class="text-muted small">Pemilik: <strong>{{ $servi->kendaraan->pelanggan->nama_lengkap }}</strong> ({{ $servi->kendaraan->pelanggan->nomor_telpon }})</p>
                            @endif
                        </div>

                        <!-- Mechanic info -->
                        <div class="col-md-4 mb-3 mb-md-0">
                            <h6 class="text-muted fw-bold mb-2">Mekanik Penanggung Jawab:</h6>
                            <h5 class="outfit fw-bold mb-1">{{ $servi->mekanik?->nama_lengkap ?? '-' }}</h5>
                            <p class="text-muted small mb-0">Spesialisasi: {{ $servi->mekanik?->spesialis ?? '-' }}</p>
                        </div>

                        <!-- Description info -->
                        <div class="col-md-4">
                            <h6 class="text-muted fw-bold mb-2">Deskripsi Pengerjaan:</h6>
                            <p class="small text-dark mb-0" style="white-space: pre-line;">{{ $servi->deskripsi }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Details List -->
        <div class="col-12 col-lg-8 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="outfit fw-bold mb-0 text-dark"><i class="fa-solid fa-list text-indigo me-2"></i>Rincian Suku Cadang</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Suku Cadang</th>
                                    <th>Harga Satuan</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                    <th style="width: 120px; text-align: center;" class="pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($servi->detailServis as $detail)
                                    <tr>
                                        <td class="ps-4">
                                            <span class="fw-semibold text-dark">{{ $detail->sukuCadang?->nama_suku_cadang ?? 'Unknown Part' }}</span>
                                        </td>
                                        <td>Rp {{ number_format($detail->sukuCadang?->harga_satuan ?? 0, 0, ',', '.') }}</td>
                                        <td>
                                            <span class="badge bg-light text-dark border px-3 py-2 fw-bold">{{ $detail->jumlah }} Pcs</span>
                                        </td>
                                        <td class="fw-bold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                        <td class="pe-4 text-center">
                                            <div class="d-flex justify-content-center gap-1">
                                                <!-- Edit Qty trigger -->
                                                <button type="button" class="btn btn-sm btn-light border" title="Ubah Jumlah" data-bs-toggle="modal" data-bs-target="#editModal_{{ $detail->id }}">
                                                    <i class="fa-solid fa-edit text-warning"></i>
                                                </button>
                                                <!-- Delete item trigger -->
                                                <button type="button" class="btn btn-sm btn-light border" title="Hapus Item" onclick="confirmDelete('{{ $detail->id }}', 'delete-detail-{{ $detail->id }}')">
                                                    <i class="fa-solid fa-trash text-danger"></i>
                                                </button>
                                                <form id="delete-detail-{{ $detail->id }}" action="{{ route('detail-servis.destroy', $detail->id) }}" method="POST" class="d-none">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Edit Qty Modal -->
                                    <div class="modal fade" id="editModal_{{ $detail->id }}" tabindex="-1" aria-labelledby="editModalLabel_{{ $detail->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title outfit fw-bold" id="editModalLabel_{{ $detail->id }}">Ubah Jumlah Suku Cadang</h5>
                                                    <button type="button" class="btn-close" data-bs-toggle="modal" data-bs-target="#editModal_{{ $detail->id }}" aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('detail-servis.update', $detail->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body">
                                                        <p class="small text-muted">Ubah jumlah penggunaan <strong>{{ $detail->sukuCadang?->nama_suku_cadang }}</strong>. Stok tersedia saat ini: {{ $detail->sukuCadang?->stok }} unit.</p>
                                                        <div class="mb-3">
                                                            <label for="jumlah_{{ $detail->id }}" class="form-label fw-medium">Jumlah Baru:</label>
                                                            <input type="number" name="jumlah" id="jumlah_{{ $detail->id }}" class="form-control" value="{{ $detail->jumlah }}" min="1" max="{{ $detail->sukuCadang?->stok + $detail->jumlah }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-indigo">Simpan Perubahan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="fa-solid fa-gears fs-2 mb-2"></i>
                                            <p class="mb-0">Belum ada suku cadang yang terdaftar untuk servis ini.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Item Panel / Total Biaya Panel -->
        <div class="col-12 col-lg-4 mb-4">
            <div class="row">
                <!-- Add Sparepart Card -->
                <div class="col-12 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="outfit fw-bold mb-0 text-dark"><i class="fa-solid fa-plus-circle text-indigo me-2"></i>Tambah Suku Cadang</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('detail-servis.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id_servis" value="{{ $servi->id_servis }}">
                                
                                <div class="mb-3">
                                    <label for="id_suku_cadang" class="form-label fw-medium">Pilih Sparepart:</label>
                                    <select class="form-select select-part" name="id_suku_cadang" id="id_suku_cadang" required>
                                        <option value="" disabled selected>-- Pilih Suku Cadang --</option>
                                        @foreach($allSukuCadang as $part)
                                            <option value="{{ $part->id_suku_cadang }}" data-price="{{ $part->harga_satuan }}" data-stock="{{ $part->stok }}">
                                                {{ $part->nama_suku_cadang }} (Stok: {{ $part->stok }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label class="form-label fw-medium">Harga:</label>
                                        <input type="text" class="form-control bg-light border-0" id="display_price" readonly value="0">
                                    </div>
                                    <div class="col-6">
                                        <label for="jumlah_add" class="form-label fw-medium">Jumlah:</label>
                                        <input type="number" name="jumlah" id="jumlah_add" class="form-control" value="1" min="1" required disabled>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-medium">Subtotal:</label>
                                    <input type="text" class="form-control bg-light border-0 fw-bold text-dark" id="display_subtotal" readonly value="Rp 0">
                                </div>

                                <button type="submit" class="btn btn-indigo w-100"><i class="fa-solid fa-save me-1"></i>Tambahkan Item</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Grand Total Panel -->
                <div class="col-12">
                    <div class="card shadow-sm bg-light border-0">
                        <div class="card-body p-4 text-center">
                            <h5 class="outfit fw-bold text-muted mb-2">Total Pembayaran</h5>
                            <h2 class="outfit fw-extrabold text-primary mb-0" style="font-size: 36px;">Rp {{ number_format($servi->total_biaya, 0, ',', '.') }}</h2>
                        </div>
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
        // Handle parts selection inside adding side panel
        $('#id_suku_cadang').on('change', function () {
            const selectedOption = $(this).find('option:selected');
            const price = parseFloat(selectedOption.data('price')) || 0;
            const stock = parseInt(selectedOption.data('stock')) || 0;

            $('#display_price').val(price.toLocaleString('id-ID'));
            
            const qtyInput = $('#jumlah_add');
            qtyInput.prop('disabled', false);
            qtyInput.attr('max', stock);
            qtyInput.val(1);

            calculateAddSubtotal();
        });

        // Handle quantity update inside adding side panel
        $('#jumlah_add').on('input change', function () {
            const maxVal = parseInt($(this).attr('max')) || 0;
            let val = parseInt($(this).val()) || 0;

            if (val > maxVal) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Stok Kurang!',
                    text: `Jumlah melebihi stok yang tersedia (${maxVal} unit).`,
                    confirmButtonColor: '#4f46e5'
                });
                $(this).val(maxVal);
                val = maxVal;
            }

            if (val < 1) {
                $(this).val(1);
                val = 1;
            }

            calculateAddSubtotal();
        });

        function calculateAddSubtotal() {
            const selectedOption = $('#id_suku_cadang option:selected');
            const price = parseFloat(selectedOption.data('price')) || 0;
            const qty = parseInt($('#jumlah_add').val()) || 0;
            const subtotal = price * qty;
            $('#display_subtotal').val('Rp ' + subtotal.toLocaleString('id-ID'));
        }
    });
</script>
@endpush
