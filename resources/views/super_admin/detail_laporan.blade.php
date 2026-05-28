@extends('layouts.internal')

@section('internal_title', 'Detail Laporan ' . $laporan->nomor_tiket_publik)

@section('internal_content')

@php
    $statusCfg = match($laporan->status) {
        'selesai'           => ['bg' => '#f0fdf4', 'border' => '#86efac', 'text' => '#16a34a', 'label' => 'Selesai', 'dot' => '#22c55e', 'accent' => 'linear-gradient(135deg,#16a34a,#15803d)'],
        'proses'            => ['bg' => '#eff6ff', 'border' => '#93c5fd', 'text' => '#1d4ed8', 'label' => 'Sedang Diproses', 'dot' => '#3b82f6', 'accent' => 'linear-gradient(135deg,#1d4ed8,#4f46e5)'],
        'ditolak'           => ['bg' => '#fff1f2', 'border' => '#fda4af', 'text' => '#be123c', 'label' => 'Ditolak', 'dot' => '#f43f5e', 'accent' => 'linear-gradient(135deg,#be123c,#9f1239)'],
        default             => ['bg' => '#fffbeb', 'border' => '#fcd34d', 'text' => '#b45309', 'label' => 'Menunggu Validasi', 'dot' => '#f59e0b', 'accent' => 'linear-gradient(135deg,#d97706,#b45309)'],
    };
@endphp

    {{-- Navigation Bar --}}
    <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
        @php
            $backRoute = route('super-admin.laporan.daftar');
            if (auth()->user()->role === 'petugas_lapangan') {
                $backRoute = route('petugas-lapangan.dasbor');
            } elseif (auth()->user()->role === 'admin_bidang') {
                $backRoute = route('admin-bidang.dasbor');
            }
        @endphp
        <a href="{{ $backRoute }}"
           class="inline-flex items-center gap-2 text-[13px] font-bold text-slate-500 hover:text-slate-900 transition px-3 py-2 rounded-xl hover:bg-slate-100">
            ← Kembali
        </a>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-2 text-[12px] font-bold px-4 py-2 rounded-full border"
                  style="background: {{ $statusCfg['bg'] }}; border-color: {{ $statusCfg['border'] }}; color: {{ $statusCfg['text'] }}">
                <span class="h-2 w-2 rounded-full" style="background: {{ $statusCfg['dot'] }}"></span>
                {{ $statusCfg['label'] }}
            </span>
            <a href="{{ route('super-admin.laporan.cetak-pdf', $laporan->id) }}" target="_blank"
               class="inline-flex items-center gap-2 text-[13px] font-bold text-white px-4 py-2 rounded-full transition shadow-sm hover:shadow-md hover:bg-rose-700 bg-rose-600">
                🖨️ Cetak PDF
            </a>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('sukses'))
        <div class="mb-5 flex items-center gap-3 p-4 rounded-xl border border-emerald-200 text-emerald-800 text-[13px] font-bold bg-emerald-50">
            ✅ {{ session('sukses') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ===== KOLOM KIRI (2/3) ===== --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Hero Card Laporan --}}
            <div class="ios-card overflow-hidden">
                {{-- Header berwarna --}}
                <div class="px-6 py-6 text-white relative overflow-hidden bg-blue-600">
                    <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-white/10 blur-2xl"></div>
                    <div class="relative">
                        <div class="flex items-start justify-between gap-4 flex-wrap">
                            <div>
                                <span class="inline-block font-mono text-[11px] font-bold bg-white/20 backdrop-blur-sm border border-white/20 px-3 py-1 rounded-md text-blue-50 tracking-widest mb-3">
                                    {{ $laporan->nomor_tiket_publik }}
                                </span>
                                <h2 class="text-2xl font-bold leading-snug">{{ $laporan->judul_laporan }}</h2>
                                <p class="text-blue-100 text-[13px] mt-2 font-medium">Dilaporkan: {{ $laporan->created_at->format('d F Y, H:i') }} WIB</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Body --}}
                <div class="bg-white p-6">
                    {{-- Info Grid --}}
                    <div class="grid grid-cols-2 gap-4 mb-5">
                        <div class="rounded-xl border border-slate-100 p-4 bg-slate-50">
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">👤 Nama Pelapor</span>
                            <span class="text-[15px] font-semibold text-slate-900">{{ $laporan->nama_pelapor }}</span>
                        </div>
                        <div class="rounded-xl border border-slate-100 p-4 bg-slate-50">
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">📞 Kontak</span>
                            <span class="text-[15px] font-semibold text-slate-900">{{ $laporan->kontak_pelapor }}</span>
                        </div>
                        <div class="rounded-xl border border-slate-100 p-4 bg-slate-50">
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">🏷️ Kategori</span>
                            <span class="text-[15px] font-semibold text-slate-900">{{ $laporan->kategori->nama_kategori }}</span>
                        </div>
                        <div class="rounded-xl border border-slate-100 p-4 bg-slate-50">
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">📅 Tanggal</span>
                            <span class="text-[15px] font-semibold text-slate-900">{{ $laporan->created_at->format('d M Y') }}</span>
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-5">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-2">📝 Deskripsi Kejadian</span>
                        <div class="rounded-xl p-5 text-[14px] text-slate-700 leading-relaxed font-medium border border-slate-100 bg-slate-50">
                            {{ $laporan->deskripsi_laporan }}
                        </div>
                    </div>

                    {{-- Tindakan Validasi (hanya jika menunggu) --}}
                    @if($laporan->status == 'menunggu_validasi' && auth()->user()->role === 'super_admin')
                    <div class="rounded-[16px] border p-5 bg-amber-50 border-amber-200">
                        <h3 class="text-[12px] font-bold text-amber-800 mb-3 uppercase tracking-wider flex items-center gap-2">
                            ⚡ Tindakan Validasi Super Admin
                        </h3>
                        <form action="{{ route('super-admin.laporan.aksi', $laporan->id) }}" method="POST" class="flex flex-col sm:flex-row gap-3">
                            @csrf
                            <select name="pilihan_aksi" required class="flex-1 p-3 border border-amber-200 rounded-xl outline-none bg-white font-semibold text-slate-700 text-[13px] focus:ring-2 focus:ring-amber-100 focus:border-amber-400">
                                <option value="">-- Pilih Instruksi Penanganan --</option>
                                <optgroup label="Salurkan Ke Bidang Dishub">
                                    @foreach($daftarBidang as $b)
                                        <option value="{{ $b->id }}">Teruskan ke {{ $b->nama_bidang }}</option>
                                    @endforeach
                                </optgroup>
                                <optgroup label="Penolakan">
                                    <option value="tolak">❌ Tolak Laporan (Spam / Tidak Valid)</option>
                                </optgroup>
                            </select>
                            <button type="submit" class="text-white text-[13px] font-bold px-6 py-3 rounded-full transition bg-amber-600 hover:bg-amber-700 whitespace-nowrap">
                                ⚡ Eksekusi
                            </button>
                        </form>
                    </div>
                    @endif

                    @if(auth()->user()->role === 'super_admin')
                    {{-- Ubah Status Manual --}}
                    <div class="rounded-[16px] border p-5 mt-4 bg-rose-50 border-rose-200">
                        <h3 class="text-[12px] font-bold text-rose-700 mb-3 uppercase tracking-wider">🔧 Ubah Status Manual (Backup)</h3>
                        <form action="{{ route('super-admin.laporan.ubah-status', $laporan->id) }}" method="POST" class="flex flex-col sm:flex-row gap-3">
                            @csrf
                            <select name="status_baru" required class="flex-1 p-3 border border-rose-200 rounded-xl outline-none bg-white font-semibold text-slate-700 text-[13px] focus:ring-2 focus:ring-rose-100 focus:border-rose-400">
                                <option value="">-- Pilih Status Baru --</option>
                                <option value="menunggu_validasi" {{ $laporan->status == 'menunggu_validasi' ? 'selected' : '' }}>⏳ Menunggu Validasi</option>
                                <option value="proses" {{ $laporan->status == 'proses' ? 'selected' : '' }}>🔄 Sedang Diproses</option>
                                <option value="selesai" {{ $laporan->status == 'selesai' ? 'selected' : '' }}>✅ Selesai</option>
                                <option value="ditolak" {{ $laporan->status == 'ditolak' ? 'selected' : '' }}>❌ Ditolak</option>
                            </select>
                            <button type="submit" onclick="return confirm('Yakin ingin mengubah status secara manual?')"
                                    class="text-white text-[13px] font-bold px-6 py-3 rounded-full transition bg-rose-600 hover:bg-rose-700 whitespace-nowrap">
                                Ubah Status
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Peta --}}
            <div class="ios-card overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 bg-slate-50 flex items-center gap-2">
                    <span class="text-[13px] font-bold text-slate-800">📍 Lokasi TKP</span>
                </div>
                <div class="p-5 bg-white">
                    <p class="text-[13px] font-semibold text-slate-800 mb-1">{{ $laporan->alamat }}</p>
                    @if($laporan->patokan)
                        <p class="text-[12px] text-slate-400 italic mb-4">Patokan: {{ $laporan->patokan }}</p>
                    @else
                        <div class="mb-4"></div>
                    @endif
                    <div id="map-detail" style="width:100%; height:240px; border-radius:12px; border:1px solid #e2e8f0;"></div>
                </div>
            </div>

        </div>

        {{-- ===== KOLOM KANAN (1/3) ===== --}}
        <div class="space-y-6">

            {{-- Foto Bukti Masuk --}}
            <div class="ios-card overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 bg-slate-50 flex items-center gap-2">
                    <span class="text-[13px] font-bold text-slate-800">📸 Foto Bukti Pelapor</span>
                </div>
                <div class="p-5 bg-white">
                    @if($laporan->foto_bukti_masuk)
                        <div class="rounded-xl overflow-hidden border border-slate-200">
                            <a href="{{ asset('storage/' . $laporan->foto_bukti_masuk) }}" target="_blank">
                                <img src="{{ asset('storage/' . $laporan->foto_bukti_masuk) }}" alt="Bukti" class="w-full h-52 object-cover hover:opacity-90 transition duration-300">
                            </a>
                        </div>
                        <p class="text-[11px] text-center text-slate-400 mt-2 font-medium">Klik untuk memperbesar</p>
                    @else
                        <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center bg-slate-50">
                            <span class="text-3xl block mb-2">🤷</span>
                            <p class="text-[12px] font-semibold text-slate-400">Tidak ada foto dilampirkan</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Log Sistem --}}
            <div class="ios-card overflow-hidden bg-slate-900 border-none">
                <div class="px-5 py-4 border-b border-slate-800">
                    <span class="text-[13px] font-bold text-white">📜 Log Sistem</span>
                </div>
                <div class="p-5 text-[12px] font-mono space-y-4 text-slate-400">
                    <div class="border-l-2 border-amber-400 pl-3">
                        <strong class="text-amber-400 block text-[11px] uppercase tracking-wider mb-1 font-semibold">Status Saat Ini</strong>
                        <span class="text-slate-300">{{ $laporan->catatan_status ?? 'Menunggu peninjauan awal.' }}</span>
                    </div>
                    @if($laporan->bidang)
                    <div class="border-l-2 border-blue-400 pl-3">
                        <strong class="text-blue-400 block text-[11px] uppercase tracking-wider mb-1 font-semibold">Didelegasikan Ke</strong>
                        <span class="text-slate-300">Bidang {{ $laporan->bidang->nama_bidang }}</span>
                    </div>
                    @endif
                    @if($laporan->petugas)
                    <div class="border-l-2 border-emerald-400 pl-3">
                        <strong class="text-emerald-400 block text-[11px] uppercase tracking-wider mb-1 font-semibold">Petugas Eksekutor</strong>
                        <span class="text-slate-300">{{ $laporan->petugas->name }}</span>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Bukti Selesai (jika ada) --}}
            @if($laporan->status == 'selesai' && $laporan->foto_bukti_selesai)
            <div class="ios-card overflow-hidden border border-emerald-200">
                <div class="px-5 py-4 border-b border-emerald-100 bg-emerald-50">
                    <span class="text-[13px] font-bold text-emerald-800">🛠️ Hasil Perbaikan</span>
                </div>
                <div class="p-5 bg-white">
                    <div class="rounded-xl overflow-hidden border border-emerald-100 mb-4">
                        <a href="{{ asset('storage/' . $laporan->foto_bukti_selesai) }}" target="_blank">
                            <img src="{{ asset('storage/' . $laporan->foto_bukti_selesai) }}" alt="Bukti Selesai" class="w-full h-40 object-cover hover:opacity-90 transition duration-300">
                        </a>
                    </div>
                    <div class="rounded-xl p-4 border border-emerald-100 bg-emerald-50">
                        <span class="text-[11px] font-bold text-emerald-700 block uppercase mb-1">Catatan Teknis</span>
                        <p class="text-[13px] font-medium text-slate-700">{{ $laporan->catatan_status }}</p>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var latStr = {!! json_encode($laporan->latitude) !!};
            var lngStr = {!! json_encode($laporan->longitude) !!};
            var lat = parseFloat(latStr) || -7.152864;
            var lng = parseFloat(lngStr) || 111.880946;

            var map = L.map('map-detail').setView([lat, lng], 15);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap DISHUB'
            }).addTo(map);

            if (latStr && lngStr) {
                L.marker([lat, lng]).addTo(map).bindPopup(`
                    <div style="min-width:200px;font-family:Inter,sans-serif">
                        <div style="font-size:10px;font-weight:900;color:#2563eb;text-transform:uppercase">{!! json_encode($laporan->nomor_tiket_publik) !!}</div>
                        <strong style="display:block;margin-top:4px;color:#0f172a;font-size:13px">{!! json_encode($laporan->judul_laporan) !!}</strong>
                        <div style="margin-top:6px;font-size:12px;color:#64748b">{!! json_encode($laporan->alamat) !!}</div>
                    </div>
                `).openPopup();
            }
        });
    </script>

@endsection
