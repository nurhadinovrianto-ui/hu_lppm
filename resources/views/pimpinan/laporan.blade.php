@extends('layouts.admin')

@section('title', 'Monitoring Seluruh Usulan Penelitian & PkM')

@section('content')

{{-- Page Header --}}
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold mb-0" style="color:#1e293b;">
            <i class="bi bi-bar-chart-line-fill me-2 text-primary"></i>Monitoring Seluruh Usulan Penelitian & PkM
        </h5>
        <small class="text-muted">Menampilkan {{ $summary['total_filtered'] }} data sesuai filter &middot; Per {{ now()->format('d M Y H:i') }}</small>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.rekapitulasi.excel') }}" class="btn btn-success btn-sm fw-bold px-3 shadow-sm" style="border-radius:8px;">
            <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
        </a>
        <a href="{{ route('admin.rekapitulasi.pdf') }}" class="btn btn-danger btn-sm fw-bold px-3 shadow-sm" style="border-radius:8px;">
            <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
        </a>
    </div>
</div>

{{-- ============================= --}}
{{-- STAT CARDS --}}
{{-- ============================= --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-2">
        <div class="card border-0 shadow-sm h-100" style="border-radius:12px; background:linear-gradient(135deg,#1e3a8a,#3b82f6); color:white;">
            <div class="card-body p-3 text-center">
                <div class="fs-3 fw-bold">{{ $summaryStats['total'] }}</div>
                <div class="small opacity-80 fw-semibold mt-1">Total Usulan</div>
                <i class="bi bi-journal-text fs-1 opacity-15 position-absolute end-0 bottom-0 me-2 mb-1"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card border-0 shadow-sm h-100" style="border-radius:12px; background:linear-gradient(135deg,#0369a1,#0ea5e9); color:white;">
            <div class="card-body p-3 text-center">
                <div class="fs-3 fw-bold">{{ $summaryStats['diproses'] }}</div>
                <div class="small opacity-80 fw-semibold mt-1">Sedang Diproses</div>
                <i class="bi bi-hourglass-split fs-1 opacity-15 position-absolute end-0 bottom-0 me-2 mb-1"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card border-0 shadow-sm h-100" style="border-radius:12px; background:linear-gradient(135deg,#15803d,#22c55e); color:white;">
            <div class="card-body p-3 text-center">
                <div class="fs-3 fw-bold">{{ $summaryStats['disetujui'] }}</div>
                <div class="small opacity-80 fw-semibold mt-1">Disetujui</div>
                <i class="bi bi-check-circle-fill fs-1 opacity-15 position-absolute end-0 bottom-0 me-2 mb-1"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card border-0 shadow-sm h-100" style="border-radius:12px; background:linear-gradient(135deg,#b91c1c,#ef4444); color:white;">
            <div class="card-body p-3 text-center">
                <div class="fs-3 fw-bold">{{ $summaryStats['ditolak'] }}</div>
                <div class="small opacity-80 fw-semibold mt-1">Ditolak</div>
                <i class="bi bi-x-circle-fill fs-1 opacity-15 position-absolute end-0 bottom-0 me-2 mb-1"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card border-0 shadow-sm h-100" style="border-radius:12px; background:linear-gradient(135deg,#374151,#6b7280); color:white;">
            <div class="card-body p-3 text-center">
                <div class="fs-3 fw-bold">{{ $summaryStats['selesai'] }}</div>
                <div class="small opacity-80 fw-semibold mt-1">Selesai</div>
                <i class="bi bi-trophy-fill fs-1 opacity-15 position-absolute end-0 bottom-0 me-2 mb-1"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="card border-0 shadow-sm h-100" style="border-radius:12px; background:linear-gradient(135deg,#7c2d12,#f97316); color:white;">
            <div class="card-body p-3 text-center">
                <div class="fs-2 fw-bold" style="font-size:1.1rem!important;">{{ 'Rp ' . number_format($summaryStats['total_cair'],0,',','.') }}</div>
                <div class="small opacity-80 fw-semibold mt-1">Total Dana Cair</div>
                <i class="bi bi-currency-dollar fs-1 opacity-15 position-absolute end-0 bottom-0 me-2 mb-1"></i>
            </div>
        </div>
    </div>
</div>

{{-- ============================= --}}
{{-- FILTER BAR --}}
{{-- ============================= --}}
<div class="card border-0 shadow-sm mb-4" style="border-radius:14px;">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('pimpinan.laporan') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-3">
                <label class="form-label small fw-semibold mb-1 text-muted">Cari Judul / Kode / Ketua</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="form-control border-start-0 ps-0" placeholder="Ketik judul, kode, atau nama...">
                </div>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1 text-muted">Tahun</label>
                <select name="tahun" class="form-select form-select-sm">
                    <option value="">Semua Tahun</option>
                    @foreach($tahunList as $t)
                    <option value="{{ $t }}" @selected(request('tahun') == $t)>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1 text-muted">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach($statusList as $s)
                    <option value="{{ $s }}" @selected(request('status') == $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1 text-muted">Jenis</label>
                <select name="jenis" class="form-select form-select-sm">
                    <option value="">Semua Jenis</option>
                    @foreach($jenisList as $j)
                    <option value="{{ $j }}" @selected(request('jenis') == $j)>{{ $j }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1 text-muted">Unit Kerja</label>
                <select name="id_unit" class="form-select form-select-sm">
                    <option value="">Semua Unit</option>
                    @foreach($unitList as $u)
                    <option value="{{ $u->id_unit }}" @selected(request('id_unit') == $u->id_unit)>{{ $u->nama_unit }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1 text-muted">Skema</label>
                <select name="id_skema" class="form-select form-select-sm">
                    <option value="">Semua Skema</option>
                    @foreach($skemaList as $sk)
                    <option value="{{ $sk->id_skema }}" @selected(request('id_skema') == $sk->id_skema)>{{ $sk->nama_skema }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-1">
                <label class="form-label small fw-semibold mb-1 text-muted d-none d-md-block">&nbsp;</label>
                <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold" style="border-radius:8px;">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
            </div>
            <div class="col-6 col-md-1">
                <label class="form-label small fw-semibold mb-1 text-muted d-none d-md-block">&nbsp;</label>
                <a href="{{ route('pimpinan.laporan') }}" class="btn btn-outline-secondary btn-sm w-100" style="border-radius:8px;" title="Reset Filter">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Active Filters Badges --}}
@if(request()->hasAny(['search','tahun','status','jenis','id_unit','id_skema']))
<div class="mb-3 d-flex gap-2 flex-wrap align-items-center">
    <span class="small text-muted fw-semibold"><i class="bi bi-funnel-fill me-1"></i>Filter aktif:</span>
    @if(request('search'))
        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2" style="border-radius:20px;">
            <i class="bi bi-search me-1"></i>{{ request('search') }}
        </span>
    @endif
    @if(request('tahun'))
        <span class="badge bg-info bg-opacity-10 text-info px-3 py-2" style="border-radius:20px;">
            <i class="bi bi-calendar3 me-1"></i>{{ request('tahun') }}
        </span>
    @endif
    @if(request('status'))
        <span class="badge bg-warning bg-opacity-20 text-warning px-3 py-2" style="border-radius:20px;">
            <i class="bi bi-tag me-1"></i>{{ request('status') }}
        </span>
    @endif
    @if(request('jenis'))
        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2" style="border-radius:20px;">
            <i class="bi bi-diagram-3 me-1"></i>{{ request('jenis') }}
        </span>
    @endif
</div>
@endif

{{-- ============================= --}}
{{-- MAIN TABLE --}}
{{-- ============================= --}}
<div class="card border-0 shadow-sm" style="border-radius:15px;">
    <div class="card-header bg-white border-bottom p-3">
        <h6 class="mb-0 fw-bold" style="color:#1e293b;">
            <i class="bi bi-table me-2 text-primary"></i>Daftar Usulan
            <span class="badge bg-primary bg-opacity-10 text-primary ms-2" style="border-radius:20px; font-size:.75rem;">
                {{ $proposals->total() }} data
            </span>
        </h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size:.86rem;">
                <thead style="background:#f8fafc; color:#475569; font-size:.78rem; text-transform:uppercase; letter-spacing:.05em;">
                    <tr>
                        <th class="ps-4 py-3" style="width:40px;">No</th>
                        <th class="py-3" style="min-width:260px;">Judul Usulan</th>
                        <th class="py-3">Ketua & Unit Kerja</th>
                        <th class="py-3">Skema</th>
                        <th class="py-3 text-center">Tahun</th>
                        <th class="py-3 text-end">Total RAB</th>
                        <th class="py-3 text-end">Dana Cair</th>
                        <th class="py-3">Reviewer</th>
                        <th class="py-3 text-center">Laporan</th>
                        <th class="py-3 text-center">Status</th>
                        <th class="pe-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($proposals as $index => $prop)
                    @php
                        // Status badge
                        $statusColors = [
                            'DRAFT'       => ['bg'=>'#f8fafc','text'=>'#64748b','border'=>'#cbd5e1'],
                            'DIAJUKAN'    => ['bg'=>'#eff6ff','text'=>'#2563eb','border'=>'#bfdbfe'],
                            'DIREVIEW'    => ['bg'=>'#faf5ff','text'=>'#7c3aed','border'=>'#ddd6fe'],
                            'DISETUJUI'   => ['bg'=>'#f0fdf4','text'=>'#16a34a','border'=>'#bbf7d0'],
                            'DITOLAK'     => ['bg'=>'#fef2f2','text'=>'#dc2626','border'=>'#fecaca'],
                            'DIKEMBALIKAN'=> ['bg'=>'#fff7ed','text'=>'#ea580c','border'=>'#fed7aa'],
                            'SELESAI'     => ['bg'=>'#f1f5f9','text'=>'#1e293b','border'=>'#cbd5e1'],
                        ];
                        $sc = $statusColors[$prop->status] ?? $statusColors['DRAFT'];

                        // Reviewer
                        $reviewer = $prop->reviewerPenugasan->first();

                        // RAB & dana cair
                        $totalRab  = $prop->rab->sum('total');
                        $totalCair = $prop->pencairan->sum('jumlah');

                        // Laporan
                        $laporan = $prop->laporanAkhir;
                        $laporanLabel = '-';
                        $laporanColor = 'text-muted';
                        if ($laporan) {
                            if ($laporan->status === 'VERIFIED')   { $laporanLabel='✅ Verified';   $laporanColor='text-success'; }
                            elseif ($laporan->status === 'SUBMITTED') { $laporanLabel='📤 Submitted';  $laporanColor='text-primary'; }
                            else                                       { $laporanLabel='📝 Draft';       $laporanColor='text-warning'; }
                        } elseif (in_array($prop->status, ['DISETUJUI','SELESAI'])) {
                            $laporanLabel = '⏳ Belum Upload';
                            $laporanColor = 'text-danger';
                        }
                    @endphp
                    <tr>
                        {{-- No --}}
                        <td class="ps-4 text-muted fw-semibold">{{ $proposals->firstItem() + $index }}</td>

                        {{-- Judul --}}
                        <td>
                            <div class="fw-semibold text-primary" style="line-height:1.4;">
                                {{ Str::limit($prop->judul, 70) }}
                            </div>
                            <small class="text-muted">
                                <i class="bi bi-hash"></i>{{ $prop->kode_proposal ?? 'N/A' }}
                            </small>
                        </td>

                        {{-- Ketua & Unit --}}
                        <td>
                            <div class="fw-semibold">{{ $prop->ketua->nama_lengkap ?? '-' }}</div>
                            <small class="text-muted">{{ $prop->ketua->unitKerja->nama_unit ?? '-' }}</small>
                        </td>

                        {{-- Skema --}}
                        <td>
                            <div style="font-size:.82rem; font-weight:600;">{{ $prop->skema->nama_skema ?? '-' }}</div>
                            <span class="badge mt-1" style="font-size:.65rem;
                                background-color:{{ $prop->skema->jenis_skema === 'PENGABDIAN' ? '#fef3c7' : '#eff6ff' }};
                                color:{{ $prop->skema->jenis_skema === 'PENGABDIAN' ? '#92400e' : '#1d4ed8' }};
                                border:1px solid {{ $prop->skema->jenis_skema === 'PENGABDIAN' ? '#fde68a' : '#bfdbfe' }};">
                                {{ $prop->skema->jenis_skema ?? '' }}
                            </span>
                        </td>

                        {{-- Tahun --}}
                        <td class="text-center fw-semibold">{{ $prop->tahun_usulan }}</td>

                        {{-- Total RAB --}}
                        <td class="text-end fw-semibold" style="color:#1e293b; white-space:nowrap;">
                            @if($totalRab > 0)
                                <span style="font-size:.82rem;">Rp {{ number_format($totalRab,0,',','.') }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        {{-- Dana Cair --}}
                        <td class="text-end" style="white-space:nowrap;">
                            @if($totalCair > 0)
                                <span class="fw-bold text-success" style="font-size:.82rem;">Rp {{ number_format($totalCair,0,',','.') }}</span>
                                @if($totalRab > 0)
                                    <div class="progress mt-1" style="height:4px; border-radius:4px;">
                                        <div class="progress-bar bg-success" style="width:{{ min(100,round(($totalCair/$totalRab)*100)) }}%"></div>
                                    </div>
                                    <div style="font-size:.65rem; color:#16a34a;">{{ min(100,round(($totalCair/$totalRab)*100)) }}% cair</div>
                                @endif
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        {{-- Reviewer --}}
                        <td>
                            @if($reviewer)
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                         style="width:28px;height:28px;background:#ede9fe;color:#7c3aed;font-size:.7rem;font-weight:700;">
                                        {{ strtoupper(substr($reviewer->reviewer->nama_lengkap ?? 'R', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div style="font-size:.82rem; font-weight:600; color:#1e293b;">{{ Str::limit($reviewer->reviewer->nama_lengkap ?? '-', 25) }}</div>
                                        @if($reviewer->formPenilaian)
                                            @php
                                                $rec = $reviewer->formPenilaian->rekomendasi;
                                                $recColors = ['DISETUJUI'=>'#16a34a','REVISI'=>'#d97706','DITOLAK'=>'#dc2626'];
                                            @endphp
                                            <span class="badge" style="font-size:.6rem; background-color:{{ $recColors[$rec] ?? '#64748b' }}; color:white;">
                                                {{ $rec }} · Skor: {{ $reviewer->formPenilaian->total_skor }}
                                            </span>
                                        @else
                                            <span class="badge" style="font-size:.6rem;background:#f1f5f9;color:#64748b;border:1px solid #e2e8f0;">Menunggu Review</span>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <span class="text-muted" style="font-size:.82rem;">Belum di-assign</span>
                            @endif
                        </td>

                        {{-- Laporan --}}
                        <td class="text-center">
                            <span class="{{ $laporanColor }}" style="font-size:.82rem; font-weight:600;">{{ $laporanLabel }}</span>
                        </td>

                        {{-- Status --}}
                        <td class="text-center">
                            <span class="badge px-2 py-1 fw-bold"
                                  style="font-size:.72rem; letter-spacing:.04em;
                                         background-color:{{ $sc['bg'] }};
                                         color:{{ $sc['text'] }};
                                         border:1px solid {{ $sc['border'] }};">
                                {{ $prop->status }}
                            </span>
                        </td>

                        {{-- Aksi --}}
                        <td class="pe-4 text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <button class="btn btn-sm btn-outline-primary shadow-sm btn-detail"
                                    data-id="{{ $prop->id_proposal }}" title="Lihat Detail"
                                    style="border-radius:6px; padding:.25rem .5rem;">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-secondary shadow-sm"
                                    data-bs-toggle="modal" data-bs-target="#timelineModal-{{ $prop->id_proposal }}"
                                    title="Lihat Timeline"
                                    style="border-radius:6px; padding:.25rem .5rem;">
                                    <i class="bi bi-clock-history"></i>
                                </button>
                                <a href="{{ route('pimpinan.proposal.cetak', $prop->id_proposal) }}"
                                    class="btn btn-sm btn-outline-danger shadow-sm" target="_blank"
                                    title="Cetak PDF" style="border-radius:6px; padding:.25rem .5rem;">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </a>
                            </div>

                            {{-- ==================== TIMELINE MODAL ==================== --}}
                            <div class="modal fade text-start" id="timelineModal-{{ $prop->id_proposal }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content" style="border-radius:14px; border:none; box-shadow:0 20px 60px rgba(0,0,0,.15);">
                                        <div class="modal-header border-bottom" style="border-radius:14px 14px 0 0;">
                                            <div>
                                                <h5 class="modal-title fw-bold mb-0">
                                                    <i class="bi bi-clock-history text-primary me-2"></i>Timeline Alur Proposal
                                                </h5>
                                                <small class="text-muted">{{ Str::limit($prop->judul, 60) }}</small>
                                            </div>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-4" style="max-height:75vh; overflow-y:auto;">
                                            {{-- Proposal Info --}}
                                            <div class="p-3 mb-3 rounded-3" style="background:#f8fafc; border:1px solid #e2e8f0;">
                                                <div class="row g-2" style="font-size:.82rem;">
                                                    <div class="col-6 col-md-4">
                                                        <div class="text-muted">Ketua</div>
                                                        <div class="fw-bold">{{ $prop->ketua->nama_lengkap ?? '-' }}</div>
                                                    </div>
                                                    <div class="col-6 col-md-2">
                                                        <div class="text-muted">Tahun</div>
                                                        <div class="fw-bold">{{ $prop->tahun_usulan }}</div>
                                                    </div>
                                                    <div class="col-6 col-md-3">
                                                        <div class="text-muted">Skema</div>
                                                        <div class="fw-bold">{{ $prop->skema->nama_skema ?? '-' }}</div>
                                                    </div>
                                                    <div class="col-6 col-md-3">
                                                        <div class="text-muted">Status Terkini</div>
                                                        <span class="badge" style="font-size:.7rem;background-color:{{ $sc['bg'] }};color:{{ $sc['text'] }};border:1px solid {{ $sc['border'] }};">{{ $prop->status }}</span>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Timeline --}}
                                            <div class="position-relative" style="padding-left:24px; border-left:2px solid #e2e8f0; margin-left:12px;">
                                                @php
                                                    $rawLogs = $prop->logStatus ?? collect();
                                                    $reconstructedLogs = collect();

                                                    // Pastikan DRAFT ada
                                                    if (!$rawLogs->first(fn($l) => $l->status_baru == 'DRAFT')) {
                                                        $reconstructedLogs->push((object)[
                                                            'status_lama' => null, 'status_baru' => 'DRAFT',
                                                            'created_at'  => $prop->created_at,
                                                            'keterangan'  => 'Draft usulan proposal berhasil dibuat.',
                                                            'pengguna'    => $prop->ketua->pengguna ?? null
                                                        ]);
                                                    }

                                                    // Pastikan DIAJUKAN ada
                                                    if (!$rawLogs->first(fn($l) => $l->status_baru == 'DIAJUKAN') && $prop->tanggal_submit) {
                                                        $reconstructedLogs->push((object)[
                                                            'status_lama' => 'DRAFT', 'status_baru' => 'DIAJUKAN',
                                                            'created_at'  => $prop->tanggal_submit,
                                                            'keterangan'  => 'Proposal diajukan oleh Ketua Pengusul.',
                                                            'pengguna'    => $prop->ketua->pengguna ?? null
                                                        ]);
                                                    }

                                                    // Pastikan DIREVIEW ada jika sudah ada reviewer
                                                    if (!$rawLogs->first(fn($l) => $l->status_baru == 'DIREVIEW') && in_array($prop->status, ['DIREVIEW','DISETUJUI','DITOLAK','DIKEMBALIKAN'])) {
                                                        $pen = $prop->reviewerPenugasan->first();
                                                        if ($pen) {
                                                            $reconstructedLogs->push((object)[
                                                                'status_lama' => 'DIAJUKAN', 'status_baru' => 'DIREVIEW',
                                                                'created_at'  => $pen->tanggal_tugas ?? $prop->created_at->addHours(12),
                                                                'keterangan'  => 'Reviewer ' . ($pen->reviewer->nama_lengkap ?? '') . ' ditugaskan, proposal dalam proses penilaian.',
                                                                'pengguna'    => null
                                                            ]);
                                                        }
                                                    }

                                                    // Terminal status
                                                    if (in_array($prop->status, ['DISETUJUI','DITOLAK','DIKEMBALIKAN','SELESAI'])) {
                                                        if (!$rawLogs->first(fn($l) => $l->status_baru == $prop->status)) {
                                                            $reconstructedLogs->push((object)[
                                                                'status_lama' => 'DIREVIEW', 'status_baru' => $prop->status,
                                                                'created_at'  => $prop->updated_at ?? $prop->created_at->addDays(5),
                                                                'keterangan'  => $prop->keterangan_status ?? 'Penetapan status oleh Operator LPPM.',
                                                                'pengguna'    => null
                                                            ]);
                                                        }
                                                    }

                                                    $logs = $rawLogs->concat($reconstructedLogs)
                                                        ->sortBy(fn($l) => \Carbon\Carbon::parse($l->created_at)->timestamp)
                                                        ->values();

                                                    $prevTime = null;
                                                @endphp

                                                @foreach($logs as $log)
                                                    @php
                                                        $ct = \Carbon\Carbon::parse($log->created_at);
                                                        $durStr = null;
                                                        if ($prevTime) {
                                                            $diff = $prevTime->diff($ct);
                                                            $parts = [];
                                                            if ($diff->y) $parts[] = $diff->y.' thn';
                                                            if ($diff->m) $parts[] = $diff->m.' bln';
                                                            if ($diff->d) $parts[] = $diff->d.' hari';
                                                            if ($diff->h) $parts[] = $diff->h.' jam';
                                                            if ($diff->i) $parts[] = $diff->i.' mnt';
                                                            $durStr = empty($parts) ? 'Kurang dari 1 menit' : implode(', ', $parts);
                                                        }
                                                        $prevTime = $ct;

                                                        $st = $log->status_baru;
                                                        $tlIcons = [
                                                            'DRAFT'        => ['bi-file-earmark-diff','#d97706','#fffbeb','#fef3c7'],
                                                            'DIAJUKAN'     => ['bi-send-fill','#2563eb','#eff6ff','#bfdbfe'],
                                                            'DIREVIEW'     => ['bi-search','#7c3aed','#faf5ff','#ddd6fe'],
                                                            'DISETUJUI'    => ['bi-check-circle-fill','#16a34a','#f0fdf4','#bbf7d0'],
                                                            'DITOLAK'      => ['bi-x-circle-fill','#dc2626','#fef2f2','#fecaca'],
                                                            'DIKEMBALIKAN' => ['bi-arrow-counterclockwise','#ea580c','#fff7ed','#fed7aa'],
                                                            'SELESAI'      => ['bi-trophy-fill','#1e3a8a','#f0f9ff','#bfdbfe'],
                                                        ];
                                                        [$tlIcon, $tlColor, $tlBg, $tlBorder] = $tlIcons[$st] ?? ['bi-journal','#64748b','#f8fafc','#e2e8f0'];
                                                    @endphp

                                                    <div class="position-relative mb-4">
                                                        <div class="position-absolute d-flex align-items-center justify-content-center"
                                                             style="left:-36px;top:0;width:26px;height:26px;border-radius:50%;background:white;border:2px solid {{ $tlColor }};color:{{ $tlColor }};z-index:1;font-size:.75rem;">
                                                            <i class="bi {{ $tlIcon }}"></i>
                                                        </div>
                                                        <div class="card border shadow-none" style="border-radius:10px;border-color:{{ $tlBorder }}!important;background:{{ $tlBg }};">
                                                            <div class="card-body p-3">
                                                                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                                                    <div>
                                                                        <span class="badge fw-bold" style="background:{{ $tlColor }};color:white;font-size:.72rem;letter-spacing:.04em;">{{ $st }}</span>
                                                                        @if($durStr)
                                                                            <span class="badge ms-2" style="font-size:.65rem;background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;">
                                                                                <i class="bi bi-hourglass-split me-1"></i>{{ $durStr }}
                                                                            </span>
                                                                        @endif
                                                                    </div>
                                                                    <div class="text-muted" style="font-size:.78rem;">
                                                                        <i class="bi bi-clock me-1"></i>{{ $ct->format('d M Y H:i') }}
                                                                    </div>
                                                                </div>
                                                                <p class="mt-2 mb-2 text-dark" style="font-size:.88rem;line-height:1.5;">
                                                                    {{ $log->keterangan }}
                                                                </p>
                                                                <div class="text-muted pt-2 border-top" style="font-size:.74rem;border-color:rgba(0,0,0,.05)!important;">
                                                                    <i class="bi bi-person-circle me-1"></i>Aktor: <strong style="color:#334155;">{{ $log->pengguna->name ?? 'Sistem / Operator' }}</strong>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    @if($loop->last && !in_array($st, ['DISETUJUI','DITOLAK','SELESAI']))
                                                        @php
                                                            $diff2 = $ct->diff(\Carbon\Carbon::now());
                                                            $parts2 = [];
                                                            if ($diff2->y) $parts2[] = $diff2->y.' thn';
                                                            if ($diff2->m) $parts2[] = $diff2->m.' bln';
                                                            if ($diff2->d) $parts2[] = $diff2->d.' hari';
                                                            if ($diff2->h) $parts2[] = $diff2->h.' jam';
                                                            if ($diff2->i) $parts2[] = $diff2->i.' mnt';
                                                            $activeDur = empty($parts2) ? 'Baru saja' : implode(', ', $parts2);
                                                        @endphp
                                                        <div class="alert d-flex align-items-center gap-2 border-0 mb-0"
                                                             style="border-radius:8px;background:#eff6ff;color:#1d4ed8;font-size:.84rem;font-weight:500;">
                                                            <i class="bi bi-info-circle-fill fs-5"></i>
                                                            <div>Siklus aktif di status <strong>{{ strtoupper($st) }}</strong> selama <strong>{{ $activeDur }}</strong>.</div>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 px-4 pb-3 pt-2">
                                            <a href="{{ route('pimpinan.proposal.cetak', $prop->id_proposal) }}" target="_blank" class="btn btn-danger btn-sm fw-semibold" style="border-radius:8px;">
                                                <i class="bi bi-file-earmark-pdf me-1"></i>Cetak Proposal
                                            </a>
                                            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- ==================== END TIMELINE MODAL ==================== --}}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center p-5">
                            <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                            <span class="text-muted">Tidak ada data yang sesuai filter.</span>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white border-0 p-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="text-muted small">
            Menampilkan <strong>{{ $proposals->firstItem() }}–{{ $proposals->lastItem() }}</strong>
            dari <strong>{{ $proposals->total() }}</strong> data
        </div>
        {{ $proposals->links() }}
    </div>
</div>

{{-- ============================================ --}}
{{-- DETAIL MODAL (AJAX) --}}
{{-- ============================================ --}}
<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow" style="border-radius:16px;">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <div>
                    <h5 class="modal-title fw-bold" id="modalJudul">Detail Proposal</h5>
                    <div id="modalBadges" class="mt-1 d-flex gap-2 flex-wrap"></div>
                </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4 py-3">
                <div id="modalLoading" class="text-center py-5 text-muted">
                    <div class="spinner-border spinner-border-sm text-primary me-2"></div> Memuat data...
                </div>
                <div id="modalContent" style="display:none;">
                    <div class="row g-3 mb-4">
                        <div class="col-6 col-md-3 text-center">
                            <div class="rounded-3 p-3 bg-light h-100">
                                <div class="text-muted small mb-1">Skema</div>
                                <div class="fw-bold small" id="d-skema">-</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3 text-center">
                            <div class="rounded-3 p-3 bg-light h-100">
                                <div class="text-muted small mb-1">Tahun</div>
                                <div class="fw-bold" id="d-tahun">-</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3 text-center">
                            <div class="rounded-3 p-3 bg-primary bg-opacity-10 h-100">
                                <div class="text-muted small mb-1">Total RAB</div>
                                <div class="fw-bold text-primary small" id="d-rab">-</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3 text-center">
                            <div class="rounded-3 p-3 bg-success bg-opacity-10 h-100">
                                <div class="text-muted small mb-1">Dana Cair</div>
                                <div class="fw-bold text-success small" id="d-cair">-</div>
                            </div>
                        </div>
                    </div>
                    <h6 class="fw-bold text-muted mb-2" style="font-size:.8rem;text-transform:uppercase;letter-spacing:.05em;">
                        <i class="bi bi-person-badge me-1"></i>Tim Peneliti
                    </h6>
                    <table class="table table-sm table-bordered rounded" style="font-size:.83rem;">
                        <thead class="table-light">
                            <tr><th>Nama</th><th>NIDN/NIM</th><th>Peran</th><th>Unit</th></tr>
                        </thead>
                        <tbody id="d-tim"></tbody>
                    </table>
                    <h6 class="fw-bold text-muted mb-2 mt-3" style="font-size:.8rem;text-transform:uppercase;letter-spacing:.05em;">
                        <i class="bi bi-card-text me-1"></i>Ringkasan
                    </h6>
                    <div id="d-ringkasan" class="p-3 rounded-3 bg-light small" style="line-height:1.7;max-height:180px;overflow-y:auto;white-space:pre-wrap;">-</div>
                    <div class="row g-2 mt-3">
                        <div class="col-6">
                            <div class="d-flex gap-2 align-items-center p-2 rounded-3 bg-light">
                                <i class="bi bi-flag text-success"></i>
                                <div>
                                    <div class="text-muted" style="font-size:.7rem;">Luaran</div>
                                    <div class="fw-bold small" id="d-luaran">-</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex gap-2 align-items-center p-2 rounded-3 bg-light">
                                <i class="bi bi-file-earmark-check text-primary"></i>
                                <div>
                                    <div class="text-muted" style="font-size:.7rem;">Laporan Akhir</div>
                                    <div class="fw-bold small" id="d-laporan">-</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex gap-2 align-items-center p-2 rounded-3 bg-light">
                                <i class="bi bi-send text-warning"></i>
                                <div>
                                    <div class="text-muted" style="font-size:.7rem;">Tgl Submit</div>
                                    <div class="fw-bold small" id="d-submit">-</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex gap-2 align-items-center p-2 rounded-3 bg-light">
                                <i class="bi bi-diagram-3 text-info"></i>
                                <div>
                                    <div class="text-muted" style="font-size:.7rem;">Jenis</div>
                                    <div class="fw-bold small" id="d-jenis">-</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4 pt-2 gap-2">
                <a id="btnCetakPdf" href="#" target="_blank" class="btn btn-danger fw-semibold btn-sm px-4" style="border-radius:8px;">
                    <i class="bi bi-file-earmark-pdf me-1"></i>Cetak Proposal
                </a>
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
const detailRoute = '{{ url("pimpinan/proposal") }}';
const cetakRoute  = '{{ url("pimpinan/proposal") }}';

function formatRp(n) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(n);
}

document.querySelectorAll('.btn-detail').forEach(btn => {
    btn.addEventListener('click', function () {
        const id = this.dataset.id;
        const modal = new bootstrap.Modal(document.getElementById('modalDetail'));

        document.getElementById('modalLoading').style.display = '';
        document.getElementById('modalContent').style.display = 'none';
        document.getElementById('modalJudul').textContent = 'Memuat...';
        document.getElementById('modalBadges').innerHTML = '';

        modal.show();

        fetch(`${detailRoute}/${id}/detail`)
            .then(r => r.json())
            .then(d => {
                document.getElementById('modalJudul').textContent = d.judul;

                const bColors = { DISETUJUI:'success', DITOLAK:'danger', DIAJUKAN:'primary', DIREVIEW:'warning', DRAFT:'secondary', SELESAI:'dark', DIKEMBALIKAN:'warning' };
                const bc = bColors[d.status] || 'secondary';
                document.getElementById('modalBadges').innerHTML =
                    `<span class="badge bg-${bc} px-3 py-2" style="border-radius:20px;font-size:.7rem;">${d.status}</span>
                     <span class="badge bg-light text-dark border px-3 py-2" style="border-radius:20px;font-size:.7rem;">${d.jenis_skema}</span>
                     <code class="small text-muted">${d.kode || ''}</code>`;

                document.getElementById('d-skema').textContent = d.skema;
                document.getElementById('d-tahun').textContent = d.tahun;
                document.getElementById('d-rab').textContent   = formatRp(d.total_rab);
                document.getElementById('d-cair').textContent  = formatRp(d.total_cair);
                document.getElementById('d-luaran').textContent   = d.luaran_count + ' Target';
                document.getElementById('d-laporan').textContent  = d.has_laporan ? '✅ Sudah Upload' : '⏳ Belum Upload';
                document.getElementById('d-submit').textContent   = d.tanggal_submit;
                document.getElementById('d-jenis').textContent    = d.jenis_skema;
                document.getElementById('d-ringkasan').innerHTML = d.ringkasan;

                let rows = `<tr class="table-light fw-semibold">
                    <td>${d.ketua}</td><td>${d.nidn_ketua}</td><td>Ketua</td><td>${d.unit}</td></tr>`;
                d.anggota_dosen.forEach(a => {
                    rows += `<tr><td>${a.nama}</td><td>${a.nidn}</td><td>${a.peran||'Anggota'}</td><td>-</td></tr>`;
                });
                d.anggota_mhs.forEach(m => {
                    rows += `<tr><td>${m.nama}</td><td>${m.nim}</td><td>Mahasiswa</td><td>-</td></tr>`;
                });
                document.getElementById('d-tim').innerHTML = rows;

                document.getElementById('btnCetakPdf').href = `${cetakRoute}/${id}/cetak-pdf`;

                document.getElementById('modalLoading').style.display = 'none';
                document.getElementById('modalContent').style.display = '';
            })
            .catch(() => {
                document.getElementById('modalLoading').innerHTML = '<div class="text-danger">Gagal memuat data.</div>';
            });
    });
});
</script>

@endsection
