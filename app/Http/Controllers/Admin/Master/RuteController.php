<?php

namespace App\Http\Controllers\Admin\Master;

use App\Helpers\AlertFormatter;
use App\Http\Controllers\Controller;
use App\Models\Rute;
use App\Models\LokasiUmum;
use App\Models\Transportasi;
use Illuminate\Http\Request;

class RuteController extends Controller
{
    public function index()
    {
        $ruteKosong = $this->cekRuteKosong();
        $rute = Rute::with(['asal', 'tujuan', 'transportasi'])->get();
        return view('admin.master.rute.list', compact('rute', 'ruteKosong'));
    }

    public function create()
    {
        $lokasi = LokasiUmum::orderBy('nama')->get();
        $transportasi = Transportasi::orderBy('nama')->get();
        return view('admin.master.rute.create', compact('lokasi', 'transportasi'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'asal_id' => 'required|exists:lokasi_umums,id',
            'tujuan_id' => 'required|exists:lokasi_umums,id|different:asal_id',
            'transportasi_id' => 'required|exists:transportasis,id',
            'biaya' => 'required|numeric',
            'waktu' => 'required|numeric',
            'jarak' => 'required|numeric',
        ]);

        $exists = Rute::where(function ($query) use ($request) {
            $query->where('asal_id', $request->asal_id)
                ->where('tujuan_id', $request->tujuan_id);
        })->orWhere(function ($query) use ($request) {
            $query->where('asal_id', $request->tujuan_id)
                ->where('tujuan_id', $request->asal_id);
        })->exists();

        if ($exists) {
            return redirect()->back()->withInput()->with(AlertFormatter::danger('Rute tersebut sudah terdaftar.'));
        }
        $data = $request->all();
        $data['biaya'] = 0;
        Rute::create($data);

        return redirect()->route('master.rute.index')->with(AlertFormatter::success('Rute berhasil ditambahkan.'));
    }

    public function edit($id)
    {
        $rute = Rute::with(['asal', 'tujuan', 'transportasi'])->findOrFail($id);
        $lokasi = LokasiUmum::orderBy('nama')->get();
        $transportasi = Transportasi::orderBy('nama')->get();
        return view('admin.master.rute.edit', compact('rute', 'lokasi', 'transportasi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'asal_id' => 'required|exists:lokasi_umums,id',
            'tujuan_id' => 'required|exists:lokasi_umums,id|different:asal_id',
            'transportasi_id' => 'required|exists:transportasis,id',
            'biaya' => 'required|numeric',
            'waktu' => 'required|numeric',
            'jarak' => 'required|numeric',
        ]);

        // Cek apakah kombinasi asal-tujuan atau tujuan-asal sudah digunakan oleh rute lain
        $exists = Rute::where('id', '!=', $id)
            ->where(function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('asal_id', $request->asal_id)
                        ->where('tujuan_id', $request->tujuan_id);
                })->orWhere(function ($q) use ($request) {
                    $q->where('asal_id', $request->tujuan_id)
                        ->where('tujuan_id', $request->asal_id);
                });
            })
            ->exists();

        if ($exists) {
            return redirect()->back()->withInput()->with(AlertFormatter::danger('Rute tersebut sudah digunakan oleh entri lain.'));
        }

        $rute = Rute::findOrFail($id);
        $rute->update($request->all());

        return redirect()->route('master.rute.index')->with(AlertFormatter::success('Rute berhasil diperbarui.'));
    }

    public function destroy($id)
    {
        $rute = Rute::findOrFail($id);
        $rute->delete();
        return redirect()->route('master.rute.index')->with(AlertFormatter::success('Rute berhasil dihapus.'));
    }


    public function cekRuteKosong()
    {
        $wisata = LokasiUmum::where('tipe', 'wisata')->get();
        $pasanganKosong = [];

        foreach ($wisata as $i => $asal) {
            for ($j = $i + 1; $j < count($wisata); $j++) {
                $tujuan = $wisata[$j];

                $ruteAda = Rute::where(function ($query) use ($asal, $tujuan) {
                    $query->where('asal_id', $asal->id)->where('tujuan_id', $tujuan->id);
                })->orWhere(function ($query) use ($asal, $tujuan) {
                    $query->where('asal_id', $tujuan->id)->where('tujuan_id', $asal->id);
                })->exists();

                if (!$ruteAda) {
                    $pasanganKosong[] = [
                        'asal' => $asal->nama,
                        'tujuan' => $tujuan->nama,
                    ];
                }
            }
        }

        return $pasanganKosong;
    }
}
