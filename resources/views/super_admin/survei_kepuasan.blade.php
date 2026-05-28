@extends('layouts.internal')

@section('internal_title', 'Survei Kepuasan Pelapor')

@section('internal_content')

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-6">
        <div class="ios-card bg-white p-5 border border-slate-100">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Survei</div>
            <div class="text-3xl font-bold text-slate-900 mt-2 tracking-tight">{{ $totalSurvei }}</div>
        </div>
        <div class="ios-card bg-white p-5 border border-slate-100">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Rata-rata Rating</div>
            <div class="text-3xl font-bold text-amber-500 mt-2 tracking-tight">{{ number_format($rataRating, 2) }} <span class="text-lg text-slate-400 font-medium">/ 5</span></div>
        </div>
        <div class="ios-card bg-white p-5 border border-slate-100">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Sangat Puas</div>
            <div class="text-3xl font-bold text-emerald-600 mt-2 tracking-tight">{{ $ratingTertinggi }}</div>
        </div>
        <div class="ios-card bg-white p-5 border border-slate-100">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Perlu Perhatian</div>
            <div class="text-3xl font-bold text-rose-600 mt-2 tracking-tight">{{ $ratingRendah }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
        <div class="xl:col-span-2 ios-card bg-white p-5 border border-slate-100">
            <form action="{{ route('super-admin.survei.indeks') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 text-[13px] font-semibold">
                <div class="md:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Cari Laporan / Pelapor</label>
                    <input type="text" name="cari" value="{{ $cari ?? '' }}" placeholder="Nama pelapor, judul, atau alamat..." class="w-full p-2.5 border border-slate-200 rounded-xl bg-slate-50 outline-none focus:ring-2 focus:ring-slate-900 transition">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">Rating</label>
                    <select name="rating" class="w-full p-2.5 border border-slate-200 rounded-xl bg-slate-50 outline-none focus:ring-2 focus:ring-slate-900 transition text-slate-700">
                        <option value="semua" {{ !$rating || $rating == 'semua' ? 'selected' : '' }}>Semua Rating</option>
                        @for($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" {{ (string) $rating === (string) $i ? 'selected' : '' }}>{{ $i }} Bintang</option>
                        @endfor
                    </select>
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 bg-slate-900 hover:bg-slate-800 text-white px-4 py-2.5 rounded-full font-bold transition shadow-sm">Saring</button>
                    @if($cari || ($rating && $rating !== 'semua'))
                        <a href="{{ route('super-admin.survei.indeks') }}" class="px-4 py-2.5 bg-rose-50 border border-rose-100 text-rose-600 rounded-full font-bold hover:bg-rose-600 hover:text-white transition">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="ios-card bg-white p-5 border border-slate-100">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-4">Distribusi Rating</div>
            <div class="space-y-3">
                @foreach($distribusiRating as $nilai => $jumlah)
                    @php
                        $persen = $totalSurvei ? round(($jumlah / $totalSurvei) * 100) : 0;
                    @endphp
                    <div class="grid grid-cols-[75px_1fr_40px] items-center gap-3 text-[12px] font-bold text-slate-600">
                        <span>{{ $nilai }} Bintang</span>
                        <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full bg-amber-500 rounded-full" style="width: {{ $persen }}%"></div>
                        </div>
                        <span class="text-right text-slate-400 font-semibold">{{ $jumlah }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="ios-card bg-white overflow-hidden border border-slate-100">
        @if($dataSurvei->isEmpty())
            <div class="p-16 text-center text-slate-500 text-[13px] font-medium">
                Belum ada data survei kepuasan yang sesuai dengan filter.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-[13px]">
                    <thead class="bg-slate-50 border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="p-4 pl-6">Rating</th>
                            <th class="p-4">Pelapor</th>
                            <th class="p-4">Laporan</th>
                            <th class="p-4">Bidang / Petugas</th>
                            <th class="p-4">Kritik & Saran</th>
                            <th class="p-4 text-center">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-semibold">
                        @foreach($dataSurvei as $survei)
                            <tr class="hover:bg-slate-50/60 transition border-b border-slate-100 last:border-0">
                                <td class="p-4 pl-6 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full bg-amber-50 border border-amber-200 text-amber-700 px-3 py-1 font-bold text-[12px]">
                                        {{ $survei->rating }} / 5
                                    </span>
                                </td>
                                <td class="p-4">
                                    <div class="font-bold text-slate-900 text-[14px]">{{ $survei->laporan->nama_pelapor ?? 'Pelapor tidak tersedia' }}</div>
                                    <div class="text-[12px] text-slate-500 font-mono mt-0.5">{{ $survei->laporan->kontak_pelapor ?? '-' }}</div>
                                </td>
                                <td class="p-4 min-w-[220px]">
                                    <a href="{{ route('super-admin.laporan.detail', $survei->laporan_id) }}" class="font-bold text-blue-600 hover:underline text-[13px]">
                                        #{{ $survei->laporan_id }} - {{ $survei->laporan->judul_laporan ?? 'Laporan terhapus' }}
                                    </a>
                                    <div class="text-[12px] text-slate-400 font-medium mt-1">{{ $survei->laporan->alamat ?? '-' }}</div>
                                </td>
                                <td class="p-4">
                                    <div class="font-bold text-slate-800">{{ $survei->laporan->bidang->nama_bidang ?? 'Belum diklasifikasi' }}</div>
                                    <div class="text-[12px] text-slate-500 font-medium mt-0.5">Petugas: {{ $survei->laporan->petugas->name ?? '-' }}</div>
                                </td>
                                <td class="p-4 min-w-[260px] text-slate-600 font-medium leading-relaxed">
                                    {{ $survei->kritik_saran ?: 'Tidak ada kritik atau saran tertulis.' }}
                                </td>
                                <td class="p-4 text-center text-slate-500 text-[12px] whitespace-nowrap">
                                    {{ $survei->created_at->format('d/m/Y H:i') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100 bg-slate-50/40">
                {{ $dataSurvei->links() }}
            </div>
        @endif
    </div>

@endsection
