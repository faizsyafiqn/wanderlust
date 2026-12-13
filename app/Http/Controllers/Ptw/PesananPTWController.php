<?php

namespace App\Http\Controllers\Ptw;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Pembayaran;
use App\Models\PemilikTempatWisata;
use Illuminate\Support\Facades\Auth;

class PesananPTWController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $ptw = PemilikTempatWisata::where('id_user', $user->id_user)->first();
        
        if (!$ptw) {
            return redirect()->route('dashboard.ptw')->with('error', 'Profile not found.');
        }

        // Ambil transaksi yang tiketnya dimiliki oleh PTW ini dan statusnya menunggu_verifikasi
        $pesanan_masuk = Transaksi::with(['tiket', 'wisatawan.user', 'pembayaran'])
            ->whereHas('tiket.tempatWisata', function ($query) use ($ptw) {
                $query->where('pemilik_id', $ptw->id);
            })
            ->where('status_transaksi', 'menunggu_verifikasi')
            ->latest()
            ->get();

        return view('ptw.pesanan.index', compact('pesanan_masuk'));
    }

    public function verify(Request $request, $id)
    {
        $user = Auth::user();
        $ptw = PemilikTempatWisata::where('id_user', $user->id_user)->first();

        $transaksi = Transaksi::with(['tiket.tempatWisata', 'pembayaran'])->findOrFail($id);

        // Pastikan transaksi ini milik PTW yang sedang login
        if ($transaksi->tiket->tempatWisata->pemilik_id !== $ptw->id) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        $transaksi->update([
            'status_transaksi' => 'berhasil'
        ]);

        if ($transaksi->pembayaran) {
            $transaksi->pembayaran->update([
                'status_pembayaran' => 'berhasil'
            ]);
        }

        return redirect()->route('pesanan.ptw')->with('success', 'Pembayaran berhasil diverifikasi. E-Ticket telah diterbitkan.');
    }
}
