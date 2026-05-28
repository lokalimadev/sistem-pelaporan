@extends('layouts.internal')

@section('internal_title', 'Antrean Laporan Masuk')

@section('internal_content')

    @if(session('sukses'))
        <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold animate-fadeIn">
            🚀 {{ session('sukses') }}
        </div>
    @endif

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 pb-4 border-b border-slate-100">
        <div>
            <h3 class="text-sm font-black text-slate-900">Validasi & Delegasi Aduan Masuk</h3>
            <p class="text-[11px] font-medium text-slate-400 mt-0.5">Daftar berkas pengaduan infrastruktur perhubungan yang masuk ke bidang Anda dan membutuhkan penunjukan personil.</p>
        </div>
        <span class="text-[10px] font-mono font-bold text-amber-700 bg-amber-50 border border-amber-100 px-3 py-1.5 rounded-xl shadow-sm">
            Total Antrean: {{ $antreanDisposisi->count() }} Berkas
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        @forelse($antreanDisposisi as $laporan)
            <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex flex-col justify-between hover:border-slate-300 transition relative overflow-hidden">
                <div class="absolute left-0 top-0 bottom-0 w-1 bg-amber-500"></div>
                
                <div>
                    <div class="flex justify-between items-start gap-2 mb-3">
                        <div class="flex items-center gap-1.5">
                            <span class="bg-slate-50 border border-slate-100 text-[9px] font-mono font-bold px-2 py-0.5 rounded text-slate-500">
                                {{ $laporan->nomor_tiket_publik }}
                            </span>
                            <span class="bg-blue-50 text-blue-700 text-[9px] font-black px-2 py-0.5 rounded uppercase">
                                📂 {{ $laporan->kategori->nama_kategori ?? 'Umum' }}
                            </span>
                        </div>
                        <span class="text-[10px] text-slate-400 font-semibold">{{ $laporan->created_at->diffForHumans() }}</span>
                    </div>

                    <h4 class="text-sm font-black text-slate-900 tracking-tight leading-tight mb-1.5">{{ $laporan->judul_laporan }}</h4>
                    <p class="text-xs text-slate-500 font-normal leading-relaxed mb-4">{{ $laporan->deskripsi_laporan ?? 'Tidak ada catatan tertulis dari pelapor.' }}</p>

                    <div class="bg-slate-50 p-3 rounded-xl text-xs font-semibold text-slate-700 flex items-start gap-1.5 mb-4 border border-slate-100">
                        <span class="text-slate-400 shrink-0">📍</span>
                        <p class="leading-normal"><span class="text-slate-400 font-bold block text-[9px] uppercase tracking-wide">Titik Lokasi Kejadian:</span>{{ $laporan->alamat }}</p>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 mt-2">
                    <form action="{{ route('admin-bidang.laporan.tunjuk', $laporan->id) }}" method="POST" class="flex gap-2 items-center text-xs">
                        @csrf
                        <div class="flex-1">
                            <select name="petugas_id" required class="w-full p-2 border border-slate-200 rounded-xl bg-slate-50 font-bold text-slate-700 outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                                <option value="">-- Pilih Anggota Lapangan --</option>
                                @foreach($daftarPetugasLapangan as $petugas)
                                    <option value="{{ $petugas->id }}">👤 {{ $petugas->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white text-[11px] font-black px-4 py-2 rounded-xl uppercase tracking-wider transition shrink-0 shadow-sm">
                            Delegasikan
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white border border-slate-200 rounded-2xl p-16 text-center text-slate-400 font-medium text-xs shadow-sm">
                ☕ Bersih! Belum ada berkas pengaduan masuk baru yang mengantre di rumpun kerja bidang Anda saat ini.
            </div>
        @endforelse
    </div>

@endsection
