<?php

namespace App\Http\Controllers\Ptw;

use App\Http\Controllers\Controller;
use App\Models\PemilikTempatWisata;
use App\Models\TempatWisata;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PtwTransactionController extends Controller
{
    /**
     * Resolve the PemilikTempatWisata record for the currently authenticated user.
     */
    protected function getAuthenticatedPtw(): ?PemilikTempatWisata
    {
        return PemilikTempatWisata::where('id_user', Auth::id())->first();
    }

    /**
     * Fetch a transaction and strictly enforce that its destination belongs to the authenticated PTW.
     */
    protected function findOwnedTransactionOrAbort($id, PemilikTempatWisata $ptw): Transaksi
    {
        $ownedVenueIds = TempatWisata::where('pemilik_id', $ptw->id)->pluck('id');

        $transaksi = Transaksi::with(['tiket.tempatWisata', 'pembayaran'])->findOrFail($id);

        $tempatWisata = $transaksi->tiket?->tempatWisata;

        if (
            !$tempatWisata ||
            (int) $tempatWisata->pemilik_id !== (int) $ptw->id ||
            !$ownedVenueIds->contains($tempatWisata->id)
        ) {
            abort(403, 'Anda tidak memiliki akses untuk mengelola transaksi destinasi ini.');
        }

        return $transaksi;
    }

    /**
     * Display transactions belonging strictly to the authenticated PTW's owned destinations.
     */
    public function index()
    {
        $ptw = $this->getAuthenticatedPtw();

        if (!$ptw) {
            return redirect()->route('dashboard.ptw')
                ->with('error', 'Profil pemilik tempat wisata tidak ditemukan.');
        }

        $ownedVenueIds = TempatWisata::where('pemilik_id', $ptw->id)->pluck('id');

        $pesanan_masuk = Transaksi::with(['tiket.tempatWisata', 'wisatawan.user', 'pembayaran'])
            ->whereHas('tiket.tempatWisata', function ($query) use ($ptw, $ownedVenueIds) {
                $query->where('pemilik_id', $ptw->id)
                    ->whereIn('tempat_wisata.id', $ownedVenueIds);
            })
            ->latest()
            ->get();

        return view('ptw.pesanan.index', compact('pesanan_masuk', 'ptw'));
    }

    /**
     * Approve/verify a transaction belonging to the authenticated PTW's destination.
     */
    public function verify(Request $request, $id)
    {
        $ptw = $this->getAuthenticatedPtw();

        if (!$ptw) {
            abort(403, 'Profil pemilik tempat wisata tidak ditemukan.');
        }

        $transaksi = $this->findOwnedTransactionOrAbort($id, $ptw);

        if (in_array(strtolower((string) $transaksi->status_transaksi), ['berhasil', 'gagal'], true)) {
            return redirect()->route('ptw.transaksi.index')
                ->with('error', 'Transaksi ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($transaksi) {
            $transaksi->update([
                'status_transaksi' => 'berhasil',
            ]);

            if ($transaksi->pembayaran) {
                $transaksi->pembayaran->update([
                    'status_pembayaran' => 'berhasil',
                ]);
            }
        });

        return redirect()->route('ptw.transaksi.index')
            ->with('success', 'Pembayaran berhasil diverifikasi. E-Ticket telah diterbitkan.');
    }

    /**
     * Reject a transaction belonging to the authenticated PTW's destination and restore ticket stock.
     */
    public function reject(Request $request, $id)
    {
        $ptw = $this->getAuthenticatedPtw();

        if (!$ptw) {
            abort(403, 'Profil pemilik tempat wisata tidak ditemukan.');
        }

        $transaksi = $this->findOwnedTransactionOrAbort($id, $ptw);

        $request->validate([
            'alasan_penolakan' => 'required|string|min:5',
        ]);

        if (in_array(strtolower((string) $transaksi->status_transaksi), ['berhasil', 'gagal'], true)) {
            return redirect()->route('ptw.transaksi.index')
                ->with('error', 'Transaksi ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($request, $transaksi) {
            $transaksi->update([
                'status_transaksi' => 'gagal',
                'catatan_transaksi' => $request->alasan_penolakan,
            ]);

            if ($transaksi->pembayaran) {
                $transaksi->pembayaran->update([
                    'status_pembayaran' => 'gagal',
                ]);
            }

            // Return ticket stock back
            if ($transaksi->tiket) {
                $transaksi->tiket->increment('jumlah', $transaksi->jumlah_tiket);
            }
        });

        return redirect()->route('ptw.transaksi.index')
            ->with('success', 'Pembayaran ditolak. Alasan penolakan telah disimpan.');
    }
}
