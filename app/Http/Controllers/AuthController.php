<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'identity' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'identity.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $identity = $request->input('identity');

        $field = filter_var($identity, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'username';

        $credentials = [
            $field => $identity,
            'password' => $request->input('password'),
        ];

        if (!Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            throw ValidationException::withMessages([
                'identity' => 'Username, email, atau password tidak sesuai.',
            ]);
        }

        $request->session()->regenerate();

        return $this->redirectByRole();
    }

    private function redirectByRole(): RedirectResponse
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $role = strtolower(trim($user->role));

        switch ($role) {
            case 'guru':
                return redirect()->route('guru.dashboard');

            case 'kepala tu':
                return redirect()->route('admin-tu.dashboard');

            case 'kepala sekolah':
                return redirect()->route('kepala-sekolah.dashboard');

            default:
                Auth::logout();

                abort(
                    403,
                    'Peran akun tidak dikenali. Silakan hubungi administrator.'
                );
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Kamu berhasil keluar dari sistem.');
    }
}