<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TempatWisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WisataVerificationController extends Controller
{
    /**
     * Display the list of all destination applications.
     */
    public function index()
    {
        $wisatas = TempatWisata::with('pemilik.user')->orderByRaw("
            CASE status
                WHEN 'pending' THEN 0
                WHEN 'rejected' THEN 1
                WHEN 'approved' THEN 2
                ELSE 3
            END
        ")->orderBy('created_at', 'desc')->get();

        return view('admin.verifikasi-wisata.index', compact('wisatas'));
    }

    /**
     * Show the detail page for a specific destination application.
     */
    public function show($id)
    {
        // Load relationships: pemilik, user of pemilik, and fotos
        $wisata = TempatWisata::with(['pemilik.user', 'fotos'])->findOrFail($id);
        return view('admin.verifikasi-wisata.show', compact('wisata'));
    }

    /**
     * Approve a destination application.
     */
    public function approve($id)
    {
        $wisata = TempatWisata::findOrFail($id);
        $wisata->update([
            'status'           => 'approved',
            'alasan_penolakan' => null,
            'verified_by'      => Auth::user()->id_user,
            'verified_at'      => now(),
        ]);

        return redirect()->route('admin.verifikasi-wisata.show', $id)
                         ->with('success', 'Destinasi "' . $wisata->nama_tempat . '" berhasil disetujui!');
    }

    /**
     * Reject a destination application with a mandatory reason.
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string|min:10',
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
            'alasan_penolakan.min'      => 'Alasan penolakan minimal 10 karakter.',
        ]);

        $wisata = TempatWisata::findOrFail($id);
        $wisata->update([
            'status'           => 'rejected',
            'alasan_penolakan' => $request->alasan_penolakan,
            'verified_by'      => Auth::user()->id_user,
            'verified_at'      => now(),
        ]);

        return redirect()->route('admin.verifikasi-wisata.show', $id)
                         ->with('error', 'Destinasi "' . $wisata->nama_tempat . '" telah ditolak.');
    }
}
