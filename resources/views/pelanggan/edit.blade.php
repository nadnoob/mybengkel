@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="outfit fw-bold text-dark">Edit Data Pelanggan</h2>
                <p class="text-muted mb-0">Perbarui informasi pelanggan Anda di bawah ini.</p>
            </div>
            <a href="{{ route('pelanggan.index') }}" class="btn btn-light border">
                <i class="fa-solid fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('pelanggan.update', $pelanggan->id_pelanggan) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="nama_depan" class="form-label fw-medium">Nama Depan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_depan') is-invalid @enderror" id="nama_depan" name="nama_depan" value="{{ old('nama_depan', $pelanggan->nama_depan) }}" required placeholder="Contoh: John">
                                @error('nama_depan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="nama_tengah" class="form-label fw-medium">Nama Tengah</label>
                                <input type="text" class="form-control @error('nama_tengah') is-invalid @enderror" id="nama_tengah" name="nama_tengah" value="{{ old('nama_tengah', $pelanggan->nama_tengah) }}" placeholder="Contoh: Fitzgerald">
                                @error('nama_tengah')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="nama_belakang" class="form-label fw-medium">Nama Belakang <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama_belakang') is-invalid @enderror" id="nama_belakang" name="nama_belakang" value="{{ old('nama_belakang', $pelanggan->nama_belakang) }}" required placeholder="Contoh: Doe">
                                @error('nama_belakang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="nomor_telpon" class="form-label fw-medium">Nomor Telepon / WA <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nomor_telpon') is-invalid @enderror" id="nomor_telpon" name="nomor_telpon" value="{{ old('nomor_telpon', $pelanggan->nomor_telpon) }}" required placeholder="Contoh: 081234567890">
                            @error('nomor_telpon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-indigo px-4">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4 mt-4 mt-lg-0">
            <div class="card shadow-sm bg-light border-0">
                <div class="card-body">
                    <h5 class="outfit fw-bold"><i class="fa-solid fa-circle-info text-primary me-2"></i>Informasi Pelanggan</h5>
                    <p class="small text-muted mb-0">Perubahan data pelanggan akan segera diterapkan ke seluruh database transaksi dan riwayat kendaraan yang terkait dengan pelanggan ini secara otomatis.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
