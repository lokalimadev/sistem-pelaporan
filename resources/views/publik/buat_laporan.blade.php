<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim Laporan - SIPP DISHUB Bojonegoro</title>
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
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
                radial-gradient(circle at 40% 40%, rgba(94, 204, 255, 0.3), transparent 30%),
                radial-gradient(circle at 60% 60%, rgba(255, 148, 194, 0.25), transparent 30%),
                radial-gradient(circle at 30% 70%, rgba(142, 255, 203, 0.3), transparent 30%);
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

        /* Main Layout */
        .main-container {
            max-width: 1100px; margin: 40px auto; padding: 0 20px; width: 100%;
            display: grid; grid-template-columns: 320px 1fr; gap: 32px;
            align-items: start;
        }
        @media (max-width: 900px) {
            .main-container { grid-template-columns: 1fr; }
        }

        /* Sidebar Info */
        .sidebar {
            background: var(--glass-bg); backdrop-filter: blur(40px) saturate(180%); -webkit-backdrop-filter: blur(40px) saturate(180%);
            border: 1px solid var(--glass-border); border-radius: var(--radius-xl);
            padding: 36px 28px; box-shadow: 0 20px 40px rgba(0,0,0,0.06);
            position: sticky; top: 100px;
            animation: slideInLeft 0.8s ease forwards; opacity: 0; transform: translateX(-30px);
            text-align: center;
        }
        @keyframes slideInLeft { to { opacity:1; transform:translateX(0); } }

        .sidebar-badge {
            display: inline-block; background: rgba(0,122,255,0.1); color: #007AFF;
            font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;
            padding: 6px 14px; border-radius: 20px; margin-bottom: 20px; border: 1px solid rgba(0,122,255,0.2);
        }
        .sidebar-title { 
            font-size: 28px; font-weight: 900; line-height: 1.2; letter-spacing: -1px; margin-bottom: 16px; 
            color: var(--text-primary);
        }
        .sidebar-desc { font-size: 14px; font-weight: 500; color: var(--text-secondary); line-height: 1.6; margin-bottom: 32px; }
        
        .info-card {
            background: rgba(255,255,255,0.8); border-radius: var(--radius-md); padding: 16px; margin-bottom: 12px;
            font-size: 13px; font-weight: 600; color: var(--text-secondary); line-height: 1.5; border: 1px solid var(--input-border);
            text-align: left; box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        }

        /* Form Area */
        .form-card {
            background: var(--glass-bg); backdrop-filter: blur(40px) saturate(180%); -webkit-backdrop-filter: blur(40px) saturate(180%);
            border: 1px solid var(--glass-border); border-radius: var(--radius-xl);
            padding: 48px; box-shadow: 0 20px 40px rgba(0,0,0,0.06);
            animation: slideUp 0.8s ease forwards; opacity: 0; transform: translateY(30px);
        }
        @keyframes slideUp { to { opacity:1; transform:translateY(0); } }

        .section-title { font-size: 24px; font-weight: 900; letter-spacing: -0.5px; margin-bottom: 32px; padding-bottom: 16px; border-bottom: 1px solid rgba(0,0,0,0.08); color: var(--text-primary); text-align: center; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px; }
        .form-group { display: flex; flex-direction: column; }
        .form-group.full { grid-column: 1 / -1; }
        
        .form-label {
            font-size: 12px; font-weight: 700; color: var(--text-secondary);
            text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; margin-left: 4px;
        }
        .form-input, .form-select, .form-textarea {
            width: 100%; padding: 14px 18px; font-size: 14px; font-weight: 600; color: var(--text-primary);
            background: var(--input-bg); border: 1px solid var(--input-border); border-radius: var(--radius-md); 
            outline: none; transition: 0.3s; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
        }
        .form-select { appearance: none; background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%231C1C1E%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E"); background-repeat: no-repeat; background-position: right 1rem top 50%; background-size: 0.65rem auto; }
        .form-select option { background: #fff; color: #1C1C1E; }
        .form-textarea { resize: vertical; min-height: 120px; border-radius: var(--radius-md); }
        .form-input::placeholder, .form-textarea::placeholder { font-weight: 500; color: rgba(0,0,0,0.3); }
        .form-input:focus, .form-select:focus, .form-textarea:focus { 
            background: #fff; border-color: var(--primary-accent); 
            box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.15); 
        }

        /* Map Section */
        .map-container-wrap {
            background: rgba(255,255,255,0.8); border: 1px solid var(--input-border); border-radius: var(--radius-lg);
            padding: 20px; margin-bottom: 24px; box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        }
        .map-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
        .map-title { font-size: 14px; font-weight: 800; color: var(--text-primary); }
        .btn-location {
            background: rgba(0,122,255,0.1); color: #007AFF; border: 1px solid rgba(0,122,255,0.2);
            padding: 8px 16px; border-radius: 20px; font-size: 12px; font-weight: 700; cursor: pointer; transition: 0.3s;
        }
        .btn-location:hover { background: #007AFF; color: #fff; box-shadow: 0 4px 10px rgba(0,122,255,0.3); }
        #map { height: 300px; border-radius: var(--radius-md); border: 1px solid var(--input-border); z-index: 0; }
        .coord-inputs { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 12px; }
        .coord-input { background: rgba(255,255,255,0.9); border: 1px solid var(--input-border); padding: 12px 14px; border-radius: 8px; font-size: 13px; color: var(--text-secondary); font-family: monospace; outline: none; }

        /* File Upload Custom */
        .file-upload-wrapper { position: relative; overflow: hidden; display: inline-block; width: 100%; }
        .file-upload-btn {
            width: 100%; padding: 24px; background: rgba(255,255,255,0.8); border: 2px dashed rgba(0,0,0,0.15);
            border-radius: var(--radius-md); text-align: center; color: var(--text-secondary); font-size: 14px; font-weight: 600; cursor: pointer; transition: 0.3s;
        }
        .file-upload-btn:hover { background: rgba(0,122,255,0.05); border-color: #007AFF; color: #007AFF; }
        .file-upload-wrapper input[type=file] { font-size: 100px; position: absolute; left: 0; top: 0; opacity: 0; cursor: pointer; height: 100%; }

        /* Submit */
        .btn-submit {
            width: 100%; padding: 20px; background: linear-gradient(135deg, #007AFF, #0056CC); color: #fff; 
            font-size: 16px; font-weight: 900; text-transform: uppercase; letter-spacing: 1px;
            border: none; border-radius: var(--radius-md); cursor: pointer; transition: 0.3s; margin-top: 12px;
            box-shadow: 0 10px 20px rgba(0, 122, 255, 0.25);
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 15px 30px rgba(0, 122, 255, 0.35); }

        /* Alerts */
        .alert-error {
            background: rgba(255, 59, 48, 0.1); border: 1px solid rgba(255, 59, 48, 0.2);
            padding: 16px; border-radius: var(--radius-md); margin-bottom: 24px;
        }
        .alert-error p { font-size: 13px; font-weight: 800; color: #D32F2F; margin-bottom: 8px; }
        .alert-error ul { padding-left: 20px; font-size: 13px; font-weight: 600; color: #D32F2F; }

        .auth-banner {
            background: rgba(52, 199, 89, 0.1); border: 1px solid rgba(52, 199, 89, 0.2); color: #28A745;
            padding: 14px 16px; border-radius: var(--radius-md); font-size: 13px; font-weight: 700; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;
        }

        .guest-box {
            background: rgba(255,255,255,0.8); border: 1px solid var(--input-border); padding: 24px; border-radius: var(--radius-lg); margin-bottom: 24px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        }
        
        #locationStatus { font-size: 12px; font-weight: 700; margin-top: 8px; display: none; padding: 10px 14px; border-radius: 8px; }
        .loc-info { background: rgba(0,122,255,0.1); color: #007AFF; border: 1px solid rgba(0,122,255,0.2); }
        .loc-success { background: rgba(52,199,89,0.1); color: #28A745; border: 1px solid rgba(52,199,89,0.2); }
        .loc-error { background: rgba(255,59,48,0.1); color: #D32F2F; border: 1px solid rgba(255,59,48,0.2); }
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
        @auth
            <a href="{{ route('pelapor.riwayat') }}" class="btn-nav">Riwayat Laporan</a>
        @else
            <a href="{{ route('login') }}" class="btn-nav">Masuk Akun</a>
        @endauth
    </nav>

    <div class="main-container">
        <!-- Sidebar Info -->
        <aside class="sidebar">
            <span class="sidebar-badge">Form Pengaduan</span>
            <h1 class="sidebar-title">Bantu Kami Memperbaiki Bojonegoro.</h1>
            <p class="sidebar-desc">Kirimkan laporan terkait kerusakan jalan, rambu, lalu lintas, dan fasilitas transportasi lainnya dengan cepat dan aman.</p>
            
            <div class="info-card">💡 <strong>Tips:</strong> Lengkapi detail lokasi dan patokan agar tim lapangan dapat menemukan titik masalah dengan cepat.</div>
            <div class="info-card">📸 <strong>Foto:</strong> Pastikan foto bukti terlihat jelas dan diambil dari sudut yang menunjukkan konteks sekitar.</div>
        </aside>

        <!-- Form Area -->
        <div class="form-card">
            <h2 class="section-title">Detail Laporan Baru</h2>

            @if ($errors->any())
                <div class="alert-error">
                    <p>Gagal mengirim laporan. Periksa kembali form:</p>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('lapor.publik.simpan') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @guest
                    <div class="guest-box">
                        <div class="form-grid" style="margin-bottom:0;">
                            <div class="form-group">
                                <label class="form-label">Nama Anda</label>
                                <input type="text" name="nama_tamu" value="{{ old('nama_tamu') }}" required class="form-input" placeholder="Nama Pelapor">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Email Penerima Tiket</label>
                                <input type="email" name="email_tamu" value="{{ old('email_tamu') }}" required class="form-input" placeholder="contoh@email.com">
                            </div>
                            <div class="form-group full">
                                <label class="form-label">No. WhatsApp (Opsional)</label>
                                <input type="tel" name="phone_tamu" value="{{ old('phone_tamu') }}" class="form-input" placeholder="0812...">
                            </div>
                        </div>
                    </div>
                @else
                    <div class="auth-banner">
                        <span>✅</span> Laporan dikirim secara terautentikasi atas nama {{ auth()->user()->name }}.
                    </div>
                @endguest

                <div class="form-grid">
                    <div class="form-group full">
                        <label class="form-label">Fasilitas Bermasalah</label>
                        <select name="kategori_id" required class="form-select">
                            <option value="">-- Pilih Jenis Gangguan --</option>
                            <option value="lalu_lintas" {{ old('kategori_id') == 'lalu_lintas' ? 'selected' : '' }}>Lalu Lintas (Marka, Rambu, Traffic Light)</option>
                            <option value="keselamatan" {{ old('kategori_id') == 'keselamatan' ? 'selected' : '' }}>Keselamatan (PJU, Paku Jalan, Guardrail)</option>
                            <option value="angkutan" {{ old('kategori_id') == 'angkutan' ? 'selected' : '' }}>Angkutan (Terminal, Halte, Parkir Liar)</option>
                            <option value="lainnya" {{ old('kategori_id') == 'lainnya' ? 'selected' : '' }}>Lainnya / Umum</option>
                        </select>
                    </div>

                    <div class="form-group full">
                        <label class="form-label">Judul Singkat Laporan</label>
                        <input type="text" name="judul_laporan" value="{{ old('judul_laporan') }}" required class="form-input" placeholder="Contoh: Traffic Light perempatan X mati">
                    </div>

                    <div class="form-group full">
                        <label class="form-label">Deskripsi Lengkap</label>
                        <textarea name="deskripsi_laporan" required class="form-textarea" placeholder="Jelaskan detail kerusakannya di sini...">{{ old('deskripsi_laporan') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Alamat / Nama Jalan</label>
                        <input type="text" name="alamat" id="alamat" value="{{ old('alamat') }}" required class="form-input" placeholder="Jl. Diponegoro No...">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Patokan (Opsional)</label>
                        <input type="text" name="patokan" value="{{ old('patokan') }}" class="form-input" placeholder="Dekat sekolah/toko...">
                    </div>
                </div>

                <!-- Map Component -->
                <div class="map-container-wrap">
                    <div class="map-header">
                        <span class="map-title">📍 Tentukan Titik Lokasi GPS</span>
                        <button type="button" id="useCurrentLocation" class="btn-location">Ambil Lokasi Saya</button>
                    </div>
                    <div id="map"></div>
                    <div id="locationStatus"></div>
                    <div class="coord-inputs">
                        <input type="text" id="latitude" name="latitude" value="{{ old('latitude') }}" readonly class="coord-input" placeholder="Latitude">
                        <input type="text" id="longitude" name="longitude" value="{{ old('longitude') }}" readonly class="coord-input" placeholder="Longitude">
                    </div>
                </div>

                <!-- File Upload -->
                <div class="form-group full" style="margin-bottom: 24px;">
                    <label class="form-label">Foto Bukti Kerusakan</label>
                    <div class="file-upload-wrapper">
                        <div class="file-upload-btn" id="fileLabel">
                            📸 Klik di sini untuk mengunggah foto (JPG, PNG)
                        </div>
                        <input type="file" name="foto_bukti" id="fotoInput" accept="image/jpeg,image/png,image/jpg" required>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    Kirim Laporan Sekarang
                </button>
            </form>
        </div>
    </div>

    <script>
        // File Upload Text Change
        document.getElementById('fotoInput').addEventListener('change', function(e) {
            const label = document.getElementById('fileLabel');
            if(e.target.files.length > 0) {
                label.innerHTML = '✅ File terpilih: <strong>' + e.target.files[0].name + '</strong>';
                label.style.borderColor = '#007AFF';
                label.style.color = '#007AFF';
                label.style.background = 'rgba(0,122,255,0.05)';
            } else {
                label.innerHTML = '📸 Klik di sini untuk mengunggah foto (JPG, PNG)';
                label.style.borderColor = 'rgba(0,0,0,0.15)';
                label.style.color = 'var(--text-secondary)';
                label.style.background = 'rgba(255,255,255,0.8)';
            }
        });

        // Map Initialization
        const initialLat = parseFloat(document.getElementById('latitude').value) || -7.152864;
        const initialLng = parseFloat(document.getElementById('longitude').value) || 111.880946;
        const map = L.map('map').setView([initialLat, initialLng], 13);

        L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        const marker = L.marker([initialLat, initialLng], { draggable: true }).addTo(map);

        function setCoordinate(latlng) {
            document.getElementById('latitude').value = latlng.lat;
            document.getElementById('longitude').value = latlng.lng;
        }

        function showLocationStatus(message, type = 'info') {
            const status = document.getElementById('locationStatus');
            status.style.display = 'block';
            status.textContent = message;
            status.className = '';
            if (type === 'success') status.classList.add('loc-success');
            else if (type === 'error') status.classList.add('loc-error');
            else status.classList.add('loc-info');
        }

        async function reverseGeocode(lat, lng) {
            showLocationStatus('Mencari alamat dari koordinat...', 'info');
            try {
                const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`);
                const data = await response.json();
                if (data && data.display_name) {
                    let alamatText = data.address.road || data.address.village || data.address.suburb || data.address.neighbourhood || '';
                    if (alamatText && data.address.city_district) {
                        alamatText += ', ' + data.address.city_district;
                    } else if (!alamatText) {
                        alamatText = data.display_name.split(',').slice(0, 2).join(', ');
                    }
                    
                    document.getElementById('alamat').value = alamatText;
                    showLocationStatus('Alamat terisi otomatis dari peta.', 'success');
                    setTimeout(() => { document.getElementById('locationStatus').style.display = 'none'; }, 3000);
                } else {
                    showLocationStatus('Alamat tidak ditemukan untuk koordinat ini.', 'error');
                }
            } catch (error) {
                showLocationStatus('Gagal mengambil alamat otomatis.', 'error');
            }
        }

        document.getElementById('useCurrentLocation').addEventListener('click', function () {
            if (!navigator.geolocation) {
                showLocationStatus('Browser tidak mendukung fitur lokasi.', 'error');
                return;
            }

            showLocationStatus('Mengambil lokasi perangkat...', 'info');
            navigator.geolocation.getCurrentPosition(function (position) {
                const latlng = { lat: position.coords.latitude, lng: position.coords.longitude };
                marker.setLatLng(latlng);
                map.setView(latlng, 17);
                setCoordinate(latlng);
                reverseGeocode(latlng.lat, latlng.lng);
            }, function () {
                showLocationStatus('Gagal. Izinkan akses lokasi pada browser.', 'error');
            }, { enableHighAccuracy: true, timeout: 12000, maximumAge: 0 });
        });

        setCoordinate(marker.getLatLng());
        
        marker.on('dragend', () => {
            const latlng = marker.getLatLng();
            setCoordinate(latlng);
            reverseGeocode(latlng.lat, latlng.lng);
        });
        
        map.on('click', (event) => {
            marker.setLatLng(event.latlng);
            setCoordinate(event.latlng);
            reverseGeocode(event.latlng.lat, event.latlng.lng);
        });
    </script>
</body>
</html>
