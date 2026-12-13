<?php

namespace App\Http\Controllers\Wisatawan;

use App\Http\Controllers\Controller;
use App\Models\TempatWisata;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $kategori = $request->query('kategori', []);
        $lokasi = $request->query('lokasi_kabupaten', '');
        $minPrice = $request->filled('min_price') ? $request->query('min_price') : null;
        $maxPrice = $request->filled('max_price') ? $request->query('max_price') : null;
        $rating = $request->filled('rating') ? $request->query('rating') : null;

        // Sesuaikan dengan nilai ENUM di migrasi: 'pending', 'approved', 'rejected'
        $query = TempatWisata::where('status', 'approved');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_tempat', 'LIKE', "%{$search}%")
                    ->orWhere('deskripsi', 'LIKE', "%{$search}%")
                    ->orWhere('lokasi_kota', 'LIKE', "%{$search}%");
            });
        }

        if (!empty($kategori)) {
            if (is_array($kategori)) {
                $query->whereIn('kategori', $kategori);
            } else {
                $query->where('kategori', $kategori);
            }
        }

        if (!empty($lokasi)) {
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

        $destinasi = $query->latest()->get();

        $populer = TempatWisata::where('status', 'approved')
            ->orderBy('rating_rata_rata', 'desc')
            ->take(4)
            ->get();

        $rekomendasi = TempatWisata::where('status', 'approved')
            ->inRandomOrder()
            ->take(4)
            ->get();

        $lokasiList = TempatWisata::where('status', 'approved')
            ->whereNotNull('lokasi_kota')
            ->where('lokasi_kota', '!=', '')
            ->select('lokasi_kota')
            ->distinct()
            ->orderBy('lokasi_kota')
            ->pluck('lokasi_kota');

        return view('wisatawan.home', compact('destinasi', 'populer', 'rekomendasi', 'lokasiList'));
    }
}