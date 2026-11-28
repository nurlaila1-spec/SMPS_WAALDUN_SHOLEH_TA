<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class KepalaSekolahPengaturanAkunController extends Controller
{
    /**
     * Menampilkan halaman pengaturan akun.
     */
    public function index(): View
    {
        $user = Auth::user();

        return view('kepala-sekolah.pengaturan-akun', compact(
            'user'
        ));
    }

    /**
     * Memperbarui password akun Kepala Sekolah.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ], [
            'current_password.required' =>
                'Password lama wajib diisi.',

            'current_password.current_password' =>
                'Password lama yang kamu masukkan tidak sesuai.',

            'password.required' =>
                'Password baru wajib diisi.',

            'password.confirmed' =>
                'Konfirmasi password baru tidak sama.',

            'password.min' =>
                'Password baru minimal 8 karakter.',
        ]);

        $user = Auth::user();

        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()
            ->route('kepala-sekolah.pengaturan-akun')
            ->with('success', 'Password akun berhasil diperbarui.');
    }
}