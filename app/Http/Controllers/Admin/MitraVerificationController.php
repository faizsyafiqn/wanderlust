<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PemilikTempatWisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MitraVerificationController extends Controller
{
    /**
     * Display the list of all partner applications.
     */
    public function index(Request $request)
    {
        $query = PemilikTempatWisata::with('user')->orderByRaw("
            CASE LOWER(status_akun)
                WHEN 'pending' THEN 0
                WHEN 'ditolak' THEN 1
                WHEN 'rejected' THEN 1
                WHEN 'disetujui' THEN 2
                WHEN 'approved' THEN 2
                WHEN 'verified' THEN 2
                WHEN 'aktif' THEN 2
                ELSE 3
            END
        ")->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $search = $request->search;
            $searchLower = strtolower($search);

            $query->where(function ($q) use ($search, $searchLower) {
                // Search in User relation (name, email)
                $q->whereHas('user', function ($uq) use ($search) {
                    $uq->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('email', 'LIKE', "%{$search}%");
                });

                // Search in current model columns
                $q->orWhere('nama_organisasi', 'LIKE', "%{$search}%")
                    ->orWhere('jabatan', 'LIKE', "%{$search}%");

                if (in_array($searchLower, ['disetujui', 'approved', 'setuju', 'verified', 'aktif'])) {
                    $q->orWhereIn('status_akun', ['disetujui', 'approved', 'verified', 'aktif']);
                } elseif (in_array($searchLower, ['ditolak', 'rejected', 'tolak'])) {
                    $q->orWhereIn('status_akun', ['ditolak', 'rejected']);
                } elseif (in_array($searchLower, ['pending', 'menunggu'])) {
                    $q->orWhere('status_akun', 'pending');
                }
            });
        }
        // No status restriction when no search query; display all partners


        $mitras = $query->paginate(10)->withQueryString();

        return view('admin.verification.index', compact('mitras'));
    }

    /**
     * Show the audit detail page for a specific partner application.
     */
    public function show($id)
    {
        $mitra = PemilikTempatWisata::with(['user', 'verifiedByAdmin'])->where('id_user', $id)->firstOrFail();
        return view('admin.verification.show', compact('mitra'));
    }

    /**
     * Approve a partner application.
     */
    public function approve($id)
    {
        $mitra = PemilikTempatWisata::where('id_user', $id)->firstOrFail();
        $mitra->update([
            'status_akun'      => 'disetujui',
            'alasan_penolakan' => null,
            'verified_by'      => Auth::user()?->id_user,
            'verified_at'      => now(),
        ]);

        return redirect()->route('admin.mitra.verification.show', $id)
                         ->with('success', 'Mitra "' . ($mitra->nama_organisasi ?? 'Partner') . '" berhasil disetujui!');
    }

    /**
     * Reject a partner application with a mandatory reason.
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string|min:10',
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
            'alasan_penolakan.min'      => 'Alasan penolakan minimal 10 karakter.',
        ]);

        $mitra = PemilikTempatWisata::where('id_user', $id)->firstOrFail();
        $mitra->update([
            'status_akun'      => 'ditolak',
            'alasan_penolakan' => $request->alasan_penolakan,
            'verified_by'      => Auth::user()?->id_user,
            'verified_at'      => now(),
        ]);

        return redirect()->route('admin.mitra.verification.show', $id)
                         ->with('error', 'Mitra "' . ($mitra->nama_organisasi ?? 'Partner') . '" telah ditolak.');
    }
}
