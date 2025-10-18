<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function index()
    {
        $user = Auth::user();
        return view('admin.profile.index', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user();
        return view('admin.profile.password.edit', compact('user'));
    }

    // TAMBAHKAN METHOD INI - Untuk tampilan ubah password
    public function editPassword()
    {
        $user = Auth::user();
        return view('admin.profile.password.edit', compact('user'));
    }

    // UPDATE DATA PROFIL
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    // UPDATE PASSWORD - SUDAH ADA, TAPI PASTIKAN METHODNYA PUT
    
    public function updatePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required', // PAKAI old_password
            'new_password' => 'required|min:8|confirmed',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // CEK PASSWORD LAMA
        if (!Hash::check($request->old_password, $user->password)) {
            return back()->withErrors(['old_password' => 'Password lama tidak sesuai!']);
        }

        // CEK JIKA PASSWORD BARU SAMA DENGAN PASSWORD LAMA
        if (Hash::check($request->new_password, $user->password)) {
            return back()->withErrors(['new_password' => 'Password baru tidak boleh sama dengan password lama!']);
        }

        // UPDATE PASSWORD
        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        // LOGOUT DAN REDIRECT KE LOGIN
        Auth::logout();
        
        return redirect('/login')->with('success', 'Password berhasil diubah! Silakan login kembali.');
    }
}