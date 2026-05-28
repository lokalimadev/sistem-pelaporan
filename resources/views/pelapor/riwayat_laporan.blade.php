@php
    $user = Auth::user();
    $totalLaporan = $riwayatLaporan->count();
    $menunggu = $riwayatLaporan->where('status', 'menunggu_validasi')->count();
    $proses = $riwayatLaporan->where('status', 'proses')->count();
    $selesai = $riwayatLaporan->where('status', 'selesai')->count();
    $ditolak = $riwayatLaporan->where('status', 'ditolak')->count();

    $statusMeta = [
        'menunggu_validasi' => [
            'label' => 'Menunggu Validasi',
            'badge' => 'bg-amber-50 text-amber-700 border-amber-200',
            'dot' => 'bg-amber-400',
            'bar' => 'w-1/4 bg-amber-400',
        ],
        'proses' => [
            'label' => 'Sedang Diproses',
            'badge' => 'bg-blue-50 text-blue-700 border-blue-200',
            'dot' => 'bg-blue-500',
            'bar' => 'w-2/3 bg-blue-500',
        ],
        'selesai' => [
            'label' => 'Selesai',
            'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'dot' => 'bg-emerald-500',
            'bar' => 'w-full bg-emerald-500',
        ],
        'ditolak' => [
            'label' => 'Ditolak',
            'badge' => 'bg-red-50 text-red-700 border-red-200',
            'dot' => 'bg-red-500',
            'bar' => 'w-full bg-red-500',
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPP DISHUB - Akun Pelapor</title>
    @vite(['resources/css/app.css'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: Inter, ui-sans-serif, system-ui, sans-serif; }
        .soft-grid {
            background-image:
                radial-gradient(circle at 12% 12%, rgba(255,255,255,.85) 0 9%, transparent 10%),
                radial-gradient(circle at 86% 18%, rgba(168,85,247,.26) 0 12%, transparent 13%),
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
            padding: .75rem .9rem;
            font-size: .8125rem;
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
    <header class="sticky top-0 z-50 px-3 pt-3 sm:px-5">
        <div class="glass-panel mx-auto flex h-20 max-w-7xl items-center justify-between border border-blue-500/70 bg-white/90 px-4 shadow-xl shadow-blue-700/20 backdrop-blur sm:px-6 lg:px-8">
            <a href="{{ route('beranda') }}" class="relative flex items-center gap-3">
                <img src="{{ asset('images/logo-sipp.png') }}" alt="Logo SIPP" class="h-10 w-auto object-contain drop-shadow-sm">
                <div>
                    <p class="text-xl font-black leading-none tracking-tight text-slate-950">SIPP</p>
                    <p class="mt-1 text-[9px] font-black uppercase tracking-wide text-blue-600">Akun Pelapor</p>
                </div>
            </a>

            <div class="relative flex items-center gap-2">
                <div class="hidden text-right sm:block">
                    <p class="text-xs font-black text-slate-950">{{ $user->name }}</p>
                    <p class="mt-0.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Pelapor</p>
                </div>
                <a href="{{ route('pelapor.buat') }}" class="hidden rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 px-5 py-3 text-xs font-black text-white shadow-lg shadow-blue-500/30 sm:inline-flex">
                    Buat Laporan
                </a>
                <a href="{{ route('keluar') }}"
                   onclick="event.preventDefault(); document.getElementById('form-keluar').submit();"
                   class="rounded-2xl border border-red-100 bg-red-50 px-4 py-3 text-xs font-black text-red-600 shadow-lg shadow-red-100/60">
                    Keluar
                </a>
                <form id="form-keluar" action="{{ route('keluar') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </div>
        </div>
    </header>

    <main class="soft-grid px-3 py-6 sm:px-5">
        <div class="mx-auto max-w-7xl space-y-6">
            @if(session('sukses'))
                <div class="glass-panel border border-emerald-200 bg-emerald-50/95 px-5 py-4 text-sm font-bold text-emerald-800 shadow-xl shadow-emerald-200/30">
                    <div class="relative flex items-start gap-3">
                        <span class="mt-0.5 grid h-6 w-6 place-items-center rounded-full bg-emerald-500 text-white">✓</span>
                        <p>{{ session('sukses') }}</p>
                    </div>
                </div>
            @endif

            <section class="glass-panel overflow-hidden border border-blue-500/60 bg-gradient-to-br from-blue-700 via-indigo-700 to-violet-700 p-6 text-white shadow-2xl shadow-blue-700/25 sm:p-8">
                <div class="relative grid gap-8 lg:grid-cols-[1.1fr_.9fr] lg:items-end">
                    <div>
                        <p class="inline-flex rounded-full bg-white/15 px-4 py-2 text-[10px] font-black uppercase tracking-[0.26em] text-blue-100">Dashboard Pelapor</p>
                        <h1 class="mt-5 max-w-3xl text-3xl font-black leading-tight tracking-tight sm:text-4xl lg:text-5xl">
                            Pantau semua laporan Anda dari satu tempat.
                        </h1>
                        <p class="mt-4 max-w-2xl text-sm font-semibold leading-7 text-blue-100">
                            Lihat nomor tiket, status penanganan, bidang teknis, foto bukti, dan isi survei kepuasan ketika laporan sudah selesai.
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-2">
                        <div class="rounded-3xl border border-white/20 bg-white/15 p-4 shadow-inner backdrop-blur">
                            <p class="text-3xl font-black">{{ $totalLaporan }}</p>
                            <p class="mt-1 text-[10px] font-black uppercase tracking-wider text-blue-100">Total Laporan</p>
                        </div>
                        <div class="rounded-3xl border border-white/20 bg-white/15 p-4 shadow-inner backdrop-blur">
                            <p class="text-3xl font-black">{{ $selesai }}</p>
                            <p class="mt-1 text-[10px] font-black uppercase tracking-wider text-blue-100">Selesai</p>
                        </div>
                        <div class="rounded-3xl border border-white/20 bg-white/15 p-4 shadow-inner backdrop-blur">
                            <p class="text-3xl font-black">{{ $proses }}</p>
                            <p class="mt-1 text-[10px] font-black uppercase tracking-wider text-blue-100">Diproses</p>
                        </div>
                        <div class="rounded-3xl border border-white/20 bg-white/15 p-4 shadow-inner backdrop-blur">
                            <p class="text-3xl font-black">{{ $menunggu }}</p>
                            <p class="mt-1 text-[10px] font-black uppercase tracking-wider text-blue-100">Validasi</p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="grid gap-6 lg:grid-cols-[320px_1fr]">
                <aside class="space-y-4">
                    <div class="glass-panel border border-white/70 bg-white/88 p-5 shadow-xl shadow-blue-700/15 backdrop-blur">
                        <div class="relative">
                            <h2 class="text-lg font-black text-slate-950">Ringkasan Status</h2>
                            <p class="mt-1 text-xs font-semibold leading-5 text-slate-500">Jumlah laporan berdasarkan tahap penanganan.</p>

                            <div class="mt-5 space-y-3">
                                @foreach ([
                                    ['label' => 'Menunggu Validasi', 'value' => $menunggu, 'color' => 'bg-amber-400'],
                                    ['label' => 'Sedang Diproses', 'value' => $proses, 'color' => 'bg-blue-500'],
                                    ['label' => 'Selesai', 'value' => $selesai, 'color' => 'bg-emerald-500'],
                                    ['label' => 'Ditolak', 'value' => $ditolak, 'color' => 'bg-red-500'],
                                ] as $item)
                                    <div class="flex items-center justify-between rounded-2xl border border-blue-100 bg-blue-50/60 px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <span class="h-3 w-3 rounded-full {{ $item['color'] }}"></span>
                                            <span class="text-xs font-black text-slate-700">{{ $item['label'] }}</span>
                                        </div>
                                        <span class="text-sm font-black text-slate-950">{{ $item['value'] }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <a href="{{ route('pelapor.buat') }}" class="mt-5 inline-flex w-full items-center justify-center rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 px-5 py-3.5 text-sm font-black uppercase tracking-wider text-white shadow-xl shadow-blue-500/30">
                                Buat Laporan Baru
                            </a>
                        </div>
                    </div>

                    <div class="glass-panel border border-white/70 bg-white/88 p-5 shadow-xl shadow-blue-700/15 backdrop-blur">
                        <div class="relative">
                            <h2 class="text-lg font-black text-slate-950">Alur Singkat</h2>
                            <div class="mt-5 space-y-4">
                                @foreach ([
                                    ['1', 'Laporan dikirim', 'Data dan foto masuk ke sistem.'],
                                    ['2', 'Validasi admin', 'Laporan dicek dan diarahkan.'],
                                    ['3', 'Ditangani petugas', 'Bidang terkait memproses laporan.'],
                                    ['4', 'Survei kepuasan', 'Beri rating saat laporan selesai.'],
                                ] as $step)
                                    <div class="flex gap-3">
                                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-2xl bg-blue-50 text-xs font-black text-blue-700">{{ $step[0] }}</span>
                                        <div>
                                            <p class="text-sm font-black text-slate-900">{{ $step[1] }}</p>
                                            <p class="mt-0.5 text-xs font-semibold leading-5 text-slate-500">{{ $step[2] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </aside>

                <section class="space-y-4">
                    @if($riwayatLaporan->isEmpty())
                        <div class="glass-panel border border-white/70 bg-white/88 p-10 text-center shadow-xl shadow-blue-700/15 backdrop-blur">
                            <div class="relative">
                                <div class="mx-auto grid h-16 w-16 place-items-center rounded-3xl bg-blue-50 text-2xl font-black text-blue-700">SP</div>
                                <h3 class="mt-5 text-xl font-black text-slate-950">Belum Ada Pengaduan</h3>
                                <p class="mx-auto mt-2 max-w-sm text-sm font-semibold leading-7 text-slate-500">Mulai kirim laporan pertama Anda agar petugas dapat menindaklanjuti prasarana perhubungan yang bermasalah.</p>
                                <a href="{{ route('pelapor.buat') }}" class="mt-6 inline-flex rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-3 text-sm font-black text-white shadow-xl shadow-blue-500/30">Buat Laporan</a>
                            </div>
                        </div>
                    @else
                        @foreach($riwayatLaporan as $lap)
                            @php
                                $meta = $statusMeta[$lap->status] ?? $statusMeta['menunggu_validasi'];
                                $survei = $lap->survei;
                            @endphp

                            <article class="glass-panel overflow-hidden border border-white/70 bg-white/90 shadow-xl shadow-blue-700/15 backdrop-blur">
                                <div class="relative border-b border-blue-100 bg-white/70 p-5">
                                    <div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:justify-between">
                                        <div class="min-w-0">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="rounded-2xl border border-blue-100 bg-blue-50 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-blue-700">
                                                    {{ $lap->nomor_tiket_publik }}
                                                </span>
                                                <span class="rounded-2xl border px-3 py-1 text-[10px] font-black uppercase tracking-wider {{ $meta['badge'] }}">
                                                    {{ $meta['label'] }}
                                                </span>
                                            </div>
                                            <h3 class="mt-3 text-xl font-black leading-tight text-slate-950">{{ $lap->judul_laporan }}</h3>
                                            <p class="mt-2 text-sm font-semibold leading-6 text-slate-500">{{ $lap->alamat }}</p>
                                        </div>

                                        <div class="grid min-w-[220px] grid-cols-2 gap-2 text-xs">
                                            <div class="rounded-2xl border border-blue-100 bg-blue-50/70 p-3">
                                                <p class="font-black uppercase tracking-wider text-slate-400">Kategori</p>
                                                <p class="mt-1 font-black text-slate-800">{{ $lap->kategori->nama_kategori ?? 'Umum' }}</p>
                                            </div>
                                            <div class="rounded-2xl border border-blue-100 bg-blue-50/70 p-3">
                                                <p class="font-black uppercase tracking-wider text-slate-400">Bidang</p>
                                                <p class="mt-1 font-black text-slate-800">{{ $lap->bidang->nama_bidang ?? 'Ditinjau' }}</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-5 h-2 overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full rounded-full {{ $meta['bar'] }}"></div>
                                    </div>
                                </div>

                                <div class="relative grid gap-5 p-5 xl:grid-cols-[1fr_220px]">
                                    <div class="space-y-4">
                                        <div>
                                            <p class="text-xs font-black uppercase tracking-wider text-slate-400">Deskripsi Laporan</p>
                                            <p class="mt-2 text-sm font-semibold leading-7 text-slate-700">{{ $lap->deskripsi_laporan }}</p>
                                        </div>

                                        <div class="rounded-3xl border border-blue-100 bg-blue-50/60 p-4">
                                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Catatan Sistem</p>
                                            <p class="mt-2 text-sm font-semibold leading-7 text-slate-700">{{ $lap->catatan_status ?: 'Belum ada catatan tambahan.' }}</p>
                                        </div>

                                        @if($lap->status == 'selesai')
                                            @if(!$survei)
                                                <form action="{{ route('pelapor.survei.simpan', $lap->id) }}" method="POST" class="rounded-3xl border border-amber-200 bg-gradient-to-br from-amber-50 to-orange-50 p-5">
                                                    @csrf
                                                    <div class="mb-4 flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                                                        <div>
                                                            <p class="text-[10px] font-black uppercase tracking-widest text-amber-600">Survei Kepuasan</p>
                                                            <h4 class="mt-1 text-base font-black text-slate-950">Bagaimana kualitas penanganannya?</h4>
                                                        </div>
                                                        <span class="rounded-2xl bg-white px-3 py-1 text-xs font-black text-amber-700 shadow-sm">1-5 Rating</span>
                                                    </div>

                                                    <div class="grid gap-3 md:grid-cols-[180px_1fr_auto] md:items-end">
                                                        <div>
                                                            <label class="mb-1.5 block text-xs font-black text-slate-500">Rating</label>
                                                            <select name="rating" required class="field bg-white">
                                                                <option value="5">5 - Sangat Puas</option>
                                                                <option value="4">4 - Puas</option>
                                                                <option value="3">3 - Cukup Puas</option>
                                                                <option value="2">2 - Kurang Puas</option>
                                                                <option value="1">1 - Sangat Buruk</option>
                                                            </select>
                                                        </div>
                                                        <div>
                                                            <label class="mb-1.5 block text-xs font-black text-slate-500">Ulasan / Saran</label>
                                                            <input type="text" name="kritik_saran" placeholder="Opsional, tulis masukan Anda..." class="field bg-white">
                                                        </div>
                                                        <button type="submit" class="rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-500 px-5 py-3 text-xs font-black uppercase tracking-wider text-white shadow-lg shadow-emerald-500/25">
                                                            Kirim
                                                        </button>
                                                    </div>
                                                </form>
                                            @else
                                                <div class="rounded-3xl border border-emerald-200 bg-emerald-50 p-5">
                                                    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                                                        <div>
                                                            <p class="text-[10px] font-black uppercase tracking-widest text-emerald-600">Survei Terkirim</p>
                                                            <p class="mt-1 text-sm font-black text-emerald-950">Rating Anda: {{ $survei->rating }}/5</p>
                                                        </div>
                                                        <span class="text-[10px] font-mono font-bold text-emerald-700">{{ $survei->created_at->format('d/m/Y H:i') }}</span>
                                                    </div>
                                                    @if($survei->kritik_saran)
                                                        <p class="mt-3 border-t border-emerald-200 pt-3 text-sm font-semibold leading-7 text-emerald-800">{{ $survei->kritik_saran }}</p>
                                                    @endif
                                                </div>
                                            @endif
                                        @endif
                                    </div>

                                    <aside class="space-y-3">
                                        <div class="rounded-3xl border border-blue-100 bg-white p-4 shadow-lg shadow-blue-100/60">
                                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Timeline</p>
                                            <div class="mt-4 space-y-4">
                                                @foreach ([
                                                    ['Dikirim', true],
                                                    ['Validasi', in_array($lap->status, ['proses', 'selesai', 'ditolak'])],
                                                    ['Diproses', in_array($lap->status, ['proses', 'selesai'])],
                                                    ['Selesai', $lap->status === 'selesai'],
                                                ] as $step)
                                                    <div class="flex items-center gap-3">
                                                        <span class="h-3 w-3 rounded-full {{ $step[1] ? $meta['dot'] : 'bg-slate-200' }}"></span>
                                                        <span class="text-xs font-black {{ $step[1] ? 'text-slate-800' : 'text-slate-400' }}">{{ $step[0] }}</span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>

                                        @if($lap->foto_bukti_masuk)
                                            <div class="overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-lg shadow-blue-100/60">
                                                <img src="{{ asset('storage/' . $lap->foto_bukti_masuk) }}" alt="Foto Bukti" class="h-44 w-full object-cover">
                                                <div class="p-3">
                                                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Foto Bukti</p>
                                                </div>
                                            </div>
                                        @endif
                                    </aside>
                                </div>
                            </article>
                        @endforeach
                    @endif
                </section>
            </section>
        </div>
    </main>
</body>
</html>
