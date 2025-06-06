<?php

namespace App\Http\Controllers\Admin\Referensi;

use App\Helpers\AlertFormatter;
use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use Illuminate\Http\Request;

class FasilitasController extends Controller
{
    function index()
    {
        $data['fasilitas'] = Fasilitas::all();
        return view('admin.referensi.fasilitas.list', $data);
    }

    function create()
    {
        return view('admin.referensi.fasilitas.create');
    }

    function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'icon' => 'required|string|max:255',
            'tipe' => 'required|string|max:5|in:hotel,kamar',
        ]);
        // dd($request->all());
        Fasilitas::create($request->all());

        return redirect()->route('referensi.fasilitas.index')->with(AlertFormatter::success('Fasilitas berhasil ditambahkan.'));
    }

    function edit($id)
    {
        $fasilitas = Fasilitas::findOrFail($id);
        return view('admin.referensi.fasilitas.edit', compact('fasilitas'));
    }

    function update(Request $request, $id)
    {
        $fasilitas = Fasilitas::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'icon' => 'required|string|max:255',
            // 'tipe' => 'required|string|max:5|in:hotel,kamar',
        ]);

        $fasilitas->update($request->all());
        return redirect()->route('referensi.fasilitas.index')->with(AlertFormatter::success('Fasilitas berhasil diperbarui.'));
    }
    function destroy($id)
    {
        $fasilitas = Fasilitas::findOrFail($id);
        $fasilitas->delete();
        return redirect()->route('referensi.fasilitas.index')->with(AlertFormatter::success('Fasilitas berhasil dihapus.'));
    }
    function getFasilitasByTipe($tipe)
    {
        $fasilitas = Fasilitas::where('tipe', $tipe)->get();
        return response()->json($fasilitas);
    }
}
