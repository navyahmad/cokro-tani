<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Cache;



class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
   public function store(LoginRequest $request): RedirectResponse
{
    $ip = $request->ip();
    $attemptKey = 'login_attempts_' . $ip;
    $lockKey = 'login_lock_' . $ip;

    // Jika masih dalam masa cooldown
    if (Cache::has($lockKey)) {
        $remaining = Cache::get($lockKey) - now()->timestamp;
        if ($remaining > 0) {
            $remaining = ceil($remaining);
            return back()->with('error', "LOCKDOWN:$remaining");
        }
    }

    try {
    $request->authenticate();
} catch (\Throwable $th) {
    // Ambil jumlah percobaan sebelumnya, default 0
    $attempts = Cache::get($attemptKey, 0) + 1;
    Cache::put($attemptKey, $attempts, now()->addMinutes(10));

    // Tentukan lama cooldown
    $cooldown = 0;
    if ($attempts >= 5) $cooldown = 15;
    elseif ($attempts == 4) $cooldown = 10;
    elseif ($attempts == 3) $cooldown = 5;

    if ($cooldown > 0) {
        Cache::put($lockKey, now()->addSeconds($cooldown)->timestamp, now()->addSeconds($cooldown));
    }

    return back()->with('error', $cooldown > 0 ? "LOCKDOWN:$cooldown" : "FAILED:$attempts");
}


    Cache::forget($attemptKey);
    Cache::forget($lockKey);

    $user = Auth::user();

    if (!$user->is_approved && $user->role !== 'admin_provinsi') {
        Auth::logout();
        return redirect()->route('login')->with('error', 'UNVERIFIED');
    }

    $request->session()->regenerate();

    if ($user->role === 'admin_provinsi') {
        return redirect()->intended(route('admin.dashboard'));
    } elseif ($user->role === 'admin_wilayah') {
        return redirect()->intended(route('home'));
    } else {
        return redirect()->intended(route('user.dashboard'));
    }
}



    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
