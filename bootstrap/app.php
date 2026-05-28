<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            // Middleware lama Anda (tetap dipertahankan agar aman)
            'super_admin'      => \App\Http\Middleware\SetelSuperAdmin::class,
            'admin_bidang'     => \App\Http\Middleware\SetelAdminBidang::class,
            'petugas_lapangan' => \App\Http\Middleware\SetelPetugas::class,
            
            // SATPAM PINTAR BARU KITA (Tambahkan di bawah sini)
            'role'             => \App\Http\Middleware\CekRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();