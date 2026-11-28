<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KepalaSekolahProfilController extends Controller
{
    /**
     * Menampilkan profil Kepala Sekolah.
     */
    public function index(): View
    {
        $user = Auth::user();

        $initials = collect(explode(' ', $user->name ?? 'Kepala Sekolah'))
            ->filter()
            ->take(2)
            ->map(fn ($word) => strtoupper(substr($word, 0, 1)))
            ->implode('');

        $profile = [
            'name' => $user->name,
            'initials' => $initials ?: 'KS',
            'username' => $user->username ?? '-',
            'email' => $user->email ?? '-',
            'role' => $user->role ?? 'Kepala Sekolah',
            'created_at' => $user->created_at
                ? $user->created_at->locale('id')->translatedFormat('d F Y')
                : '-',
        ];

        return view('kepala-sekolah.profil', compact(
            'user',
            'profile'
        ));
    }
}