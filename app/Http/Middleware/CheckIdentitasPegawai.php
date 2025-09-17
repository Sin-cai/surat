<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\pegawaai;
use Illuminate\Support\Facades\Auth;

class CheckIdentitasPegawai
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login
        if (Auth::check()) {
            // Cek apakah identitas pegawai sudah ada
            $pegawai = pegawaai::where('users_id', Auth::id())->first();
            if (!$pegawai) {
                // Jika belum, arahkan ke halaman form identitas
                return redirect()->route('identitas.form');
            }
        }
        return $next($request);
    }
}
