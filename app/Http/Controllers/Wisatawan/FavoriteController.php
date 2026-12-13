<?php
namespace App\Http\Controllers\Wisatawan;

use App\Http\Controllers\Controller;
use App\Models\Bookmark;
use App\Models\TempatWisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class FavoriteController extends Controller
{
    // Display user's favorited destinations
    public function index()
    {
        $wisatawanRecord = \App\Models\Wisatawan::where('id_user', Auth::id())->first();
        $wisatawanId = $wisatawanRecord ? $wisatawanRecord->id : Auth::id();
        
        $bookmarks = Bookmark::with('tempatWisata')
            ->where('wisatawan_id', $wisatawanId)
            ->get();
        return view('wisatawan.favorit', compact('bookmarks'));
    }

    // Toggle favorite status for a destination
    public function toggle($idTempat)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $wisatawanRecord = \App\Models\Wisatawan::where('id_user', Auth::id())->first();
        $wisatawanId = $wisatawanRecord ? $wisatawanRecord->id : Auth::id();
        
        $bookmark = Bookmark::where('wisatawan_id', $wisatawanId)
            ->where('tempat_wisata_id', $idTempat)
            ->first();
        if ($bookmark) {
            $bookmark->delete();
            return redirect()->back()->with('success', 'Destinasi dihapus dari favorit.');
        } else {
            Bookmark::create([
                'wisatawan_id' => $wisatawanId,
                'tempat_wisata_id' => $idTempat,
                // tanggal_simpan will be set automatically by DB default if defined
            ]);
            return redirect()->back()->with('success', 'Destinasi berhasil ditambahkan ke favorit!');
        }
    }
}
?>
