@php
    $user = Auth::user();
    $role = $user->role ?? 'user';
    $roleLabel = [
        'super_admin' => 'Super Admin',
        'admin_bidang' => 'Admin Bidang',
        'petugas_lapangan' => 'Petugas Lapangan',
        'user' => 'Pelapor',
    ][$role] ?? 'Pengguna';

    $theme = [
        'super_admin' => [
            'accent' => '#3b82f6', // Modern Slate Blue
            'accentSoft' => '#f1f5f9',
            'accentText' => '#1e40af',
            'hero' => 'from-slate-900 to-slate-800',
            'shadow' => 'shadow-sm',
        ],
        'admin_bidang' => [
            'accent' => '#6366f1', // Indigo
            'accentSoft' => '#f5f3ff',
            'accentText' => '#4338ca',
            'hero' => 'from-indigo-950 to-indigo-900',
            'shadow' => 'shadow-sm',
        ],
        'petugas_lapangan' => [
            'accent' => '#0f766e', // Teal
            'accentSoft' => '#f0fdfa',
            'accentText' => '#115e59',
            'hero' => 'from-teal-950 to-teal-900',
            'shadow' => 'shadow-sm',
        ],
    ][$role] ?? [
        'accent' => '#3b82f6',
        'accentSoft' => '#f1f5f9',
        'accentText' => '#1e40af',
        'hero' => 'from-slate-900 to-slate-800',
        'shadow' => 'shadow-sm',
    ];

    $menus = [
        'super_admin' => [
            ['label' => 'Dashboard', 'icon' => 'home', 'href' => route('super-admin.dasbor'), 'active' => 'super-admin/dasbor'],
            ['label' => 'Daftar Laporan ', 'icon' => 'inbox', 'href' => route('super-admin.laporan.daftar'), 'active' => 'super-admin/laporan*', 'badge' => \App\Models\Laporan::where('status', 'menunggu_validasi')->count()],
            ['label' => 'Manajemen Bidang', 'icon' => 'building', 'href' => route('super-admin.bidang.indeks'), 'active' => 'super-admin/bidang*'],
            ['label' => 'Manajemen Petugas', 'icon' => 'users', 'href' => route('super-admin.petugas.indeks'), 'active' => 'super-admin/petugas*'],
            ['label' => 'Manajemen User', 'icon' => 'user-cog', 'href' => route('super-admin.user.indeks'), 'active' => 'super-admin/user-pelapor*'],
            ['label' => 'Peta Sebaran', 'icon' => 'map-pin', 'href' => route('super-admin.peta.indeks'), 'active' => 'super-admin/peta-persebaran*'],
            ['label' => 'Statistik & Analitik', 'icon' => 'chart', 'href' => route('super-admin.statistik.indeks'), 'active' => 'super-admin/statistik-analitik*'],
            ['label' => 'Survei Kepuasan', 'icon' => 'clipboard', 'href' => route('super-admin.survei.indeks'), 'active' => 'super-admin/survei-kepuasan*', 'badge' => \App\Models\Survei::count()],
            ['label' => 'Laporan Bulanan', 'icon' => 'calendar', 'href' => route('super-admin.rekap.indeks'), 'active' => 'super-admin/rekap-laporan*'],
            ['label' => 'Pengaturan Profil', 'icon' => 'cog', 'href' => route('profil.edit'), 'active' => 'profil/edit*'],
        ],
        'admin_bidang' => [
            ['label' => 'Dashboard', 'icon' => 'chart-bar', 'href' => route('admin-bidang.dasbor'), 'active' => 'admin-bidang/dasbor*'],
            ['label' => 'Laporan Masuk', 'icon' => 'download', 'href' => route('admin-bidang.laporan.masuk'), 'active' => 'admin-bidang/laporan-masuk*'],
            ['label' => 'Penugasan Petugas', 'icon' => 'user-check', 'href' => route('admin-bidang.penugasan.indeks'), 'active' => 'admin-bidang/penugasan-petugas*'],
            ['label' => 'Riwayat Laporan', 'icon' => 'archive', 'href' => route('admin-bidang.riwayat.indeks'), 'active' => 'admin-bidang/riwayat-laporan*'],
            ['label' => 'Pengaturan Profil', 'icon' => 'settings', 'href' => route('profil.edit'), 'active' => 'profil*'],
        ],
        'petugas_lapangan' => [
            ['label' => 'Dashboard Taks', 'icon' => 'home', 'href' => route('petugas-lapangan.dasbor'), 'active' => 'petugas-lapangan/dasbor'],
            ['label' => 'Tugas Lapangan', 'icon' => 'briefcase', 'href' => route('petugas-lapangan.tugas.indeks'), 'active' => 'petugas-lapangan/tugas-lapangan*'],

            ['label' => 'Riwayat Kerja', 'icon' => 'history', 'href' => route('petugas-lapangan.riwayat.indeks'), 'active' => 'petugas-lapangan/riwayat-kerja*'],
            ['label' => 'Profil Saya', 'icon' => 'user', 'href' => route('profil.edit'), 'active' => 'profil*'],
        ],
    ][$role] ?? [
        ['label' => 'Profil', 'icon' => 'user', 'href' => route('profil.edit'), 'active' => 'profil*'],
    ];

    $initials = collect(explode(' ', $user->name ?? 'SP'))->filter()->take(2)->map(fn ($part) => strtoupper(substr($part, 0, 1)))->join('');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPP DISHUB - @yield('internal_title', $roleLabel)</title>

    <!-- PWA Manifest -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#0f172a">
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">


    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])

    <style>
        :root {
            --sipp-accent: {{ $theme['accent'] }};
            --sipp-accent-soft: {{ $theme['accentSoft'] }};
            --sipp-accent-text: {{ $theme['accentText'] }};
            --sipp-accent-rgb: {{ sscanf($theme['accent'], "#%02x%02x%02x")[0] }}, {{ sscanf($theme['accent'], "#%02x%02x%02x")[1] }}, {{ sscanf($theme['accent'], "#%02x%02x%02x")[2] }};
        }

        body {
            background:
                radial-gradient(circle at 12% 10%, rgba(var(--sipp-accent-rgb), .18), transparent 28%),
                radial-gradient(circle at 86% 18%, rgba(168, 85, 247, .16), transparent 26%),
                linear-gradient(135deg, #eef6ff 0%, #f8fafc 44%, #eff6ff 100%);
            height: 100vh;
            overflow: hidden;
        }

        @keyframes sippFloat {
            0%, 100% { transform: translate3d(0, 0, 0); }
            50% { transform: translate3d(0, -10px, 0); }
        }

        @keyframes sippGlow {
            0%, 100% { opacity: .35; transform: scale(1); }
            50% { opacity: .7; transform: scale(1.05); }
        }

        @keyframes sippSlideUp {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .sipp-app-shell {
            position: relative;
            isolation: isolate;
        }

        .sipp-app-shell::before,
        .sipp-app-shell::after {
            content: '';
            position: fixed;
            z-index: -1;
            border-radius: 999px;
            filter: blur(18px);
            pointer-events: none;
            animation: sippGlow 8s ease-in-out infinite;
        }

        .sipp-app-shell::before {
            width: 360px;
            height: 360px;
            left: 290px;
            top: -120px;
            background: rgba(var(--sipp-accent-rgb), .24);
        }

        .sipp-app-shell::after {
            width: 300px;
            height: 300px;
            right: -80px;
            bottom: -120px;
            background: rgba(20, 184, 166, .20);
            animation-delay: 1.4s;
        }

        .sipp-sidebar {
            background:
                linear-gradient(180deg, rgba(255,255,255,.92), rgba(255,255,255,.78)),
                radial-gradient(circle at 20% 8%, rgba(var(--sipp-accent-rgb), .16), transparent 35%);
            backdrop-filter: blur(18px);
            box-shadow: 16px 0 40px rgba(15, 23, 42, .06);
        }

        .sipp-brand-mark {
            background: linear-gradient(135deg, var(--sipp-accent), #8b5cf6);
            box-shadow: 0 14px 28px rgba(var(--sipp-accent-rgb), .28);
            animation: sippFloat 5s ease-in-out infinite;
        }

        .sipp-main-area {
            background:
                linear-gradient(135deg, rgba(255,255,255,.42), rgba(239,246,255,.55)),
                radial-gradient(circle at 70% 0%, rgba(var(--sipp-accent-rgb), .10), transparent 28%);
        }

        .sipp-topbar {
            background: rgba(255, 255, 255, .82);
            backdrop-filter: blur(18px);
            box-shadow: 0 16px 32px rgba(15, 23, 42, .06);
        }

        .sipp-content-card {
            background: rgba(255, 255, 255, .86);
            backdrop-filter: blur(16px);
            box-shadow: 0 22px 50px rgba(15, 23, 42, .08);
            animation: sippSlideUp .45s ease-out both;
        }

        .sipp-content-card > * {
            animation: sippSlideUp .5s ease-out both;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, rgba(var(--sipp-accent-rgb), .75), rgba(139, 92, 246, .75));
            border-radius: 999px;
        }

        .sidebar-link {
            color: #475569;
            position: relative;
            overflow: hidden;
            transition: all 0.22s ease;
        }

        .sidebar-link:hover {
            background-color: rgba(var(--sipp-accent-rgb), .08);
            color: #0f172a;
            transform: translateX(4px);
            box-shadow: 0 10px 22px rgba(15, 23, 42, .06);
        }

        .sidebar-link-active {
            background: linear-gradient(135deg, var(--sipp-accent), #8b5cf6) !important;
            color: #ffffff !important;
            box-shadow: 0 16px 28px rgba(var(--sipp-accent-rgb), .26);
        }

        .sidebar-link-active .menu-icon-svg {
            stroke: #ffffff !important;
        }

        .sidebar-link-active::after {
            content: '';
            position: absolute;
            right: 12px;
            top: 50%;
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background: #fff;
            transform: translateY(-50%);
            box-shadow: 0 0 0 6px rgba(255, 255, 255, .18);
        }

        .sipp-mobile-link {
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .sipp-mobile-link:hover {
            transform: translateY(-1px);
        }

        .sipp-content-card table tbody tr {
            transition: background-color .18s ease, transform .18s ease;
        }

        .sipp-content-card table tbody tr:hover {
            transform: translateX(2px);
        }

        .sipp-content-card input,
        .sipp-content-card select,
        .sipp-content-card textarea {
            transition: box-shadow .18s ease, border-color .18s ease, background-color .18s ease;
        }

        .sipp-content-card input:focus,
        .sipp-content-card select:focus,
        .sipp-content-card textarea:focus {
            box-shadow: 0 0 0 4px rgba(var(--sipp-accent-rgb), .14) !important;
            border-color: var(--sipp-accent) !important;
        }

        .sipp-content-card button,
        .sipp-content-card a {
            transition: transform .18s ease, box-shadow .18s ease, background-color .18s ease, color .18s ease;
        }

        .sipp-content-card button:hover,
        .sipp-content-card a:hover {
            transform: translateY(-1px);
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>
<body class="h-screen overflow-hidden font-sans antialiased text-slate-900 bg-slate-50">

    <div class="flex h-screen w-full overflow-hidden">
        
        <aside class="hidden h-full w-[280px] shrink-0 border-r border-slate-200/60 bg-slate-50/50 p-5 lg:flex lg:flex-col justify-between">
            <div class="flex flex-col flex-1 min-h-0">
                
                <div class="flex items-center gap-3 pb-6 border-b border-slate-200/60 mb-6">
                    <img src="{{ asset('images/logo-sipp.png') }}" alt="Logo SIPP" class="h-10 w-auto object-contain drop-shadow-sm">
                    <div>
                        <div class="text-base font-bold tracking-tight text-slate-900 leading-none">SIPP PANEL</div>
                        <div class="text-[10px] font-semibold uppercase text-slate-500 mt-1.5 tracking-widest">DISHUB BOJONEGORO</div>
                    </div>
                </div>

                <nav class="custom-scrollbar min-h-0 flex-1 space-y-1 overflow-y-auto pr-1">
                    @foreach($menus as $menu)
                        @php
                            $isActive = request()->is($menu['active']);
                            $badge = $menu['badge'] ?? null;
                        @endphp
                        <a href="{{ $menu['href'] }}" class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-[13px] font-medium transition {{ $isActive ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' : 'text-slate-600 hover:bg-slate-200/50 hover:text-slate-900' }}">
                            <span class="flex items-center gap-3 min-w-0">
                                <span class="grid h-5 w-5 place-items-center {{ $isActive ? 'opacity-100' : 'opacity-70' }}">
                                    @switch($menu['icon'])
                                        @case('home')
                                            <svg class="menu-icon-svg h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                                            @break
                                        @case('inbox')
                                            <svg class="menu-icon-svg h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg>
                                            @break
                                        @case('building')
                                            <svg class="menu-icon-svg h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="4" y="2" width="16" height="20" rx="2" ry="2"/><line x1="9" y1="22" x2="9" y2="16"/><line x1="15" y1="22" x2="15" y2="16"/><line x1="9" y1="16" x2="15" y2="16"/><path d="M9 6h1M14 6h1M9 10h1M14 10h1"/></svg>
                                            @break
                                        @case('users')
                                            <svg class="menu-icon-svg h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                            @break
                                        @case('user-cog')
                                            <svg class="menu-icon-svg h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                                            @break
                                        @case('map-pin')
                                            <svg class="menu-icon-svg h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                            @break
                                        @case('chart')
                                            <svg class="menu-icon-svg h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                                            @break
                                        @case('calendar')
                                            <svg class="menu-icon-svg h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                            @break
                                        @case('clock')
                                            <svg class="menu-icon-svg h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                            @break
                                        @case('clipboard')
                                            <svg class="menu-icon-svg h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/></svg>
                                            @break
                                        @case('settings')
                                        @case('user')
                                        @default
                                            <svg class="menu-icon-svg h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                                    @endswitch
                                </span>
                                <span class="truncate tracking-wide font-semibold text-[13px]">{{ $menu['label'] }}</span>
                            </span>

                            @if($badge)
                                <span class="grid min-w-[20px] h-5 place-items-center rounded-full px-1.5 text-[10px] font-bold {{ $isActive ? 'bg-white text-blue-600' : 'bg-blue-100 text-blue-700' }}">
                                    {{ $badge }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="mt-4 rounded-2xl border border-slate-200/60 bg-white p-4 shadow-sm">
                <div class="flex items-center gap-3">
                    @if($user->avatar && file_exists(public_path('storage/avatars/' . $user->avatar)))
                        <img src="{{ asset('storage/avatars/' . $user->avatar) }}" alt="Avatar" class="h-10 w-10 rounded-2xl object-cover shrink-0">
                    @else
                        <div class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl text-xs font-black text-white" style="background: linear-gradient(135deg, var(--sipp-accent), #8b5cf6)">
                            {{ $initials }}
                        </div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <div class="truncate text-xs font-bold text-slate-800 leading-tight">{{ $user->name }}</div>
                        <div class="mt-1 flex items-center gap-1 text-[10px] font-semibold text-slate-500 uppercase tracking-widest">
                            {{ $roleLabel }}
                        </div>
                    </div>
                </div>

                <div class="mt-4">

                    <form action="{{ route('keluar') }}" method="POST">
                        @csrf
                        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-slate-100 px-3 py-2.5 text-[13px] font-medium text-red-600 transition hover:bg-red-50 hover:text-red-700">
                            Keluar Panel
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <main class="flex h-full min-h-0 min-w-0 flex-1 flex-col overflow-hidden bg-slate-50">
            
            <header class="ios-glass border-b border-slate-200/60 px-6 py-4 lg:px-8 z-20">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-widest block text-blue-600 mb-1">Sistem Pelayanan Terintegrasi</span>
                        <h1 class="truncate text-2xl font-bold tracking-tight text-slate-900">@yield('internal_title', $roleLabel . ' Dashboard')</h1>
                    </div>

                    <div class="flex shrink-0 items-center gap-3">
                        <!-- Web Push Header Button -->
                        <button type="button" id="btn-subscribe-push" onclick="subscribePush()" title="Aktifkan Notifikasi HP" class="relative grid h-10 w-10 place-items-center rounded-full bg-slate-100 text-slate-500 transition hover:bg-slate-200 hover:text-blue-600">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8a6 6 0 10-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 20a2 2 0 004 0"/></svg>
                            <span id="push-pulse-dot" class="absolute right-2 top-2 h-2.5 w-2.5 rounded-full bg-red-500 border-2 border-white animate-pulse"></span>
                        </button>

                        <a href="{{ route('profil.edit') }}" class="flex items-center gap-2 rounded-full bg-slate-100 p-1.5 pr-3 transition hover:bg-slate-200">
                            @if($user->avatar && file_exists(public_path('storage/avatars/' . $user->avatar)))
                                <img src="{{ asset('storage/avatars/' . $user->avatar) }}" alt="Avatar" class="h-7 w-7 rounded-full object-cover shrink-0">
                            @else
                                <div class="grid h-7 w-7 place-items-center rounded-full text-[10px] font-bold text-white bg-blue-600">
                                    {{ $initials }}
                                </div>
                            @endif
                            <span class="hidden text-[13px] font-medium text-slate-700 md:block max-w-[120px] truncate">{{ $user->name }}</span>
                        </a>
                    </div>
                </div>

                <div class="custom-scrollbar mt-4 flex gap-2 overflow-x-auto pb-1 lg:hidden">
                    @foreach($menus as $menu)
                        @php $isActive = request()->is($menu['active']); @endphp
                        <a href="{{ $menu['href'] }}" class="flex shrink-0 items-center gap-2 rounded-full px-4 py-2 text-[13px] font-medium transition {{ $isActive ? 'bg-blue-600 text-white shadow-md shadow-blue-500/20' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">
                            {{ $menu['label'] }}
                        </a>
                    @endforeach
                </div>
            </header>

            <div class="custom-scrollbar min-h-0 flex-1 overflow-y-auto overscroll-contain p-4 sm:p-6 lg:p-8 relative z-10">
                <div class="min-h-full">
                    @yield('internal_content')
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if(session('sukses'))
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{!! session('sukses') !!}', confirmButtonColor: '#0f172a', timer: 3000, timerProgressBar: true });
        @endif

        @if(session('sukses_sandi'))
            Swal.fire({ icon: 'success', title: 'Keamanan Diperbarui', text: '{!! session('sukses_sandi') !!}', confirmButtonColor: '#0f172a', timer: 3000, timerProgressBar: true });
        @endif

        @if(session('error'))
            Swal.fire({ icon: 'error', title: 'Akses Ditolak!', text: '{!! session('error') !!}', confirmButtonColor: '#ef4444' });
        @endif
    </script>
    <script>
        const VAPID_PUBLIC_KEY = "{{ env('VAPID_PUBLIC_KEY') }}";

        // URL Base64 to Uint8Array helper for VAPID
        function urlBase64ToUint8Array(base64String) {
            const padding = '='.repeat((4 - base64String.length % 4) % 4);
            const base64 = (base64String + padding)
                .replace(/\-/g, '+')
                .replace(/_/g, '/');

            const rawData = window.atob(base64);
            const outputArray = new Uint8Array(rawData.length);

            for (let i = 0; i < rawData.length; ++i) {
                outputArray[i] = rawData.charCodeAt(i);
            }
            return outputArray;
        }

        if ('serviceWorker' in navigator && 'PushManager' in window) {
            // Register Service Worker
            navigator.serviceWorker.register('/sw.js').then(function(registration) {
                console.log('Service Worker Registered');
                
                // Cek status izin notifikasi
                if (Notification.permission === 'granted') {
                    const pulseDot = document.getElementById('push-pulse-dot');
                    if (pulseDot) {
                        pulseDot.classList.add('hidden');
                    }
                }
            }).catch(function(err) {
                console.error('Service Worker Error', err);
            });
        }

        async function subscribePush() {
            try {
                const permission = await Notification.requestPermission();
                if (permission !== 'granted') {
                    alert('Izin notifikasi ditolak oleh Anda.');
                    return;
                }

                const registration = await navigator.serviceWorker.ready;
                let subscription = await registration.pushManager.getSubscription();

                if (!subscription) {
                    subscription = await registration.pushManager.subscribe({
                        userVisibleOnly: true,
                        applicationServerKey: urlBase64ToUint8Array(VAPID_PUBLIC_KEY)
                    });
                }

                // Kirim subscription ke backend
                const response = await fetch("{{ route('webpush.subscribe') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(subscription)
                });

                if (response.ok) {
                    alert('Notifikasi HP berhasil diaktifkan! Anda akan menerima update otomatis.');
                    const pulseDot = document.getElementById('push-pulse-dot');
                    if (pulseDot) pulseDot.classList.add('hidden');
                } else {
                    console.error('Failed to save subscription on server', await response.text());
                }

            } catch (error) {
                console.error('Error subscribing to push', error);
                alert('Gagal mengaktifkan notifikasi: ' + error.message);
            }
        }
    </script>
</body>
</html>
