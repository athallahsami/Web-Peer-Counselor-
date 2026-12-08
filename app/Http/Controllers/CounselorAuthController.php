<?php

namespace App\Http\Controllers;

use Database\Seeders\PeerCounselorSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Mengelola login dan logout untuk Peer Counselor.
 */
class CounselorAuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::guard('konselor')->check()) {
            return redirect()->route('konselor.dashboard');
        }

        return view('counselor.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'identity' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'identity.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $identity = trim($credentials['identity']);
        $isEmail = filter_var($identity, FILTER_VALIDATE_EMAIL) !== false;
        $field = $isEmail ? 'email' : 'username';

        $allowedAdmin = $isEmail
            ? strcasecmp($identity, PeerCounselorSeeder::ADMIN_EMAIL) === 0
            : strcasecmp($identity, PeerCounselorSeeder::ADMIN_USERNAME) === 0;

        if (! $allowedAdmin) {
            return back()
                ->withInput($request->only('identity'))
                ->withErrors(['identity' => 'Akses ditolak. Hanya akun admin terdaftar yang dapat masuk.']);
        }

        $attempt = Auth::guard('konselor')->attempt([
            $field => $identity,
            'password' => $credentials['password'],
        ], $request->boolean('remember'));

        if (! $attempt) {
            return back()
                ->withInput($request->only('identity'))
                ->withErrors(['identity' => 'Username/email atau kata sandi tidak cocok.']);
        }

        $request->session()->regenerate();

        $konselor = Auth::guard('konselor')->user();
        if ($konselor && $konselor->status_aktif === 'offline') {
            $konselor->update(['status_aktif' => 'online']);
        }

        return redirect()->intended(route('konselor.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $konselor = Auth::guard('konselor')->user();
        if ($konselor) {
            $konselor->update(['status_aktif' => 'offline']);
        }

        Auth::guard('konselor')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
