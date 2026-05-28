@extends('layouts.internal')

@section('internal_title', 'Field Mission Control — Dasbor Petugas')

@section('internal_content')

    @if(session('sukses'))
        <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold animate-fadeIn">
            🚀 {{ session('sukses') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold space-y-1">
            Gagal menyelesaikan tugas:
            <ul class="list-disc pl-4 font-medium">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="border-b border-slate-100 pb-4 mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <div>
            <h3 class="text-sm font-black text-slate-900">Selamat Bertugas, {{ auth()->user()->name }}</h3>
            <p class="text-[11px] font-medium text-slate-400 mt-0.5">Sistem Manajemen Pengaduan SIPP DISHUB Bojonegoro — Panel Operasional Lapangan.</p>
        </div>
        <span class="text-[10px] font-black px-3 py-1.5 rounded-xl border uppercase tracking-wider bg-teal-50 text-teal-700 border-teal-200 shadow-sm">
            🟢 On Patrol / Aktif
        </span>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-slate-200 p-4 rounded-2xl shadow-sm">
            <span class="text-[9px] font-black uppercase tracking-wider text-slate-400 block">Tugas Berjalan</span>
            <span class="text-xl font-black text-slate-900 mt-1 block">{{ $tugasAktif->count() }} <span class="text-[10px] text-amber-500 font-bold">Lokasi</span></span>
        </div>
        <div class="bg-white border border-slate-200 p-4 rounded-2xl shadow-sm">
            <span class="text-[9px] font-black uppercase tracking-wider text-slate-400 block">Total Rampung</span>
            <span class="text-xl font-black text-slate-900 mt-1 block">{{ $riwayatSelesai->total() }} <span class="text-[10px] text-emerald-500 font-bold">Perkara</span></span>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
        
        <div class="xl:col-span-2 space-y-5">
            <div class="flex justify-between items-center">
                <h4 class="text-xs font-black text-slate-400 uppercase tracking-wider">📋 Antrean Penugasan Lapangan Aktif</h4>
            </div>

            @forelse($tugasAktif as $tugas)
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex flex-col justify-between hover:border-slate-300 transition relative overflow-hidden">
                    <div class="absolute left-0 top-0 bottom-0 w-1 bg-amber-500"></div>

                    <div class="pl-2">
                        <div class="flex flex-wrap justify-between items-start gap-2 mb-3">
                            <div>
                                <span class="bg-slate-50 border border-slate-100 text-[9px] font-mono font-bold px-2 py-0.5 rounded text-slate-500">
                                    DOKUMENTASI #{{ $tugas->id }}
                                </span>
                                <span class="bg-blue-50 text-blue-700 text-[9px] font-black px-2 py-0.5 rounded ml-1 uppercase">
                                    📂 {{ $tugas->kategori->nama_kategori ?? 'Umum' }}
                                </span>
                            </div>
                            <span class="text-[10px] text-slate-400 font-medium">{{ $tugas->created_at->diffForHumans() }}</span>
                        </div>

                        <div class="flex justify-between gap-3 items-start mb-1.5">
                            <h4 class="text-base font-black text-slate-900 tracking-tight leading-tight">{{ $tugas->judul_laporan }}</h4>
                            <a href="{{ route('petugas-lapangan.laporan.detail', $tugas->id) }}" class="shrink-0 text-[10px] text-blue-700 font-bold bg-blue-50 border border-blue-100 px-2.5 py-1 rounded hover:bg-blue-600 hover:text-white transition">Lihat Detail</a>
                        </div>
                        <p class="text-xs text-slate-500 font-normal leading-relaxed mb-4">{{ $tugas->deskripsi_laporan ?? 'Tidak ada catatan kronologi tertulis dari pelapor.' }}</p>

                        <div class="bg-slate-50 border border-slate-100/70 p-3 rounded-xl text-xs font-semibold text-slate-700 space-y-2 mb-4">
                            <div class="flex items-start gap-1.5">
                                <span class="text-slate-400">📍</span>
                                <p class="leading-normal"><span class="text-slate-400 font-bold block text-[10px] uppercase">Lokasi Kejadian (TKP):</span>{{ $tugas->alamat }}</p>
                            </div>
                            @if($tugas->latitude && $tugas->longitude)
                            <div class="pt-1.5 border-t border-slate-200/50 flex justify-between items-center">
                                <span class="text-[10px] font-mono text-slate-400">GPS: {{ $tugas->latitude }}, {{ $tugas->longitude }}</span>
                                <a href="https://www.google.com/maps/search/?api=1&query={{ $tugas->latitude }},{{ $tugas->longitude }}" target="_blank" title="{{ $tugas->nomor_tiket_publik }} - {{ $tugas->judul_laporan }} | Status: {{ $tugas->status }} | Alamat: {{ $tugas->alamat }}" class="text-[10px] text-blue-600 font-black hover:underline flex items-center gap-1">
                                    🗺️ Buka di Google Maps
                                </a>
                            </div>
                            @endif
                        </div>

                        <div class="pt-4 border-t border-slate-100">
                            <form action="{{ route('petugas-lapangan.selesai', $tugas->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3" onsubmit="return confirm('Apakah Anda menyatakan bahwa perbaikan di lokasi ini telah rampung 100%?')">
                                @csrf
                                <div>
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Foto Bukti Selesai</label>
                                    <input type="file" name="foto_bukti_selesai" accept="image/jpeg,image/png,image/jpg" required class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-black file:bg-slate-900 file:text-white hover:file:bg-slate-800 bg-slate-50 border border-slate-200 rounded-xl p-1">
                                </div>

                                <div>
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-wider mb-1">Catatan Penanganan</label>
                                    <textarea name="catatan_petugas" rows="2" required placeholder="Tulis ringkasan tindakan perbaikan..." class="w-full text-xs p-2.5 border border-slate-200 rounded-xl bg-slate-50 font-medium text-slate-700 outline-none focus:bg-white focus:ring-2 focus:ring-emerald-600 transition resize-none"></textarea>
                                </div>

                                <div class="flex justify-end">
                                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-black px-4 py-2 rounded-xl transition shadow-sm uppercase tracking-wider flex items-center gap-1.5">
                                    ⚙️ Laporkan Selesai Perbaikan
                                </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white border border-slate-200 rounded-2xl p-12 text-center text-slate-400 font-medium text-xs shadow-sm">
                    ☕ Luar biasa! Belum ada memo penugasan aktif untuk Anda hari ini. Selamat beristirahat sejenak!
                </div>
            @endforelse
        </div>

        <div class="xl:col-span-1 space-y-5">
            <h4 class="text-xs font-black text-slate-400 uppercase tracking-wider">📜 Riwayat Hasil Kerja Anda</h4>

            <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm space-y-4">
                @forelse($riwayatSelesai as $riwayat)
                    <div class="p-3 border border-slate-100 rounded-xl bg-slate-50/40 hover:bg-slate-50 transition text-xs font-semibold">
                        <div class="flex justify-between items-center mb-1.5">
                            <span class="font-mono font-black text-slate-800">#LOG-{{ $riwayat->id }}</span>
                            <span class="bg-emerald-50 text-emerald-700 text-[8px] font-black px-2 py-0.5 rounded uppercase tracking-wide border border-emerald-100">Rampung</span>
                        </div>
                        <h5 class="text-xs font-black text-slate-900 leading-tight mb-1 truncate">{{ $riwayat->judul_laporan }}</h5>
                        <div class="text-[10px] text-slate-400 font-medium"> selesai: {{ $riwayat->updated_at->format('d M Y') }}</div>
                    </div>
                @empty
                    <div class="p-6 text-center text-slate-400 italic text-xs">
                        Belum ada riwayat berkas penugasan selesai terekam di akun ini.
                    </div>
                @endforelse

                <div class="pt-2 border-t border-slate-100">
                    {{ $riwayatSelesai->links() }}
                </div>
            </div>
        </div>
    </div>

@endsection
