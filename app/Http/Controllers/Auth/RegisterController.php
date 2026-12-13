<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wisatawan;
use App\Models\PemilikTempatWisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'string', 'in:wisatawan,pemilik'],
        ]);

        try {
            DB::beginTransaction();

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
            ]);

            if ($request->role === 'wisatawan') {
                Wisatawan::create([
                    'id_user' => $user->id_user,
                ]);
            } else if ($request->role === 'pemilik') {
                PemilikTempatWisata::create([
                    'id_user' => $user->id_user,
                    'status_akun' => 'pending', // Default status based on migration
                    'nama_organisasi' => '-', // Default value since it's required in migration
                    'alamat_bisnis' => '-', // Default value since it's required in migration
                ]);
            }

            DB::commit();

            Auth::login($user);

            if ($user->role === 'wisatawan') {
                return redirect()->route('home');
            }

            return redirect()->route('dashboard.ptw');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Registration failed. Please try again. ' . $e->getMessage()])->withInput();
        }
    }
}
