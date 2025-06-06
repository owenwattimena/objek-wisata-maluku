<?php

namespace App\Http\Controllers\Admin\Master;

use App\Helpers\AlertFormatter;
use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use App\Models\Hotel;
use App\Models\KamarHotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KamarHotelController extends Controller
{
    public function index(Hotel $hotel)
    {
        $kamar = $hotel->kamarHotels()->get(); // Asumsikan relasi 'kamarHotels' di model Hotel
        return view('admin.master.hotel.kamar.list', compact('hotel', 'kamar'));
    }

    public function create(Hotel $hotel)
    {
        $fasilitasKamar = Fasilitas::where('tipe', 'kamar')->get();
        return view('admin.master.hotel.kamar.create', compact('hotel', 'fasilitasKamar'));
    }

    public function store(Request $request, Hotel $hotel)
    {
        $request->validate([
            'tipe_kamar' => 'required|string|max:255',
            'harga_per_malam' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->except('gambar');
        $data['hotel_id'] = $hotel->id;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('kamar', 'public');
        }

        $kamar = KamarHotel::create($data);
        $kamar->fasilitas()->sync($request->fasilitas ?? []);

        return redirect()->route('master.hotel.kamar.index', $hotel->id)->with(AlertFormatter::success('Kamar hotel berhasil ditambahkan.'));
    }

    public function edit(Hotel $hotel, KamarHotel $kamar)
    {
        $fasilitasKamar = Fasilitas::where('tipe', 'kamar')->get();
        return view('admin.master.hotel.kamar.edit', compact('hotel', 'kamar', 'fasilitasKamar'));
    }
    public function update(Request $request, Hotel $hotel, KamarHotel $kamar)
    {
        $request->validate([
            'tipe_kamar' => 'required|string|max:255',
            'harga_per_malam' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = $request->except('gambar');
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('kamar', 'public');
        }

        $kamar->update($data);
        $kamar->fasilitas()->sync($request->fasilitas ?? []);

        return redirect()->route('master.hotel.kamar.index', $hotel->id)->with(AlertFormatter::success('Kamar hotel berhasil diperbarui.'));
    }
    public function destroy(Hotel $hotel, KamarHotel $kamar)
    {
        if ($kamar->gambar && Storage::disk('public')->exists($kamar->gambar)) {
            Storage::disk('public')->delete($kamar->gambar);
        }

        $kamar->delete();

        return redirect()->back()->with(AlertFormatter::success('Kamar hotel berhasil dihapus.'));
    }
}
