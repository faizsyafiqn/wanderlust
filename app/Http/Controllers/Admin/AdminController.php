<?php

namespace App\Http\Controllers;


namespace App\Http\Controllers\Admin; // Harus ada kata \Admin

use App\Http\Controllers\Controller; // Tambahkan ini biar dia kenal induknya
use Illuminate\Http\Request;
// ... sisanya sama
use App\Models\User;
use App\Models\TempatWisata;
use App\Models\Wisatawan; 

class AdminController extends Controller
{
    public function index(Request $request)
{
    $page = $request->query('page', 'dashboard');
    
    // Ambil user login, kalau belum login ambil user pertama di DB
    $user = auth()->user() ?? \App\Models\User::first(); 
    
    try {
        $users = \App\Models\Wisatawan::all() ?? collect(); 
        $wisatas = TempatWisata::with('pemilik')->get() ?? collect();
    } catch (\Exception $e) {
        $users = collect();
        $wisatas = collect();
    }

    $verifikasi_wisatas = $wisatas->where('status', 'pending');

    $wisata_single = null;
    if($page == 'review_detail' && $request->has('id')) {
        $wisata_single = TempatWisata::with('pemilik')->find($request->query('id'));
    }

    $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'];
    $chartData = [45, 70, 55, 90, 130, 110];

    return view('admin.admin', compact('page', 'user', 'users', 'wisatas', 'verifikasi_wisatas', 'wisata_single', 'chartLabels', 'chartData'));
}
  public function storeUser(Request $request)
{
    // 1. Validasi
    $request->validate([
        'nama' => 'required',
        'email' => 'required|email|unique:wisatawan,email', 
    ]);

    // 2. Simpan Data
    $user = Wisatawan::create([
        'nama'   => $request->nama,
        'email'  => $request->email,
        'status' => 'AKTIF', 
    ]);

    // 3. CEK: Apakah request datang dari API (Postman) atau Browser?
    if ($request->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => "Wisatawan " . $request->nama . " berhasil ditambahkan!",
            'data'    => $user
        ], 201);
    }

    // Kalau dari browser, tetap redirect seperti biasa
    return redirect()->route('dashboard.admin', ['page' => 'users'])
                     ->with('success', "Wisatawan " . $request->nama . " berhasil ditambahkan!");
}
  public function destroy($id)
{
    $user = \App\Models\Wisatawan::find($id);
    if ($user) {
        $user->delete();
        return back()->with('success', 'Data wisatawan berhasil dihapus!');
    }
    return back()->with('error', 'Data tidak ditemukan!');
}
}