@extends('layouts.internal')

@section('internal_title', 'Panel Kontrol & Disposisi Bidang')

@section('internal_content')

    @if(session('sukses'))
        <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold animate-fadeIn">
            🚀 {{ session('sukses') }}
        </div>
    @endif

    <div class="border-b border-slate-100 pb-4 mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
        <div>
            <h3 class="text-sm font-black text-slate-900">Pusat Kendali Operasional — {{ $namaBidangAdmin }}</h3>
            <p class="text-[11px] font-medium text-slate-400 mt-0.5">Sistem Manajemen Disposisi Tugas SIPP DISHUB Bojonegoro — Autentikasi Admin Seksi.</p>
        </div>
        <span class="text-[10px] font-black px-3 py-1.5 rounded-xl border uppercase tracking-wider bg-indigo-50 text-indigo-700 border-indigo-200 shadow-sm">
            🏢 Operator Teknis Bidang
        </span>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white border border-slate-200 p-4 rounded-2xl shadow-sm">
            <span class="text-[9px] font-black uppercase tracking-wider text-amber-500 block">Butuh Disposisi</span>
            <span class="text-xl font-black text-slate-900 mt-1 block">{{ $antreanDisposisi->count() }} <span class="text-[10px] text-slate-400 font-bold">Berkas</span></span>
        </div>
        <div class="bg-white border border-slate-200 p-4 rounded-2xl shadow-sm">
            <span class="text-[9px] font-black uppercase tracking-wider text-slate-400 block">Total Dalam Pantauan</span>
            <span class="text-xl font-black text-slate-900 mt-1 block">{{ $monitoringTugas->total() }} <span class="text-[10px] text-blue-500 font-bold">Aduan Aktif</span></span>
        </div>
    </div>

    <div class="space-y-8">
        
        <div class="space-y-4">
            <h4 class="text-xs font-black text-slate-400 uppercase tracking-wider flex items-center gap-1.5">
                📥 Antrean Validasi Penunjukan Petugas Lapangan
            </h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @forelse($antreanDisposisi as $laporan)
                    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm flex flex-col justify-between hover:border-slate-300 transition relative overflow-hidden">
                        <div class="absolute left-0 top-0 bottom-0 w-1 bg-amber-500"></div>
                        
                        <div>
                            <div class="flex justify-between items-start gap-2 mb-2">
                                <span class="bg-slate-50 border border-slate-100 text-[9px] font-mono font-bold px-2 py-0.5 rounded text-slate-500">
                                    BERKAS #{{ $laporan->id }}
                                </span>
                                <span class="text-[10px] text-slate-400 font-semibold">{{ $laporan->created_at->diffForHumans() }}</span>
                            </div>
                            <h5 class="text-sm font-black text-slate-900 tracking-tight leading-tight mb-1">{{ $laporan->judul_laporan }}</h5>
                            <p class="text-[11px] text-slate-400 font-normal leading-relaxed mb-3 truncate">📍 TKP: {{ $laporan->alamat }}</p>
                        </div>

                        <div class="pt-4 border-t border-slate-100 mt-2">
                            <form action="{{ route('admin-bidang.laporan.tunjuk', $laporan->id) }}" method="POST" class="flex gap-2 items-center text-xs">
                                @csrf
                                <div class="flex-1">
                                    <select name="petugas_id" required class="w-full p-2 border border-slate-200 rounded-xl bg-slate-50 font-bold text-slate-700 outline-none focus:bg-white transition">
                                        <option value="">-- Pilih Personil Lapangan --</option>
                                        @foreach($daftarPetugasLapangan as $petugas)
                                            <option value="{{ $petugas->id }}">👤 {{ $petugas->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white text-[11px] font-black px-3 py-2 rounded-xl uppercase tracking-wider transition shrink-0 shadow-sm">
                                    Disposisi
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white border border-slate-200 rounded-2xl p-10 text-center text-slate-400 font-medium text-xs shadow-sm">
                        🤝 Bagus! Tidak ada dokumen antrean pengaduan baru yang tertahan. Semua sudah terdistribusi.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="space-y-4">
            <h4 class="text-xs font-black text-slate-400 uppercase tracking-wider">
                📊 Pemantauan Progres Penanganan Aktif Bidang Anda
            </h4>

            <div class="border border-slate-200 rounded-2xl bg-white overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    @if($monitoringTugas->isEmpty())
                        <div class="p-12 text-center text-slate-400 font-medium text-xs">
                            📭 Belum ada rekaman tugas lapangan yang sedang berjalan saat ini.
                        </div>
                    @else
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-[10px] font-black uppercase tracking-wider text-slate-400">
                                    <th class="p-4 pl-6 w-24">No. Aduan</th>
                                    <th class="p-4">Deskripsi Sarpras Infrastruktur</th>
                                    <th class="p-4">Petugas Lapangan PJ</th>
                                    <th class="p-4 text-center">Status Kerja</th>
                                    <th class="p-4 text-center">Update Akhir</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700 font-semibold">
                                @foreach($monitoringTugas as $mon)
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="p-4 pl-6 font-mono font-black text-slate-900">#{{ $mon->id }}</td>
                                    <td class="p-4">
                                        <div class="text-slate-900 font-bold text-xs">{{ $mon->judul_laporan }}</div>
                                        <div class="text-[10px] text-slate-400 font-normal mt-0.5 truncate max-w-sm">📍 Alamat: {{ $mon->alamat }}</div>
                                    </td>
                                    <td class="p-4">
                                        <span class="text-slate-800 font-bold">👤 {{ $mon->petugas->name ?? 'Belum Ditunjuk' }}</span>
                                    </td>
                                    <td class="p-4 text-center whitespace-nowrap">
                                        @if($mon->status == 'selesai')
                                            <span class="bg-emerald-50 text-emerald-700 border border-emerald-100 text-[10px] font-bold px-2.5 py-0.5 rounded-md uppercase">Rampung</span>
                                        @elseif($mon->status == 'proses')
                                            <span class="bg-amber-50 text-amber-700 border border-amber-100 text-[10px] font-bold px-2.5 py-0.5 rounded-md uppercase">Dalam Perbaikan</span>
                                        @else
                                            <span class="bg-rose-50 text-rose-700 border border-rose-100 text-[10px] font-bold px-2.5 py-0.5 rounded-md uppercase">{{ $mon->status }}</span>
                                        @endif
                                    </td>
                                    <td class="p-4 text-center text-slate-400 font-medium font-mono">
                                        {{ $mon->updated_at->format('d/m/Y') }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        
                        <div class="p-3 border-t border-slate-100 bg-slate-50/30">
                            {{ $monitoringTugas->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

@endsection