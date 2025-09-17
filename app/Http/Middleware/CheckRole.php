<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // Jika pengguna belum memiliki role yang diatur, redirect ke halaman pemilihan role
        if (!$user || !$user->role) {
            return redirect()->route('pilih_jabatan');
        }

        return $next($request);
    }

    
}
