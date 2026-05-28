@php
    use App\Models\Laporan;
    use App\Models\Survei;

    $totalLaporan    = Laporan::count();
    $laporanProses   = Laporan::where('status', 'proses')->count();
    $laporanSelesai  = Laporan::where('status', 'selesai')->count();
    $rataRating      = Survei::count() > 0 ? number_format(Survei::avg('rating'), 1) : '0.0';

    // Data titik peta (hanya laporan yang ada koordinatnya)
    $petaLaporan = Laporan::whereNotNull('latitude')
        ->whereNotNull('longitude')
        ->latest()
        ->get()
        ->map(fn($l) => [
            'judul'  => $l->judul_laporan,
            'status' => $l->status,
            'lat'    => (float) $l->latitude,
            'lng'    => (float) $l->longitude,
            'alamat' => $l->alamat,
            'tiket'  => $l->nomor_tiket,
        ]);

    // Trending Survei / Komentar (Bintang >= 4, ada komentar, maksimal 5)
    $trendingSurvei = Survei::with('laporan')
        ->whereNotNull('kritik_saran')
        ->where('kritik_saran', '!=', '')
        ->where('rating', '>=', 4)
        ->latest()
        ->take(5)
        ->get();

    $dashboardRoute = route('login');
    if (auth()->check()) {
        $dashboardRoute = match (auth()->user()->role) {
            'super_admin'      => route('super-admin.dasbor'),
            'admin_bidang'     => route('admin-bidang.dasbor'),
            'petugas_lapangan' => route('petugas-lapangan.dasbor'),
            default            => route('pelapor.riwayat'),
        };
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SIPP DISHUB Bojonegoro - Platform pengaduan masyarakat untuk pelaporan kerusakan jalan, rambu lalu lintas, dan fasilitas transportasi di Kabupaten Bojonegoro.">
    <title>SIPP DISHUB Bojonegoro – Sistem Informasi Pengaduan Prasarana</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        /* ===== LIGHT PREMIUM VIBRANT THEME ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --ios-blue:        #007AFF;
            --ios-indigo:      #5856D6;
            --ios-purple:      #AF52DE;
            --ios-pink:        #FF2D55;
            --ios-orange:      #FF9500;
            --ios-yellow:      #FFCC00;
            --ios-green:       #34C759;
            --ios-teal:        #5AC8FA;
            --ios-red:         #FF3B30;
            
            --bg-primary:      #F2F2F7;
            --glass-bg:        rgba(255, 255, 255, 0.7);
            --glass-bg-hover:  rgba(255, 255, 255, 0.9);
            --glass-border:    rgba(255, 255, 255, 0.8);
            --text-primary:    #1C1C1E;
            --text-secondary:  #6C6C70;
            --text-tertiary:   #8E8E93;
            
            --border:          rgba(0,0,0,0.08);
            --shadow-sm:       0 10px 20px rgba(0,0,0,0.04), inset 0 1px 0 rgba(255,255,255,1);
            --shadow-md:       0 20px 40px rgba(0,0,0,0.08), inset 0 1px 0 rgba(255,255,255,1);
            --shadow-lg:       0 30px 60px rgba(0,0,0,0.12), inset 0 1px 0 rgba(255,255,255,1);
            --radius-sm:       10px;
            --radius-md:       16px;
            --radius-lg:       22px;
            --radius-xl:       28px;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
            position: relative;
        }

        /* Animated Premium Light Aurora Background */
        .bg-mesh {
            position: fixed;
            top: -50%; left: -50%; width: 200%; height: 200%;
            z-index: -1;
            background: 
                radial-gradient(circle at 30% 40%, rgba(94, 204, 255, 0.4), transparent 30%),
                radial-gradient(circle at 70% 60%, rgba(255, 148, 194, 0.3), transparent 30%),
                radial-gradient(circle at 40% 70%, rgba(142, 255, 203, 0.4), transparent 30%),
                radial-gradient(circle at 60% 40%, rgba(255, 219, 139, 0.3), transparent 30%);
            filter: blur(100px);
            animation: aurora 20s cubic-bezier(0.4, 0, 0.2, 1) infinite alternate;
        }
        @keyframes aurora {
            0% { transform: rotate(0deg) scale(1); }
            50% { transform: rotate(5deg) scale(1.05); }
            100% { transform: rotate(-5deg) scale(1.1); }
        }

        /* ===== TOP INFO BAR ===== */
        .topbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1010;
            height: 36px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
        }
        .topbar-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .topbar-left { display: flex; align-items: center; gap: 18px; }
        .topbar-item {
            display: flex; align-items: center; gap: 6px;
            font-size: 11.5px; color: var(--text-secondary); font-weight: 600; text-decoration: none; transition: 0.2s;
        }
        .topbar-item:hover { color: var(--text-primary); }
        .topbar-divider { width: 1px; height: 14px; background: var(--border); }
        .topbar-right { display: flex; align-items: center; gap: 10px; }
        .topbar-badge {
            padding: 2px 8px; border-radius: 6px; background: rgba(0,0,0,0.05);
            font-size: 10.5px; font-weight: 700; color: var(--text-secondary); letter-spacing: 0.3px;
        }
        .topbar-badge.live {
            background: rgba(52, 199, 89, 0.15); color: #28A745; border: 1px solid rgba(52, 199, 89, 0.3);
            display: flex; align-items: center; gap: 4px;
        }
        .topbar-badge.live::before {
            content: ''; width: 5px; height: 5px; background: #28A745; border-radius: 50%; animation: pulse 2s infinite;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            position: fixed;
            top: 36px; left: 0; right: 0;
            z-index: 1000;
            height: 64px;
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(40px) saturate(200%);
            -webkit-backdrop-filter: blur(40px) saturate(200%);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            transition: 0.3s;
        }
        .navbar-inner {
            max-width: 1200px; margin: 0 auto; padding: 0 20px; width: 100%;
            display: flex; align-items: center; justify-content: space-between; gap: 16px;
        }
        .navbar-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; flex-shrink: 0; }
        .navbar-icon-img {
            width: 44px; height: 44px; object-fit: contain; filter: drop-shadow(0 2px 5px rgba(0,0,0,0.1));
        }
        .nav-brand-group { display: flex; flex-direction: column; justify-content: center; }
        .navbar-brand { font-size: 17px; font-weight: 900; color: var(--text-primary); letter-spacing: -0.3px; line-height: 1.2; }
        .navbar-sub   { font-size: 11px; font-weight: 600; color: var(--text-secondary); }

        /* ===== MAIN NAV MENU ===== */
        .navbar-menu { display: flex; align-items: center; gap: 4px; flex: 1; justify-content: center; }
        .nav-link {
            display: flex; align-items: center; gap: 5px; padding: 8px 14px; border-radius: 20px;
            font-size: 13px; font-weight: 700; color: var(--text-secondary); text-decoration: none; transition: 0.3s;
        }
        .nav-link:hover { background: rgba(0,0,0,0.05); color: var(--text-primary); }
        .nav-link.active { background: rgba(0,122,255,0.1); color: var(--ios-blue); border: 1px solid rgba(0,122,255,0.2); }

        /* Mobile hamburger */
        .navbar-hamburger {
            display: none; flex-direction: column; gap: 5px; cursor: pointer; padding: 8px; border-radius: 8px;
            background: transparent; border: none;
        }
        .navbar-hamburger span {
            display: block; width: 22px; height: 2px; background: var(--text-primary); border-radius: 2px; transition: 0.3s;
        }
        .mobile-menu {
            display: none; position: fixed; top: 100px; left: 0; right: 0;
            background: rgba(255,255,255,0.95); backdrop-filter: blur(30px); border-bottom: 1px solid var(--border);
            z-index: 999; padding: 12px 20px 20px;
        }
        .mobile-menu.open { display: block; }
        .mobile-nav-link {
            display: flex; align-items: center; gap: 10px; padding: 14px 16px; border-radius: var(--radius-md);
            font-size: 15px; font-weight: 700; color: var(--text-primary); text-decoration: none; transition: 0.2s;
        }
        .mobile-nav-link:hover { background: rgba(0,0,0,0.05); }
        .mobile-nav-divider { height: 1px; background: var(--border); margin: 8px 0; }

        .navbar-actions { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
        .btn-nav-ghost {
            padding: 8px 18px; border-radius: 20px; font-size: 14px; font-weight: 700;
            color: var(--text-primary); background: #fff; border: 1px solid var(--border);
            text-decoration: none; transition: 0.3s; box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }
        .btn-nav-ghost:hover { box-shadow: 0 4px 15px rgba(0,0,0,0.08); transform: translateY(-1px); }
        .btn-nav-solid {
            padding: 8px 20px; border-radius: 20px; font-size: 14px; font-weight: 800;
            color: #fff; background: linear-gradient(135deg, var(--ios-blue), #0056CC);
            border: none; cursor: pointer; text-decoration: none; transition: 0.3s;
            box-shadow: 0 4px 15px rgba(0,122,255,0.3);
        }
        .btn-nav-solid:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,122,255,0.4); }

        /* ===== HERO ===== */
        .hero {
            min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center;
            padding: 140px 20px 100px; position: relative; overflow: hidden;
        }
        
        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px 8px 10px;
            background: rgba(0,122,255,0.1); border: 1px solid rgba(0,122,255,0.2);
            border-radius: 30px; font-size: 13px; font-weight: 800; color: #007AFF;
            margin-bottom: 32px; animation: fadeSlideUp .8s cubic-bezier(0.16,1,0.3,1) both;
            backdrop-filter: blur(10px);
        }
        .badge-dot {
            width: 8px; height: 8px; background: var(--ios-green); border-radius: 50%;
            box-shadow: 0 0 0 3px rgba(52,199,89,0.3); animation: pulse 2s ease-in-out infinite;
        }
        @keyframes pulse { 0%, 100% { box-shadow: 0 0 0 3px rgba(52,199,89,0.3); } 50% { box-shadow: 0 0 0 6px rgba(52,199,89,0.1); } }

        .hero-title {
            font-size: clamp(42px, 7vw, 84px); font-weight: 900; letter-spacing: -2px; line-height: 1.1;
            color: var(--text-primary); text-align: center; margin-bottom: 24px;
            animation: fadeSlideUp .8s cubic-bezier(0.16,1,0.3,1) .1s both;
        }
        .hero-title .gradient-text {
            background: linear-gradient(135deg, #007AFF, #5856D6);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
        }

        .hero-desc {
            font-size: 19px; color: var(--text-secondary); text-align: center; max-width: 600px;
            line-height: 1.6; margin-bottom: 48px; font-weight: 500;
            animation: fadeSlideUp .8s cubic-bezier(0.16,1,0.3,1) .2s both;
        }

        .hero-cta-group {
            display: flex; gap: 16px; flex-wrap: wrap; justify-content: center; margin-bottom: 80px;
            animation: fadeSlideUp .8s cubic-bezier(0.16,1,0.3,1) .3s both;
        }
        .btn-primary {
            display: inline-flex; align-items: center; gap: 10px; padding: 16px 32px;
            background: linear-gradient(135deg, var(--ios-blue), #0056CC); color: #fff; border-radius: var(--radius-lg);
            font-size: 16px; font-weight: 800; text-decoration: none; text-transform: uppercase; letter-spacing: 1px;
            box-shadow: 0 10px 30px rgba(0,122,255,0.3);
            transition: 0.3s;
        }
        .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 20px 40px rgba(0,122,255,0.4); }
        .btn-secondary {
            display: inline-flex; align-items: center; gap: 10px; padding: 16px 32px;
            background: #fff; color: var(--text-primary); border-radius: var(--radius-lg);
            font-size: 16px; font-weight: 800; text-decoration: none; border: 1px solid var(--border);
            box-shadow: var(--shadow-sm); transition: 0.3s; backdrop-filter: blur(20px);
        }
        .btn-secondary:hover { transform: translateY(-3px); background: #fdfdfd; box-shadow: var(--shadow-md); border-color: rgba(0,0,0,0.15); }

        /* ===== STATS ROW ===== */
        .stats-row {
            display: flex; gap: 24px; flex-wrap: wrap; justify-content: center;
            animation: fadeSlideUp .8s cubic-bezier(0.16,1,0.3,1) .4s both;
        }
        .stat-pill {
            background: var(--glass-bg); backdrop-filter: blur(40px) saturate(200%); border: 1px solid var(--glass-border);
            border-radius: var(--radius-xl); padding: 24px 32px; text-align: center; min-width: 160px;
            box-shadow: var(--shadow-sm); transition: 0.3s;
        }
        .stat-pill:hover { transform: translateY(-5px); background: var(--glass-bg-hover); box-shadow: var(--shadow-md); }
        .stat-pill-num { font-size: 36px; font-weight: 900; letter-spacing: -1px; }
        .stat-pill-num.blue   { color: var(--ios-blue); }
        .stat-pill-num.orange { color: var(--ios-orange); }
        .stat-pill-num.green  { color: var(--ios-green); }
        .stat-pill-num.purple { color: var(--ios-purple); }
        .stat-pill-label { font-size: 13px; color: var(--text-secondary); font-weight: 700; margin-top: 4px; text-transform: uppercase; letter-spacing: 1px; }

        @keyframes fadeSlideUp { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }

        /* ===== SECTION COMMON ===== */
        section { padding: 100px 20px; position: relative; }
        .section-inner { max-width: 1200px; margin: 0 auto; }
        .section-tag {
            display: inline-flex; align-items: center; gap: 8px; padding: 6px 16px;
            background: rgba(0,122,255,0.1); border: 1px solid rgba(0,122,255,0.2); border-radius: 20px;
            font-size: 12px; font-weight: 800; color: #007AFF; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px;
            backdrop-filter: blur(10px);
        }
        .section-title { font-size: clamp(32px, 5vw, 48px); font-weight: 900; letter-spacing: -1px; color: var(--text-primary); margin-bottom: 16px; text-align: center; }
        .section-desc { font-size: 18px; color: var(--text-secondary); line-height: 1.6; max-width: 600px; text-align: center; margin: 0 auto; }
        .section-header { margin-bottom: 56px; }

        /* ===== QUICK ACTIONS (iOS App Icons) ===== */
        .quick-actions-section { background: rgba(255,255,255,0.4); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); }
        .app-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 20px; }
        .app-icon-card {
            background: var(--glass-bg); border-radius: var(--radius-xl); padding: 24px 16px 20px;
            display: flex; flex-direction: column; align-items: center; gap: 14px; cursor: pointer; text-decoration: none;
            box-shadow: var(--shadow-sm); border: 1px solid var(--glass-border); transition: 0.3s;
            backdrop-filter: blur(40px) saturate(200%);
        }
        .app-icon-card:hover { transform: translateY(-5px) scale(1.03); box-shadow: var(--shadow-lg); background: var(--glass-bg-hover); }
        .app-icon-wrap { width: 68px; height: 68px; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 32px; flex-shrink: 0; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .app-icon-label { font-size: 14px; font-weight: 800; color: var(--text-primary); text-align: center; }
        .app-icon-sub { font-size: 11px; font-weight: 600; color: var(--text-secondary); text-align: center; margin-top: -6px; }
        .bg-blue    { background: linear-gradient(135deg, #0A84FF, #0055CC); }
        .bg-green   { background: linear-gradient(135deg, #34C759, #248A3D); }
        .bg-orange  { background: linear-gradient(135deg, #FF9500, #C65200); }
        .bg-purple  { background: linear-gradient(135deg, #AF52DE, #7A2D9E); }
        .bg-red     { background: linear-gradient(135deg, #FF3B30, #CC0E00); }
        .bg-teal    { background: linear-gradient(135deg, #5AC8FA, #0077A8); }
        .bg-indigo  { background: linear-gradient(135deg, #5856D6, #2D2BAE); }
        .bg-pink    { background: linear-gradient(135deg, #FF2D55, #CF0033); }
        .bg-mint    { background: linear-gradient(135deg, #00C7BE, #007E78); }
        .bg-yellow  { background: linear-gradient(135deg, #FFCC00, #B28900); }

        /* ===== PETA SEBARAN ===== */
        .peta-section { position: relative; z-index: 2; }
        #peta-sebaran { height: 500px; border-radius: var(--radius-xl); overflow: hidden; box-shadow: var(--shadow-md); border: 1px solid var(--border); position: relative; z-index: 0; }
        .peta-legend { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 24px; justify-content: center; }
        .legend-item { display: flex; align-items: center; gap: 8px; padding: 10px 16px; background: #fff; border-radius: 20px; font-size: 13px; font-weight: 700; color: var(--text-primary); border: 1px solid var(--border); box-shadow: 0 4px 10px rgba(0,0,0,0.03); }
        .legend-dot { width: 14px; height: 14px; border-radius: 50%; border: 2px solid #fff; box-shadow: 0 0 5px rgba(0,0,0,0.2); flex-shrink: 0; }
        .peta-counter-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px,1fr)); gap: 16px; margin-bottom: 32px; }
        .peta-counter-card { background: var(--glass-bg); backdrop-filter: blur(20px); border-radius: var(--radius-lg); padding: 20px 24px; display: flex; align-items: center; gap: 16px; border: 1px solid var(--glass-border); box-shadow: var(--shadow-sm); }
        .peta-counter-dot { width: 16px; height: 16px; border-radius: 50%; flex-shrink: 0; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .peta-counter-num { font-size: 26px; font-weight: 900; color: var(--text-primary); }
        .peta-counter-label { font-size: 11px; font-weight: 700; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; }

        /* ===== INFO CARDS ===== */
        .info-section { background: rgba(255,255,255,0.4); border-top: 1px solid var(--border); }
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; }
        .info-card { background: var(--glass-bg); backdrop-filter: blur(40px) saturate(200%); border-radius: var(--radius-xl); padding: 32px; border: 1px solid var(--glass-border); transition: 0.3s; box-shadow: var(--shadow-sm); }
        .info-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); background: var(--glass-bg-hover); }
        .info-card-icon { width: 60px; height: 60px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 28px; margin-bottom: 24px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .info-card-title { font-size: 20px; font-weight: 800; color: var(--text-primary); margin-bottom: 12px; }
        .info-card-desc  { font-size: 15px; font-weight: 500; color: var(--text-secondary); line-height: 1.6; }

        /* ===== STEPS SECTION ===== */
        .steps-section { position: relative; z-index: 1; }
        .steps-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px; }
        .step-card { background: var(--glass-bg); backdrop-filter: blur(40px) saturate(200%); border-radius: var(--radius-xl); padding: 40px 32px 32px; position: relative; border: 1px solid var(--glass-border); box-shadow: var(--shadow-sm); transition: 0.3s; text-align: center; }
        .step-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-lg); background: var(--glass-bg-hover); }
        .step-number { position: absolute; top: -16px; left: 50%; transform: translateX(-50%); width: 40px; height: 40px; background: linear-gradient(135deg, var(--ios-blue), #0056CC); color: #fff; border-radius: 50%; font-size: 16px; font-weight: 900; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 20px rgba(10,132,255,0.3); border: 2px solid #fff; }
        .step-icon { font-size: 42px; margin-bottom: 20px; filter: drop-shadow(0 4px 5px rgba(0,0,0,0.05)); }
        .step-title { font-size: 20px; font-weight: 800; color: var(--text-primary); margin-bottom: 12px; }
        .step-desc  { font-size: 15px; font-weight: 500; color: var(--text-secondary); line-height: 1.6; }

        /* ===== ANNOUNCEMENT BANNER ===== */
        .announcement-section { background: rgba(255,255,255,0.4); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); }
        .announcement-list { display: flex; flex-direction: column; gap: 16px; }
        .announcement-item { background: var(--glass-bg); backdrop-filter: blur(20px); border-radius: var(--radius-lg); padding: 24px; display: flex; align-items: flex-start; gap: 16px; border: 1px solid var(--glass-border); transition: 0.3s; box-shadow: var(--shadow-sm); }
        .announcement-item:hover { background: var(--glass-bg-hover); transform: translateX(10px); box-shadow: var(--shadow-md); }
        .announcement-dot { width: 14px; height: 14px; border-radius: 50%; flex-shrink: 0; margin-top: 4px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .announcement-title { font-size: 17px; font-weight: 800; color: var(--text-primary); margin-bottom: 6px; }
        .announcement-meta  { font-size: 13px; font-weight: 600; color: var(--text-tertiary); }

        /* ===== TESTIMONI / SURVEI ===== */
        .testimoni-section { border-top: 1px solid var(--border); overflow: hidden; }
        .testimoni-container { max-width: 1200px; margin: 0 auto; }
        .testimoni-scroll { display: flex; gap: 24px; overflow-x: auto; padding: 10px 20px 40px; scroll-snap-type: x mandatory; scrollbar-width: none; }
        .testimoni-scroll::-webkit-scrollbar { display: none; }
        .testimoni-card { flex: 0 0 340px; scroll-snap-align: center; background: var(--glass-bg); backdrop-filter: blur(40px) saturate(200%); border-radius: var(--radius-xl); padding: 32px; border: 1px solid var(--glass-border); box-shadow: var(--shadow-sm); transition: 0.3s; display: flex; flex-direction: column; gap: 16px; }
        .testimoni-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-md); background: var(--glass-bg-hover); }
        .testimoni-rating { display: flex; gap: 4px; color: #FFCC00; font-size: 18px; }
        .testimoni-text { font-size: 15px; font-weight: 500; color: var(--text-primary); line-height: 1.6; font-style: italic; flex: 1; }
        .testimoni-author { display: flex; align-items: center; gap: 12px; margin-top: auto; }
        .testimoni-avatar { width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, var(--ios-blue), #0056CC); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 16px; }
        .testimoni-meta { display: flex; flex-direction: column; }
        .testimoni-name { font-size: 14px; font-weight: 800; color: var(--text-primary); }
        .testimoni-date { font-size: 11px; font-weight: 600; color: var(--text-tertiary); }

        /* ===== LARGE CTA ===== */
        .cta-section { padding: 120px 20px; text-align: center; position: relative; overflow: hidden; background: linear-gradient(135deg, #007AFF, #5856D6); color: #fff; }
        .cta-title { font-size: clamp(36px, 5vw, 60px); font-weight: 900; color: #fff; letter-spacing: -2px; margin-bottom: 20px; }
        .cta-desc  { font-size: 20px; font-weight: 500; color: rgba(255,255,255,0.8); margin-bottom: 48px; }
        .cta-btn-group { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; }
        .btn-cta-white { display: inline-flex; align-items: center; gap: 10px; padding: 18px 40px; background: #fff; color: #007AFF; border-radius: var(--radius-lg); font-size: 18px; font-weight: 900; text-transform: uppercase; letter-spacing: 1px; text-decoration: none; box-shadow: 0 20px 40px rgba(0,0,0,0.15); transition: 0.3s; }
        .btn-cta-white:hover { transform: translateY(-5px); box-shadow: 0 25px 50px rgba(0,0,0,0.2); }

        /* ===== FOOTER ===== */
        footer { background: #fff; border-top: 1px solid var(--border); color: var(--text-secondary); padding: 80px 20px 40px; position: relative; z-index: 10; }
        .footer-inner { max-width: 1200px; margin: 0 auto; }
        .footer-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 40px; flex-wrap: wrap; padding-bottom: 40px; border-bottom: 1px solid var(--border); margin-bottom: 32px; }
        .footer-logo { display: flex; align-items: center; gap: 12px; }
        .footer-logo-img { width: 56px; height: 56px; object-fit: contain; }
        .footer-brand { font-size: 20px; font-weight: 900; color: var(--text-primary); }
        .footer-tagline { font-size: 13px; font-weight: 700; color: var(--text-tertiary); margin-top: 4px; text-transform: uppercase; letter-spacing: 1px; }
        .footer-desc { font-size: 15px; font-weight: 500; line-height: 1.7; max-width: 360px; margin-top: 24px; }
        .footer-links-group h4 { font-size: 14px; font-weight: 800; color: var(--text-primary); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px; }
        .footer-links-group a { display: block; font-size: 15px; font-weight: 600; color: var(--text-secondary); text-decoration: none; margin-bottom: 12px; transition: 0.3s; }
        .footer-links-group a:hover { color: var(--primary-accent); padding-left: 5px; }
        .footer-bottom { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; }
        .footer-copy { font-size: 14px; font-weight: 600; }
        .footer-badges { display: flex; gap: 10px; }
        .footer-badge { padding: 6px 12px; background: rgba(0,0,0,0.05); border: 1px solid rgba(0,0,0,0.05); border-radius: 8px; font-size: 12px; font-weight: 700; color: var(--text-secondary); }

        /* ===== SCROLL ANIMATION ===== */
        .reveal { opacity: 0; transform: translateY(40px); transition: opacity .8s cubic-bezier(0.16,1,0.3,1), transform .8s cubic-bezier(0.16,1,0.3,1); }
        .reveal.visible { opacity: 1; transform: translateY(0); }

        /* ===== FLOATING REPORT BUTTON ===== */
        .fab { position: fixed; bottom: 32px; right: 32px; z-index: 900; display: flex; align-items: center; gap: 10px; padding: 18px 28px; background: linear-gradient(135deg, var(--ios-blue), #0056CC); color: #fff; border-radius: 40px; font-size: 16px; font-weight: 800; text-decoration: none; box-shadow: 0 10px 30px rgba(0,122,255,0.4); transition: 0.3s; animation: fabIn .8s cubic-bezier(0.16,1,0.3,1) 1s both; }
        .fab:hover { transform: translateY(-5px) scale(1.05); box-shadow: 0 15px 40px rgba(0,122,255,0.5); }
        @keyframes fabIn { from { opacity: 0; transform: translateY(40px) scale(0.9); } to { opacity: 1; transform: translateY(0) scale(1); } }

        @media (max-width: 900px) {
            .navbar-menu { display: none; }
            .navbar-hamburger { display: flex; }
            .topbar-left .topbar-item:not(:first-child) { display: none; }
            .topbar-divider { display: none; }
            .hero-title { font-size: 48px; }
            .app-grid { grid-template-columns: repeat(3, 1fr); gap: 12px; }
        }
    </style>
</head>
<body>

<div class="bg-mesh"></div>

<!-- ===================== TOP INFO BAR ===================== -->
<div class="topbar" id="topbar">
    <div class="topbar-inner">
        <div class="topbar-left">
            <a href="tel:0356-123456" class="topbar-item"><span>📞</span> (0356) 123-456</a>
            <div class="topbar-divider"></div>
            <a href="mailto:dishub@bojonegorokab.go.id" class="topbar-item"><span>📧</span> dishub@bojonegorokab.go.id</a>
            <div class="topbar-divider"></div>
            <span class="topbar-item"><span>🕐</span> Sen–Jum 08.00–16.00</span>
        </div>
        <div class="topbar-right">
            <span class="topbar-badge live">LIVE</span>
            <span class="topbar-badge">v3.0 Light</span>
        </div>
    </div>
</div>

<!-- ===================== NAVBAR ===================== -->
<nav class="navbar" id="navbar">
    <div class="navbar-inner">
        <a href="{{ route('beranda') }}" class="navbar-logo">
            <img src="{{ asset('images/logo-sipp.png') }}" alt="SIPP Logo" class="navbar-icon-img">
            <div class="nav-brand-group">
                <div class="navbar-brand">SIPP Bojonegoro</div>
                <div class="navbar-sub">Dinas Perhubungan</div>
            </div>
        </a>

        <div class="navbar-menu" id="navbarMenu">
            <a href="#beranda" class="nav-link active">Beranda</a>
            <a href="#layanan" class="nav-link">Layanan</a>
            <a href="#peta-section" class="nav-link">Peta</a>
            <a href="#tentang" class="nav-link">Fitur</a>
            <a href="#cara-kerja" class="nav-link">Panduan</a>
        </div>

        <div class="navbar-actions">
            @if(auth()->check())
                <a href="{{ $dashboardRoute }}" class="btn-nav-solid">📊 Dashboard</a>
            @else
                <a href="{{ route('daftar') }}" class="btn-nav-ghost">Daftar Akun</a>
                <a href="{{ route('login') }}" class="btn-nav-solid">Masuk</a>
            @endif
            <button class="navbar-hamburger" id="hamburgerBtn">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</nav>

<!-- MOBILE MENU -->
<div class="mobile-menu" id="mobileMenu">
    <a href="#beranda" class="mobile-nav-link" onclick="closeMobile()">🏠 Beranda</a>
    <a href="#layanan" class="mobile-nav-link" onclick="closeMobile()">⚡ Layanan</a>
    <a href="#peta-section" class="mobile-nav-link" onclick="closeMobile()">🗺️ Peta Sebaran</a>
    <a href="#tentang" class="mobile-nav-link" onclick="closeMobile()">✨ Fitur Unggulan</a>
    <a href="#cara-kerja" class="mobile-nav-link" onclick="closeMobile()">🎯 Cara Kerja</a>
    <div class="mobile-nav-divider"></div>
    @if(auth()->check())
        <a href="{{ $dashboardRoute }}" class="mobile-nav-link" style="color:var(--ios-blue);font-weight:800;">📊 Buka Dashboard</a>
    @else
        <a href="{{ route('login') }}" class="mobile-nav-link" style="color:var(--ios-blue);font-weight:800;">🔐 Masuk Akun</a>
        <a href="{{ route('daftar') }}" class="mobile-nav-link">✍️ Daftar Baru</a>
    @endif
</div>

<!-- ===================== HERO ===================== -->
<section class="hero" id="beranda">
    <div class="hero-badge">
        <span class="badge-dot"></span>
        Sistem Layanan Terintegrasi Aktif 24/7
    </div>

    <h1 class="hero-title">
        Pelaporan Infrastruktur<br>
        <span class="gradient-text">Lebih Cerdas & Cepat.</span>
    </h1>

    <p class="hero-desc">
        Platform pengaduan masyarakat canggih untuk pelaporan kerusakan jalan, rambu lalu lintas, dan fasilitas transportasi Kabupaten Bojonegoro.
    </p>

    <div class="hero-cta-group">
        <a href="{{ route('lapor.publik') }}" class="btn-primary">
            📝 Buat Laporan Sekarang
        </a>
        <a href="{{ route('lacak-aduan') }}" class="btn-secondary">
            🔍 Lacak Status Laporan
        </a>
    </div>

    <div class="stats-row">
        <div class="stat-pill">
            <div class="stat-pill-num blue">{{ $totalLaporan }}</div>
            <div class="stat-pill-label">Total Laporan</div>
        </div>
        <div class="stat-pill">
            <div class="stat-pill-num orange">{{ $laporanProses }}</div>
            <div class="stat-pill-label">Sedang Diproses</div>
        </div>
        <div class="stat-pill">
            <div class="stat-pill-num green">{{ $laporanSelesai }}</div>
            <div class="stat-pill-label">Selesai Ditangani</div>
        </div>
    </div>
</section>

<!-- ===================== PETA SEBARAN ===================== -->
<section class="peta-section" id="peta-section">
    <div class="section-inner">
        <div class="section-header reveal">
            <div class="section-tag">🗺️ Live Map</div>
            <h2 class="section-title">Peta Sebaran Laporan</h2>
            <p class="section-desc">Peta interaktif resolusi tinggi yang menampilkan lokasi seluruh masalah infrastruktur di Bojonegoro secara real-time.</p>
        </div>

        <div class="peta-counter-grid reveal">
            <div class="peta-counter-card">
                <div class="peta-counter-dot" style="background:#007AFF;"></div>
                <div>
                    <div class="peta-counter-num">{{ $petaLaporan->where('status','proses')->count() }}</div>
                    <div class="peta-counter-label">Sedang Diproses</div>
                </div>
            </div>
            <div class="peta-counter-card">
                <div class="peta-counter-dot" style="background:#34C759;"></div>
                <div>
                    <div class="peta-counter-num">{{ $petaLaporan->where('status','selesai')->count() }}</div>
                    <div class="peta-counter-label">Selesai Ditangani</div>
                </div>
            </div>
            <div class="peta-counter-card">
                <div class="peta-counter-dot" style="background:#FF9500;"></div>
                <div>
                    <div class="peta-counter-num">{{ $petaLaporan->where('status','menunggu_validasi')->count() }}</div>
                    <div class="peta-counter-label">Menunggu Validasi</div>
                </div>
            </div>
            <div class="peta-counter-card">
                <div class="peta-counter-dot" style="background:#8E8E93;"></div>
                <div>
                    <div class="peta-counter-num">{{ $petaLaporan->count() }}</div>
                    <div class="peta-counter-label">Total Terpetakan</div>
                </div>
            </div>
        </div>

        <div id="peta-sebaran" class="reveal"></div>

        <div class="peta-legend reveal">
            <div class="legend-item"><span class="legend-dot" style="background:#007AFF;"></span> Diproses</div>
            <div class="legend-item"><span class="legend-dot" style="background:#34C759;"></span> Selesai</div>
            <div class="legend-item"><span class="legend-dot" style="background:#FF9500;"></span> Menunggu</div>
            <div class="legend-item"><span class="legend-dot" style="background:#FF3B30;"></span> Ditolak</div>
        </div>
    </div>
</section>

<!-- ===================== QUICK ACTIONS ===================== -->
<section class="quick-actions-section" id="layanan">
    <div class="section-inner">
        <div class="section-header reveal">
            <div class="section-tag">⚡ Quick Actions</div>
            <h2 class="section-title">Akses Cepat Layanan</h2>
            <p class="section-desc">Gunakan menu pintar di bawah ini untuk menavigasi seluruh fitur sistem layaknya aplikasi di smartphone Anda.</p>
        </div>

        <div class="app-grid reveal">
            <a href="{{ route('lapor.publik') }}" class="app-icon-card">
                <div class="app-icon-wrap bg-blue">📝</div>
                <div class="app-icon-label">Buat Laporan</div>
                <div class="app-icon-sub">Kirim aduan</div>
            </a>
            <a href="{{ route('lacak-aduan') }}" class="app-icon-card">
                <div class="app-icon-wrap bg-orange">🔍</div>
                <div class="app-icon-label">Lacak Laporan</div>
                <div class="app-icon-sub">Cek progres</div>
            </a>
            @if(auth()->check())
            <a href="{{ $dashboardRoute }}" class="app-icon-card">
                <div class="app-icon-wrap bg-indigo">🏠</div>
                <div class="app-icon-label">Dashboard</div>
                <div class="app-icon-sub">Area privat</div>
            </a>
            @else
            <a href="{{ route('login') }}" class="app-icon-card">
                <div class="app-icon-wrap bg-indigo">🔐</div>
                <div class="app-icon-label">Masuk Akun</div>
                <div class="app-icon-sub">Login portal</div>
            </a>
            <a href="{{ route('daftar') }}" class="app-icon-card">
                <div class="app-icon-wrap bg-green">✍️</div>
                <div class="app-icon-label">Daftar Baru</div>
                <div class="app-icon-sub">Registrasi</div>
            </a>
            @endif
            <a href="#tentang" class="app-icon-card">
                <div class="app-icon-wrap bg-purple">✨</div>
                <div class="app-icon-label">Fitur Utama</div>
                <div class="app-icon-sub">Kenali SIPP</div>
            </a>
            <a href="#cara-kerja" class="app-icon-card">
                <div class="app-icon-wrap bg-pink">🎯</div>
                <div class="app-icon-label">Cara Kerja</div>
                <div class="app-icon-sub">Panduan step</div>
            </a>
        </div>
    </div>
</section>

<!-- ===================== FITUR ===================== -->
<section class="info-section" id="tentang">
    <div class="section-inner">
        <div class="section-header reveal">
            <div class="section-tag">✨ Keunggulan Premium</div>
            <h2 class="section-title">Mengapa SIPP Sangat Canggih?</h2>
            <p class="section-desc">Dibangun dengan arsitektur modern untuk menjamin keamanan, kecepatan, dan kenyamanan Anda dalam melapor.</p>
        </div>

        <div class="info-grid">
            <div class="info-card reveal">
                <div class="info-card-icon bg-blue">⚡</div>
                <div class="info-card-title">Respon Kecepatan Tinggi</div>
                <div class="info-card-desc">Laporan Anda didistribusikan secara real-time ke perangkat tim lapangan DISHUB detik itu juga.</div>
            </div>
            <div class="info-card reveal" style="transition-delay:.1s">
                <div class="info-card-icon bg-green">🗺️</div>
                <div class="info-card-title">Pemetaan Presisi</div>
                <div class="info-card-desc">Dilengkapi geospasial presisi tinggi, memastikan tidak ada lagi masalah petugas tersesat mencari lokasi.</div>
            </div>
            <div class="info-card reveal" style="transition-delay:.2s">
                <div class="info-card-icon bg-purple">🔒</div>
                <div class="info-card-title">Keamanan Enkripsi</div>
                <div class="info-card-desc">Identitas Anda aman bersama kami. Data dikelola dengan enkripsi kelas enterprise untuk privasi penuh.</div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== CARA KERJA ===================== -->
<section class="steps-section" id="cara-kerja">
    <div class="section-inner">
        <div class="section-header reveal">
            <div class="section-tag">🎯 Cara Kerja</div>
            <h2 class="section-title">Proses Transparan 4 Tahap</h2>
        </div>

        <div class="steps-grid">
            <div class="step-card reveal">
                <div class="step-number">1</div>
                <div class="step-icon">📸</div>
                <div class="step-title">Temukan & Foto</div>
                <div class="step-desc">Lihat kerusakan fasilitas? Ambil foto yang jelas sebagai bukti awal laporan Anda.</div>
            </div>
            <div class="step-card reveal" style="transition-delay:.1s">
                <div class="step-number">2</div>
                <div class="step-icon">📝</div>
                <div class="step-title">Kirim Laporan</div>
                <div class="step-desc">Isi form singkat dengan lokasi GPS yang akurat langsung dari ponsel Anda.</div>
            </div>
            <div class="step-card reveal" style="transition-delay:.2s">
                <div class="step-number">3</div>
                <div class="step-icon">⚙️</div>
                <div class="step-title">Penanganan Cepat</div>
                <div class="step-desc">Sistem otomatis menugaskan tim lapangan terdekat untuk segera bergerak.</div>
            </div>
            <div class="step-card reveal" style="transition-delay:.3s">
                <div class="step-number">4</div>
                <div class="step-icon">✅</div>
                <div class="step-title">Selesai & Notifikasi</div>
                <div class="step-desc">Terima pemberitahuan seketika saat masalah infrastruktur berhasil diperbaiki.</div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== SURVEI KEPUASAN ===================== -->
<section class="testimoni-section" id="survei">
    <div class="testimoni-container">
        <div class="section-header reveal" style="padding: 0 20px;">
            <div class="section-tag">⭐ Kepuasan Pelapor</div>
            <h2 class="section-title">Suara Masyarakat Bojonegoro</h2>
            <p class="section-desc">Rating rata-rata kepuasan layanan: <strong style="color:var(--text-primary);">{{ $rataRating }} / 5.0</strong>. Berikut adalah komentar masyarakat atas pelayanan yang diberikan.</p>
        </div>

        <div class="testimoni-scroll reveal">
            @forelse($trendingSurvei as $survei)
                <div class="testimoni-card">
                    <div class="testimoni-rating">
                        @for($i = 0; $i < $survei->rating; $i++) ★ @endfor
                        @for($i = $survei->rating; $i < 5; $i++) <span style="color:#E5E5EA">★</span> @endfor
                    </div>
                    <div class="testimoni-text">"{{ \Illuminate\Support\Str::limit($survei->kritik_saran, 150) }}"</div>
                    <div class="testimoni-author">
                        @php
                            $nama = $survei->laporan->nama_pelapor ?? 'Warga';
                            $inisial = strtoupper(substr($nama, 0, 1));
                        @endphp
                        <div class="testimoni-avatar">{{ $inisial }}</div>
                        <div class="testimoni-meta">
                            <div class="testimoni-name">{{ $nama }}</div>
                            <div class="testimoni-date">{{ $survei->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                </div>
            @empty
                <div style="padding: 20px; text-align: center; color: var(--text-tertiary); font-weight: 600; width: 100%;">
                    Belum ada ulasan terbaru saat ini.
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- ===================== PENGUMUMAN ===================== -->
<section class="announcement-section">
    <div class="section-inner">
        <div class="section-header reveal">
            <div class="section-tag">📣 Pembaruan Sistem</div>
            <h2 class="section-title">Log Pembaruan SIPP</h2>
        </div>

        <div class="announcement-list reveal">
            <div class="announcement-item">
                <span class="announcement-dot" style="background:#34C759"></span>
                <div>
                    <div class="announcement-title">SIPP v3.0 Light Premium Resmi Diluncurkan!</div>
                    <div class="announcement-meta">Pembaruan besar-besaran antarmuka dan penambahan efek visual elegan yang lebih terang.</div>
                </div>
            </div>
            <div class="announcement-item">
                <span class="announcement-dot" style="background:#007AFF"></span>
                <div>
                    <div class="announcement-title">Penyempurnaan Pemetaan Geospasial</div>
                    <div class="announcement-meta">Peta kini mendukung tampilan resolusi tinggi dengan performa yang lebih mulus.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== CTA ===================== -->
<section class="cta-section">
    <h2 class="cta-title">Bergabung dalam Perubahan.</h2>
    <p class="cta-desc">Jadilah bagian dari masyarakat aktif Bojonegoro. Satu laporan Anda bisa menyelamatkan banyak orang.</p>
    <div class="cta-btn-group reveal">
        <a href="{{ route('lapor.publik') }}" class="btn-cta-white">
            📝 Lapor Sekarang
        </a>
    </div>
</section>

<!-- ===================== FOOTER ===================== -->
<footer>
    <div class="footer-inner">
        <div class="footer-top">
            <div>
                <div class="footer-logo">
                    <img src="{{ asset('images/logo-sipp.png') }}" alt="SIPP Logo" class="footer-logo-img">
                    <div>
                        <div class="footer-brand">SIPP DISHUB</div>
                        <div class="footer-tagline">Kab. Bojonegoro</div>
                    </div>
                </div>
                <p class="footer-desc">
                    Mewujudkan layanan transportasi yang lebih aman, canggih, dan responsif bagi seluruh warga Bojonegoro.
                </p>
            </div>
            <div class="footer-links-group">
                <h4>Navigasi</h4>
                <a href="{{ route('lapor.publik') }}">Buat Laporan Baru</a>
                <a href="{{ route('lacak-aduan') }}">Lacak Status Aduan</a>
                <a href="{{ route('login') }}">Masuk Portal</a>
                <a href="{{ route('daftar') }}">Daftar Akun Gratis</a>
            </div>
            <div class="footer-links-group">
                <h4>Bantuan Darurat</h4>
                <a href="tel:0356-123456">📞 (0356) 123-456</a>
                <a href="mailto:dishub@bojonegorokab.go.id">📧 dishub@bojonegorokab.go.id</a>
                <a href="#">📍 Jl. Untung Suropati, Bojonegoro</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p class="footer-copy">© 2026 SIPP DISHUB Kabupaten Bojonegoro.</p>
            <div class="footer-badges">
                <span class="footer-badge">Sistem Terenkripsi</span>
                <span class="footer-badge">v3.0 Premium</span>
            </div>
        </div>
    </div>
</footer>

<a href="{{ route('lapor.publik') }}" class="fab" title="Buat Laporan">
    <span>📝</span> Lapor Sekarang
</a>

<script>
    const revealEls = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) { e.target.classList.add('visible'); observer.unobserve(e.target); }
        });
    }, { threshold: 0.1 });
    revealEls.forEach(el => observer.observe(el));

    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 20) { navbar.style.boxShadow = '0 10px 30px rgba(0,0,0,0.05)'; } 
        else { navbar.style.boxShadow = 'none'; }
    });

    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    function closeMobile() { mobileMenu.classList.remove('open'); }
    if(hamburgerBtn) { hamburgerBtn.addEventListener('click', () => { mobileMenu.classList.toggle('open'); }); }

    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');
    window.addEventListener('scroll', () => {
        let current = '';
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            if (window.scrollY >= sectionTop - 150) { current = section.getAttribute('id'); }
        });
        navLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href').includes(current)) { link.classList.add('active'); }
        });
    });

    // Leaflet Map Initialization
    document.addEventListener('DOMContentLoaded', function() {
        const mapContainer = document.getElementById('peta-sebaran');
        if (mapContainer && typeof L !== 'undefined') {
            const mapPoints = @json($petaLaporan);
            const defaultCenter = [-7.150975, 111.881016];
            const map = L.map('peta-sebaran', { scrollWheelZoom: false }).setView(defaultCenter, 11);

            L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                maxZoom: 19, attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            const bounds = [];
            const markerColors = {
                'menunggu_validasi': '#FF9500',
                'proses': '#007AFF',
                'selesai': '#34C759',
                'ditolak': '#FF3B30'
            };

            mapPoints.forEach(point => {
                if (!point.lat || !point.lng) return;
                const color = markerColors[point.status] || '#8E8E93';
                const icon = L.divIcon({
                    className: '',
                    html: `<div style="background:${color}; width:16px; height:16px; border-radius:50%; border:2px solid #fff; box-shadow: 0 0 10px rgba(0,0,0,0.2);"></div>`,
                    iconSize: [16, 16], iconAnchor: [8, 8]
                });
                
                const marker = L.marker([point.lat, point.lng], {icon: icon}).addTo(map);
                
                let statusBadge = '';
                if(point.status === 'menunggu_validasi') statusBadge = '<span style="background:rgba(255,149,0,0.15);color:#D97706;padding:4px 8px;border-radius:4px;font-size:10px;font-weight:800;border:1px solid rgba(255,149,0,0.3);">Menunggu Validasi</span>';
                else if(point.status === 'proses') statusBadge = '<span style="background:rgba(0,122,255,0.15);color:#0056CC;padding:4px 8px;border-radius:4px;font-size:10px;font-weight:800;border:1px solid rgba(0,122,255,0.3);">Sedang Diproses</span>';
                else if(point.status === 'selesai') statusBadge = '<span style="background:rgba(52,199,89,0.15);color:#28A745;padding:4px 8px;border-radius:4px;font-size:10px;font-weight:800;border:1px solid rgba(52,199,89,0.3);">Selesai</span>';
                else if(point.status === 'ditolak') statusBadge = '<span style="background:rgba(255,59,48,0.15);color:#D32F2F;padding:4px 8px;border-radius:4px;font-size:10px;font-weight:800;border:1px solid rgba(255,59,48,0.3);">Ditolak</span>';

                marker.bindPopup(`
                    <div style="min-width:180px;padding:8px;background:#fff;color:#1C1C1E;border-radius:8px;">
                        <div style="margin-bottom:10px;">${statusBadge}</div>
                        <strong style="display:block;font-size:14px;line-height:1.5;">${point.judul}</strong>
                        <p style="font-size:11px;color:#6C6C70;margin-top:6px;font-weight:600;">${point.tiket}</p>
                    </div>
                `, { className: 'light-popup' });
                
                bounds.push([point.lat, point.lng]);
            });

            if (bounds.length > 0) { map.fitBounds(bounds, { padding: [40, 40], maxZoom: 15 }); }
        }
    });

    // Animate stats
    function animateCounter(el, target) {
        let start = 0; const duration = 2000;
        const step = (timestamp) => {
            if (!start) start = timestamp;
            const progress = Math.min((timestamp - start) / duration, 1);
            el.textContent = Math.floor((1 - Math.pow(1 - progress, 3)) * target);
            if (progress < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    }
    const statsRow = document.querySelector('.stats-row');
    const statsObserver = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
            const nums = document.querySelectorAll('.stat-pill-num');
            if(nums[0]) animateCounter(nums[0], {{ $totalLaporan }});
            if(nums[1]) animateCounter(nums[1], {{ $laporanProses }});
            if(nums[2]) animateCounter(nums[2], {{ $laporanSelesai }});
            statsObserver.unobserve(statsRow);
        }
    }, { threshold: 0.5 });
    if (statsRow) statsObserver.observe(statsRow);
</script>

<style>
/* Adjust Leaflet Popup for Light Theme */
.leaflet-popup-content-wrapper { background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); border: 1px solid var(--border); color: var(--text-primary); border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
.leaflet-popup-tip { background: rgba(255,255,255,0.95); border: 1px solid var(--border); border-top: none; border-left: none; }
.leaflet-popup-close-button { color: var(--text-primary) !important; }
</style>
</body>
</html>
