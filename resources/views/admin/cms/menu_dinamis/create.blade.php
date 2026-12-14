@extends('layouts.admin')

@section('title', 'Tambah Menu Dinamis')

@section('header-action')
<a href="{{ route('admin.cms.menu-dinamis.index') }}" class="btn btn-light border">
    <i class="bi bi-arrow-left me-1"></i> Kembali
</a>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('admin.cms.menu-dinamis.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Label / Nama Menu <span class="text-danger">*</span></label>
                        <input type="text" name="label" class="form-control @error('label') is-invalid @enderror" value="{{ old('label') }}" required placeholder="Contoh: Sister Kampus">
                        @error('label') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">URL Tautan <span class="text-danger">*</span></label>
                        <input type="url" name="url" class="form-control @error('url') is-invalid @enderror" value="{{ old('url') }}" required placeholder="Contoh: https://sister.kampus.ac.id">
                        @error('url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Ikon Bootstrap</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-link"></i></span>
                            <input type="text" name="icon" class="form-control @error('icon') is-invalid @enderror" value="{{ old('icon', 'bi-link') }}" placeholder="Contoh: bi-link">
                        </div>
                        <small class="text-muted d-block mt-1">Gunakan nama class ikon dari <a href="https://icons.getbootstrap.com/" target="_blank">Bootstrap Icons</a>.</small>
                        @error('icon') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Urutan</label>
                            <input type="number" name="urutan" class="form-control @error('urutan') is-invalid @enderror" value="{{ old('urutan', 0) }}">
                            <small class="text-muted">Angka lebih kecil akan tampil lebih atas.</small>
                            @error('urutan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Status Aktif</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" role="switch" name="is_aktif" id="is_aktif" value="1" checked style="width: 3rem; height: 1.5rem;">
                                <label class="form-check-label ms-2 pt-1" for="is_aktif">Tampilkan di Menu</label>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 bg-light">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-info-circle text-primary me-2"></i>Informasi</h6>
                <p class="small text-muted mb-2">
                    Menu Dinamis yang Anda buat di sini akan otomatis muncul pada area navigasi (sidebar) bagian bawah untuk semua pengguna.
                </p>
                <p class="small text-muted mb-0">
                    Pastikan URL yang Anda masukkan valid (diawali dengan <code>http://</code> atau <code>https://</code>).
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
