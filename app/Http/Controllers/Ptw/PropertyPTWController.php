<?php

namespace App\Http\Controllers\Ptw;

use App\Http\Controllers\Controller;
use App\Models\TempatWisata;
use App\Models\PemilikTempatWisata;
use App\Models\FotoTempatWisata;
use App\Support\MediaUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PropertyPTWController extends Controller
{
    /**
     * Display a listing of the properties.
     */
    public function index()
    {
        $user = Auth::user();
        $ptw = PemilikTempatWisata::where('id_user', $user->id_user)->first();

        if (!$ptw) {
            return redirect()->route('ptw.profil.index')
                ->with('warning', 'Lengkapi profil organisasi/instansi Anda terlebih dahulu untuk mengelola destinasi wisata.');
        }

        $properties = TempatWisata::where('pemilik_id', $ptw->id)->get();

        return view('ptw.properties.index', compact('properties', 'ptw'));
    }

    /**
     * Show the form for creating a new property.
     */
    public function create()
    {
        $user = Auth::user();
        $ptw = PemilikTempatWisata::where('id_user', $user->id_user)->first();

        if (!$ptw || !$ptw->isApproved()) {
            $message = $ptw && $ptw->isRejected()
                ? 'Verifikasi mitra Anda ditolak. Silakan lengkapi data organisasi di Profil & Keamanan untuk mengajukan verifikasi ulang sebelum menambah destinasi.'
                : 'Akun mitra Anda belum disetujui admin. Lengkapi profil mitra dan tunggu persetujuan sebelum menambah destinasi baru.';

            return redirect()->route('ptw.profil.index')->with('warning', $message);
        }

        $categories = ['Alam', 'Budaya', 'Buatan', 'Kuliner', 'Edukasi'];

        return view('ptw.properties.create', compact('ptw', 'categories'));
    }

    /**
     * Store a newly created property in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $ptw = PemilikTempatWisata::where('id_user', $user->id_user)->first();

        if (!$ptw || !$ptw->isApproved()) {
            $message = $ptw && $ptw->isRejected()
                ? 'Verifikasi mitra Anda ditolak. Silakan lengkapi data organisasi di Profil & Keamanan untuk mengajukan verifikasi ulang sebelum mempublikasikan destinasi.'
                : 'Akun mitra Anda belum disetujui admin. Publikasi destinasi baru hanya tersedia setelah verifikasi mitra disetujui.';

            return redirect()->route('ptw.profil.index')->with('warning', $message);
        }

        $request->validate([
            'nama_wisata'       => 'required|string|max:255',
            'category'          => 'required|in:Alam,Budaya,Buatan,Kuliner,Edukasi',
            'alamat_wisata'     => 'required|string|max:500',
            'lokasi_kota'       => 'required|string|max:100',
            'harga_tiket_mulai' => 'required|numeric|min:0',
            'waktu_buka'        => 'nullable',
            'waktu_tutup'       => 'nullable',
            'deskripsi'         => 'required|string',
            'foto.*'            => 'nullable|image|mimes:jpeg,png,jpg|max:10240',
            'fasilitas'         => 'nullable|array',
            'fasilitas.*'       => 'nullable|string',
            'jam_buka'          => 'nullable|array',
            'jam_tutup'         => 'nullable|array',
            'latitude'          => 'nullable|numeric',
            'longitude'         => 'nullable|numeric',
        ]);

        // Build fasilitas string and jam JSON
        $fasilitas = $request->has('fasilitas') ? implode(',', $request->input('fasilitas')) : null;
        $jamBuka   = $request->input('jam_buka') ? json_encode($request->input('jam_buka')) : null;
        $jamTutup  = $request->input('jam_tutup') ? json_encode($request->input('jam_tutup')) : null;

        // Create the destination record
        $property = TempatWisata::create([
            'pemilik_id'        => $ptw->id,
            'nama_tempat'       => $request->nama_wisata,
            'kategori'          => $request->category,
            'alamat_lengkap'    => $request->alamat_wisata,
            'lokasi_kota'       => $request->lokasi_kota,
            'deskripsi'         => $request->deskripsi,
            'harga_tiket_mulai' => $request->harga_tiket_mulai,
            'waktu_buka'        => $request->waktu_buka ?? '08:00',
            'waktu_tutup'       => $request->waktu_tutup ?? '17:00',
            'fasilitas'         => $fasilitas,
            'jam_buka'          => $jamBuka,
            'jam_tutup'         => $jamTutup,
            'latitude'          => $request->latitude,
            'longitude'         => $request->longitude,
            'status'            => 'pending',
            'rating_rata_rata'  => 0,
        ]);

        // Handle photo uploads
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $index => $image) {
                $path = MediaUrl::storePublicFile($image, 'images/attractions');

                if ($index === 0) {
                    $property->update(['foto_utama' => $path]);
                }

                FotoTempatWisata::create([
                    'tempat_wisata_id' => $property->id,
                    'foto_wisata'      => $path,
                    'urutan'           => $index + 1,
                ]);
            }
        }

        return redirect()->route('properties.ptw')->with('success', 'Tempat wisata berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified property.
     */
    public function edit($id)
    {
        $user = Auth::user();
        $ptw = PemilikTempatWisata::where('id_user', $user->id_user)->first();
        $property = TempatWisata::with('fotos')->findOrFail($id);

        if ($property->pemilik_id !== $ptw->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $categories = ['Alam', 'Budaya', 'Buatan', 'Kuliner', 'Edukasi'];

        return view('ptw.properties.edit', compact('property', 'ptw', 'categories'));
    }

    /**
     * Update the specified property in storage.
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $ptw = PemilikTempatWisata::where('id_user', $user->id_user)->first();
        $property = TempatWisata::findOrFail($id);

        if ($property->pemilik_id !== $ptw->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        $request->validate([
            'nama_wisata'       => 'required|string|max:255',
            'category'          => 'required|in:Alam,Budaya,Buatan,Kuliner,Edukasi',
            'alamat_wisata'     => 'required|string|max:500',
            'lokasi_kota'       => 'required|string|max:100',
            'harga_tiket_mulai' => 'required|numeric|min:0',
            'waktu_buka'        => 'nullable',
            'waktu_tutup'       => 'nullable',
            'deskripsi'         => 'required|string',
            'foto.*'            => 'nullable|image|mimes:jpeg,png,jpg|max:10240',
            'fasilitas'         => 'nullable|array',
            'fasilitas.*'       => 'nullable|string',
            'jam_buka'          => 'nullable|array',
            'jam_tutup'         => 'nullable|array',
            'latitude'          => 'nullable|numeric',
            'longitude'         => 'nullable|numeric',
        ]);

        $fasilitas = $request->has('fasilitas') ? implode(',', $request->input('fasilitas')) : null;
        $jamBuka   = $request->input('jam_buka') ? json_encode($request->input('jam_buka')) : null;
        $jamTutup  = $request->input('jam_tutup') ? json_encode($request->input('jam_tutup')) : null;

        $property->update([
            'nama_tempat'       => $request->nama_wisata,
            'kategori'          => $request->category,
            'alamat_lengkap'    => $request->alamat_wisata,
            'lokasi_kota'       => $request->lokasi_kota,
            'deskripsi'         => $request->deskripsi,
            'harga_tiket_mulai' => $request->harga_tiket_mulai,
            'waktu_buka'        => $request->waktu_buka ?? $property->waktu_buka,
            'waktu_tutup'       => $request->waktu_tutup ?? $property->waktu_tutup,
            'fasilitas'         => $fasilitas,
            'jam_buka'          => $jamBuka,
            'jam_tutup'         => $jamTutup,
            'latitude'          => $request->latitude,
            'longitude'         => $request->longitude,
            'status'            => 'pending',
        ]);

        // Append new photos if uploaded
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $index => $image) {
                $path = MediaUrl::storePublicFile($image, 'images/attractions');

                if (empty($property->foto_utama)) {
                    $property->update(['foto_utama' => $path]);
                }

                FotoTempatWisata::create([
                    'tempat_wisata_id' => $property->id,
                    'foto_wisata'      => $path,
                    'urutan'           => $property->fotos()->count() + 1,
                ]);
            }
        }

        return redirect()->route('properties.ptw')->with('success', 'Tempat wisata berhasil diperbarui!');
    }

    /**
     * Remove the specified property from storage.
     */
    public function destroy($id)
    {
        $user = Auth::user();
        $ptw = PemilikTempatWisata::where('id_user', $user->id_user)->first();
        $property = TempatWisata::findOrFail($id);

        if ($property->pemilik_id !== $ptw->id) {
            abort(403, 'Akses tidak diizinkan.');
        }

        // Delete files from storage
        if ($property->foto_utama) {
            MediaUrl::deletePublicFile($property->foto_utama, ['images/attractions']);
        }

        foreach ($property->fotos as $foto) {
            MediaUrl::deletePublicFile($foto->foto_wisata, ['images/attractions']);
        }

        $property->delete();

        return redirect()->route('properties.ptw')->with('success', 'Tempat wisata berhasil dihapus!');
    }
}