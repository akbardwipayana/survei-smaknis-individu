<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Pastikan pengguna sudah login.
        if (! Auth::check()) {
            return redirect('/login');
        }

        // Pastikan role pengguna sesuai dengan role yang diizinkan.
        if (! in_array(Auth::user()->role, $roles, true)) {
            abort(403, 'Tidak punya akses.');
        }

        return $next($request);
    }
}