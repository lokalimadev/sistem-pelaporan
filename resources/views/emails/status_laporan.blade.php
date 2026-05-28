<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pemberitahuan Status Laporan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f1f5f9;
            color: #334155;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .header {
            background-color: #1e3a8a;
            color: #ffffff;
            padding: 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
        }
        .content {
            padding: 30px;
        }
        .ticket-box {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            margin-bottom: 20px;
        }
        .ticket-box h2 {
            margin: 0;
            color: #1d4ed8;
            font-size: 18px;
            font-family: monospace;
        }
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 10px;
        }
        .status-masuk { background-color: #fde68a; color: #b45309; }
        .status-proses { background-color: #bfdbfe; color: #1d4ed8; }
        .status-selesai { background-color: #bbf7d0; color: #15803d; }
        .status-ditolak { background-color: #fecdd3; color: #be123c; }
        
        .detail-row {
            margin-bottom: 10px;
        }
        .detail-label {
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
        }
        .detail-value {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
        }
        .footer {
            background-color: #f8fafc;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
        }
        .btn {
            display: inline-block;
            background-color: #2563eb;
            color: #ffffff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Sistem Pelayanan Terintegrasi (SIPP)</h1>
            <p style="margin:5px 0 0;font-size:12px;opacity:0.8;">Dinas Perhubungan Kabupaten Bojonegoro</p>
        </div>
        
        <div class="content">
            <p>Halo, <strong>{{ $laporan->nama_pelapor }}</strong>,</p>
            
            @if($jenisNotif == 'masuk')
                <p>Terima kasih telah berpartisipasi. Laporan Anda telah kami terima dan saat ini sedang menunggu validasi dari tim kami.</p>
            @elseif($jenisNotif == 'proses')
                <p>Kabar baik! Laporan Anda telah divalidasi dan saat ini <strong>sedang dalam proses penanganan</strong> oleh petugas lapangan kami.</p>
            @elseif($jenisNotif == 'selesai')
                <p>Laporan Anda telah <strong>selesai ditangani</strong>. Terima kasih telah membantu mewujudkan infrastruktur yang lebih baik!</p>
            @elseif($jenisNotif == 'ditolak')
                <p>Mohon maaf, setelah dilakukan validasi, laporan Anda <strong>ditolak</strong> (kemungkinan karena data tidak valid, di luar kewenangan, atau laporan ganda).</p>
            @endif

            <div class="ticket-box">
                <h2>{{ $laporan->nomor_tiket_publik }}</h2>
                @php
                    $badgeClass = match($jenisNotif) {
                        'selesai' => 'status-selesai',
                        'proses' => 'status-proses',
                        'ditolak' => 'status-ditolak',
                        default => 'status-masuk'
                    };
                    $statusText = match($jenisNotif) {
                        'selesai' => 'SELESAI',
                        'proses' => 'DIPROSES',
                        'ditolak' => 'DITOLAK',
                        default => 'MENUNGGU VALIDASI'
                    };
                @endphp
                <span class="status-badge {{ $badgeClass }}">{{ $statusText }}</span>
            </div>

            <div class="detail-row">
                <div class="detail-label">Judul Laporan</div>
                <div class="detail-value">{{ $laporan->judul_laporan }}</div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Lokasi Kejadian</div>
                <div class="detail-value">{{ $laporan->alamat }}</div>
            </div>

            @if($laporan->catatan_status)
            <div class="detail-row" style="margin-top:20px; background:#f8fafc; padding:15px; border-left:4px solid #3b82f6;">
                <div class="detail-label">Catatan Tindak Lanjut:</div>
                <div class="detail-value" style="font-weight:normal; font-size:13px; margin-top:5px;">{{ $laporan->catatan_status }}</div>
            </div>
            @endif

            <div style="text-align: center;">
                <a href="{{ route('lacak-aduan') }}" class="btn">Lacak Laporan Anda</a>
            </div>
        </div>
        
        <div class="footer">
            <p>Pesan ini dikirim secara otomatis oleh sistem SIPP DISHUB Bojonegoro. Mohon untuk tidak membalas email ini.</p>
            <p>&copy; {{ date('Y') }} Dinas Perhubungan Kabupaten Bojonegoro</p>
        </div>
    </div>
</body>
</html>
