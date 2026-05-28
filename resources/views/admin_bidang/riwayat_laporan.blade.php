@extends('layouts.internal')

@section('internal_title', 'Riwayat Laporan Bidang')

@section('internal_content')

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 pb-4 border-b border-slate-100">
        <div>
            <h3 class="text-sm font-black text-slate-900">Arsip Pengaduan Selesai</h3>
            <p class="text-[11px] font-medium text-slate-400 mt-0.5">Daftar rekaman seluruh berkas aduan rumpun bidang Anda yang telah mencapai status final (Selesai/Ditolak).</p>
        </div>
        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-100 px-3 py-1.5 rounded-xl shadow-sm">
            Total Arsip: {{ $arsipRiwayat->total() }} Berkas
        </span>
    </div>

    <div class="border border-slate-200 rounded-2xl bg-white overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            @if($arsipRiwayat->isEmpty())
                <div class="p-16 text-center text-slate-400 font-medium text-xs">
                    📂 Belum ada rekaman berkas laporan final/selesai yang tersimpan dalam arsip bidang Anda.
                </div>
            @else
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[10px] font-black uppercase tracking-wider text-slate-400">
                            <th class="p-4 pl-6 w-24">No. Arsip</th>
                            <th class="p-4">Tanggal Masuk</th>
                            <th class="p-4">Subjek Masalah Infrastruktur</th>
                            <th class="p-4">Eks Petugas PJ</th>
                            <th class="p-4 text-center">Status Akhir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-semibold">
                        @foreach($arsipRiwayat as $arsip)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="p-4 pl-6 font-mono font-black text-slate-400">#ARS-{{ $arsip->id }}</td>
                            
                            <td class="p-4 text-slate-500 font-medium">{{ $arsip->created_at->format('d/m/Y H:i') }} WIB</td>
                            
                            <td class="p-4">
                                <div class="text-slate-900 font-bold text-xs">{{ $arsip->judul_laporan }}</div>
                                <div class="text-[10px] text-slate-400 font-normal mt-0.5 truncate max-w-xs sm:max-w-md">📍 Lokasi: {{ $arsip->alamat }}</div>
                            </td>

                            <td class="p-4 text-slate-600 font-bold whitespace-nowrap">
                                👤 {{ $arsip->petugas->name ?? 'Tidak Ada Petugas' }}
                            </td>

                            <td class="p-4 text-center whitespace-nowrap">
                                @if($arsip->status == 'selesai')
                                    <span class="bg-emerald-50 text-emerald-700 border border-emerald-100 text-[10px] font-black px-2.5 py-0.5 rounded-md uppercase tracking-wide">
                                        ✅ Selesai
                                    </span>
                                @else
                                    <span class="bg-rose-50 text-rose-700 border border-rose-100 text-[10px] font-black px-2.5 py-0.5 rounded-md uppercase tracking-wide">
                                        ❌ Ditolak
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                <div class="p-3 border-t border-slate-100 bg-slate-50/30">
                    {{ $arsipRiwayat->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection