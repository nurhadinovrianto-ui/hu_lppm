@extends('layouts.admin')

@section('title', 'Manajemen Menu Dinamis')

@section('header-action')
<a href="{{ route('admin.cms.menu-dinamis.create') }}" class="btn btn-primary">
    <i class="bi bi-plus-lg me-1"></i> Tambah Menu
</a>
@endsection

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Ikon & Label</th>
                        <th>URL Tautan</th>
                        <th>Urutan</th>
                        <th>Status</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($menus as $menu)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width: 35px; height: 35px; border-radius: 8px; background: rgba(30, 64, 175, 0.1); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 1.1rem;">
                                    <i class="bi {{ $menu->icon }}"></i>
                                </div>
                                <span class="fw-bold text-dark">{{ $menu->label }}</span>
                            </div>
                        </td>
                        <td>
                            <a href="{{ $menu->url }}" target="_blank" class="text-primary text-decoration-none" style="word-break: break-all;">
                                {{ $menu->url }} <i class="bi bi-box-arrow-up-right ms-1 small"></i>
                            </a>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $menu->urutan }}</span>
                        </td>
                        <td>
                            @if($menu->is_aktif)
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">Aktif</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1">Tidak Aktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2 justify-content-center">
                                <a href="{{ route('admin.cms.menu-dinamis.edit', $menu->id_menu) }}" class="btn btn-sm btn-light text-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.cms.menu-dinamis.destroy', $menu->id_menu) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light text-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="bi bi-inboxes fs-1 d-block mb-2 text-secondary"></i>
                            Belum ada data menu dinamis
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
