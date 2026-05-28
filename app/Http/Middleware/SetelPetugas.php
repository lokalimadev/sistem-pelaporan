<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class SetelPetugas
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->role === 'petugas_lapangan') {
            return $next($request);
        }

        return redirect()->route('masuk')->withErrors(['email' => 'Akses ditolak! Anda bukan Petugas Lapangan.']);
    }
}
