@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="outfit fw-bold text-dark">Edit Kendaraan</h2>
                <p class="text-muted mb-0">Ubah informasi detail unit kendaraan pelanggan.</p>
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
                    <form action="{{ route('kendaraan.update', $kendaraan->plat_nomor) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="plat_nomor" class="form-label fw-medium">Plat Nomor <span class="text-danger">*</span></label>
                                <input type="text" class="form-control text-uppercase @error('plat_nomor') is-invalid @enderror" id="plat_nomor" name="plat_nomor" value="{{ old('plat_nomor', $kendaraan->plat_nomor) }}" required placeholder="Contoh: B 1234 ABC" maxlength="15">
                                <small class="text-muted">Plat nomor kendaraan harus unik.</small>
                                @error('plat_nomor')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="id_pelanggan" class="form-label fw-medium">Pemilik / Pelanggan <span class="text-danger">*</span></label>
                                <select class="form-select @error('id_pelanggan') is-invalid @enderror" id="id_pelanggan" name="id_pelanggan" required>
                                    @foreach($pelanggans as $pelanggan)
                                        <option value="{{ $pelanggan->id_pelanggan }}" {{ old('id_pelanggan', $kendaraan->id_pelanggan) == $pelanggan->id_pelanggan ? 'selected' : '' }}>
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
                                <input type="text" class="form-control @error('merk') is-invalid @enderror" id="merk" name="merk" value="{{ old('merk', $kendaraan->merk) }}" required placeholder="Contoh: Toyota">
                                @error('merk')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="tipe" class="form-label fw-medium">Tipe / Model <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('tipe') is-invalid @enderror" id="tipe" name="tipe" value="{{ old('tipe', $kendaraan->tipe) }}" required placeholder="Contoh: Avanza G">
                                @error('tipe')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="tahun" class="form-label fw-medium">Tahun Pembuatan <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('tahun') is-invalid @enderror" id="tahun" name="tahun" value="{{ old('tahun', $kendaraan->tahun) }}" required min="1990" max="{{ date('Y') + 1 }}" placeholder="Contoh: 2020">
                                @error('tahun')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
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
                    <h5 class="outfit fw-bold"><i class="fa-solid fa-circle-info text-primary me-2"></i>Catatan</h5>
                    <p class="small text-muted mb-0">Jika Anda memodifikasi Plat Nomor kendaraan, seluruh riwayat transaksi servis kendaraan tersebut akan diperbarui secara otomatis sesuai relasi cascade delete / update.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
