@extends('layouts.app')

@section('content')
<div class="container-fluid p-0">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="outfit fw-bold text-dark">Tambah Mekanik</h2>
                <p class="text-muted mb-0">Isi data lengkap mekanik / teknisi baru bengkel.</p>
            </div>
            <a href="{{ route('mekanik.index') }}" class="btn btn-light border">
                <i class="fa-solid fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('mekanik.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="nama_lengkap" class="form-label fw-medium">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_lengkap') is-invalid @enderror" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required placeholder="Contoh: Budi Santoso">
                            @error('nama_lengkap')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="spesialis" class="form-label fw-medium">Spesialisasi <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('spesialis') is-invalid @enderror" id="spesialis" name="spesialis" value="{{ old('spesialis') }}" required placeholder="Contoh: Transmisi / Mesin / AC">
                                @error('spesialis')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="nomor_telpon" class="form-label fw-medium">Nomor Telepon <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nomor_telpon') is-invalid @enderror" id="nomor_telpon" name="nomor_telpon" value="{{ old('nomor_telpon') }}" required placeholder="Contoh: 081234567890">
                                @error('nomor_telpon')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="text-end">
                            <button type="reset" class="btn btn-light border px-4 me-2">Reset</button>
                            <button type="submit" class="btn btn-indigo px-4">Simpan Mekanik</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4 mt-4 mt-lg-0">
            <div class="card shadow-sm bg-light border-0">
                <div class="card-body">
                    <h5 class="outfit fw-bold"><i class="fa-solid fa-info-circle text-primary me-2"></i>Spesialisasi</h5>
                    <p class="small text-muted mb-0">Tentukan bidang keahlian khusus mekanik seperti Sistem Kelistrikan, Kaki-kaki/Rem, AC Mobil, Overhaul Mesin, dll. Hal ini akan memudahkan alokasi pekerjaan servis nantinya.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
