<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Pastikan pengguna sudah login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // 2. Jika role pengguna cocok dengan yang diizinkan rute, silakan masuk
        if (Auth::user()->role === $role) {
            return $next($request);
        }

        // 3. JIKA ROLE TIDAK COCOK, TENDANG KE HALAMAN MEREKA MASING-MASING!
        $roleUser = Auth::user()->role;
        
        if ($roleUser === 'super_admin') {
            return redirect('/super-admin/dasbor')->with('error', 'Akses ditolak!');
        } elseif ($roleUser === 'admin_bidang') {
            return redirect('/admin-bidang/dasbor')->with('error', 'Akses ditolak!');
        } elseif ($roleUser === 'petugas_lapangan') {
            return redirect('/petugas-lapangan/tugas-lapangan')->with('error', 'Akses ditolak!');
        } else {
            // Default untuk warga pelapor
            return redirect('/pelapor/riwayat')->with('error', 'Akses ditolak! Anda tidak memiliki izin.');
        }
    }
}
