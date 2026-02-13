<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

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
        $request->authenticate();
        $request->session()->regenerate();

        $user = Auth::user();

        // Hanya role 'user' yang perlu dicek statusnya
        if ($user->role === 'user' && $user->status !== 'aktif') {
            Auth::logout();
            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda belum aktif. Silakan tunggu verifikasi dari Admin.',
            ]);
        }

        // Arahkan berdasarkan role
        return match ($user->role) {
            'admin' => redirect()->route('pengumuman.index'),
            'user' => redirect()->route('pengumuman.index'),
            default => redirect('/'), // fallback jika role tidak dikenal
        };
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
