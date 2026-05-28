@extends('layouts.internal')

@section('internal_title', 'Riwayat Kerja Personil')

@section('internal_content')

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 pb-4 border-b border-slate-100">
        <div>
            <h3 class="text-sm font-black text-slate-900">Arsip Log Pemeliharaan Selesai</h3>
            <p class="text-[11px] font-medium text-slate-400 mt-0.5">Rekam jejak seluruh penanganan aduan infrastruktur sarpras perhubungan yang berhasil Anda selesaikan.</p>
        </div>
        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-100 px-3 py-1.5 rounded-xl shadow-sm">
            🏆 {{ $dataRiwayat->total() }} Total Tugas Rampung
        </span>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-4 shadow-sm mb-6 max-w-md">
        <form action="{{ route('petugas-lapangan.riwayat.indeks') }}" method="GET" class="flex gap-2 text-xs font-bold">
            <div class="relative flex-1 flex items-center">
                <span class="absolute left-3 text-slate-400 text-xs">🔍</span>
                <input type="text" name="cari" value="{{ $cari ?? '' }}" placeholder="Cari berdasarkan nama jalan / subjek..." class="w-full pl-8 pr-3 py-2 border border-slate-200 rounded-xl bg-slate-50 font-semibold text-slate-700 outline-none focus:bg-white transition">
            </div>
            <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wider transition">
                Cari Log
            </button>
        </form>
    </div>

    <div class="border border-slate-200 rounded-2xl bg-white overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            @if($dataRiwayat->isEmpty())
                <div class="p-16 text-center text-slate-400 font-medium text-xs">
                    📂 Anda belum memiliki riwayat tugas selesai terdaftar di bawah saringan ini.
                </div>
            @else
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[10px] font-black uppercase tracking-wider text-slate-400">
                            <th class="p-4 pl-6 w-24">No. Log</th>
                            <th class="p-4">Kategori</th>
                            <th class="p-4">Rincian Deskripsi Tugas Selesai</th>
                            <th class="p-4 text-center">Tanggal Rampung</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-semibold">
                        @foreach($dataRiwayat as $log)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="p-4 pl-6 font-mono font-black text-slate-400">#LOG-{{ $log->id }}</td>
                            
                            <td class="p-4">
                                <span class="bg-slate-100 border border-slate-200 text-slate-700 text-[9px] font-black px-2.5 py-0.5 rounded-lg uppercase">
                                    📂 {{ $log->kategori->nama_kategori ?? 'Umum' }}
                                </span>
                            </td>
                            
                            <td class="p-4">
                                <a href="{{ route('petugas-lapangan.laporan.detail', $log->id) }}" class="text-slate-900 hover:text-blue-600 font-black text-xs block transition">
                                    {{ $log->judul_laporan }}
                                </a>
                                <div class="text-[10px] text-slate-400 font-normal mt-0.5 truncate max-w-sm">📍 Alamat TKP: {{ $log->alamat }}</div>
                            </td>

                            <td class="p-4 text-center text-slate-500 font-mono font-bold whitespace-nowrap">
                                {{ $log->updated_at->format('d M Y, H:i') }} WIB
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                <div class="p-3 border-t border-slate-100 bg-slate-50/30">
                    {{ $dataRiwayat->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection