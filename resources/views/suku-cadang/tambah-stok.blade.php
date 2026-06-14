@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="outfit fw-bold text-dark">Tambah Stok Suku Cadang</h2>
                <p class="text-muted mb-0">Input penambahan stok masuk untuk suku cadang.</p>
            </div>
            <a href="{{ route('suku-cadang.index') }}" class="btn btn-light border">
                <i class="fa-solid fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="outfit fw-bold mb-0 text-dark">{{ $sukuCadang->nama_suku_cadang }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('suku-cadang.tambah-stok', $sukuCadang->id_suku_cadang) }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="form-label fw-medium text-muted mb-1">Stok Saat Ini:</label>
                            <h3 class="fw-bold text-dark mb-3">{{ $sukuCadang->stok }} Unit</h3>
                        </div>

                        <div class="mb-4">
                            <label for="jumlah" class="form-label fw-medium">Jumlah Stok Masuk <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('jumlah') is-invalid @enderror" id="jumlah" name="jumlah" value="1" required min="1" placeholder="Contoh: 10">
                            @error('jumlah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-indigo px-4"><i class="fa-solid fa-plus-circle me-1"></i>Tambah Ke Inventori</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-6 mt-4 mt-lg-0">
            <div class="card shadow-sm bg-light border-0">
                <div class="card-body">
                    <h5 class="outfit fw-bold"><i class="fa-solid fa-circle-info text-primary me-2"></i>Catatan Stok Masuk</h5>
                    <p class="small text-muted mb-0">Fitur ini digunakan khusus untuk mencatat penambahan stok suku cadang baru yang masuk ke gudang (restock). Total stok akan ditambahkan secara otomatis dengan jumlah yang Anda masukkan.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
