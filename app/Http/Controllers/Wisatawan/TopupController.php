<?php

namespace App\Http\Controllers\Wisatawan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Topup;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class TopupController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $pendingTopups = Topup::where('id_user', $user->id_user)
            ->where('status', 'pending')
            ->latest()
            ->get();

        $riwayatTopup = Topup::where('id_user', $user->id_user)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('wisatawan.topup.index', compact('user', 'pendingTopups', 'riwayatTopup'));
    }

    public function store(Request $request)
    {
        if (!$request->nominal || !$request->metode_pembayaran) {
            return redirect()->back()->withInput()->with('error', 'Top-up Gagal! Harap masukkan nominal dan pilih metode pembayaran terlebih dahulu.');
        }

        $request->validate([
            'nominal' => 'required|integer|min:10000',
            'metode_pembayaran' => 'required|string',
        ], [
            'nominal.required' => 'Nominal top-up harus diisi.',
            'nominal.integer' => 'Nominal top-up harus berupa angka.',
            'nominal.min' => 'Nominal top-up minimal Rp 10.000.',
            'metode_pembayaran.required' => 'Silakan pilih metode pembayaran.',
        ]);

        $user = Auth::user();

        // Generate Virtual Account Number / Payment Code
        // Format: 8807 + id_user + Random 6 Digits
        $kode_pembayaran = '8807' . str_pad($user->id_user, 3, '0', STR_PAD_LEFT) . rand(100000, 999999);

        $topup = Topup::create([
            'id_user' => $user->id_user,
            'nominal' => $request->nominal,
            'metode_pembayaran' => $request->metode_pembayaran,
            'status' => 'pending',
            'kode_pembayaran' => $kode_pembayaran,
        ]);

        return redirect()->route('topup.show', $topup->id)->with('success', 'Pemesanan top-up berhasil dibuat. Silakan selesaikan pembayaran.');
    }

    public function show($id)
    {
        $topup = Topup::findOrFail($id);

        // Ensure owner access
        if ($topup->id_user !== Auth::id()) {
            abort(403);
        }

        return view('wisatawan.topup.show', compact('topup'));
    }

    public function verify($id)
    {
        $topup = Topup::findOrFail($id);

        // Ensure owner access
        if ($topup->id_user !== Auth::id()) {
            abort(403);
        }

        if ($topup->status === 'pending') {
            // Do not auto-approve. Inform the user that verification is pending.
            return redirect()->route('topup.show', $topup->id)
                ->with('info', 'Pembayaran Anda masih dalam proses verifikasi oleh Admin. Harap tunggu beberapa saat.');
        }

        return redirect()->route('topup.index')->with('error', 'Top-up ini sudah diproses.');
    }
}
