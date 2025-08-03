<?php

namespace App\Http\Controllers\Admin\Master;

use App\Helpers\AlertFormatter;
use App\Http\Controllers\Controller;
use App\Models\LokasiUmum;
use App\Models\Transportasi;
use Illuminate\Http\Request;

class LokasiUmumController extends Controller
{
    public function index()
    {
        $lokasi = LokasiUmum::orderBy('nama')->get();
        return view('admin.master.lokasi.list', compact('lokasi'));
    }

    public function create()
    {
        $data['tipe'] = Transportasi::all();
        return view('admin.master.lokasi.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tipe' => 'required|string',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        LokasiUmum::create($request->only(['nama', 'lat', 'lng', 'tipe']));

        return redirect()->route('master.lokasi.index')->with(AlertFormatter::success('Lokasi berhasil ditambahkan.'));
    }

    public function edit($id)
    {
        $tipe = Transportasi::all();

        $lokasi = LokasiUmum::findOrFail($id);
        return view('admin.master.lokasi.edit', compact('lokasi', 'tipe'));
    }

    public function update(Request $request,$id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tipe' => 'required|string',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $lokasi = LokasiUmum::findOrFail($id);

        $lokasi->update($request->only(['nama', 'tipe', 'lat', 'lng']));

        return redirect()->route('master.lokasi.index')->with(AlertFormatter::success('Lokasi berhasil diperbarui.'));
    }

    public function destroy($id)
    {
        $lokasi = LokasiUmum::findOrFail($id);
        $lokasi->delete();

        return redirect()->route('master.lokasi.index')->with(AlertFormatter::success('Lokasi berhasil dihapus.'));
    }
}
