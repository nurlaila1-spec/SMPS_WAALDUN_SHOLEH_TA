<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminTUProfilController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return view('admin-tu.profil', compact('user'));
    }
}