<?php

namespace App\Http\Controllers\Wisatawan;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Wisatawan;
use Carbon\Carbon;

class ProfilController extends Controller
{
    public function showProfile()
    {
        $user = Auth::user();
        
        // Mengambil data wisatawan yang terhubung dengan user login
        $wisatawan = $user->wisatawan;

        // Jika data belum ada di tabel wisatawan, buatkan otomatis
        if (!$wisatawan) {
            $wisatawan = Wisatawan::create([
                'id_user' => $user->id_user,
                'status_akun' => 'aktif'
            ]);
        }

        $usia = "Belum diatur";
        if ($wisatawan->tanggal_lahir) {
            $usia = Carbon::parse($wisatawan->tanggal_lahir)->diffInYears(Carbon::now()) . ' Tahun';
        }

        // PERBAIKAN: Gunakan 'wisatawan.profil' jika file ada di resources/views/wisatawan/profil.blade.php
        return view('wisatawan.profil', compact('user', 'wisatawan', 'usia'));
    }
}