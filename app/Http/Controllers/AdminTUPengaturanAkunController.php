<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminTUPengaturanAkunController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return view('admin-tu.pengaturan-akun', compact('user'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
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
            'current_password.required' => 'Password lama wajib diisi.',
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        $user = $request->user();

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()
            ->route('admin-tu.pengaturan-akun')
            ->with('success', 'Password akun berhasil diperbarui.');
    }
}