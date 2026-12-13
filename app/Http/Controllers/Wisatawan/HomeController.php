<?php

namespace App\Http\Controllers\Wisatawan;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TempatWisata;
class HomeController extends Controller
{
    public function index(Request $request)
    {
        // Capture filter parameters
        $search = $request->query('search', '');
        $kategori = $request->query('kategori', []);
        $lokasi = $request->query('lokasi_kabupaten', []);
        $minPrice = $request->query('min_price');
        $maxPrice = $request->query('max_price');
        $rating = $request->query('rating');

        // Base query – only approved destinations
        $query = TempatWisata::where('status', 'Approved');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_tempat', 'LIKE', "%{$search}%")
                  ->orWhere('deskripsi', 'LIKE', "%{$search}%")
                  ->orWhere('lokasi_kota', 'LIKE', "%{$search}%");
            });
        }

        // Safe handling for Kategori Filter
if ($request->has('kategori') && !empty($request->input('kategori'))){
    $kategori = $request->input('kategori');
    if (is_array($kategori)) {
        $query->whereIn('kategori', $kategori);
    } else {
        $query->where('kategori', $kategori);
    }
}

// Safe handling for Lokasi Filter
if ($request->has('lokasi_kabupaten') && !empty($request->input('lokasi_kabupaten'))){
    $lokasi = $request->input('lokasi_kabupaten');
    if (is_array($lokasi)) {
        $query->whereIn('lokasi_kota', $lokasi);
    } else {
        $query->where('lokasi_kota', $lokasi);
    }
}

        if ($minPrice !== null) {
            $query->where('harga_tiket_mulai', '>=', $minPrice);
        }
        if ($maxPrice !== null) {
            $query->where('harga_tiket_mulai', '<=', $maxPrice);
        }

        if ($rating !== null) {
            $query->where('rating_rata_rata', '>=', $rating);
        }

        // Get filtered destinations
        $destinasi = $query->latest()->get();

        // Keep existing popular and recommendation sections (still based on approved)
        $populer = TempatWisata::where('status', 'Approved')
            ->orderBy('rating_rata_rata', 'desc')
            ->take(4)
            ->get();

        $rekomendasi = TempatWisata::where('status', 'Approved')
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('wisatawan.home', compact('destinasi', 'populer', 'rekomendasi'));
    }
}