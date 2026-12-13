<?php

namespace App\Http\Controllers\Ptw;

use App\Http\Controllers\Controller;
use App\Models\PemilikTempatWisata;
use App\Models\TempatWisata;
use Illuminate\Support\Facades\Auth;

class DashboardPTWController extends Controller {
    public function index() {
        $user = Auth::user();

        // Mengambil data PTW dari relasi user
        $ptw = PemilikTempatWisata::where('id_user', $user->id_user)->first();

        $totalProperties = 0;
        $totalTiket = 0;
        $totalPendapatan = 0;
        $totalPengunjung = 0;
        $pendingVerifikasiCount = 0;

        if ($ptw) {
            // 1. Hitung total property milik PTW ini
            $totalProperties = TempatWisata::where('pemilik_id', $ptw->id)->count();

            // 2. Logika Transaksi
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
        }

        $statusInfo = PemilikTempatWisata::statusMeta($ptw?->status_akun);
        $rawReason = $ptw?->alasan_penolakan ?: $ptw?->catatan_revisi;
        $alasanPenolakan = ($rawReason && !preg_match('/^-+$/', trim($rawReason))) ? trim($rawReason) : '';
        $isProfileIncomplete = !$ptw || $ptw->hasIncompleteOrganizationProfile();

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
            'recentTransactions',
            'statusInfo',
            'alasanPenolakan',
            'isProfileIncomplete'
        ));
    }
}