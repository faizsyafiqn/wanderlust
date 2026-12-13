<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Topup;
use App\Models\User;

class AdminTopupController extends Controller
{
    public function index()
    {
        $pendingTopups = Topup::with('user')
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('admin.topup.index', compact('pendingTopups'));
    }

    public function approve($id)
    {
        $topup = Topup::findOrFail($id);

        if ($topup->status === 'pending') {
            $topup->status = 'success';
            $topup->save();

            // Increment user's saldo
            $user = User::findOrFail($topup->id_user);
            $user->increment('saldo', $topup->nominal);

            return redirect()->route('admin.topup.index')->with('success', 'Top-up wisatawan ' . $user->name . ' sebesar Rp ' . number_format($topup->nominal, 0, ',', '.') . ' berhasil disetujui!');
        }

        return redirect()->route('admin.topup.index')->with('error', 'Top-up ini sudah diproses sebelumnya.');
    }

    public function reject(Request $request, $id)
    {
        $topup = Topup::findOrFail($id);

        if ($topup->status === 'pending') {
            $topup->status = 'failed';
            $topup->alasan_penolakan = $request->alasan_penolakan;
            $topup->save();

            $user = User::findOrFail($topup->id_user);

            return redirect()->route('admin.topup.index')->with('success', 'Top-up wisatawan ' . $user->name . ' sebesar Rp ' . number_format($topup->nominal, 0, ',', '.') . ' telah ditolak.');
        }

        return redirect()->route('admin.topup.index')->with('error', 'Top-up ini sudah diproses sebelumnya.');
    }
}
