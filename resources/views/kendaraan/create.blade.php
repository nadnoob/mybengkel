@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="outfit fw-bold text-dark">Tambah Kendaraan</h2>
                <p class="text-muted mb-0">Daftarkan unit kendaraan baru ke pelanggan.</p>
            </div>
            <a href="{{ route('kendaraan.index') }}" class="btn btn-light border">
                <i class="fa-solid fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('kendaraan.store') }}" method="POST">
                        @csrf
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="plat_nomor" class="form-label fw-medium">Plat Nomor <span class="text-danger">*</span></label>
                                <input type="text" class="form-control text-uppercase @error('plat_nomor') is-invalid @enderror" id="plat_nomor" name="plat_nomor" value="{{ old('plat_nomor') }}" required placeholder="Contoh: B 1234 ABC" maxlength="15">
                                <small class="text-muted">Format: Kode Wilayah [Spasi] Angka [Spasi] Seri Akhir (Maks. 15 karakter)</small>
                                @error('plat_nomor')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="id_pelanggan" class="form-label fw-medium">Pemilik / Pelanggan <span class="text-danger">*</span></label>
                                <select class="form-select @error('id_pelanggan') is-invalid @enderror" id="id_pelanggan" name="id_pelanggan" required>
                                    <option value="" disabled selected>-- Pilih Pelanggan --</option>
                                    @foreach($pelanggans as $pelanggan)
                                        <option value="{{ $pelanggan->id_pelanggan }}" {{ old('id_pelanggan', request('id_pelanggan')) == $pelanggan->id_pelanggan ? 'selected' : '' }}>
                                            {{ $pelanggan->nama_lengkap }} ({{ $pelanggan->nomor_telpon }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_pelanggan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label for="merk" class="form-label fw-medium">Merk / Brand <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('merk') is-invalid @enderror" id="merk" name="merk" value="{{ old('merk') }}" required placeholder="Contoh: Toyota">
                                @error('merk')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="tipe" class="form-label fw-medium">Tipe / Model <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('tipe') is-invalid @enderror" id="tipe" name="tipe" value="{{ old('tipe') }}" required placeholder="Contoh: Avanza G">
                                @error('tipe')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="tahun" class="form-label fw-medium">Tahun Pembuatan <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('tahun') is-invalid @enderror" id="tahun" name="tahun" value="{{ old('tahun', date('Y')) }}" required min="1990" max="{{ date('Y') + 1 }}" placeholder="Contoh: 2020">
                                @error('tahun')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="reset" class="btn btn-light border px-4 me-2">Reset</button>
                            <button type="submit" class="btn btn-indigo px-4">Simpan Kendaraan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4 mt-4 mt-lg-0">
            <div class="card shadow-sm bg-light border-0">
                <div class="card-body">
                    <h5 class="outfit fw-bold"><i class="fa-solid fa-info-circle text-primary me-2"></i>Penting</h5>
                    <p class="small text-muted mb-3">Pastikan plat nomor diisi dengan benar dan unik (huruf besar otomatis).</p>
                    <p class="small text-muted mb-0">1 pelanggan dapat memiliki lebih dari satu kendaraan yang didaftarkan di sistem ini.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
