<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class GuruProfileController extends Controller
{
    // Menampilkan halaman profil Guru
    public function index()
    {
        $guru = Auth::user();

        abort_unless($guru->role === 'guru', 403);

        return view('guru.profile', compact('guru'));
    }
}