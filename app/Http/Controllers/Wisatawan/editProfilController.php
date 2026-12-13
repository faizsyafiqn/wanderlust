<?php

namespace App\Http\Controllers\Wisatawan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; 
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use App\Models\User; 
use App\Support\MediaUrl;
use Illuminate\Support\Facades\Storage; 

class editProfilController extends Controller
{
    /**
     * Menampilkan halaman Edit Profil
     */
    public function show() 
    {
        $user = Auth::user();
        $wisatawan = $user->wisatawan; 
        
        $usia = null;
        if ($wisatawan && $wisatawan->tanggal_lahir) {
            $birthDate = Carbon::parse($wisatawan->tanggal_lahir);
            $usia = $birthDate->diffInYears(Carbon::now()); 
        }

        return view('wisatawan.edit-profil', compact('user', 'wisatawan', 'usia'));
    }

    /**
     * Memproses Update Data dan Foto Profil
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $wisatawan = $user->wisatawan;

        // Aksi: Jika user klik tombol Hapus Foto (Tong Sampah)
        if ($request->input('aksi') == 'hapus_foto') {
            if ($user->foto_profil) {
                MediaUrl::deletePublicFile($user->foto_profil, ['profile_photos', 'foto_profil']);
                $user->update(['foto_profil' => null]);
            }
            return redirect()->back()->with('success', 'Foto profil berhasil dihapus.');
        }

        // Aksi: Simpan Perubahan Data
        $request->validate([
            'name'              => 'required|string|max:255',
            'bio'               => 'nullable|string|max:1000',
            'foto'              => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
            'nomor_telepon'     => 'nullable|numeric|digits_between:9,15',
            'tanggal_lahir'     => 'nullable|date',
            'jenis_kelamin'     => 'nullable|in:L,P',
            'kota_asal'         => 'nullable|string|max:100',
            'alamat'            => 'nullable|string',
            'password'          => 'nullable|confirmed|min:8', 
        ], [
            'nomor_telepon.numeric' => 'Nomor telepon hanya boleh berisi angka.',
            'nomor_telepon.digits_between' => 'Nomor telepon harus terdiri dari 9 hingga 15 digit.',
        ]);

        DB::beginTransaction();

        try {
            // Logika Upload Foto Baru
            if ($request->hasFile('foto')) {
                if ($user->foto_profil) {
                    MediaUrl::deletePublicFile($user->foto_profil, ['profile_photos', 'foto_profil']);
                }
                $user->foto_profil = MediaUrl::storePublicFile($request->file('foto'), 'profile_photos');
            }

            // Update Tabel Users
            $user->name = $request->name;
            $user->bio  = $request->bio;
            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }
            $user->save();

            // Update Tabel Wisatawan
            if ($wisatawan) {
                $wisatawan->update([
                    'nomor_telepon' => $request->nomor_telepon,
                    'tanggal_lahir' => $request->tanggal_lahir,
                    'jenis_kelamin' => $request->jenis_kelamin, 
                    'kota_asal'     => $request->kota_asal,
                    'alamat'        => $request->alamat,
                ]);
            }
            
            DB::commit();
            
            // Re-login untuk menyegarkan sesi
            Auth::login($user); 

            return redirect()->back()->with('success', 'Profil berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memperbarui: ' . $e->getMessage());
        }
    }

    /**
     * Menghapus Akun/Profil Permanen
     */
    public function destroy()
    {
        $user = Auth::user();
        
        DB::beginTransaction();
        try {
            if ($user->foto_profil) {
                MediaUrl::deletePublicFile($user->foto_profil, ['profile_photos', 'foto_profil']);
            }
            
            // Logout dulu sebelum hapus data
            Auth::logout();
            $user->delete();
            
            DB::commit();
            return redirect()->route('login')->with('success', 'Akun Anda berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus akun.');
        }
    }
}