<?php

namespace App\Http\Controllers\Admin\Referensi;

use App\Helpers\AlertFormatter;
use App\Http\Controllers\Controller;
use App\Models\Transportasi;
use Illuminate\Http\Request;

class TransportasiController extends Controller
{
    function index()
    {
        $data['transportasi'] = Transportasi::all();
        return view('admin.referensi.transportasi.list', $data);
    }

    function create()
    {
        return view('admin.referensi.transportasi.create');
    }

    function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        Transportasi::create($request->all());

        return redirect()->route('referensi.transportasi.index')->with(AlertFormatter::success('Transportasi berhasil ditambahkan.'));
    }

    function edit($id)
    {
        $transportasi = Transportasi::findOrFail($id);
        return view('admin.referensi.transportasi.edit', compact('transportasi'));
    }

    function update(Request $request, $id)
    {
        $transportasi = Transportasi::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $transportasi->update($request->all());
        return redirect()->route('referensi.transportasi.index')->with(AlertFormatter::success('Transportasi berhasil diperbarui.'));
    }
    function destroy($id)
    {
        $transportasi = Transportasi::findOrFail($id);
        $transportasi->delete();
        return redirect()->route('referensi.transportasi.index')->with(AlertFormatter::success('Transportasi berhasil dihapus.'));
    }
}
