<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $name = $user->name ?? 'Nama belum tersedia';

        $initials = collect(explode(' ', trim($name)))
            ->filter()
            ->take(2)
            ->map(function ($word) {
                return strtoupper(substr($word, 0, 1));
            })
            ->implode('');

        $profile = [
            'name' => $name,
            'initials' => $initials ?: 'US',
            'username' => $user->username ?? '-',
            'email' => $user->email ?? '-',
            'role' => $user->role ?? '-',
            'created_at' => $user->created_at
                ? $user->created_at->translatedFormat('d F Y')
                : '-',
        ];

        return view('guru.profil', compact('user', 'profile'));
    }
}