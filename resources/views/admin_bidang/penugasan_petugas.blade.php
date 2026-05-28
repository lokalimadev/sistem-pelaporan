@extends('layouts.internal')

@section('internal_title', 'Monitoring Penugasan Petugas')

@section('internal_content')

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 pb-4 border-b border-slate-100">
        <div>
            <h3 class="text-sm font-black text-slate-900">Pemantauan Progres Lapangan</h3>
            <p class="text-[11px] font-medium text-slate-400 mt-0.5">Daftar penugasan aktif yang saat ini sedang ditangani oleh personil lapangan di bawah pengawasan bidang Anda.</p>
        </div>
        <span class="text-[10px] font-mono font-bold text-blue-700 bg-blue-50 border border-blue-100 px-3 py-1.5 rounded-xl shadow-sm">
            Tugas Berjalan: {{ $daftarPenugasan->total() }} Lokasi
        </span>
    </div>

    <div class="border border-slate-200 rounded-2xl bg-white overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            @if($daftarPenugasan->isEmpty())
                <div class="p-16 text-center text-slate-400 font-medium text-xs">
                    🏃‍♂️ Tenang! Saat ini belum ada penugasan lapangan aktif yang sedang berjalan di bidang Anda.
                </div>
            @else
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[10px] font-black uppercase tracking-wider text-slate-400">
                            <th class="p-4 pl-6 w-24">ID Tugas</th>
                            <th class="p-4">Informasi Infrastruktur & TKP</th>
                            <th class="p-4">Kategori</th>
                            <th class="p-4">Petugas Penanggung Jawab</th>
                            <th class="p-4 text-center">Status Kerja</th>
                            <th class="p-4 text-center">Navigasi Rute</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-semibold">
                        @foreach($daftarPenugasan as $tugas)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="p-4 pl-6 font-mono font-black text-slate-900">#TSK-{{ $tugas->id }}</td>
                            
                            <td class="p-4">
                                <div class="text-slate-900 font-bold text-xs">{{ $tugas->judul_laporan }}</div>
                                <div class="text-[10px] text-slate-400 font-normal mt-0.5 truncate max-w-xs sm:max-w-sm">📍 Alamat: {{ $tugas->alamat }}</div>
                            </td>

                            <td class="p-4 whitespace-nowrap">
                                <span class="bg-slate-100 border border-slate-200 text-slate-700 text-[9px] font-black px-2.5 py-0.5 rounded-md uppercase">
                                    📂 {{ $tugas->kategori->nama_kategori ?? 'Umum' }}
                                </span>
                            </td>

                            <td class="p-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-slate-900 text-white font-black text-[10px] flex items-center justify-center shadow-sm uppercase">
                                        {{ substr($tugas->petugas->name ?? 'PL', 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="text-slate-900 font-black text-xs">👤 {{ $tugas->petugas->name ?? 'Tidak Ada' }}</div>
                                        <div class="text-[9px] text-slate-400 font-normal mt-0.5">📱 {{ $tugas->petugas->phone_number ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="p-4 text-center whitespace-nowrap">
                                <span class="bg-amber-50 text-amber-700 border border-amber-100 text-[10px] font-black px-2.5 py-0.5 rounded-md uppercase tracking-wide flex items-center justify-center gap-1 max-w-[140px] mx-auto animate-pulse">
                                    ⚙️ Dalam Perbaikan
                                </span>
                            </td>

                            <td class="p-4 text-center whitespace-nowrap">
                                @if($tugas->latitude && $tugas->longitude)
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ $tugas->latitude }},{{ $tugas->longitude }}" target="_blank" title="{{ $tugas->nomor_tiket_publik }} - {{ $tugas->judul_laporan }} | Petugas: {{ $tugas->petugas->name ?? 'Belum ada' }} | Alamat: {{ $tugas->alamat }}" class="inline-flex items-center gap-1 bg-slate-100 hover:bg-slate-900 text-slate-700 hover:text-white border border-slate-200 text-[10px] font-black px-2.5 py-1 rounded-lg transition uppercase tracking-wider">
                                        🗺️ Lihat Peta
                                    </a>
                                @else
                                    <span class="text-slate-300 font-normal italic text-[10px]">Koordinat Kosong</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                <div class="p-3 border-t border-slate-100 bg-slate-50/30">
                    {{ $daftarPenugasan->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
