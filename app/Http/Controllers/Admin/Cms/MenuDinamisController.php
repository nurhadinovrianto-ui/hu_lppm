<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\CmsMenuDinamis;
use Illuminate\Http\Request;

class MenuDinamisController extends Controller
{
    public function index()
    {
        $menus = CmsMenuDinamis::orderBy('urutan', 'asc')->get();
        return view('admin.cms.menu_dinamis.index', compact('menus'));
    }

    public function create()
    {
        return view('admin.cms.menu_dinamis.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'label' => 'required|string|max:100',
            'url' => 'required|url|max:255',
            'icon' => 'nullable|string|max:50',
            'urutan' => 'nullable|integer',
        ]);

        CmsMenuDinamis::create([
            'label' => $request->label,
            'url' => $request->url,
            'icon' => $request->icon ?? 'bi-link',
            'urutan' => $request->urutan ?? 0,
            'is_aktif' => $request->has('is_aktif'),
        ]);

        return redirect()->route('admin.cms.menu-dinamis.index')->with('success', 'Menu dinamis berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $menu = CmsMenuDinamis::findOrFail($id);
        return view('admin.cms.menu_dinamis.edit', compact('menu'));
    }

    public function update(Request $request, $id)
    {
        $menu = CmsMenuDinamis::findOrFail($id);

        $request->validate([
            'label' => 'required|string|max:100',
            'url' => 'required|url|max:255',
            'icon' => 'nullable|string|max:50',
            'urutan' => 'nullable|integer',
        ]);

        $menu->update([
            'label' => $request->label,
            'url' => $request->url,
            'icon' => $request->icon ?? 'bi-link',
            'urutan' => $request->urutan ?? 0,
            'is_aktif' => $request->has('is_aktif'),
        ]);

        return redirect()->route('admin.cms.menu-dinamis.index')->with('success', 'Menu dinamis berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $menu = CmsMenuDinamis::findOrFail($id);
        $menu->delete();

        return redirect()->route('admin.cms.menu-dinamis.index')->with('success', 'Menu dinamis berhasil dihapus.');
    }
}
