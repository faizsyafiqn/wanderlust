<?php

namespace App\Http\Controllers\Wisatawan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TiketTempatWisata;
use App\Models\TempatWisata;
use App\Models\Transaksi;
use App\Models\Pembayaran;
use App\Support\MediaUrl;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PesanTiketController extends Controller
{
    // Step 1: Order Form
    public function create($id_tiket)
    {
        $tiket = TiketTempatWisata::with('tempatWisata')->findOrFail($id_tiket);

        // Firewall: block access if ticket is inactive
        if (!($tiket->status_aktif ?? $tiket->is_active)) {
            return redirect()->back()->with('error', 'Maaf, paket tiket ini sedang tidak tersedia atau dinonaktifkan.');
        }

        return view('wisatawan.pesan_tiket.create', compact('tiket'));
    }

    // Step 2: Checkout Summary
    public function checkout(Request $request, $tiket_id)
    {
        if ($request->isMethod('get')) {
            $tanggal_transaksi = session('checkout_tanggal_transaksi');
            $jumlah_tiket = session('checkout_jumlah_tiket');
            $total_harga = session('checkout_total_harga');

            if (!$tanggal_transaksi || !$jumlah_tiket) {
                return redirect()->route('tiket.pesan', $tiket_id)->with('error', 'Silakan isi formulir pemesanan terlebih dahulu.');
            }
            
            $tiket = TiketTempatWisata::with('tempatWisata')->findOrFail($tiket_id);
            return view('wisatawan.pesan_tiket.checkout', compact('tiket', 'tanggal_transaksi', 'jumlah_tiket', 'total_harga'));
        }

        $request->validate([
            'tanggal_transaksi' => 'required|date|after_or_equal:today',
            'jumlah_tiket' => 'required|integer|min:1',
        ]);

        $tiket = TiketTempatWisata::with('tempatWisata')->findOrFail($tiket_id);

        // Firewall: block checkout form submission for inactive tickets
        if (!($tiket->status_aktif ?? $tiket->is_active)) {
            return redirect()->route('wisatawan.detail', $tiket->tempat_wisata_id)
                ->with('error', 'Maaf, paket tiket ini sedang tidak tersedia atau dinonaktifkan.');
        }

        // Cek stok
        if ($tiket->jumlah < $request->jumlah_tiket) {
            return back()->with('error', 'Stok tiket tidak mencukupi. Sisa stok: ' . $tiket->jumlah);
        }

        $tanggal_transaksi = $request->tanggal_transaksi;
        $jumlah_tiket = $request->jumlah_tiket;
        $total_harga = $tiket->harga * $jumlah_tiket;

        session([
            'checkout_tanggal_transaksi' => $tanggal_transaksi,
            'checkout_jumlah_tiket' => $jumlah_tiket,
            'checkout_total_harga' => $total_harga,
        ]);

        return view('wisatawan.pesan_tiket.checkout', compact('tiket', 'tanggal_transaksi', 'jumlah_tiket', 'total_harga'));
    }

    // Step 3: Process Mock Payment
    public function processPayment(Request $request, $tiket_id)
    {
        $isWanderlustPay = $request->metode_pembayaran === 'Wanderlust Pay';

        $rules = [
            'tanggal_transaksi' => 'required|date',
            'jumlah_tiket' => 'required|integer|min:1',
            'total_harga' => 'required|integer',
        ];

        if ($isWanderlustPay) {
            $rules['pin'] = 'required|string|size:6';
            $request->validate($rules);
            $metode_pembayaran = 'Wanderlust Pay';
        } else {
            $rules['bukti_pembayaran'] = 'required|image|mimes:jpeg,png,jpg|max:2048';
            $rules['metode_pembayaran_detail'] = 'required|string|in:Transfer Bank,E-Wallet,QRIS,Cash';
            $request->validate($rules, [
                'metode_pembayaran_detail.required' => 'Silakan pilih metode pembayaran terlebih dahulu.'
            ]);
            $metode_pembayaran = $request->metode_pembayaran_detail;
        }

        $user = Auth::user();
        $wisatawan = $user->wisatawan;

        if (!$wisatawan) {
            return redirect()->route('profil')->with('error', 'Harap lengkapi profil Anda terlebih dahulu sebelum memesan tiket.');
        }

        $tiket = TiketTempatWisata::findOrFail($tiket_id);

        // Firewall: block payment processing for inactive tickets
        if (!($tiket->status_aktif ?? $tiket->is_active)) {
            return redirect()->route('wisatawan.detail', $tiket->tempat_wisata_id)
                ->with('error', 'Maaf, paket tiket ini sedang tidak tersedia atau dinonaktifkan.');
        }

        if ($tiket->jumlah < $request->jumlah_tiket) {
            return redirect()->back()->with('error', 'Stok tiket habis atau tidak mencukupi.');
        }

        if ($isWanderlustPay) {
            // Validate PIN
            if ($request->pin !== '123456') {
                return redirect()->back()->withInput()->with('error', 'PIN Wanderlust Pay salah! Silakan coba lagi.');
            }

            // Check Database Saldo
            if ($request->total_harga > $user->saldo) {
                return redirect()->back()->withInput()->with('error', 'Saldo Wanderlust Pay tidak mencukupi. Saldo Anda: Rp ' . number_format($user->saldo, 0, ',', '.'));
            }
        }

        // Handle file upload
        $buktiPath = null;
        if (!$isWanderlustPay && $request->hasFile('bukti_pembayaran')) {
            $buktiPath = MediaUrl::storePublicFile($request->file('bukti_pembayaran'), 'images/payments');
        }

        // Buat Transaksi
        $statusTransaksi = $isWanderlustPay ? 'berhasil' : 'menunggu_verifikasi';
        $catatanTransaksi = $isWanderlustPay ? 'Pembayaran berhasil via Wanderlust Pay' : 'Menunggu verifikasi pembayaran';

        $transaksi = Transaksi::create([
            'wisatawan_id' => $wisatawan->id,
            'tiket_id' => $tiket->id,
            'jumlah_tiket' => $request->jumlah_tiket,
            'status_transaksi' => $statusTransaksi,
            'tanggal_transaksi' => $request->tanggal_transaksi,
            'total_harga' => $request->total_harga,
            'kode_transaksi' => 'TRX-' . strtoupper(Str::random(8)),
            'catatan_transaksi' => $catatanTransaksi
        ]);

        // Buat Pembayaran
        $pembayaran = new Pembayaran([
            'transaksi_id' => $transaksi->id,
            'tanggal_bayar' => now(),
            'jumlah_pembayaran' => $request->total_harga,
            'status_pembayaran' => $statusTransaksi,
            'bukti_pembayaran' => $buktiPath
        ]);

        if ($isWanderlustPay) {
            $pembayaran->metode_pembayaran = 'Wanderlust Pay';
            $user->decrement('saldo', $request->total_harga);
        } else {
            $pembayaran->metode_pembayaran = $request->metode_pembayaran_detail;
        }
        $pembayaran->save();

        // Kurangi stok tiket
        $tiket->decrement('jumlah', $request->jumlah_tiket);

        return redirect()->route('pesan_tiket.success', $transaksi->id);
    }

    // Step 4: Success Page
    public function success($transaksi_id)
    {
        $transaksi = Transaksi::with(['tiket.tempatWisata', 'pembayaran'])->findOrFail($transaksi_id);
        
        // Pastikan hanya pemilik transaksi yang bisa melihat
        if ($transaksi->wisatawan_id !== Auth::user()->wisatawan->id) {
            abort(403);
        }

        return view('wisatawan.pesan_tiket.success', compact('transaksi'));
    }

    // Step 5: History / My Tickets (this replaces riwayat())
    public function history()
    {
        $wisatawan = Auth::user()->wisatawan;
        
        if (!$wisatawan) {
            return redirect()->route('profil')->with('error', 'Harap lengkapi profil Anda terlebih dahulu.');
        }

        $transaksis = Transaksi::with(['tiket.tempatWisata', 'pembayaran'])
            ->where('wisatawan_id', $wisatawan->id)
            ->latest()
            ->get();

        return view('wisatawan.pesan_tiket.history', compact('transaksis'));
    }
}