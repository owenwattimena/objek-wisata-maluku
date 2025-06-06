<?php

namespace App\Http\Controllers\Admin\Master;

use App\Helpers\AlertFormatter;
use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use App\Models\Hotel;
use App\Models\LokasiUmum;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function index()
    {
        // Fetch hotels from the database
        $hotels = Hotel::all();

        // Return the view with the hotels data
        return view('admin.master.hotel.list', compact('hotels'));
    }

    public function create()
    {
        $fasilitasHotel = Fasilitas::where('tipe', 'hotel')->get();
        // Return the view for creating a new hotel
        return view('admin.master.hotel.create', compact('fasilitasHotel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'biaya_per_malam' => 'required|numeric',
            'rating' => 'required|numeric|min:0|max:5',
            'jumlah_ulasan' => 'required|integer|min:0',
            'kelas_hotel' => 'nullable|string|max:255',
            'nomor_telepon' => 'nullable|string|max:255',
            'google_maps_url' => 'nullable|url|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('hotel', 'public');
        }

        $hotel = Hotel::create($data);
        $hotel->fasilitas()->sync($request->fasilitas ?? []);

        LokasiUmum::create([
            'relasi_id' => $hotel->id,
            'relasi_type' => Hotel::class,
            'nama' => $request->input('nama'),
            'tipe' => 'hotel',
            'lat' => $request->input('lat'),
            'lng' => $request->input('lng'),
        ]);

        return redirect()->route('master.hotel.index')->with(AlertFormatter::success('Hotel berhasil ditambahkan.'));
    }

    public function edit($id)
    {
        $hotel = Hotel::findOrFail($id);
        $fasilitasHotel = Fasilitas::where('tipe', 'hotel')->get();
        $selectedFasilitas = $hotel->fasilitas->pluck('id')->toArray();

        return view('admin.master.hotel.edit', compact('hotel', 'fasilitasHotel', 'selectedFasilitas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'biaya_per_malam' => 'required|numeric',
            'rating' => 'required|numeric|min:0|max:5',
            'jumlah_ulasan' => 'required|integer|min:0',
            'kelas_hotel' => 'nullable|string|max:255',
            'nomor_telepon' => 'nullable|string|max:255',
            'google_maps_url' => 'nullable|url|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $hotel = Hotel::findOrFail($id);
        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            if ($hotel->gambar) {
                \Storage::disk('public')->delete($hotel->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('hotel', 'public');
        }

        $hotel->update($data);
        $hotel->fasilitas()->sync($request->fasilitas ?? []);

        $lokasi = LokasiUmum::where('relasi_id', $hotel->id)
            ->where('relasi_type', Hotel::class)
            ->first();

        $data = [
            'relasi_id' => $hotel->id,
            'relasi_type' => Hotel::class,
            'nama' => $request->input('nama'),
            'tipe' => 'hotel',
            'lat' => $request->input('lat'),
            'lng' => $request->input('lng'),
        ];

        if ($lokasi) {
            $lokasi->update($data);
        } else {
            LokasiUmum::create($data);
        }

        // $lokasi = LokasiUmum::where('relasi_id', $hotel->id)->first();
        // if ($lokasi) {
        //     $lokasi->update([
        //         'relasi_type' => \App\Models\Hotel::class,
        //         'nama' => $request->input('nama'),
        //         'tipe' => 'hotel',
        //         'lat' => $request->input('lat'),
        //         'lng' => $request->input('lng'),
        //     ]);
        // } else {
        //     LokasiUmum::create([
        //         'relasi_id' => $hotel->id,
        //         'relasi_type' => \App\Models\Hotel::class,
        //         'nama' => $request->input('nama'),
        //         'tipe' => 'hotel',
        //         'lat' => $request->input('lat'),
        //         'lng' => $request->input('lng'),
        //     ]);
        // }

        return redirect()->route('master.hotel.index')->with(AlertFormatter::success('Hotel berhasil diperbarui.'));
    }

    public function destroy($id)
    {
        $hotel = Hotel::findOrFail($id);

        if ($hotel->gambar) {
            \Storage::disk('public')->delete($hotel->gambar);
        }

        $hotel->fasilitas()->detach();
        $hotel->delete();

        $lokasi = LokasiUmum::where('relasi_id', $hotel->id)->first();
        if ($lokasi) {
            $lokasi->delete();
        }

        return redirect()->route('master.hotel.index')->with(AlertFormatter::success('Hotel berhasil dihapus.'));
    }
}
