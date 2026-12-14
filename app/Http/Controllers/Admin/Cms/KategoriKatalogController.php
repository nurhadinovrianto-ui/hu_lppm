<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\KategoriKatalog;

class KategoriKatalogController extends Controller
{
    public function index()
    {
        $kategoris = KategoriKatalog::orderBy('nama_kategori', 'asc')->paginate(10);
        return view('admin.cms.kategori_katalog.index', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:200|unique:mst_kategori_katalog,nama_kategori',
        ]);

        KategoriKatalog::create([
            'nama_kategori' => $request->nama_kategori,
            'is_aktif' => true,
        ]);

        return redirect()->route('admin.cms.kategori-katalog.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $kategori = KategoriKatalog::findOrFail($id);
        $request->validate([
            'nama_kategori' => 'required|string|max:200|unique:mst_kategori_katalog,nama_kategori,' . $id . ',id_kategori',
            'is_aktif' => 'nullable|boolean',
        ]);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'is_aktif' => $request->has('is_aktif') ? true : false,
        ]);

        return redirect()->route('admin.cms.kategori-katalog.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kategori = KategoriKatalog::findOrFail($id);
        $kategori->delete();

        return redirect()->route('admin.cms.kategori-katalog.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
