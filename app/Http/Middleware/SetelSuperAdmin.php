<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class SetelSuperAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Jika sudah login dan rolenya adalah super_admin, izinkan lewat
        if (Auth::check() && Auth::user()->role === 'super_admin') {
            return $next($request);
        }

        // Jika bandel, tendang kembali ke halaman masuk dengan pesan error
        return redirect()->route('masuk')->withErrors(['email' => 'Akses ditolak! Anda bukan Super Admin.']);
    }
}
