<?php

namespace App\Http\Controllers\Wisatawan;

use App\Http\Controllers\Controller;
use App\Models\TempatWisata;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Ambil 8 Destinasi Populer (Berdasarkan Rating Tertinggi)
        $populer = TempatWisata::orderBy('rating_rata_rata', 'desc')
            ->take(8)
            ->get();

        // 2. Ambil 8 Destinasi Rekomendasi (Diambil secara Acak)
        $rekomendasi = TempatWisata::inRandomOrder()
            ->take(8)
            ->get();

        // Kirim ke view
        return view('wisatawan.home', compact('populer', 'rekomendasi'));
    }
}