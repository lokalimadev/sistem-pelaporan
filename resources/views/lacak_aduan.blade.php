<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Aduan - SIPP DISHUB Bojonegoro</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        /* ===== LIGHT PREMIUM VIBRANT THEME ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --glass-bg: rgba(255, 255, 255, 0.7);
            --glass-border: rgba(255, 255, 255, 0.8);
            --text-primary: #1C1C1E;
            --text-secondary: #6C6C70;
            --input-bg: rgba(255, 255, 255, 0.9);
            --input-border: rgba(0, 0, 0, 0.1);
            --primary-accent: #007AFF;
            --radius-xl: 32px;
            --radius-lg: 20px;
            --radius-md: 14px;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #F2F2F7;
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            position: relative;
        }

        /* Animated Premium Light Aurora Background */
        .bg-mesh {
            position: fixed;
            top: -50%; left: -50%; width: 200%; height: 200%;
            z-index: -1;
            background: 
                radial-gradient(circle at 50% 20%, rgba(94, 204, 255, 0.4), transparent 40%),
                radial-gradient(circle at 20% 80%, rgba(142, 255, 203, 0.4), transparent 40%),
                radial-gradient(circle at 80% 60%, rgba(255, 148, 194, 0.3), transparent 40%);
            filter: blur(90px);
            animation: aurora 15s cubic-bezier(0.4, 0, 0.2, 1) infinite alternate;
        }
        @keyframes aurora {
            0% { transform: rotate(0deg) scale(1); }
            50% { transform: rotate(5deg) scale(1.05); }
            100% { transform: rotate(-5deg) scale(1.1); }
        }
        
        /* Premium Light Navbar */
        .navbar {
            position: sticky; top: 0; z-index: 1000;
            background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(30px); -webkit-backdrop-filter: blur(30px);
            border-bottom: 1px solid var(--glass-border);
            padding: 16px 24px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .nav-logo { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .nav-logo-img { width: 44px; height: 44px; object-fit: contain; filter: drop-shadow(0 2px 5px rgba(0,0,0,0.1)); }
        .nav-brand-group { display: flex; flex-direction: column; }
        .nav-brand { font-size: 16px; font-weight: 900; color: var(--text-primary); letter-spacing: -0.3px; line-height: 1.2; }
        .nav-sub { font-size: 11px; font-weight: 600; color: var(--text-secondary); }

        .btn-nav {
            background: var(--input-bg); color: var(--text-primary); font-size: 13px; font-weight: 700;
            padding: 10px 20px; border-radius: 20px; text-decoration: none; transition: 0.3s;
            border: 1px solid var(--glass-border); box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .btn-nav:hover { background: #fff; transform: translateY(-2px); box-shadow: 0 4px 15px rgba(0,0,0,0.1); }

        /* Main Container */
        .main-container {
            max-width: 900px; margin: 40px auto; padding: 0 20px; width: 100%;
        }

        /* Tracking Hero */
        .track-hero {
            background: var(--glass-bg); backdrop-filter: blur(40px) saturate(180%); border: 1px solid var(--glass-border);
            border-radius: var(--radius-xl); padding: 56px 40px; color: var(--text-primary);
            box-shadow: 0 20px 40px rgba(0,0,0,0.06); margin-bottom: 32px;
            display: flex; flex-direction: column; align-items: center; text-align: center;
            animation: slideUp 0.8s ease forwards; opacity: 0; transform: translateY(30px);
        }
        @keyframes slideUp { to { opacity:1; transform:translateY(0); } }

        .hero-title { 
            font-size: 36px; font-weight: 900; letter-spacing: -1px; margin-bottom: 12px; color: var(--text-primary);
        }
        .hero-desc { font-size: 15px; font-weight: 500; color: var(--text-secondary); max-width: 500px; margin-bottom: 32px; line-height: 1.6; }

        .track-form {
            display: flex; width: 100%; max-width: 600px;
            background: #fff; padding: 8px; border-radius: 100px;
            border: 1px solid var(--input-border); box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: 0.3s;
        }
        .track-form:focus-within { border-color: var(--primary-accent); box-shadow: 0 0 0 4px rgba(0,122,255,0.15); }

        .track-input {
            flex: 1; background: transparent; border: none; padding: 16px 24px;
            color: var(--text-primary); font-size: 16px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; outline: none;
        }
        .track-input::placeholder { color: rgba(0,0,0,0.3); text-transform: none; font-weight: 600; letter-spacing: 0; }
        .btn-track {
            background: linear-gradient(135deg, #007AFF, #0056CC); color: #fff; border: none; border-radius: 100px;
            padding: 0 32px; font-size: 15px; font-weight: 800; cursor: pointer; transition: 0.3s;
            box-shadow: 0 4px 10px rgba(0,122,255,0.3);
        }
        .btn-track:hover { transform: scale(1.02); box-shadow: 0 8px 20px rgba(0,122,255,0.4); }

        /* Empty / Not Found States */
        .state-card {
            background: var(--glass-bg); backdrop-filter: blur(40px) saturate(180%); border: 1px solid var(--glass-border);
            border-radius: var(--radius-xl); padding: 60px 40px; text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.06);
            animation: slideUp 0.8s ease forwards; animation-delay: 0.2s; opacity: 0; transform: translateY(30px);
        }
        .state-icon { font-size: 48px; margin-bottom: 16px; display: inline-block; filter: drop-shadow(0 4px 10px rgba(0,0,0,0.1)); }
        .state-title { font-size: 24px; font-weight: 900; margin-bottom: 12px; color: var(--text-primary); }
        .state-desc { font-size: 15px; font-weight: 500; color: var(--text-secondary); max-width: 400px; margin: 0 auto; line-height: 1.5; }

        .error-card { border-color: rgba(255, 59, 48, 0.4); background: rgba(255, 59, 48, 0.05); }

        /* Result Layout */
        .result-grid {
            display: grid; grid-template-columns: 1fr 320px; gap: 24px;
            animation: slideUp 0.8s ease forwards; animation-delay: 0.2s; opacity: 0; transform: translateY(30px);
        }
        @media (max-width: 800px) {
            .result-grid { grid-template-columns: 1fr; }
        }

        .result-card {
            background: var(--glass-bg); backdrop-filter: blur(40px) saturate(180%); -webkit-backdrop-filter: blur(40px) saturate(180%);
            border: 1px solid var(--glass-border); border-radius: var(--radius-xl); overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.06);
        }

        /* Status Badge Colors */
        .badge { padding: 8px 16px; border-radius: 20px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; display: inline-flex; align-items: center; gap: 8px; }
        .bg-amber { background: rgba(245, 158, 11, 0.15); color: #D97706; border: 1px solid rgba(245, 158, 11, 0.3); }
        .bg-blue { background: rgba(59, 130, 246, 0.15); color: #1D4ED8; border: 1px solid rgba(59, 130, 246, 0.3); }
        .bg-green { background: rgba(16, 185, 129, 0.15); color: #047857; border: 1px solid rgba(16, 185, 129, 0.3); }
        .bg-red { background: rgba(244, 63, 94, 0.15); color: #BE123C; border: 1px solid rgba(244, 63, 94, 0.3); }

        /* Detail Area */
        .detail-header { padding: 32px 32px 24px; border-bottom: 1px solid rgba(0,0,0,0.05); background: rgba(255,255,255,0.4); }
        .ticket-id { font-size: 12px; font-weight: 800; color: var(--primary-accent); margin-bottom: 12px; display: inline-block; letter-spacing: 2px; background: rgba(0,122,255,0.1); padding: 4px 12px; border-radius: 12px; }
        .report-title { font-size: 28px; font-weight: 900; line-height: 1.2; letter-spacing: -0.5px; margin-bottom: 16px; color: var(--text-primary); }
        
        .detail-body { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; padding: 32px; }
        .detail-item.full { grid-column: 1 / -1; }
        .detail-label { font-size: 11px; font-weight: 700; color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
        .detail-value { font-size: 15px; font-weight: 700; color: var(--text-primary); line-height: 1.5; }

        .btn-maps {
            display: inline-block; margin-top: 12px; background: rgba(0,122,255,0.1); color: #007AFF;
            padding: 10px 20px; border-radius: 20px; font-size: 12px; font-weight: 700; text-decoration: none; transition: 0.3s;
            border: 1px solid rgba(0,122,255,0.2);
        }
        .btn-maps:hover { background: #007AFF; color: #fff; box-shadow: 0 4px 15px rgba(0,122,255,0.3); }

        /* Timeline Area */
        .timeline-card { padding: 32px; background: rgba(255,255,255,0.5); }
        .timeline-title { font-size: 20px; font-weight: 900; margin-bottom: 32px; color: var(--text-primary); }
        .timeline { position: relative; padding-left: 20px; }
        .timeline::before {
            content: ''; position: absolute; left: 0; top: 8px; bottom: 8px; width: 2px;
            background: rgba(0,0,0,0.1); border-radius: 2px;
        }
        .timeline-item { position: relative; padding-left: 24px; margin-bottom: 32px; }
        .timeline-item:last-child { margin-bottom: 0; }
        .timeline-dot {
            position: absolute; left: -26px; top: 0; width: 14px; height: 14px; border-radius: 50%;
            background: #E5E5EA; border: 2px solid #fff; box-shadow: 0 0 0 4px #F2F2F7;
            z-index: 2; transition: 0.3s;
        }
        .timeline-item.active .timeline-dot {
            background: var(--primary-accent); border-color: #fff; box-shadow: 0 4px 10px rgba(0,122,255,0.3), 0 0 0 4px #F2F2F7;
        }
        .timeline-item.success .timeline-dot {
            background: #34C759; border-color: #fff; box-shadow: 0 4px 10px rgba(52,199,89,0.3), 0 0 0 4px #F2F2F7;
        }
        .timeline-item.error .timeline-dot {
            background: #FF3B30; border-color: #fff; box-shadow: 0 4px 10px rgba(255,59,48,0.3), 0 0 0 4px #F2F2F7;
        }
        .timeline-content { font-size: 15px; font-weight: 600; color: var(--text-secondary); transition: 0.3s; }
        .timeline-item.active .timeline-content, .timeline-item.success .timeline-content, .timeline-item.error .timeline-content {
            color: var(--text-primary); font-weight: 800;
        }

        .petugas-box {
            margin-top: 40px; padding-top: 24px; border-top: 1px solid rgba(0,0,0,0.05);
        }

        .foto-box { width: 100%; height: 200px; border-radius: var(--radius-lg); object-fit: cover; margin-top: 24px; border: 1px solid rgba(0,0,0,0.05); box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        
    </style>
</head>
<body>

    <div class="bg-mesh"></div>

    <nav class="navbar">
        <a href="{{ route('beranda') }}" class="nav-logo">
            <img src="{{ asset('images/logo-sipp.png') }}" alt="SIPP Logo" class="nav-logo-img">
            <div class="nav-brand-group">
                <div class="nav-brand">SIPP Bojonegoro</div>
                <div class="nav-sub">Dinas Perhubungan</div>
            </div>
        </a>
        <a href="{{ route('beranda') }}" class="btn-nav">← Kembali ke Beranda</a>
    </nav>

    <div class="main-container">
        <!-- Hero Search -->
        <div class="track-hero">
            <h1 class="hero-title">Lacak Status Laporan</h1>
            <p class="hero-desc">Masukkan nomor tiket aduan Anda di bawah ini untuk melihat progres penanganan secara real-time.</p>
            
            <form action="{{ route('lacak-aduan') }}" method="GET" class="track-form">
                <input type="text" name="nomor_tiket" value="{{ $nomorTiket }}" required class="track-input" placeholder="Misal: SIPP-2026...">
                <button type="submit" class="btn-track">LACAK</button>
            </form>
        </div>

        <!-- States -->
        @if ($nomorTiket === '')
            <div class="state-card">
                <span class="state-icon">🔍</span>
                <h2 class="state-title">Menunggu Nomor Tiket</h2>
                <p class="state-desc">Ketik nomor tiket laporan Anda di atas. Nomor ini dikirim ke email Anda sesaat setelah laporan berhasil dibuat.</p>
            </div>
        @elseif (!$laporan)
            <div class="state-card error-card">
                <span class="state-icon">⚠️</span>
                <h2 class="state-title">Tiket Tidak Ditemukan</h2>
                <p class="state-desc">Kami tidak dapat menemukan laporan dengan nomor tiket <strong style="color:var(--text-primary);">{{ $nomorTiket }}</strong>. Pastikan format penulisan sudah benar.</p>
            </div>
        @else
            @php
                $statusLabel = [
                    'menunggu_validasi' => 'Menunggu Validasi',
                    'proses' => 'Sedang Diproses',
                    'selesai' => 'Selesai Ditangani',
                    'ditolak' => 'Ditolak',
                ][$laporan->status] ?? strtoupper($laporan->status);

                $badgeClass = [
                    'menunggu_validasi' => 'bg-amber',
                    'proses' => 'bg-blue',
                    'selesai' => 'bg-green',
                    'ditolak' => 'bg-red',
                ][$laporan->status] ?? 'bg-amber';

                $timeline = [
                    ['Laporan Diterima Sistem', true, 'success'],
                    ['Validasi oleh Admin', in_array($laporan->status, ['proses', 'selesai', 'ditolak']), $laporan->status == 'ditolak' ? 'error' : 'success'],
                    ['Diproses Tim Lapangan', in_array($laporan->status, ['proses', 'selesai']), 'active'],
                    ['Selesai & Tuntas', $laporan->status === 'selesai', 'success'],
                ];
            @endphp

            <div class="result-grid">
                <!-- Left: Detail -->
                <div class="result-card">
                    <div class="detail-header">
                        <span class="ticket-id">{{ $laporan->nomor_tiket_publik }}</span>
                        <h2 class="report-title">{{ $laporan->judul_laporan }}</h2>
                        <div class="badge {{ $badgeClass }}">
                            @if($laporan->status == 'selesai') ✅
                            @elseif($laporan->status == 'proses') ⚙️
                            @elseif($laporan->status == 'ditolak') ❌
                            @else ⏳ @endif
                            {{ $statusLabel }}
                        </div>
                    </div>
                    
                    <div class="detail-body">
                        <div class="detail-item">
                            <div class="detail-label">Tanggal Laporan</div>
                            <div class="detail-value">{{ $laporan->created_at->format('d M Y, H:i') }} WIB</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Kategori</div>
                            <div class="detail-value">{{ $laporan->kategori->nama_kategori ?? '-' }}</div>
                        </div>
                        <div class="detail-item full">
                            <div class="detail-label">Lokasi Masalah</div>
                            <div class="detail-value">{{ $laporan->alamat }}</div>
                            @if($laporan->latitude && $laporan->longitude)
                                <a href="https://www.google.com/maps/search/?api=1&query={{ $laporan->latitude }},{{ $laporan->longitude }}" target="_blank" class="btn-maps">🗺️ Lihat Peta Resolusi Tinggi</a>
                            @endif
                        </div>
                        <div class="detail-item full">
                            <div class="detail-label">Catatan Status Terbaru</div>
                            <div class="detail-value" style="background:rgba(255,255,255,0.9); border:1px solid var(--input-border); padding:20px; border-radius:16px; margin-top:8px;">
                                {{ $laporan->catatan_status ?? 'Belum ada catatan penanganan dari petugas.' }}
                            </div>
                        </div>

                        @if($laporan->foto_bukti_masuk)
                            <div class="detail-item full">
                                <div class="detail-label">Foto Bukti Kerusakan</div>
                                <img src="{{ asset('storage/' . $laporan->foto_bukti_masuk) }}" class="foto-box" alt="Bukti laporan">
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Right: Timeline -->
                <div class="result-card timeline-card">
                    <h3 class="timeline-title">Perjalanan Laporan</h3>
                    
                    <div class="timeline">
                        @foreach ($timeline as $step)
                            <div class="timeline-item {{ $step[1] ? $step[2] : '' }}">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">{{ $step[0] }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="petugas-box">
                        <div class="detail-label">Petugas Lapangan</div>
                        <div class="detail-value">
                            {{ $laporan->petugas->name ?? 'Belum ditugaskan' }}
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>

</body>
</html>
