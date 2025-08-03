<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\BiayaWisata;
use App\Models\KategoriWisata;
use App\Models\LokasiUmum;
use App\Models\Wisata;
use App\Models\Transportasi;
use App\Helpers\AlertFormatter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class WisataController extends Controller
{
    function index()
    {
         $wisataList = Wisata::with('biayaWisata.lokasiUmum')->get();

        foreach ($wisataList as $wisata) {
            $totalBiaya = 0;
            foreach ($wisata->biayaWisata as $biaya) {
                if ($biaya->lokasiUmum && $biaya->lokasiUmum->tipe === 'hotel') {
                    $hotel = \App\Models\Hotel::find($biaya->lokasiUmum->relasi_id);
                    $totalBiaya += $hotel?->biaya_per_malam ?? 0;
                } else {
                    $totalBiaya += $biaya->biaya ?? 0;
                }
            }
            $wisata->total_biaya = $totalBiaya;
        }
        $data['wisata'] = $wisataList; // Pass the list of wisata to the view
        // $data['wisata'] = Wisata::with('biayaWisata.lokasiUmum')->get(); // Fetch the list of wisata from the database
        // Logic to display the list of wisata
        return view('admin.master.wisata.list', $data);
    }

    function create()
    {
        $data['kategori'] = KategoriWisata::all(); // Fetch categories for the form
        // Logic to show the form for creating a new wisata
        return view('admin.master.wisata.create', $data);
    }
    function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori_wisatas,id', // Validate category ID
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string',
            // 'biaya' => 'required|numeric',
            // 'durasi' => 'required|numeric',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'gambar' => 'nullable|image|max:2048', // Optional image upload
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('wisata', 'public');
        }

        $wisata = Wisata::create($data);

        // LokasiUmum::create([
        //     'relasi_id' => $wisata->id,
        //     'relasi_type' => Wisata::class,
        //     'nama' => $request->input('nama'),
        //     'tipe' => 'wisata',
        //     'lat' => $request->input('lat'),
        //     'lng' => $request->input('lng'),
        // ]);

        return redirect()->route('master.wisata.index')->with(AlertFormatter::success('Wisata berhasil ditambahkan.'));
    }
    function edit($id)
    {
        $wisata = Wisata::findOrFail($id);
        $kategori = KategoriWisata::all(); // Fetch categories for the form

        return view('admin.master.wisata.edit', compact('wisata', 'kategori'));
    }
    function update(Request $request, $id)
    {
        $wisata = Wisata::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string',
            // 'biaya' => 'required|numeric',
            // 'durasi' => 'required|numeric',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'gambar' => 'nullable|image|max:2048', // Optional image upload
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($wisata->gambar && Storage::disk('public')->exists($wisata->gambar)) {
                Storage::disk('public')->delete($wisata->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('wisata', 'public');
        }

        $wisata->update($data);

        // $lokasi = LokasiUmum::where('relasi_id', $wisata->id)
        //     ->where('relasi_type', Wisata::class)
        //     ->first();

        // $data = [
        //     'relasi_id' => $wisata->id,
        //     'relasi_type' => Wisata::class,
        //     'nama' => $request->input('nama'),
        //     'tipe' => 'wisata',
        //     'lat' => $request->input('lat'),
        //     'lng' => $request->input('lng'),
        // ];

        // if ($lokasi) {
        //     $lokasi->update($data);
        // } else {
        //     LokasiUmum::create($data);
        // }
        return redirect()->route('master.wisata.index')->with(AlertFormatter::success('Wisata berhasil diperbarui.'));
    }
    function destroy($id)
    {
        $wisata = Wisata::findOrFail($id);

        if ($wisata->gambar && Storage::disk('public')->exists($wisata->gambar)) {
            Storage::disk('public')->delete($wisata->gambar);
        }
        $wisata->delete();
        $lokasi = LokasiUmum::where('relasi_id', $wisata->id)->first();
        if ($lokasi) {
            $lokasi->delete();
        }
        return redirect()->route('master.wisata.index')->with(AlertFormatter::success('Wisata berhasil dihapus.'));
    }

    public function biayaWisata($wisata_id)
    {
        $wisata = Wisata::findOrFail($wisata_id);

        $biayaWisata = BiayaWisata::with(['lokasiUmum'])
            ->where('wisata_id', $wisata_id)
            ->orderBy('urutan')
            ->get()
            ->groupBy('urutan');

        // Total biaya dari lokasi umum yang tipenya 'hotel'
        $totalHotelBiaya = BiayaWisata::where('wisata_id', $wisata_id)
            ->whereHas('lokasiUmum', function ($query) {
                $query->where('tipe', 'hotel');
            })
            ->sum('biaya');

        $biayaFlattened = $wisata->biayaWisata()->with('lokasiUmum')->orderBy('urutan')->get();


        return view('admin.master.wisata.rute.list', [
            'wisata' => $wisata,
            'biayaGrouped' => $biayaWisata,
            'totalHotelBiaya' => $totalHotelBiaya,
            'biayaFlattened' => $biayaFlattened,
        ]);
    }

    public function biayaWisataCreate(Request $request, $wisata_id)
    {
        $data['wisata'] = Wisata::findOrFail($wisata_id);
        $data['lokasiUmum'] = LokasiUmum::all();
        // Cari urutan terbesar untuk wisata ini
        $lastUrutan = BiayaWisata::where('wisata_id', $wisata_id)->max('urutan') ?? 0;
        $data['nextUrutan'] = $lastUrutan + 1;
        return view('admin.master.wisata.rute.create', $data);
    }
    public function biayaWisataStore(Request $request, $wisata_id)
    {
        // Validasi awal umum
        $request->validate([
            'wisata_id' => 'required|exists:wisatas,id',
            'lokasi_umum_id' => 'required|exists:lokasi_umums,id',
            'keterangan' => 'nullable|string|max:255',
            'urutan' => 'required|integer|min:1',
            'titik' => 'required',
        ]);

        $lokasi = LokasiUmum::findOrFail($request->lokasi_umum_id);
        $biaya = null;

        // Validasi tambahan jika tipe bukan hotel/penginapan
        if (!in_array(strtolower($lokasi->tipe), ['hotel', 'penginapan'])) {
            $request->validate([
                'biaya' => 'required|numeric|min:0',
            ]);
            $biaya = $request->biaya;
        }

        $urutanFinal = $request->urutan;

        // Hitung jumlah rute saat ini
        // $jumlahRute = BiayaWisata::where('wisata_id', $request->wisata_id)->count();

        // Pastikan urutan tidak lebih besar dari jumlah rute + 1
        // $urutanFinal = min($request->urutan, $jumlahRute + 1);

        // Geser semua rute dengan urutan >= urutanFinal
        // BiayaWisata::where('wisata_id', $request->wisata_id)
        //     ->where('urutan', '>=', $urutanFinal)
        //     ->orderByDesc('urutan')
        //     ->get()
        //     ->each(function ($item) {
        //         $item->urutan += 1;
        //         $item->save();
        //     });

        // Simpan ke database
        BiayaWisata::create([
            'wisata_id' => $request->wisata_id,
            'lokasi_umum_id' => $request->lokasi_umum_id,
            'transportasi_id' => null,
            'relasi_type' => null,
            'biaya' => $biaya,
            'keterangan' => $request->keterangan,
            'urutan' => $urutanFinal,
            'titik' => $request->titik
        ]);

        return redirect()
            ->route('master.wisata.biaya', $request->wisata_id)
            ->with(AlertFormatter::success("Biaya wisata berhasil ditambahkan di urutan ke-$urutanFinal."));
    }

    function biayaWisataDestroy(Request $request, $wisata_id, $id)
    {
        $biaya = BiayaWisata::findOrFail($id);
        $deletedUrutan = $biaya->urutan;
        $wisataId = $biaya->wisata_id;

        $biaya->delete();

        // Update ulang urutan: semua rute setelah rute yang dihapus dikurangi 1
        BiayaWisata::where('wisata_id', $wisataId)
            ->where('urutan', '>', $deletedUrutan)
            ->orderBy('urutan')
            ->get()
            ->each(function ($item) {
                $item->urutan -= 1;
                $item->save();
            });

        return redirect()
            ->route('master.wisata.biaya', $wisata_id)
            ->with(AlertFormatter::success('Biaya wisata berhasil dihapus.'));
    }

    function show($id)
    {
        $wisata = Wisata::findOrFail($id);
        return view('admin.master.wisata.show', compact('wisata'));
    }
    function search(Request $request)
    {
        $query = $request->input('query');
        $wisata = Wisata::where('nama', 'like', "%{$query}%")
            ->orWhere('lokasi', 'like', "%{$query}%")
            ->get();

        return view('admin.master.wisata.list', compact('wisata'));
    }

}
