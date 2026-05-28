@php
    use App\Models\Laporan;
    use App\Models\Survei;
    use Illuminate\Support\Str;

    $totalLaporan = Laporan::count();
    $laporanProses = Laporan::where('status', 'proses')->count();
    $laporanSelesai = Laporan::where('status', 'selesai')->count();
    $laporanMenunggu = Laporan::where('status', 'menunggu_validasi')->count();
    $laporanDitolak = Laporan::where('status', 'ditolak')->count();
    $titikLaporan = Laporan::query()
        ->whereNotNull('latitude')
        ->whereNotNull('longitude')
        ->latest()
        ->take(80)
        ->get(['id', 'nomor_tiket', 'judul_laporan', 'alamat', 'status', 'latitude', 'longitude', 'created_at'])
        ->map(function ($laporan) {
            return [
                'id' => $laporan->id,
                'tiket' => $laporan->nomor_tiket_publik,
                'judul' => $laporan->judul_laporan,
                'alamat' => Str::limit($laporan->alamat, 90),
                'status' => $laporan->status,
                'lat' => (float) $laporan->latitude,
                'lng' => (float) $laporan->longitude,
                'tanggal' => optional($laporan->created_at)->format('d M Y'),
            ];
        })
        ->values();

    $totalSurvei = Survei::count();
    $rataRating = $totalSurvei > 0 ? number_format(Survei::avg('rating'), 1) : '0.0';

    $dashboardRoute = route('login');
    if (auth()->check()) {
        $dashboardRoute = match (auth()->user()->role) {
            'super_admin' => route('super-admin.dasbor'),
            'admin_bidang' => route('admin-bidang.dasbor'),
            'petugas_lapangan' => route('petugas-lapangan.dasbor'),
            default => route('pelapor.riwayat'),
        };
    }

    $statusLabels = [
        'menunggu_validasi' => 'Menunggu Validasi',
        'proses' => 'Diproses',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    $publicHomeProps = [
        'auth' => [
            'check' => auth()->check(),
            'userName' => auth()->user()->name ?? null,
        ],
        'csrf' => csrf_token(),
        'routes' => [
            'dashboard' => $dashboardRoute,
            'loginProcess' => route('Login.proses'),
            'forgotPassword' => route('lupa-sandi'),
            'register' => route('daftar'),
            'google' => route('google.redirect'),
            'laporPublik' => route('lapor.publik'),
            'track' => route('lacak-aduan'),
            'pelaporRiwayat' => route('pelapor.riwayat'),
        ],
        'stats' => [
            'totalLaporan' => $totalLaporan,
            'laporanProses' => $laporanProses,
            'laporanSelesai' => $laporanSelesai,
            'laporanMenunggu' => $laporanMenunggu,
            'laporanDitolak' => $laporanDitolak,
            'totalSurvei' => $totalSurvei,
            'rataRating' => $rataRating,
            'statusCounts' => [
                'menunggu_validasi' => $laporanMenunggu,
                'proses' => $laporanProses,
                'selesai' => $laporanSelesai,
                'ditolak' => $laporanDitolak,
            ],
        ],
        'points' => $titikLaporan,
        'statusLabels' => $statusLabels,
        'flash' => [
            'success' => session('sukses'),
        ],
        'errors' => $errors->all(),
    ];
@endphp

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIPP DISHUB Bojonegoro - Portal Pengaduan Prasarana</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
</head>
<body>
    <div id="public-home"></div>
    <noscript>Aktifkan JavaScript untuk membuka halaman SIPP DISHUB.</noscript>
    <script type="application/json" id="public-home-props">@json($publicHomeProps)</script>
</body>
</html>
