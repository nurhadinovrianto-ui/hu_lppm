@extends('landing.layouts.app')

@section('title', 'Publikasi Ilmiah')

@section('content')
<div class="bg-primary text-white py-5" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark));">
    <div class="container py-4 text-center">
        <h1 class="fw-bold mb-3">Publikasi Ilmiah</h1>
        <p class="lead mb-0">Repositori Penelitian & Pengabdian Masyarakat</p>
    </div>
</div>

<div class="container py-5 my-4">
    <!-- Filter Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold text-dark mb-3"><i class="bi bi-funnel"></i> Saring Dokumen</h5>
            <form action="{{ route('landing.e-katalog') }}" method="GET" id="filterForm">
                <div class="row g-3">
                    <!-- Search Input -->
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-bold text-muted">Kata Kunci</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" name="search" class="form-control border-start-0 ps-0" value="{{ request('search') }}" placeholder="Cari judul...">
                        </div>
                    </div>

                    <!-- Penulis / Author Input -->
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-bold text-muted">Penulis</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-person text-muted"></i></span>
                            <input type="text" name="author" class="form-control border-start-0 ps-0" value="{{ request('author') }}" placeholder="Cari nama penulis...">
                        </div>
                    </div>

                    <!-- Kategori Select -->
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-bold text-muted" for="id_kategori">Kategori</label>
                        <select name="id_kategori" id="id_kategori" class="form-select">
                            <option value="">-- Semua Kategori --</option>
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat->id_kategori }}" {{ request('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Fakultas Select -->
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-bold text-muted" for="fakultas">Fakultas</label>
                        <select name="fakultas" id="fakultas" class="form-select">
                            <option value="">-- Semua Fakultas --</option>
                            @foreach($fakultas as $fak)
                                <option value="{{ $fak->id_unit }}" {{ request('fakultas') == $fak->id_unit ? 'selected' : '' }}>{{ $fak->nama_unit }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Prodi Select -->
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-bold text-muted" for="prodi">Program Studi</label>
                        <select name="prodi" id="prodi" class="form-select">
                            <option value="">-- Semua Prodi --</option>
                            @foreach($prodi as $pr)
                                <option value="{{ $pr->id_unit }}" data-induk="{{ $pr->id_unit_induk }}" {{ request('prodi') == $pr->id_unit ? 'selected' : '' }}>{{ $pr->nama_unit }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tahun -->
                    <div class="col-lg-3 col-md-4">
                        <label class="form-label small fw-bold text-muted" for="tahun">Tahun</label>
                        <input type="number" name="tahun" id="tahun" class="form-control" value="{{ request('tahun') }}" placeholder="Contoh: 2026">
                    </div>
                    
                    <!-- Semester -->
                    <div class="col-lg-3 col-md-4">
                        <label class="form-label small fw-bold text-muted" for="semester">Semester</label>
                        <select name="semester" id="semester" class="form-select">
                            <option value="">-- Semua --</option>
                            <option value="Ganjil" {{ request('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                            <option value="Genap" {{ request('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <div class="col-lg-6 col-md-4 d-flex align-items-end justify-content-end gap-2 mt-3">
                        @if(request()->anyFilled(['search', 'author', 'fakultas', 'prodi', 'id_kategori', 'tahun', 'semester']))
                            <a href="{{ route('landing.e-katalog') }}" class="btn btn-outline-secondary px-3"><i class="bi bi-arrow-counterclockwise"></i> Reset</a>
                        @endif
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-filter"></i> Saring</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if(isset($rekapKategori) && $rekapKategori->isNotEmpty())
    <!-- Recap Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-light">
        <div class="card-body p-3">
            <h6 class="fw-bold text-dark mb-3 border-bottom pb-2"><i class="bi bi-bar-chart-line"></i> Rekapitulasi Dokumen Berdasarkan Filter</h6>
            <div class="row row-cols-1 row-cols-md-3 g-3">
                @foreach($rekapKategori as $kat => $jumlah)
                <div class="col">
                    <div class="d-flex justify-content-between align-items-center bg-white p-2 border rounded shadow-sm">
                        <span class="small fw-semibold text-secondary">{{ $kat }}</span>
                        <span class="badge bg-primary rounded-pill">{{ $jumlah }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-2 px-2">
        <h6 class="text-muted mb-0">Menampilkan <strong>{{ $dokumens->count() }}</strong> hasil publikasi</h6>
    </div>
    <!-- Table Card -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 text-center" width="5%">No</th>
                            <th class="px-4 py-3" width="15%">Kategori</th>
                            <th class="px-4 py-3" width="42%">Judul Dokumen</th>
                            <th class="px-4 py-3 text-center" width="8%">Tahun</th>
                            <th class="px-4 py-3 text-center" width="10%">Semester</th>
                            <th class="px-4 py-3 text-center" width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dokumens as $index => $dok)
                        <tr>
                            <td class="px-4 py-3 text-center text-muted">{{ $index + 1 }}</td>
                            <td class="px-4 py-3">
                                <span class="badge bg-secondary text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">{{ $dok->relasi_kategori ? $dok->relasi_kategori->nama_kategori : ($dok->kategori ?? 'Umum') }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <h6 class="mb-1 fw-bold text-dark">{{ $dok->judul_dokumen }}</h6>
                                
                                @if($dok->author)
                                    <span class="d-block small text-primary mb-2"><i class="bi bi-person me-1"></i>{{ $dok->author }}</span>
                                @endif 
                                <div class="d-flex flex-wrap gap-1 mb-2">
                                    @if($dok->fakultas)
                                        <span class="badge bg-primary text-white" style="font-size: 0.7rem; font-weight: 500;">
                                            <i class="bi bi-building"></i> {{ $dok->fakultas->nama_unit }}
                                        </span>
                                    @endif
                                    @if($dok->prodi)
                                        <span class="badge bg-info text-dark" style="font-size: 0.7rem; font-weight: 500;">
                                            <i class="bi bi-mortarboard"></i> {{ $dok->prodi->nama_unit }}
                                        </span>
                                    @endif
                                </div>

                                @if($dok->deskripsi)
                                    <small class="text-muted d-block">{{ Str::limit($dok->deskripsi, 120) }}</small>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center fw-bold text-muted">{{ $dok->tahun ?? '-' }}</td>
                            <td class="px-4 py-3 text-center fw-bold text-muted">{{ $dok->semester ?? '-' }}</td>
                            <td class="px-4 py-3 text-center">
                                <div class="d-grid gap-2">
                                    @if($dok->file_path)
                                        <a href="{{ Storage::url($dok->file_path) }}" class="btn btn-sm btn-primary shadow-sm" target="_blank">
                                            <i class="bi bi-download me-1"></i> Unduh File
                                        </a>
                                    @endif
                                    @if($dok->url_eksternal)
                                        <a href="{{ $dok->url_eksternal }}" class="btn btn-sm btn-outline-primary" target="_blank">
                                            <i class="bi bi-link-45deg me-1"></i> Buka Tautan
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-folder-x fs-1 d-block mb-3 text-secondary"></i>
                                Tidak ditemukan dokumen publik yang sesuai dengan filter.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fakultasSelect = document.getElementById('fakultas');
    const prodiSelect = document.getElementById('prodi');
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

    // Initial filter run (useful if old/preset value is set)
    if (fakultasSelect.value) {
        filterProdi();
    }
});
</script>
@endsection
