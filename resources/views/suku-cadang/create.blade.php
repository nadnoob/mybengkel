@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="outfit fw-bold text-dark">Tambah Suku Cadang</h2>
                <p class="text-muted mb-0">Masukkan data item sparepart baru ke inventori.</p>
            </div>
            <a href="{{ route('suku-cadang.index') }}" class="btn btn-light border">
                <i class="fa-solid fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('suku-cadang.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="nama_suku_cadang" class="form-label fw-medium">Nama Suku Cadang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_suku_cadang') is-invalid @enderror" id="nama_suku_cadang" name="nama_suku_cadang" value="{{ old('nama_suku_cadang') }}" required placeholder="Contoh: Kampas Rem Depan Honda Jazz">
                            @error('nama_suku_cadang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="harga_satuan" class="form-label fw-medium">Harga Satuan (Rp) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" step="0.01" class="form-control @error('harga_satuan') is-invalid @enderror" id="harga_satuan" name="harga_satuan" value="{{ old('harga_satuan') }}" required placeholder="Contoh: 150000">
                                </div>
                                @error('harga_satuan')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="stok" class="form-label fw-medium">Stok Awal <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok" value="{{ old('stok', 0) }}" required min="0" placeholder="Contoh: 10">
                                @error('stok')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="reset" class="btn btn-light border px-4 me-2">Reset</button>
                            <button type="submit" class="btn btn-indigo px-4">Simpan Sparepart</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4 mt-4 mt-lg-0">
            <div class="card shadow-sm bg-light border-0">
                <div class="card-body">
                    <h5 class="outfit fw-bold"><i class="fa-solid fa-info-circle text-primary me-2"></i>Informasi Stok</h5>
                    <p class="small text-muted mb-0">Harga satuan akan digunakan sebagai dasar perhitungan subtotal transaksi servis secara otomatis ketika sparepart ini digunakan.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
