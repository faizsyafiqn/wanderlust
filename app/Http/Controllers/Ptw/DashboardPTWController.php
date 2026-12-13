<?php

namespace App\Http\Controllers\Ptw;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TempatWisata;
// Hapus atau beri komentar pada baris di bawah jika tabel Transaksi belum ada
// use App\Models\Transaksi; 

class DashboardPTWController extends Controller {
    public function index() {
        $user = Auth::user();
        
        // Mengambil data PTW dari relasi user
        $ptw = \App\Models\PemilikTempatWisata::where('id_user', $user->id_user)->first();

        if (!$ptw) {
            return "Akun Anda belum memiliki profil organisasi. Silakan akses /buat-profil-ptw terlebih dahulu.";
        }

        // 1. Hitung total property milik PTW ini
        // Menggunakan pemilik_id sesuai struktur tabel tempat_wisata kamu
        $totalProperties = TempatWisata::where('pemilik_id', $ptw->id)->count();

        // 2. Default nilai 0 untuk fitur yang mungkin tabelnya belum siap (Transaksi)
        $totalTiket = 0;
        $totalPendapatan = 0;
        $totalPengunjung = 0;
        $pendingVerifikasiCount = 0;

        // Logika Transaksi
        try {
            if (class_exists('App\Models\Transaksi')) {
                $venueIds = TempatWisata::where('pemilik_id', $ptw->id)->pluck('id');
                
                $successfulTransactions = \App\Models\Transaksi::whereHas('tiket', function($q) use ($venueIds) {
                    $q->whereIn('tempat_wisata_id', $venueIds);
                })->whereIn('status_transaksi', ['berhasil', 'Berhasil', 'paid', 'success']);

                $totalTiket = (clone $successfulTransactions)->sum('jumlah_tiket');
                $totalPendapatan = (clone $successfulTransactions)->sum('total_harga');
                $totalPengunjung = $totalTiket;

                $pendingVerifikasiCount = \App\Models\Transaksi::whereHas('tiket', function($q) use ($venueIds) {
                    $q->whereIn('tempat_wisata_id', $venueIds);
                })->where('status_transaksi', 'menunggu_verifikasi')->count();
            }
        } catch (\Exception $e) {
            // Biarkan 0
        }

        $recentTransactions = collect([
            (object)['buyer_name' => 'Faiz Nabily', 'ticket_type' => 'Tiket Dewasa', 'status' => 'Berhasil'],
            (object)['buyer_name' => 'Muhammad Taqi', 'ticket_type' => 'Tiket Anak-Anak', 'status' => 'Berhasil'],
            (object)['buyer_name' => 'Izdihar Student', 'ticket_type' => 'Tiket Dewasa', 'status' => 'Pending']
        ]);

        return view('ptw.dashboardPTW', compact(
            'user', 
            'ptw', 
            'totalProperties', 
            'totalTiket', 
            'totalPendapatan', 
            'totalPengunjung',
            'pendingVerifikasiCount',
            'recentTransactions'
        ));
    }
}