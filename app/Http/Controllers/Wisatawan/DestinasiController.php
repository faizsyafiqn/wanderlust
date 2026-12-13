<?php

namespace App\Http\Controllers\Wisatawan;

use App\Http\Controllers\Controller;
use App\Models\TempatWisata;
use Barryvdh\DomPDF\Facade\Pdf;

class DestinasiController extends Controller
{
    /**
     * Show all destinations.
     */
    public function index()
    {
        $destinasi = TempatWisata::where('status', 'approved')->paginate(12);
        return view('wisatawan.destinasi.index', compact('destinasi'));
    }

    /**
     * Show the destination detail page.
     */
    public function show($id)
    {
        // Hanya tampilkan jika statusnya 'approved'
        // Hanya muat tiket yang aktif (status_aktif = 1) agar tiket nonaktif tidak muncul
        $wisata = TempatWisata::with([
            'fotos' => fn($q) => $q->orderBy('urutan'),
            'tikets' => fn($q) => $q->where('status_aktif', 1),
            'ulasans.wisatawan.user',
        ])->where('id', $id)->where('status', 'approved')->firstOrFail();
        return view('wisatawan.detail', compact('wisata'));
    }

    /**
     * Generate and download a PDF info sheet for a destination.
     */
    public function downloadPdf($id)
    {
        $wisata = TempatWisata::with(['tikets' => fn($q) => $q->where('status_aktif', 1)])
            ->where('id', $id)
            ->where('status', 'approved')
            ->firstOrFail();

        $pdf = Pdf::loadView('wisatawan.destination-pdf', compact('wisata'));

        $pdf->setPaper('A4', 'portrait');

        $filename = 'Wanderlust-' . preg_replace('/[^A-Za-z0-9\-]/', '-', $wisata->nama_tempat) . '.pdf';

        return $pdf->download($filename);
    }
}