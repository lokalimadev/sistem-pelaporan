<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPP DISHUB - Kirim Laporan</title>
    @vite(['resources/css/app.css'])

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: Inter, ui-sans-serif, system-ui, sans-serif; }
        .leaflet-pane, .leaflet-top, .leaflet-bottom { z-index: 10; }
        .soft-grid {
            background-image:
                radial-gradient(circle at 12% 12%, rgba(255,255,255,.85) 0 9%, transparent 10%),
                radial-gradient(circle at 88% 16%, rgba(168,85,247,.28) 0 12%, transparent 13%),
                linear-gradient(rgba(37,99,235,.08) 1px, transparent 1px),
                linear-gradient(90deg, rgba(37,99,235,.08) 1px, transparent 1px);
            background-size: auto, auto, 34px 34px, 34px 34px;
        }
        .glass-panel { position: relative; border-radius: 2rem; }
        .glass-panel::before {
            content: '';
            position: absolute;
            inset: 1px;
            pointer-events: none;
            border-radius: inherit;
            background: linear-gradient(135deg, rgba(255,255,255,.9), rgba(255,255,255,0) 46%);
        }
        .field {
            width: 100%;
            border-radius: 1rem;
            border: 1px solid rgb(191 219 254);
            background: rgba(239,246,255,.72);
            padding: .85rem 1rem;
            font-size: .875rem;
            font-weight: 700;
            outline: none;
            transition: .2s ease;
        }
        .field:focus {
            border-color: rgb(37 99 235);
            background: white;
            box-shadow: 0 0 0 4px rgba(59,130,246,.16);
        }
    </style>
</head>
<body class="min-h-screen bg-[#b7d5ff] text-slate-800">
    <!-- iOS Preloader -->
    <div id="ios-preloader" class="fixed inset-0 z-[99999] flex items-center justify-center bg-slate-50 transition-opacity duration-500">
        <div class="flex flex-col items-center animate-pulse">
            <img src="{{ asset('images/logo-sipp.png') }}" alt="SIPP Logo" class="h-20 w-auto object-contain drop-shadow-sm mb-5">
            <div class="h-1 w-16 overflow-hidden rounded-full bg-slate-200">
                <div class="h-full rounded-full bg-slate-900" style="animation: ios-loading 1.2s ease-in-out infinite;"></div>
            </div>
        </div>
    </div>
    <style>
        @keyframes ios-loading {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
    </style>
    <script>
        window.addEventListener('load', function() {
            const preloader = document.getElementById('ios-preloader');
            if (preloader) {
                preloader.style.opacity = '0';
                setTimeout(() => { preloader.style.display = 'none'; }, 500);
            }
        });
    </script>
    <!-- End iOS Preloader -->
    <main class="soft-grid min-h-screen px-3 py-6 sm:px-5">
        <div class="mx-auto max-w-4xl">
            <div class="glass-panel mb-6 flex items-center justify-between border border-blue-500/70 bg-white/90 p-4 shadow-xl shadow-blue-700/20 backdrop-blur">
                <a href="{{ route('pelapor.riwayat') }}" class="relative inline-flex items-center justify-center rounded-2xl border border-blue-100 bg-white px-4 py-3 text-xs font-black text-blue-700 shadow-lg shadow-blue-100/70">
                    Kembali
                </a>
                <div class="relative text-right">
                    <p class="text-[10px] font-black uppercase tracking-[0.24em] text-blue-600">Pelapor</p>
                    <h1 class="text-lg font-black text-slate-950">Formulir Pengaduan Fasilitas</h1>
                </div>
            </div>

            <section class="glass-panel overflow-hidden border border-white/70 bg-white/88 shadow-2xl shadow-blue-700/20 backdrop-blur">
                <div class="relative bg-gradient-to-r from-blue-700 via-indigo-700 to-violet-700 p-6 text-white">
                    <p class="inline-flex rounded-full bg-white/15 px-4 py-2 text-[10px] font-black uppercase tracking-[0.26em] text-blue-100">Laporan Baru</p>
                    <h2 class="mt-4 text-3xl font-black tracking-tight">Lengkapi data kerusakan prasarana.</h2>
                    <p class="mt-2 max-w-2xl text-sm font-semibold leading-7 text-blue-100">Tentukan kategori, deskripsi, titik peta, dan unggah foto bukti agar petugas bisa menindaklanjuti lebih cepat.</p>
                </div>

                <form action="{{ route('pelapor.simpan') }}" method="POST" enctype="multipart/form-data" class="relative p-5 sm:p-7 space-y-5">
                    @csrf

                    @if ($errors->any())
                        <div class="rounded-3xl border border-red-200 bg-red-50 p-4">
                            <h3 class="text-sm font-black text-red-800">Gagal Mengirim Pengaduan</h3>
                            <ul class="mt-2 list-disc space-y-1 pl-4 text-xs font-semibold text-red-700">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div>
                        <label class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500">Fasilitas / Masalah yang Dilaporkan</label>
                        <select name="kategori_id" id="kategori_id" required class="field">
                            <option value="">Pilih Jenis Gangguan</option>
                            <option value="lalu_lintas" {{ old('kategori_id') == 'lalu_lintas' ? 'selected' : '' }}>Lalu Lintas (Marka, Rambu Jalan, Traffic Light Rusak)</option>
                            <option value="keselamatan" {{ old('kategori_id') == 'keselamatan' ? 'selected' : '' }}>Keselamatan (PJU Mati, Paku Jalan, Guardrail Rusak)</option>
                            <option value="angkutan" {{ old('kategori_id') == 'angkutan' ? 'selected' : '' }}>Angkutan (Fasilitas Terminal, Halte Bus, Parkir Liar)</option>
                            <option value="lainnya" {{ old('kategori_id') == 'lainnya' ? 'selected' : '' }}>Lainnya / Umum</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500">Judul Singkat Kerusakan</label>
                        <input type="text" id="judul_laporan" name="judul_laporan" value="{{ old('judul_laporan') }}" required placeholder="Contoh: Lampu Merah Perempatan Jetak Padam" class="field">
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500">Deskripsi Kronologi Kejadian</label>
                        <textarea id="deskripsi_laporan" name="deskripsi_laporan" rows="3" required placeholder="Tuliskan secara jelas detail kerusakan..." class="field">{{ old('deskripsi_laporan') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500">Alamat / Nama Jalan</label>
                            <input type="text" id="alamat" name="alamat" value="{{ old('alamat') }}" required placeholder="Contoh: Jl. Diponegoro" class="field">
                        </div>
                        <div>
                            <label class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500">Patokan Terdekat</label>
                            <input type="text" id="patokan" name="patokan" value="{{ old('patokan') }}" placeholder="Contoh: Sebelah utara alun-alun" class="field">
                        </div>
                    </div>

                    <div class="rounded-3xl border border-blue-100 bg-white p-3 shadow-xl shadow-blue-100/70">
                        <div class="mb-3 flex flex-col gap-3 px-1 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <label class="block text-xs font-black uppercase tracking-wider text-slate-500">Tandai Titik Lokasi di Peta</label>
                                <p class="mt-1 text-[11px] font-semibold text-slate-500">Geser pin, klik peta, atau pakai koordinat perangkat saat ini.</p>
                            </div>
                            <button type="button" id="useCurrentLocation" class="inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-500 px-4 py-2.5 text-xs font-black uppercase tracking-wider text-white shadow-lg shadow-emerald-500/25">
                                Gunakan Lokasi Saya
                            </button>
                        </div>
                        <div id="map" class="h-72 w-full rounded-2xl border border-blue-100"></div>
                        <p id="locationStatus" class="mt-3 hidden rounded-2xl border px-3 py-2 text-xs font-bold"></p>
                        <div class="mt-3 grid grid-cols-2 gap-4">
                            <div>
                                <label for="latitude" class="mb-1 block text-[10px] font-bold uppercase text-slate-500">Latitude</label>
                                <input type="text" id="latitude" name="latitude" value="{{ old('latitude') }}" readonly class="field py-2 text-xs text-slate-600">
                            </div>
                            <div>
                                <label for="longitude" class="mb-1 block text-[10px] font-bold uppercase text-slate-500">Longitude</label>
                                <input type="text" id="longitude" name="longitude" value="{{ old('longitude') }}" readonly class="field py-2 text-xs text-slate-600">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-xs font-black uppercase tracking-wider text-slate-500">Unggah Foto Bukti Kerusakan (Maks 5MB)</label>
                        <input type="file" id="foto_bukti" name="foto_bukti" accept="image/jpeg, image/png, image/jpg" required class="w-full rounded-2xl border border-blue-100 bg-blue-50/70 p-2 text-sm font-semibold text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-gradient-to-r file:from-blue-600 file:to-indigo-600 file:px-4 file:py-2.5 file:text-xs file:font-black file:text-white">
                    </div>

                    <button type="submit" class="w-full rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 py-3.5 text-xs font-black uppercase tracking-wider text-white shadow-xl shadow-blue-500/30 transition hover:-translate-y-0.5">
                        Kirim Pengaduan Resmi
                    </button>
                </form>
            </section>
        </div>
    </main>

    <script>
        var initialLat = parseFloat(document.getElementById('latitude').value) || -7.152864;
        var initialLng = parseFloat(document.getElementById('longitude').value) || 111.880946;
        var map = L.map('map').setView([initialLat, initialLng], 13);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap DISHUB'
        }).addTo(map);

        var marker = L.marker([initialLat, initialLng], {draggable: true}).addTo(map);

        function setCoordinate(latlng) {
            document.getElementById('latitude').value = latlng.lat;
            document.getElementById('longitude').value = latlng.lng;
        }

        function showLocationStatus(message, type = 'info') {
            var status = document.getElementById('locationStatus');
            status.textContent = message;
            status.classList.remove('hidden', 'border-blue-200', 'bg-blue-50', 'text-blue-700', 'border-emerald-200', 'bg-emerald-50', 'text-emerald-700', 'border-red-200', 'bg-red-50', 'text-red-700');

            if (type === 'success') {
                status.classList.add('border-emerald-200', 'bg-emerald-50', 'text-emerald-700');
                return;
            }

            if (type === 'error') {
                status.classList.add('border-red-200', 'bg-red-50', 'text-red-700');
                return;
            }

            status.classList.add('border-blue-200', 'bg-blue-50', 'text-blue-700');
        }

        document.getElementById('useCurrentLocation').addEventListener('click', function () {
            if (!navigator.geolocation) {
                showLocationStatus('Browser tidak mendukung fitur lokasi.', 'error');
                return;
            }

            showLocationStatus('Mengambil lokasi perangkat...', 'info');

            navigator.geolocation.getCurrentPosition(function (position) {
                var latlng = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };

                marker.setLatLng(latlng);
                map.setView(latlng, 17);
                setCoordinate(latlng);
                showLocationStatus('Lokasi berhasil dipasang ke koordinat perangkat saat ini.', 'success');
            }, function () {
                showLocationStatus('Gagal mengambil lokasi. Izinkan akses lokasi pada browser, lalu coba lagi.', 'error');
            }, {
                enableHighAccuracy: true,
                timeout: 12000,
                maximumAge: 0
            });
        });

        setCoordinate(marker.getLatLng());
        marker.on('dragend', function() {
            setCoordinate(marker.getLatLng());
        });

        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            setCoordinate(e.latlng);
        });
    </script>
</body>
</html>
