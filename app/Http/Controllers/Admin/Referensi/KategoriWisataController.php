<?php

namespace App\Http\Controllers\Admin\Referensi;

use App\Helpers\AlertFormatter;
use App\Http\Controllers\Controller;
use App\Models\KategoriWisata;
use Illuminate\Http\Request;

class KategoriWisataController extends Controller
{
    function index()    
    {
        $data['kategoriWisata'] = KategoriWisata::all();
        return view('admin.referensi.kategori-wisata.list', $data);
    }

    function create()
    {
        return view('admin.referensi.kategori-wisata.create');
    }

    function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        KategoriWisata::create($request->all());

        return redirect()->route('referensi.kategori-wisata.index')->with(AlertFormatter::success('Kategori Wisata berhasil ditambahkan.'));
    }
    function edit($id)
    {
        $kategoriWisata = KategoriWisata::findOrFail($id);
        return view('admin.referensi.kategori-wisata.edit', compact('kategoriWisata'));
    }
    function update(Request $request, $id)
    {
        $kategoriWisata = KategoriWisata::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        $kategoriWisata->update($request->all());
        return redirect()->route('referensi.kategori-wisata.index')->with(AlertFormatter::success('Kategori Wisata berhasil diperbarui.'));
    }
    function destroy($id)
    {
        $kategoriWisata = KategoriWisata::findOrFail($id);
        $kategoriWisata->delete();
        return redirect()->route('referensi.kategori-wisata.index')->with(AlertFormatter::success('Kategori Wisata berhasil dihapus.'));
    }
}
