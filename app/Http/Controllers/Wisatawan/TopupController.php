<?php

namespace App\Http\Controllers\Wisatawan;

use App\Http\Controllers\Controller;
use App\Models\Topup;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
        $validated = $request->validate([
            'nominal' => ['required', 'integer', 'min:10000', 'max:10000000'],
            'metode_pembayaran' => ['required', 'string', 'in:Transfer Bank,QRIS/E-Wallet,Alfamart/Indomaret'],
        ], [
            'nominal.required' => 'Nominal top-up harus diisi.',
            'nominal.integer' => 'Nominal top-up harus berupa angka bulat.',
            'nominal.min' => 'Nominal top-up minimal Rp 10.000.',
            'nominal.max' => 'Nominal top-up maksimal Rp 10.000.000 per transaksi.',
            'metode_pembayaran.required' => 'Silakan pilih metode pembayaran terlebih dahulu.',
            'metode_pembayaran.in' => 'Metode pembayaran yang dipilih tidak valid.',
        ]);

        $user = Auth::user();

        // Generate Virtual Account Number / Payment Code
        // Format: 8807 + id_user + Random 6 Digits
        $kode_pembayaran = '8807' . str_pad((string) $user->id_user, 3, '0', STR_PAD_LEFT) . random_int(100000, 999999);

        $topup = Topup::create([
            'id_user' => $user->id_user,
            'nominal' => (int) $validated['nominal'],
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'status' => 'pending',
            'kode_pembayaran' => $kode_pembayaran,
        ]);

        return redirect()
            ->route('topup.show', $topup->id)
            ->with('success', 'Pesanan top-up berhasil dibuat. Silakan selesaikan pembayaran untuk menambah saldo secara otomatis.');
    }

    public function show($id)
    {
        $topup = Topup::findOrFail($id);

        // Ensure owner access
        if ((int) $topup->id_user !== (int) Auth::id()) {
            abort(403);
        }

        return view('wisatawan.topup.show', compact('topup'));
    }

    public function verify($id)
    {
        $result = DB::transaction(function () use ($id) {
            $topup = Topup::where('id', $id)->lockForUpdate()->firstOrFail();

            // Ensure owner access
            if ((int) $topup->id_user !== (int) Auth::id()) {
                abort(403);
            }

            if ($topup->status === 'pending') {
                $topup->status = 'success';
                $topup->save();

                User::where('id_user', $topup->id_user)->increment('saldo', $topup->nominal);

                return [
                    'outcome' => 'processed',
                    'topup' => $topup,
                ];
            }

            if (in_array(strtolower((string) $topup->status), ['success', 'berhasil', 'disetujui', 'approved', 'sukses'], true)) {
                return [
                    'outcome' => 'already_success',
                    'topup' => $topup,
                ];
            }

            return [
                'outcome' => 'failed',
                'topup' => $topup,
            ];
        });

        $topup = $result['topup'];

        if ($result['outcome'] === 'processed') {
            return redirect()
                ->route('topup.show', $topup->id)
                ->with(
                    'success',
                    'Pembayaran berhasil dikonfirmasi otomatis! Saldo Wanderlust Pay Anda telah bertambah sebesar Rp ' . number_format($topup->nominal, 0, ',', '.') . '.'
                );
        }

        if ($result['outcome'] === 'already_success') {
            return redirect()
                ->route('topup.show', $topup->id)
                ->with('info', 'Transaksi top-up ini sudah berhasil diproses sebelumnya.');
        }

        return redirect()
            ->route('topup.index')
            ->with('error', 'Transaksi top-up ini sudah tidak berlaku.');
    }
}
