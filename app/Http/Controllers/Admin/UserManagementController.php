<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    /**
     * Display a filterable list of all platform users.
     */
    public function index(Request $request)
    {
        $role   = $request->query('role', null);
        $search = $request->query('search', null);

        $query = User::query()->orderBy('created_at', 'desc');

        if ($role && in_array($role, ['wisatawan', 'admin', 'pemilik'])) {
            if ($role === 'pemilik') {
                $query->whereIn('role', ['ptw', 'pemilik']);
            } else {
                $query->where('role', $role);
            }
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users', 'role', 'search'));
    }

    /**
     * Block / suspend a user account with a mandatory reason.
     */
    public function blockUser(Request $request, $id)
    {
        $request->validate([
            'alasan_pemblokiran' => 'required|string|min:10',
        ], [
            'alasan_pemblokiran.required' => 'Alasan pemblokiran wajib diisi.',
            'alasan_pemblokiran.min'      => 'Alasan minimal 10 karakter.',
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'status'              => 'suspended',
            'alasan_pemblokiran'  => $request->alasan_pemblokiran,
        ]);

        return back()->with('success', 'Akun "' . $user->name . '" telah ditangguhkan.');
    }

    /**
     * Lift a suspension and restore the user to active status.
     */
    public function unblockUser($id)
    {
        $user = User::where('id_user', $id)->firstOrFail();
        $user->status = 'aktif';
        $user->alasan_pemblokiran = null;
        $user->save();

        return back()->with('success', "Akun \"{$user->name}\" telah dipulihkan.");
    }
/**
     * Show user detail page.
     */
    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.show', compact('user'));
    }
}

