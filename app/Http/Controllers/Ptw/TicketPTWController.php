<?php

namespace App\Http\Controllers\Ptw;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TempatWisata;
use App\Models\TiketTempatWisata;
use App\Support\MediaUrl;

class TicketPTWController extends Controller {
    
    /**
     * Display a listing of tickets for a specific property.
     */
    public function index(Request $request, $id) {
        $user = Auth::user();
        $ptw = $user->pemilikTempatWisata;

        $property = TempatWisata::where('id', $id)->where('pemilik_id', $ptw->id)->firstOrFail();
        $query = $property->tikets(); 

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nama_tiket', 'like', "%{$search}%");
        }

        $tickets = $query->get();

        return view('ptw.tickets.index', compact('user', 'ptw', 'property', 'tickets'));
    }

    /**
     * Show form for adding a new ticket.
     */
    public function create($id) {
        $user = Auth::user();
        $ptw = $user->pemilikTempatWisata;
        $property = TempatWisata::where('id', $id)->where('pemilik_id', $ptw->id)->firstOrFail();

        return view('ptw.tickets.add', compact('user', 'ptw', 'property'));
    }

    /**
     * Store a new ticket.
     */
    public function store(Request $request, $id) {
        $request->validate([
            'nama_tiket'    => 'required|string|max:255',
            'kategori'      => 'required|string|max:255',
            'harga'         => 'required|numeric|min:0',
            'harga_weekend' => 'nullable|numeric|min:0',
            'jumlah'        => 'required|integer|min:0',
            'deskripsi'     => 'required|string',
            'foto_tiket'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_active'     => 'nullable|boolean',
            'status_aktif'  => 'nullable|boolean',
        ]);

        $path = null;
        if ($request->hasFile('foto_tiket')) {
            $path = MediaUrl::storePublicFile($request->file('foto_tiket'), 'images/tickets');
        }

        TiketTempatWisata::create([
            'tempat_wisata_id' => $id,
            'nama_tiket'       => $request->nama_tiket,
            'kategori'         => $request->kategori,
            'harga'            => $request->harga,
            'harga_weekend'    => $request->harga_weekend ?: null,
            'jumlah'           => $request->jumlah,
            'deskripsi'        => $request->deskripsi,
            'is_active'        => $request->boolean('is_active', true),
            'status_aktif'     => $request->boolean('status_aktif', true),
            'foto_tiket'       => $path,
        ]);

        return redirect()->route('properties.ptw.tickets', $id)->with('success', 'Paket tiket berhasil ditambahkan!');
    }

    /**
     * Show form for editing a ticket.
     */
    public function edit($id) {
        $ticket = TiketTempatWisata::with('tempatWisata')->findOrFail($id);
        $user = Auth::user();
        $ptw = $user->pemilikTempatWisata;

        if ($ticket->tempatWisata->pemilik_id !== $ptw->id) {
            abort(403);
        }

        $property = $ticket->tempatWisata;
        return view('ptw.tickets.edit', compact('user', 'ptw', 'property', 'ticket'));
    }

    /**
     * Update a ticket.
     */
    public function update(Request $request, $id) {
        $ticket = TiketTempatWisata::findOrFail($id);
        $user = Auth::user();
        $ptw = $user->pemilikTempatWisata;

        if ($ticket->tempatWisata->pemilik_id !== $ptw->id) {
            abort(403);
        }

        $request->validate([
            'nama_tiket'    => 'required|string|max:255',
            'kategori'      => 'required|string|max:255',
            'harga'         => 'required|numeric|min:0',
            'harga_weekend' => 'nullable|numeric|min:0',
            'jumlah'        => 'required|integer|min:0',
            'deskripsi'     => 'required|string',
            'foto_tiket'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_active'     => 'nullable|boolean',
            'status_aktif'  => 'nullable|boolean',
        ]);

        $data = [
            'nama_tiket'    => $request->nama_tiket,
            'kategori'      => $request->kategori,
            'harga'         => $request->harga,
            'harga_weekend' => $request->harga_weekend ?: null,
            'jumlah'        => $request->jumlah,
            'deskripsi'     => $request->deskripsi,
            'is_active'     => $request->boolean('is_active', false),
            'status_aktif'  => $request->boolean('status_aktif', false),
        ];

        if ($request->hasFile('foto_tiket')) {
            if ($ticket->foto_tiket) {
                MediaUrl::deletePublicFile($ticket->foto_tiket, ['images/tickets']);
            }
            $data['foto_tiket'] = MediaUrl::storePublicFile($request->file('foto_tiket'), 'images/tickets');
        }

        $ticket->update($data);

        return redirect()->route('properties.ptw.tickets', $ticket->tempat_wisata_id)->with('success', 'Paket tiket berhasil diperbarui!');
    }

    /**
     * Remove a ticket.
     */
    public function destroy($id) {
        $ticket = TiketTempatWisata::findOrFail($id);
        $user = Auth::user();
        $ptw = $user->pemilikTempatWisata;

        if ($ticket->tempatWisata->pemilik_id !== $ptw->id) {
            abort(403);
        }

        if ($ticket->foto_tiket) {
            MediaUrl::deletePublicFile($ticket->foto_tiket, ['images/tickets']);
        }

        $propertyId = $ticket->tempat_wisata_id;
        $ticket->delete();

        return redirect()->route('properties.ptw.tickets', $propertyId)->with('success', 'Paket tiket berhasil dihapus.');
    }
}