<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $carousels = \App\Models\LandingCarousel::where('is_active', true)->orderBy('urutan', 'asc')->get();
        $beritas = \App\Models\Berita::where('is_publish', true)->orderBy('published_at', 'desc')->take(3)->get();
        $pengumumans = \App\Models\Pengumuman::where('is_publish', true)->orderBy('published_at', 'desc')->take(3)->get();
        $fiturs = \App\Models\FiturUnggulan::where('is_active', true)->orderBy('urutan', 'asc')->get();
        
        return view('landing.index', compact('carousels', 'beritas', 'pengumumans', 'fiturs'));
    }

    public function eKatalog(Request $request)
    {
        $query = \App\Models\MasterDokumenLppm::with(['fakultas', 'prodi', 'relasi_kategori'])->where('is_publik', true);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul_dokumen', 'like', '%' . $search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $search . '%')
                  ->orWhere('kategori', 'like', '%' . $search . '%')
                  ->orWhereHas('relasi_kategori', function($qKat) use ($search) {
                      $qKat->where('nama_kategori', 'like', '%' . $search . '%');
                  });
            });
        }

        if ($request->filled('author')) {
            $query->where('author', 'like', '%' . $request->author . '%');
        }

        if ($request->filled('fakultas')) {
            $query->where('id_fakultas', $request->fakultas);
        }

        if ($request->filled('prodi')) {
            $query->where('id_prodi', $request->prodi);
        }

        if ($request->filled('id_kategori')) {
            $query->where('id_kategori', $request->id_kategori);
        }

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        $dokumens = $query->orderBy('tahun', 'desc')->orderBy('id_kategori', 'asc')->get();

        $rekapKategori = collect();
        if ($request->anyFilled(['author', 'search', 'fakultas', 'prodi', 'id_kategori', 'tahun', 'semester'])) {
            $rekapKategori = $dokumens->groupBy(function($item) {
                return $item->relasi_kategori ? $item->relasi_kategori->nama_kategori : ($item->kategori ?? 'Umum');
            })->map->count();
        }

        $fakultas = \App\Models\UnitKerja::where('jenis_unit', 'FAKULTAS')
            ->where('is_aktif', true)
            ->orderBy('nama_unit', 'asc')
            ->get();

        $prodi = \App\Models\UnitKerja::where('jenis_unit', 'PRODI')
            ->where('is_aktif', true)
            ->orderBy('nama_unit', 'asc')
            ->get();

        $kategoris = \App\Models\KategoriKatalog::where('is_aktif', true)
            ->orderBy('nama_kategori', 'asc')
            ->get();

        return view('landing.e-katalog', compact('dokumens', 'fakultas', 'prodi', 'kategoris', 'rekapKategori'));
    }
}
