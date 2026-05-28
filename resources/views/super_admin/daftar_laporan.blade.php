@extends('layouts.internal')

@section('internal_title', 'Katalog Pengaduan SIPP')

@section('internal_content')

    {{-- Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Katalog Pengaduan</h2>
            <p class="text-[13px] font-medium text-slate-500 mt-1">Pantau, filter, dan kelola seluruh laporan masuk dari masyarakat.</p>
        </div>
        <span class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-[13px] font-bold text-blue-700 bg-blue-50 border border-blue-100">
            📋 Total: {{ $semuaLaporan->total() }} Laporan
        </span>
    </div>

    {{-- Filter Panel --}}
    <div class="ios-card p-5 mb-5 bg-white border border-slate-100">
        <form action="{{ route('super-admin.laporan.daftar') }}" method="GET">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">🏢 Filter Bidang</label>
                    <select name="bidang_id" onchange="this.form.submit()" class="w-full text-[13px] p-2.5 border border-slate-200 rounded-xl bg-slate-50 font-semibold text-slate-700 outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition">
                        <option value="semua" {{ $bidangId == 'semua' || !$bidangId ? 'selected' : '' }}>📁 Semua Bidang</option>
                        <option value="belum_disalurkan" {{ $bidangId == 'belum_disalurkan' ? 'selected' : '' }}>⏳ Belum Disalurkan</option>
                        @foreach($daftarBidang as $b)
                            <option value="{{ $b->id }}" {{ $bidangId == $b->id ? 'selected' : '' }}>🏢 {{ $b->nama_bidang }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">🔖 Filter Status</label>
                    <select name="status" onchange="this.form.submit()" class="w-full text-[13px] p-2.5 border border-slate-200 rounded-xl bg-slate-50 font-semibold text-slate-700 outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition">
                        <option value="semua" {{ $status == 'semua' || !$status ? 'selected' : '' }}>🗂️ Semua Status</option>
                        <option value="menunggu_validasi" {{ $status == 'menunggu_validasi' ? 'selected' : '' }}>⏳ Menunggu Validasi</option>
                        <option value="proses" {{ $status == 'proses' ? 'selected' : '' }}>🔄 Sedang Diproses</option>
                        <option value="selesai" {{ $status == 'selesai' ? 'selected' : '' }}>✅ Selesai</option>
                        <option value="ditolak" {{ $status == 'ditolak' ? 'selected' : '' }}>❌ Ditolak</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2">🔍 Pencarian</label>
                    <div class="relative flex items-center gap-2">
                        <div class="relative flex-1">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[12px]">🔍</span>
                            <input type="text" name="cari" value="{{ $cari ?? '' }}" placeholder="Pelapor, judul, lokasi..." class="w-full pl-9 pr-4 py-2.5 border border-slate-200 rounded-xl text-[13px] font-medium outline-none bg-slate-50 focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition">
                        </div>
                        @if($cari || ($status && $status != 'semua') || ($bidangId && $bidangId != 'semua'))
                            <a href="{{ route('super-admin.laporan.daftar') }}" class="shrink-0 bg-white border border-rose-200 text-rose-600 text-[13px] font-bold px-4 py-2.5 rounded-xl hover:bg-rose-50 transition" title="Reset">✕</a>
                        @else
                            <button type="submit" class="shrink-0 text-white text-[13px] font-bold px-5 py-2.5 rounded-xl transition bg-blue-600 hover:bg-blue-700">Cari</button>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- Status Summary Pills --}}
    @php
        $allStatus = [
            'menunggu_validasi' => ['label' => 'Validasi', 'bg' => '#fffbeb', 'border' => '#fde68a', 'text' => '#b45309', 'dot' => '#f59e0b'],
            'proses'            => ['label' => 'Diproses', 'bg' => '#eff6ff', 'border' => '#bfdbfe', 'text' => '#1d4ed8', 'dot' => '#3b82f6'],
            'selesai'           => ['label' => 'Selesai',  'bg' => '#f0fdf4', 'border' => '#bbf7d0', 'text' => '#15803d', 'dot' => '#22c55e'],
            'ditolak'           => ['label' => 'Ditolak',  'bg' => '#fff1f2', 'border' => '#fecdd3', 'text' => '#be123c', 'dot' => '#f43f5e'],
        ];
        $statusCounts = \App\Models\Laporan::selectRaw('status, COUNT(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status');
    @endphp
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        @foreach($allStatus as $key => $cfg)
        <a href="{{ route('super-admin.laporan.daftar', ['status' => $key]) }}"
           class="ios-card flex items-center gap-3 px-4 py-3 transition hover:bg-slate-50/50"
           style="border-left: 4px solid {{ $cfg['dot'] }}">
            <span class="h-3 w-3 rounded-full shrink-0" style="background: {{ $cfg['dot'] }}"></span>
            <div>
                <div class="text-lg font-bold text-slate-900">{{ $statusCounts[$key] ?? 0 }}</div>
                <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">{{ $cfg['label'] }}</div>
            </div>
        </a>
        @endforeach
    </div>

    {{-- Table --}}
    <div class="ios-card bg-white overflow-hidden">
        @if($semuaLaporan->isEmpty())
            <div class="py-20 text-center">
                <div class="text-4xl mb-3">📭</div>
                <p class="text-[15px] font-semibold text-slate-600">Tidak ada laporan ditemukan</p>
                <p class="text-[13px] text-slate-400 mt-1">Coba ubah kombinasi filter Anda</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-[13px] border-collapse">
                    <thead>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100 bg-slate-50">
                            <th class="px-5 py-4">No. Tiket</th>
                            <th class="px-5 py-4">Pelapor</th>
                            <th class="px-5 py-4">Laporan & Lokasi</th>
                            <th class="px-5 py-4">Bidang</th>
                            <th class="px-5 py-4 text-center">Status</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($semuaLaporan as $lap)
                        @php
                            $statusStyle = match($lap->status) {
                                'selesai'           => ['bg' => '#f0fdf4', 'border' => '#bbf7d0', 'text' => '#15803d', 'label' => 'Selesai'],
                                'proses'            => ['bg' => '#eff6ff', 'border' => '#bfdbfe', 'text' => '#1d4ed8', 'label' => 'Diproses'],
                                'ditolak'           => ['bg' => '#fff1f2', 'border' => '#fecdd3', 'text' => '#be123c', 'label' => 'Ditolak'],
                                default             => ['bg' => '#fffbeb', 'border' => '#fde68a', 'text' => '#b45309', 'label' => 'Menunggu'],
                            };
                            $rowAccent = match($lap->status) {
                                'selesai'  => '#22c55e',
                                'proses'   => '#3b82f6',
                                'ditolak'  => '#f43f5e',
                                default    => '#f59e0b',
                            };
                        @endphp
                        <tr class="border-b border-slate-100 hover:bg-slate-50/50 transition group" style="border-left: 3px solid {{ $rowAccent }}">
                            <td class="px-5 py-4">
                                <span class="font-mono text-[11px] font-bold text-blue-700 bg-blue-50 border border-blue-100 px-2 py-0.5 rounded-md block w-fit">
                                    {{ $lap->nomor_tiket_publik }}
                                </span>
                                <span class="text-[11px] text-slate-400 block mt-1.5 font-medium">{{ $lap->created_at->format('d M Y') }}</span>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-8 w-8 shrink-0 rounded-full flex items-center justify-center text-[10px] font-bold text-white bg-slate-900">
                                        {{ strtoupper(substr($lap->nama_pelapor, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-slate-900">{{ $lap->nama_pelapor }}</div>
                                        <div class="text-[11px] text-slate-400 font-mono mt-0.5">{{ $lap->kontak_pelapor }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-4 max-w-[260px]">
                                <div class="font-semibold text-slate-900 leading-snug truncate">{{ $lap->judul_laporan }}</div>
                                <div class="mt-1.5 truncate">
                                    @if($lap->latitude && $lap->longitude)
                                        <a href="https://www.google.com/maps?q={{ $lap->latitude }},{{ $lap->longitude }}" target="_blank" class="text-[12px] text-blue-600 hover:text-blue-800 hover:underline inline-flex items-center gap-1 font-medium transition" title="Buka di Google Maps">
                                            📍 {{ $lap->alamat }} ↗
                                        </a>
                                    @else
                                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($lap->alamat) }}" target="_blank" class="text-[12px] text-blue-600 hover:text-blue-800 hover:underline inline-flex items-center gap-1 font-medium transition" title="Cari di Google Maps">
                                            📍 {{ $lap->alamat }} ↗
                                        </a>
                                    @endif
                                </div>
                                <div class="text-[11px] text-slate-500 mt-1.5">
                                    <span class="bg-slate-100 px-2 py-0.5 rounded-md font-medium">{{ $lap->kategori->nama_kategori ?? '-' }}</span>
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                @if(!$lap->bidang)
                                    <form action="{{ route('super-admin.laporan.lempar', $lap->id) }}" method="POST" class="flex items-center gap-1">
                                        @csrf
                                        <select name="bidang_id" onchange="this.form.submit()" class="text-[12px] px-2.5 py-1.5 border border-slate-200 rounded-lg outline-none bg-slate-50 cursor-pointer text-slate-700 font-medium w-full max-w-[140px]">
                                            <option value="">-- Lempar ke Bidang --</option>
                                            @foreach($daftarBidang as $b)
                                                <option value="{{ $b->id }}">{{ $b->nama_bidang }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                @else
                                    <div class="mb-2">
                                        <span class="inline-block text-[11px] font-bold px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 border border-blue-100">
                                            {{ $lap->bidang->nama_bidang }}
                                        </span>
                                    </div>
                                    
                                    @if(!$lap->petugas)
                                        <form action="{{ route('super-admin.laporan.tunjuk', $lap->id) }}" method="POST">
                                            @csrf
                                            <select name="petugas_id" onchange="this.form.submit()" class="text-[12px] px-2.5 py-1.5 border border-amber-200 bg-amber-50 rounded-lg outline-none cursor-pointer w-full max-w-[140px] text-amber-700 font-semibold transition hover:border-amber-400 focus:ring-1 focus:ring-amber-500">
                                                <option value="">-- Tunjuk Petugas --</option>
                                                @foreach($daftarPetugas->where('bidang_id', $lap->bidang_id) as $p)
                                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    @else
                                        <div class="text-[11px] text-emerald-700 font-bold flex items-center gap-1 bg-emerald-50 border border-emerald-100 px-2.5 py-1 rounded-md w-fit">
                                            👤 {{ $lap->petugas->name }}
                                        </div>
                                    @endif
                                @endif
                            </td>

                            <td class="px-5 py-4 text-center">
                                <form action="{{ route('super-admin.laporan.ubah-status', $lap->id) }}" method="POST">
                                    @csrf
                                    <select name="status_baru" onchange="this.form.submit()" class="text-[11px] font-bold px-3 py-1.5 rounded-full border outline-none cursor-pointer transition w-full max-w-[130px]" style="background: {{ $statusStyle['bg'] }}; border-color: {{ $statusStyle['border'] }}; color: {{ $statusStyle['text'] }}; text-align-last: center;">
                                        <option value="menunggu_validasi" {{ $lap->status == 'menunggu_validasi' ? 'selected' : '' }}>Menunggu Validasi</option>
                                        <option value="proses" {{ $lap->status == 'proses' ? 'selected' : '' }}>Diproses</option>
                                        <option value="selesai" {{ $lap->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                        <option value="ditolak" {{ $lap->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                    </select>
                                </form>
                            </td>

                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('super-admin.laporan.detail', $lap->id) }}"
                                   class="inline-flex items-center gap-1.5 text-[12px] font-bold px-4 py-2 rounded-full bg-slate-900 text-white transition hover:bg-slate-800">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-5 py-4 border-t border-slate-100 bg-slate-50">
                {{ $semuaLaporan->links() }}
            </div>
        @endif
    </div>

@endsection
