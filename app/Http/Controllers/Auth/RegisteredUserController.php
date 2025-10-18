<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\Wilayah;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Auth\Events\Registered;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $wilayah = Wilayah::all(); // ambil semua wilayah untuk dropdown
        return view('auth.register', compact('wilayah'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
         // Validasi input
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'wilayah_id' => 'required|exists:wilayah,id',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Simpan data user baru
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'wilayah_id' => $request->wilayah_id,
            'role' => 'admin_wilayah', // role default
            'is_approved' => false, // nunggu persetujuan
        ]);

        return redirect()->route('login')->with('status', 'Registrasi berhasil! Tunggu persetujuan dari admin provinsi sebelum login.');
    }
}
