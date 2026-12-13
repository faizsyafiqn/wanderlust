<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TempatWisata;
use App\Models\User;
use Illuminate\Http\Request;

class WisataController extends Controller 
{
    // Halaman List Wisata
    public function index() {
        $wisatas = TempatWisata::with('pemilik')->get(); 
        // Arahkan ke view admin.admin sesuai folder kamu
        return view('admin.admin', [
            'page' => 'wisata', 
            'wisatas' => $wisatas,
            'user' => auth()->user() ?? User::first()
        ]);
    }

    public function store(Request $request) {
    $request->validate([
        'nama_wisata' => 'required',
        'pemilik'     => 'required', // Ini nama dari inputan form Blade kamu
        'deskripsi'   => 'required',
    ]);

    \App\Models\TempatWisata::create([
        'nama_tempat'   => $request->nama_wisata,
        'alamat_lengkap' => $request->pemilik, // Kita simpan data "Pemilik" ke kolom "alamat_lengkap"
        'deskripsi'     => $request->deskripsi,
        'status'        => 'pending',
        'kategori'      => 'Alam',
        'lokasi_kota'   => 'Unknown',
        'pemilik_id'    => 1 // Dummy default since this form doesn't connect correctly yet, but to prevent error
    ]);

    return redirect()->route('dashboard.admin', ['page' => 'wisata'])->with('success', 'Wisata berhasil disimpan!');
}

    // Proses Approve (Update Status jadi Selesai/Approved)
    public function approve($id) {
        $wisata = TempatWisata::findOrFail($id);
        $wisata->update(['status' => 'approved']);
        return redirect()->route('dashboard.admin', ['page' => 'verifikasi'])->with('success', 'Wisata telah disetujui!');
    }

    // Proses Reject (Update Status jadi Rejected)
    public function reject($id) {
        $wisata = TempatWisata::findOrFail($id);
        $wisata->update(['status' => 'rejected']);
        return redirect()->route('dashboard.admin', ['page' => 'verifikasi'])->with('error', 'Wisata telah ditolak.');
    }

    // Hapus Wisata (Delete)
    public function destroy($id) {
        $wisata = TempatWisata::findOrFail($id);
        $wisata->delete();
        return redirect()->route('dashboard.admin', ['page' => 'wisata'])->with('success', 'Wisata berhasil dihapus!');
    }
}