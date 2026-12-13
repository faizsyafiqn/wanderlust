<?php

namespace App\Http\Controllers\Wisatawan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function showETicket($id)
    {
        // Fetch transaction data with its relationships
        $transaksi = Transaksi::with(['tiket.tempatWisata', 'wisatawan.user'])->findOrFail($id);

        // Security check: Ensure that Auth::id() matches the transaction's user ID
        $user = Auth::user();
        if (!$user || !$user->wisatawan || $transaksi->wisatawan_id !== $user->wisatawan->id) {
            abort(403, 'Anda tidak memiliki akses untuk melihat e-ticket ini.');
        }

        // Render view
        return view('wisatawan.e_ticket', compact('transaksi'));
    }
}
