@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="outfit fw-bold text-dark">Edit Data Servis</h2>
                <p class="text-muted mb-0">Ubah informasi umum pengerjaan servis.</p>
            </div>
            <a href="{{ route('servis.index') }}" class="btn btn-light border">
                <i class="fa-solid fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('servis.update', $servi->id_servis) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="plat_nomor" class="form-label fw-medium">Kendaraan (Plat Nomor) <span class="text-danger">*</span></label>
                            <select class="form-select @error('plat_nomor') is-invalid @enderror" id="plat_nomor" name="plat_nomor" required>
                                @foreach($kendaraans as $kendaraan)
                                    <option value="{{ $kendaraan->plat_nomor }}" {{ old('plat_nomor', $servi->plat_nomor) == $kendaraan->plat_nomor ? 'selected' : '' }}>
                                        {{ $kendaraan->plat_nomor }} - {{ $kendaraan->merk }} {{ $kendaraan->tipe }}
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
                                @foreach($mekaniks as $mekanik)
                                    <option value="{{ $mekanik->id_mekanik }}" {{ old('id_mekanik', $servi->id_mekanik) == $mekanik->id_mekanik ? 'selected' : '' }}>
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
                            <input type="date" class="form-control @error('tanggal_servis') is-invalid @enderror" id="tanggal_servis" name="tanggal_servis" value="{{ old('tanggal_servis', $servi->tanggal_servis->format('Y-m-d')) }}" required>
                            @error('tanggal_servis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="deskripsi" class="form-label fw-medium">Deskripsi Pekerjaan <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi', $servi->deskripsi) }}</textarea>
                            @error('deskripsi')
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
                    <h5 class="outfit fw-bold"><i class="fa-solid fa-info-circle text-primary me-2"></i>Catatan Pengeditan</h5>
                    <p class="small text-muted mb-0">Halaman ini hanya merubah informasi deskripsi umum, mekanik, dan tanggal servis. Untuk menambahkan, merubah jumlah, atau menghapus suku cadang yang digunakan, silakan buka halaman <strong>Detail/Invoice Servis</strong>.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
