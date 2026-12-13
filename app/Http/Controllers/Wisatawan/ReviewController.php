<?php

namespace App\Http\Controllers\Wisatawan;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use App\Models\TempatWisata;
use App\Models\Wisatawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    /**
     * Show the review form for a destination.
     */
    public function create($tempatWisataId)
    {
        $wisata = TempatWisata::where('status', 'approved')->findOrFail($tempatWisataId);

        // Resolve the wisatawan profile
        $wisatawanRecord = Wisatawan::where('id_user', Auth::id())->first();

        if (!$wisatawanRecord) {
            return redirect()->route('profil')->with('error', 'Harap lengkapi profil Anda terlebih dahulu.');
        }

        // Check if already reviewed
        $existingReview = Ulasan::where('wisatawan_id', $wisatawanRecord->id)
            ->where('tempat_wisata_id', $tempatWisataId)
            ->first();

        return view('wisatawan.ulasan-form', compact('wisata', 'existingReview'));
    }

    /**
     * Store a new review.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tempat_wisata_id' => 'required|exists:tempat_wisata,id',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:1000',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:10240',
        ]);

        // Resolve the wisatawan profile
        $wisatawanRecord = Wisatawan::where('id_user', Auth::id())->first();

        if (!$wisatawanRecord) {
            return redirect()->route('profil')->with('error', 'Harap lengkapi profil Anda terlebih dahulu.');
        }

        // Check if there is an existing review to preserve/handle the photo
        $existing = Ulasan::where('wisatawan_id', $wisatawanRecord->id)
            ->where('tempat_wisata_id', $request->tempat_wisata_id)
            ->first();

        // Handle photo upload
        $fotoPath = $existing ? $existing->foto : null;
        if ($request->hasFile('foto')) {
            // Optionally, delete the old photo if it exists to clean storage
            if ($existing && $existing->foto && \Storage::disk('public')->exists($existing->foto)) {
                \Storage::disk('public')->delete($existing->foto);
            }
            $fotoPath = $request->file('foto')->store('images/ulasan', 'public');
        }

        // Create or update review
        Ulasan::updateOrCreate(
            [
                'wisatawan_id' => $wisatawanRecord->id,
                'tempat_wisata_id' => $request->tempat_wisata_id,
            ],
            [
                'rating' => $request->rating,
                'komentar' => $request->komentar,
                'foto' => $fotoPath,
            ]
        );

        // Recalculate average rating for the destination
        $avgRating = Ulasan::where('tempat_wisata_id', $request->tempat_wisata_id)->avg('rating');
        TempatWisata::where('id', $request->tempat_wisata_id)->update([
            'rating_rata_rata' => round($avgRating, 1),
        ]);

        return redirect()->route('wisatawan.detail', $request->tempat_wisata_id)
            ->with('success', 'Ulasan dan rating Anda berhasil dikirim!');
    }

    /**
     * Remove the specified review from storage.
     */
    public function destroy($id)
    {
        $ulasan = Ulasan::findOrFail($id);
        
        $wisatawanRecord = Wisatawan::where('id_user', Auth::id())->first();
        if (!$wisatawanRecord || $ulasan->wisatawan_id !== $wisatawanRecord->id) {
            abort(403, 'Unauthorized action.');
        }

        if ($ulasan->foto && \Storage::disk('public')->exists($ulasan->foto)) {
            \Storage::disk('public')->delete($ulasan->foto);
        }
        
        $tempatWisataId = $ulasan->tempat_wisata_id;
        $ulasan->delete();

        $avgRating = Ulasan::where('tempat_wisata_id', $tempatWisataId)->avg('rating');
        TempatWisata::where('id', $tempatWisataId)->update([
            'rating_rata_rata' => $avgRating ? round($avgRating, 1) : 0,
        ]);

        return redirect()->back()->with('success', 'Ulasan berhasil dihapus secara permanen.');
    }
}
