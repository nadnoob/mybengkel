@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="outfit fw-bold text-dark">Buat Transaksi Servis Baru</h2>
                <p class="text-muted mb-0">Catat pengerjaan servis unit kendaraan dan penggunaan suku cadang.</p>
            </div>
            <a href="{{ route('servis.index') }}" class="btn btn-light border">
                <i class="fa-solid fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('servis.store') }}" method="POST" id="servisForm">
        @csrf
        
        <div class="row">
            <!-- Left Panel: General Service info -->
            <div class="col-12 col-xl-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="outfit fw-bold mb-0 text-dark"><i class="fa-solid fa-info-circle text-indigo me-2"></i>Informasi Umum</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="plat_nomor" class="form-label fw-medium">Kendaraan (Plat Nomor) <span class="text-danger">*</span></label>
                            <select class="form-select @error('plat_nomor') is-invalid @enderror" id="plat_nomor" name="plat_nomor" required>
                                <option value="" disabled selected>-- Pilih Kendaraan --</option>
                                @foreach($kendaraans as $kendaraan)
                                    <option value="{{ $kendaraan->plat_nomor }}" {{ old('plat_nomor', request('plat_nomor')) == $kendaraan->plat_nomor ? 'selected' : '' }}>
                                        {{ $kendaraan->plat_nomor }} - {{ $kendaraan->merk }} {{ $kendaraan->tipe }} ({{ $kendaraan->pelanggan?->nama_lengkap ?? 'Tanpa Pemilik' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('plat_nomor')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="id_mekanik" class="form-label fw-medium">Mekanik Penanggung Jawab <span class="text-danger">*</span></label>
                            <select class="form-select @error('id_mekanik') is-invalid @enderror" id="id_mekanik" name="id_mekanik" required>
                                <option value="" disabled selected>-- Pilih Mekanik --</option>
                                @foreach($mekaniks as $mekanik)
                                    <option value="{{ $mekanik->id_mekanik }}" {{ old('id_mekanik') == $mekanik->id_mekanik ? 'selected' : '' }}>
                                        {{ $mekanik->nama_lengkap }} ({{ $mekanik->spesialis }})
                                    </option>
                                @endforeach
                            </select>
                            @error('id_mekanik')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_servis" class="form-label fw-medium">Tanggal Servis <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal_servis') is-invalid @enderror" id="tanggal_servis" name="tanggal_servis" value="{{ old('tanggal_servis', date('Y-m-d')) }}" required>
                            @error('tanggal_servis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-0">
                            <label for="deskripsi" class="form-label fw-medium">Deskripsi Keluhan & Pekerjaan <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="4" required placeholder="Contoh: Ganti oli rutin, servis berkala, periksa rem depan berdecit...">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Panel: Suku Cadang details -->
            <div class="col-12 col-xl-8 mb-4">
                <div class="card shadow-sm h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="outfit fw-bold mb-0 text-dark"><i class="fa-solid fa-gears text-indigo me-2"></i>Penggunaan Suku Cadang (Sparepart)</h5>
                            <button type="button" class="btn btn-sm btn-indigo" id="btnAddItem">
                                <i class="fa-solid fa-plus me-1"></i>Tambah Baris
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table align-middle" id="itemsTable">
                                    <thead>
                                        <tr>
                                            <th>Suku Cadang</th>
                                            <th style="width: 140px;">Stok Tersedia</th>
                                            <th style="width: 160px;">Harga Satuan</th>
                                            <th style="width: 120px;">Jumlah</th>
                                            <th style="width: 180px;">Subtotal</th>
                                            <th style="width: 50px;"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="itemsContainer">
                                        <!-- Rows added by JS -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white p-4">
                        <div class="row align-items-center">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <h4 class="outfit fw-bold mb-0 text-dark">Total Biaya Servis:</h4>
                                <h2 class="outfit fw-extrabold text-primary mb-0" id="grandTotal">Rp 0</h2>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <button type="submit" class="btn btn-indigo btn-lg px-5"><i class="fa-solid fa-save me-2"></i>Simpan Transaksi</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        let rowIdx = 0;
        const sukuCadangList = {!! json_encode($sukucadangs) !!};

        // Add row function
        function addRow() {
            const rowHtml = `
                <tr id="row_${rowIdx}">
                    <td>
                        <select name="items[${rowIdx}][id_suku_cadang]" class="form-select select-part" data-row="${rowIdx}" required>
                            <option value="" disabled selected>-- Pilih Sparepart --</option>
                            ${sukuCadangList.map(part => `
                                <option value="${part.id_suku_cadang}" data-price="${part.harga_satuan}" data-stock="${part.stok}">
                                    ${part.nama_suku_cadang}
                                </option>
                            `).join('')}
                        </select>
                    </td>
                    <td>
                        <input type="text" class="form-control bg-light border-0 stock-display" id="stock_${rowIdx}" readonly value="0">
                    </td>
                    <td>
                        <div class="input-group">
                            <span class="input-group-text border-0 bg-light">Rp</span>
                            <input type="text" class="form-control bg-light border-0 price-display" id="price_${rowIdx}" readonly value="0">
                        </div>
                    </td>
                    <td>
                        <input type="number" name="items[${rowIdx}][jumlah]" class="form-control qty-input" id="qty_${rowIdx}" data-row="${rowIdx}" min="1" value="1" required disabled>
                    </td>
                    <td>
                        <div class="input-group">
                            <span class="input-group-text border-0 bg-light fw-bold">Rp</span>
                            <input type="text" class="form-control bg-light border-0 subtotal-display fw-bold text-dark" id="subtotal_${rowIdx}" readonly value="0">
                        </div>
                    </td>
                    <td>
                        <button type="button" class="btn btn-sm btn-light border text-danger btnRemove" data-row="${rowIdx}">
                            <i class="fa-solid fa-times"></i>
                        </button>
                    </td>
                </tr>
            `;
            $('#itemsContainer').append(rowHtml);
            rowIdx++;
        }

        // Add first row automatically
        addRow();

        // Add row trigger
        $('#btnAddItem').on('click', addRow);

        // Remove row trigger
        $(document).on('click', '.btnRemove', function () {
            const rowId = $(this).data('row');
            $(`#row_${rowId}`).remove();
            calculateGrandTotal();
        });

        // Dropdown selection change listener
        $(document).on('change', '.select-part', function () {
            const row = $(this).data('row');
            const selectedOption = $(this).find('option:selected');
            const price = parseFloat(selectedOption.data('price')) || 0;
            const stock = parseInt(selectedOption.data('stock')) || 0;

            $(`#price_${row}`).val(price.toLocaleString('id-ID'));
            $(`#stock_${row}`).val(stock);

            const qtyInput = $(`#qty_${row}`);
            qtyInput.prop('disabled', false);
            qtyInput.attr('max', stock);
            qtyInput.val(1);

            calculateRowSubtotal(row);
        });

        // Qty input change listener
        $(document).on('input change', '.qty-input', function () {
            const row = $(this).data('row');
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

            calculateRowSubtotal(row);
        });

        // Calculators
        function calculateRowSubtotal(row) {
            const selectedOption = $(`#row_${row} .select-part option:selected`);
            const price = parseFloat(selectedOption.data('price')) || 0;
            const qty = parseInt($(`#qty_${row}`).val()) || 0;

            const subtotal = price * qty;
            $(`#subtotal_${row}`).val(subtotal.toLocaleString('id-ID'));

            calculateGrandTotal();
        }

        function calculateGrandTotal() {
            let total = 0;
            $('.select-part').each(function () {
                const row = $(this).data('row');
                const selectedOption = $(this).find('option:selected');
                const price = parseFloat(selectedOption.data('price')) || 0;
                const qty = parseInt($(`#qty_${row}`).val()) || 0;
                total += price * qty;
            });
            $('#grandTotal').text('Rp ' + total.toLocaleString('id-ID'));
        }
    });
</script>
@endpush
