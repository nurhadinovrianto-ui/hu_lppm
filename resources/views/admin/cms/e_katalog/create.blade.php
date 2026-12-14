@extends('layouts.admin')

@section('title', 'Tambah Dokumen E-Katalog')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.cms.e-katalog.index') }}">Manajemen E-Katalog</a></li>
    <li class="breadcrumb-item active">Tambah Dokumen</li>
@endsection

@section('header-action')
    <a href="{{ route('admin.cms.e-katalog.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10 col-12">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-4">
                <form action="{{ route('admin.cms.e-katalog.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold">Judul Dokumen <span class="text-danger">*</span></label>
                        <input type="text" name="judul_dokumen" class="form-control @error('judul_dokumen') is-invalid @enderror" value="{{ old('judul_dokumen') }}" placeholder="Contoh: Panduan Hibah Internal LPPM 2026 / Jurnal Teknik Informatika Vol.1" required>
                        @error('judul_dokumen') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Penulis / Author</label>
                        <select name="author[]" class="form-select select2-author @error('author') is-invalid @enderror" multiple>
                            <optgroup label="Dosen">
                                @foreach($dosens as $dosen)
                                    <option value="{{ $dosen->nama_lengkap }}">{{ $dosen->nama_lengkap }}</option>
                                @endforeach
                            </optgroup>
                            <optgroup label="Mahasiswa">
                                @foreach($mahasiswas as $mhs)
                                    <option value="{{ $mhs->nama_lengkap }}">{{ $mhs->nama_lengkap }}</option>
                                @endforeach
                            </optgroup>
                        </select>
                        <small class="text-muted">Ketik untuk mencari dari data Dosen/Mahasiswa, atau ketik nama baru lalu tekan Enter/Koma.</small>
                        @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Kategori Dokumen</label>
                            <select name="id_kategori" class="form-select @error('id_kategori') is-invalid @enderror">
                                <option value="" selected>-- Pilih Kategori --</option>
                                @foreach($kategoris as $kat)
                                    <option value="{{ $kat->id_kategori }}" {{ old('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                                @endforeach
                            </select>
                            @error('id_kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Tahun Dokumen</label>
                            <input type="number" name="tahun" class="form-control @error('tahun') is-invalid @enderror" value="{{ old('tahun', date('Y')) }}" placeholder="Contoh: 2026">
                            @error('tahun') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">Semester</label>
                            <select name="semester" class="form-select @error('semester') is-invalid @enderror">
                                <option value="">-- Pilih Semester --</option>
                                <option value="Ganjil" {{ old('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                                <option value="Genap" {{ old('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
                            </select>
                            @error('semester') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold" for="id_fakultas">Fakultas</label>
                            <select name="id_fakultas" id="id_fakultas" class="form-select @error('id_fakultas') is-invalid @enderror">
                                <option value="">-- Semua Fakultas --</option>
                                @foreach($fakultas as $fak)
                                    <option value="{{ $fak->id_unit }}" {{ old('id_fakultas') == $fak->id_unit ? 'selected' : '' }}>{{ $fak->nama_unit }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Kosongkan jika dokumen ini berlaku untuk semua Fakultas / Umum.</small>
                            @error('id_fakultas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold" for="id_prodi">Program Studi (Prodi)</label>
                            <select name="id_prodi" id="id_prodi" class="form-select @error('id_prodi') is-invalid @enderror">
                                <option value="">-- Semua Prodi --</option>
                                @foreach($prodi as $pr)
                                    <option value="{{ $pr->id_unit }}" data-induk="{{ $pr->id_unit_induk }}" {{ old('id_prodi') == $pr->id_unit ? 'selected' : '' }}>{{ $pr->nama_unit }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Kosongkan jika dokumen ini berlaku untuk semua Prodi.</small>
                            @error('id_prodi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">File Dokumen</label>
                            <input type="file" name="file_dokumen" class="form-control @error('file_dokumen') is-invalid @enderror">
                            <small class="text-muted">Format: PDF, Word, Excel, PPT, ZIP. Max: 5MB.</small>
                            @error('file_dokumen') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tautan Eksternal (URL)</label>
                            <input type="url" name="url_eksternal" class="form-control @error('url_eksternal') is-invalid @enderror" value="{{ old('url_eksternal') }}" placeholder="Contoh: https://e-journal.horizon.ac.id/index.php/xyz">
                            <small class="text-muted">Gunakan jika file disimpan di luar sistem (misal: OJS Jurnal).</small>
                            @error('url_eksternal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Deskripsi Dokumen</label>
                        <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="4" placeholder="Tuliskan keterangan singkat mengenai dokumen ini...">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch fs-6">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_publik" id="is_publik" value="1" {{ old('is_publik', '1') ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold ms-2" for="is_publik">Tampilkan di Landing Page Umum</label>
                        </div>
                        <small class="text-muted d-block mt-1">Jika dinonaktifkan, dokumen ini tidak akan muncul di E-Katalog publik.</small>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-2"></i>Simpan Dokumen</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    $('.select2-author').select2({
        theme: 'bootstrap-5',
        tags: true,
        placeholder: "Ketik untuk mencari atau menambah penulis...",
        allowClear: true
    });

    const fakultasSelect = document.getElementById('id_fakultas');
    const prodiSelect = document.getElementById('id_prodi');
    const allProdiOptions = Array.from(prodiSelect.options);

    function filterProdi() {
        const selectedFakultasId = fakultasSelect.value;
        const currentProdiValue = prodiSelect.value;

        // Clear options
        prodiSelect.innerHTML = '';

        // Filter options that are placeholders or belong to the selected faculty
        const filteredOptions = allProdiOptions.filter(option => {
            if (!option.value) return true; // Always keep the default empty option
            const indukId = option.getAttribute('data-induk');
            return !selectedFakultasId || indukId === selectedFakultasId;
        });

        // Add filtered options back to dropdown
        filteredOptions.forEach(option => prodiSelect.add(option));

        // Restore selected value if it's still available in the filtered list
        const optionExists = filteredOptions.some(option => option.value === currentProdiValue);
        prodiSelect.value = optionExists ? currentProdiValue : '';
    }

    // Trigger filter on Fakultas change
    fakultasSelect.addEventListener('change', filterProdi);

    // Initial filter run (useful if old value is set)
    if (fakultasSelect.value) {
        filterProdi();
    }
});
</script>
@endpush
