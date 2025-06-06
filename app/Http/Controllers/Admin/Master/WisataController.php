<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\KategoriWisata;
use App\Models\LokasiUmum;
use App\Models\Wisata;
use App\Helpers\AlertFormatter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class WisataController extends Controller
{
    function index()
    {
        $data['wisata'] = Wisata::all(); // Fetch the list of wisata from the database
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
            'biaya' => 'required|numeric',
            'durasi' => 'required|numeric',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'gambar' => 'nullable|image|max:2048', // Optional image upload
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('wisata', 'public');
        }

        $wisata = Wisata::create($data);

        LokasiUmum::create([
            'relasi_id' => $wisata->id,
            'relasi_type' => Wisata::class,
            'nama' => $request->input('nama'),
            'tipe' => 'wisata',
            'lat' => $request->input('lat'),
            'lng' => $request->input('lng'),
        ]);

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
            'biaya' => 'required|numeric',
            'durasi' => 'required|numeric',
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

        $lokasi = LokasiUmum::where('relasi_id', $wisata->id)
            ->where('relasi_type', Wisata::class)
            ->first();

        $data = [
            'relasi_id' => $wisata->id,
            'relasi_type' => Wisata::class,
            'nama' => $request->input('nama'),
            'tipe' => 'wisata',
            'lat' => $request->input('lat'),
            'lng' => $request->input('lng'),
        ];

        if ($lokasi) {
            $lokasi->update($data);
        } else {
            LokasiUmum::create($data);
        }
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
    function filter(Request $request)
    {
        $kategori = $request->input('kategori');
        $wisata = Wisata::where('kategori_id', $kategori)->get();

        return view('admin.master.wisata.list', compact('wisata'));
    }
    function sort(Request $request)
    {
        $sortBy = $request->input('sort_by', 'nama'); // Default sort by name
        $wisata = Wisata::orderBy($sortBy)->get();

        return view('admin.master.wisata.list', compact('wisata'));
    }
    function paginate(Request $request)
    {
        $perPage = $request->input('per_page', 10); // Default to 10 items per page
        $wisata = Wisata::paginate($perPage);

        return view('admin.master.wisata.list', compact('wisata'));
    }
    function export(Request $request)
    {
        $format = $request->input('format', 'csv'); // Default to CSV format
        $wisata = Wisata::all();

        if ($format === 'csv') {
            // Logic to export as CSV
        } elseif ($format === 'excel') {
            // Logic to export as Excel
        } elseif ($format === 'pdf') {
            // Logic to export as PDF
        }

        // return response()->download($filePath);
    }
    function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx,pdf', // Validate the uploaded file
        ]);

        // Logic to handle file import
        // For example, using a package like Maatwebsite Excel for CSV/Excel files

        return redirect()->route('master.wisata.index')->with('success', 'Wisata berhasil diimpor.');
    }
    function statistics()
    {
        $totalWisata = Wisata::count();
        $mostVisited = Wisata::orderBy('visitors', 'desc')->first(); // Assuming 'visitors' is a column in the Wisata model

        return view('admin.master.wisata.statistics', compact('totalWisata', 'mostVisited'));
    }
    function reviews($id)
    {
        $wisata = Wisata::findOrFail($id);
        $reviews = $wisata->reviews; // Assuming a relationship exists in the Wisata model

        return view('admin.master.wisata.reviews', compact('wisata', 'reviews'));
    }
    function related($id)
    {
        $wisata = Wisata::findOrFail($id);
        $relatedWisata = Wisata::where('kategori_id', $wisata->kategori_id)
            ->where('id', '!=', $id)
            ->get();

        return view('admin.master.wisata.related', compact('wisata', 'relatedWisata'));
    }
    function nearby($id)
    {
        $wisata = Wisata::findOrFail($id);
        $nearbyWisata = Wisata::where('lat', '>', $wisata->lat - 0.1)
            ->where('lat', '<', $wisata->lat + 0.1)
            ->where('lng', '>', $wisata->lng - 0.1)
            ->where('lng', '<', $wisata->lng + 0.1)
            ->get();

        return view('admin.master.wisata.nearby', compact('wisata', 'nearbyWisata'));
    }
    function featured()
    {
        $featuredWisata = Wisata::where('is_featured', true)->get(); // Assuming 'is_featured' is a column in the Wisata model

        return view('admin.master.wisata.featured', compact('featuredWisata'));
    }
    function topRated()
    {
        $topRatedWisata = Wisata::orderBy('rating', 'desc')->take(10)->get(); // Assuming 'rating' is a column in the Wisata model

        return view('admin.master.wisata.top_rated', compact('topRatedWisata'));
    }
    function upcomingEvents()
    {
        $upcomingEvents = Wisata::where('event_date', '>', now())->get(); // Assuming 'event_date' is a column in the Wisata model

        return view('admin.master.wisata.upcoming_events', compact('upcomingEvents'));
    }
    function history()
    {
        $wisataHistory = Wisata::withTrashed()->get(); // Assuming soft deletes are used

        return view('admin.master.wisata.history', compact('wisataHistory'));
    }
    function restore($id)
    {
        $wisata = Wisata::withTrashed()->findOrFail($id);
        $wisata->restore();

        return redirect()->route('master.wisata.index')->with('success', 'Wisata berhasil dipulihkan.');
    }
    function deletePermanently($id)
    {
        $wisata = Wisata::withTrashed()->findOrFail($id);
        $wisata->forceDelete();

        return redirect()->route('master.wisata.index')->with('success', 'Wisata berhasil dihapus secara permanen.');
    }
    function bulkDelete(Request $request)
    {
        $ids = $request->input('ids'); // Assuming 'ids' is an array of wisata IDs to delete
        Wisata::whereIn('id', $ids)->delete();

        return redirect()->route('master.wisata.index')->with('success', 'Wisata berhasil dihapus secara massal.');
    }
    function bulkRestore(Request $request)
    {
        $ids = $request->input('ids'); // Assuming 'ids' is an array of wisata IDs to restore
        Wisata::withTrashed()->whereIn('id', $ids)->restore();

        return redirect()->route('master.wisata.index')->with('success', 'Wisata berhasil dipulihkan secara massal.');
    }
    function bulkExport(Request $request)
    {
        $ids = $request->input('ids'); // Assuming 'ids' is an array of wisata IDs to export
        $wisata = Wisata::whereIn('id', $ids)->get();

        // Logic to export the selected wisata
        // For example, using a package like Maatwebsite Excel for CSV/Excel files

        // return response()->download($filePath);
    }
    function bulkImport(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx,pdf', // Validate the uploaded file
        ]);

        // Logic to handle file import
        // For example, using a package like Maatwebsite Excel for CSV/Excel files

        return redirect()->route('master.wisata.index')->with('success', 'Wisata berhasil diimpor secara massal.');
    }
    function bulkUpdate(Request $request)
    {
        $ids = $request->input('ids'); // Assuming 'ids' is an array of wisata IDs to update
        $data = $request->except('ids'); // Get the data to update

        Wisata::whereIn('id', $ids)->update($data);

        return redirect()->route('master.wisata.index')->with('success', 'Wisata berhasil diperbarui secara massal.');
    }
    function bulkAction(Request $request)
    {
        $action = $request->input('action'); // Get the action to perform
        $ids = $request->input('ids'); // Assuming 'ids' is an array of wisata IDs

        if ($action === 'delete') {
            Wisata::whereIn('id', $ids)->delete();
            return redirect()->route('master.wisata.index')->with('success', 'Wisata berhasil dihapus secara massal.');
        } elseif ($action === 'restore') {
            Wisata::withTrashed()->whereIn('id', $ids)->restore();
            return redirect()->route('master.wisata.index')->with('success', 'Wisata berhasil dipulihkan secara massal.');
        } elseif ($action === 'export') {
            // Logic to export the selected wisata
            // For example, using a package like Maatwebsite Excel for CSV/Excel files
            // return response()->download($filePath);
        } elseif ($action === 'import') {
            // Logic to handle file import
            return redirect()->route('master.wisata.index')->with('success', 'Wisata berhasil diimpor secara massal.');
        } elseif ($action === 'update') {
            $data = $request->except('ids'); // Get the data to update
            Wisata::whereIn('id', $ids)->update($data);
            return redirect()->route('master.wisata.index')->with('success', 'Wisata berhasil diperbarui secara massal.');
        }

        return redirect()->route('master.wisata.index')->with('error', 'Aksi tidak valid.');
    }
    function map()
    {
        $wisata = Wisata::all(); // Fetch all wisata for mapping

        return view('admin.master.wisata.map', compact('wisata'));
    }
    function apiWisata()
    {
        $wisata = Wisata::all(); // Fetch all wisata for API response
        return response()->json($wisata); // Return as JSON
    }
    function apiWisataById($id)
    {
        $wisata = Wisata::findOrFail($id); // Fetch wisata by ID
        return response()->json($wisata); // Return as JSON
    }
    function apiWisataByCategory($categoryId)
    {
        $wisata = Wisata::where('kategori_id', $categoryId)->get(); // Fetch wisata by category ID
        return response()->json($wisata); // Return as JSON
    }
    function apiWisataSearch(Request $request)
    {
        $query = $request->input('query');
        $wisata = Wisata::where('nama', 'like', "%{$query}%")
            ->orWhere('lokasi', 'like', "%{$query}%")
            ->get();

        return response()->json($wisata); // Return search results as JSON
    }
    function apiWisataNearby(Request $request)
    {
        $lat = $request->input('lat');
        $lng = $request->input('lng');
        $radius = $request->input('radius', 5); // Default radius of 5 km

        $wisata = Wisata::whereRaw("ST_Distance_Sphere(point(lng, lat), point(?, ?)) <= ?", [$lng, $lat, $radius * 1000])->get();

        return response()->json($wisata); // Return nearby wisata as JSON
    }
    function apiWisataFeatured()
    {
        $featuredWisata = Wisata::where('is_featured', true)->get(); // Fetch featured wisata

        return response()->json($featuredWisata); // Return as JSON
    }
    function apiWisataTopRated()
    {
        $topRatedWisata = Wisata::orderBy('rating', 'desc')->take(10)->get(); // Fetch top-rated wisata

        return response()->json($topRatedWisata); // Return as JSON
    }
    function apiWisataUpcomingEvents()
    {
        $upcomingEvents = Wisata::where('event_date', '>', now())->get(); // Fetch upcoming events

        return response()->json($upcomingEvents); // Return as JSON
    }
    function apiWisataStatistics()
    {
        $totalWisata = Wisata::count();
        $mostVisited = Wisata::orderBy('visitors', 'desc')->first(); // Assuming 'visitors' is a column in the Wisata model

        return response()->json([
            'total_wisata' => $totalWisata,
            'most_visited' => $mostVisited,
        ]); // Return statistics as JSON
    }
    function apiWisataReviews($id)
    {
        $wisata = Wisata::findOrFail($id);
        $reviews = $wisata->reviews; // Assuming a relationship exists in the Wisata model

        return response()->json($reviews); // Return reviews as JSON
    }
    function apiWisataRelated($id)
    {
        $wisata = Wisata::findOrFail($id);
        $relatedWisata = Wisata::where('kategori_id', $wisata->kategori_id)
            ->where('id', '!=', $id)
            ->get();

        return response()->json($relatedWisata); // Return related wisata as JSON
    }
    function apiWisataNearbyLocations($id)
    {
        $wisata = Wisata::findOrFail($id);
        $nearbyWisata = Wisata::where('lat', '>', $wisata->lat - 0.1)
            ->where('lat', '<', $wisata->lat + 0.1)
            ->where('lng', '>', $wisata->lng - 0.1)
            ->where('lng', '<', $wisata->lng + 0.1)
            ->get();

        return response()->json($nearbyWisata); // Return nearby locations as JSON
    }
    function apiWisataFeaturedLocations()
    {
        $featuredWisata = Wisata::where('is_featured', true)->get(); // Fetch featured wisata

        return response()->json($featuredWisata); // Return as JSON
    }
    function apiWisataTopRatedLocations()
    {
        $topRatedWisata = Wisata::orderBy('rating', 'desc')->take(10)->get(); // Fetch top-rated wisata

        return response()->json($topRatedWisata); // Return as JSON
    }
    function apiWisataUpcomingEventsLocations()
    {
        $upcomingEvents = Wisata::where('event_date', '>', now())->get(); // Fetch upcoming events

        return response()->json($upcomingEvents); // Return as JSON
    }
}
