@extends('layouts.internal')

@section('internal_title', 'Pusat Rekapitulasi Laporan')

@section('internal_content')

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 pb-4 border-b border-slate-100">
        <div>
            <h3 class="text-2xl font-bold text-slate-900 tracking-tight">Arsip & Rekapitulasi Pengaduan</h3>
            <p class="text-[13px] font-medium text-slate-500 mt-1">Ekstraksi berkas, filter rekapitulasi data bulanan, dan pelacakan dokumen satuan pengaduan warga.</p>
        </div>
        
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('super-admin.laporan.ekspor') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white text-[13px] font-bold px-5 py-2.5 rounded-full transition shadow-sm flex items-center gap-2">
                📊 Unduh Berkas .XLSX
            </a>
            <a href="{{ route('super-admin.rekap.pdf', request()->query()) }}" target="_blank" class="bg-rose-600 hover:bg-rose-700 text-white text-[13px] font-bold px-5 py-2.5 rounded-full transition shadow-sm flex items-center gap-2">
                🖨️ Cetak PDF
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-8">
        
        <div class="xl:col-span-2 ios-card bg-white p-5 border border-slate-100">
            <span class="text-[11px] font-bold uppercase tracking-wider text-blue-600 block mb-4">🗂️ Opsi Filter Rekap Bulanan / Periodik</span>
            
            <form action="{{ route('super-admin.rekap.indeks') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-[13px] font-medium">
                <div>
                    <label class="block text-slate-500 mb-1.5 font-semibold text-[11px] uppercase tracking-wider">Bidang</label>
                    <select name="bidang_id" class="w-full p-2.5 border border-slate-200 rounded-xl bg-slate-50 text-slate-700 font-semibold outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                        <option value="semua">Semua Rumpun</option>
                        @foreach($daftarBidang as $b)
                            <option value="{{ $b->id }}" {{ $bidangId == $b->id ? 'selected' : '' }}>{{ $b->nama_bidang }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-slate-500 mb-1.5 font-semibold text-[11px] uppercase tracking-wider">Status</label>
                    <select name="status" class="w-full p-2.5 border border-slate-200 rounded-xl bg-slate-50 text-slate-700 font-semibold outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                        <option value="semua">Semua Status</option>
                        <option value="menunggu_validasi" {{ $status == 'menunggu_validasi' ? 'selected' : '' }}>Menunggu</option>
                        <option value="proses" {{ $status == 'proses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai" {{ $status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="ditolak" {{ $status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                <div>
                    <label class="block text-slate-500 mb-1.5 font-semibold text-[11px] uppercase tracking-wider">Mulai Tanggal</label>
                    <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}" class="w-full p-2.5 border border-slate-200 rounded-xl bg-slate-50 text-slate-700 font-semibold outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                </div>

                <div class="flex items-end gap-2">
                    <div class="flex-1">
                        <label class="block text-slate-500 mb-1.5 font-semibold text-[11px] uppercase tracking-wider">Sampai Tanggal</label>
                        <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesai }}" class="w-full p-2.5 border border-slate-200 rounded-xl bg-slate-50 text-slate-700 font-semibold outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                    </div>
                    <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white p-3 rounded-xl transition shadow-sm" title="Terapkan Filter">
                        🚀
                    </button>
                </div>
            </form>
        </div>

        <div class="xl:col-span-1 ios-card bg-white p-5 border border-slate-100 flex flex-col justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-600 block mb-4">🔍 Pelacakan Rekap Dokumen Satuan</span>
            </div>
            <form action="{{ route('super-admin.rekap.indeks') }}" method="GET" class="flex gap-2 text-[13px] font-medium">
                <div class="relative flex-1 flex items-center">
                    <span class="absolute left-3 text-slate-400 text-[13px]">🔎</span>
                    <input type="text" name="cari_satuan" value="{{ $cariSatuan ?? '' }}" placeholder="Ketik No. ID Laporan / Nama Warga..." class="w-full pl-9 pr-3 py-2 border border-slate-200 rounded-full bg-slate-50 font-semibold text-slate-700 outline-none focus:bg-white focus:ring-2 focus:ring-slate-900 transition">
                </div>
                <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white px-5 py-2 rounded-full text-[13px] font-bold transition shadow-sm">
                    Cari
                </button>
            </form>
        </div>
    </div>

    @if($bidangId || $status || ($tanggalMulai && $tanggalSelesai) || $cariSatuan)
    <div class="mb-5 flex items-center justify-between">
        <span class="text-[12px] font-bold text-slate-500 bg-slate-50 border border-slate-200 px-4 py-1.5 rounded-full">
            Menampilkan data pencarian rekap: <span class="text-slate-900 font-bold">{{ $dataRekap->total() }} Laporan Terekam</span>
        </span>
        <a href="{{ route('super-admin.rekap.indeks') }}" class="text-[12px] font-bold text-rose-600 hover:underline bg-rose-50 px-3 py-1.5 rounded-full">✕ Bersihkan Saringan</a>
    </div>
    @endif

    <div class="ios-card bg-white overflow-hidden border border-slate-100">
        <div class="overflow-x-auto">
            @if($dataRekap->isEmpty())
                <div class="p-16 text-center text-slate-500 font-medium text-[13px]">
                    📁 Tidak ada arsip dokumen pengaduan yang sesuai dengan filter pencarian rekap saat ini.
                </div>
            @else
                <table class="w-full text-left text-[13px] border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="p-4 pl-6 w-24">No. Berkas</th>
                            <th class="p-4">Tanggal Masuk</th>
                            <th class="p-4">Subjek Pengaduan</th>
                            <th class="p-4">Rumpun Bidang</th>
                            <th class="p-4 text-center">Status Akhir</th>
                            <th class="p-4 text-center">Berkas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-semibold">
                        @foreach($dataRekap as $r)
                        <tr class="hover:bg-slate-50/50 transition border-b border-slate-100 last:border-0">
                            <td class="p-4 pl-6 font-mono font-bold text-slate-900">#{{ $r->id }}</td>
                            
                            <td class="p-4 text-slate-500 font-medium">{{ $r->created_at->format('d/m/Y H:i') }} WIB</td>
                            
                            <td class="p-4">
                                <div class="text-slate-900 font-bold text-[14px]">{{ $r->judul_laporan }}</div>
                                <div class="text-[12px] text-slate-400 font-normal mt-1 truncate max-w-xs">📍 TKP: {{ $r->alamat }}</div>
                            </td>

                            <td class="p-4 text-slate-600 font-bold">
                                {{ $r->bidang->nama_bidang ?? 'Belum Diklasifikasi' }}
                            </td>

                            <td class="p-4 text-center whitespace-nowrap">
                                @if($r->status == 'selesai')
                                    <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold px-3 py-1 rounded-full uppercase">Selesai</span>
                                @elseif($r->status == 'proses')
                                    <span class="bg-amber-50 text-amber-700 border border-amber-200 text-[11px] font-bold px-3 py-1 rounded-full uppercase">Proses</span>
                                @elseif($r->status == 'ditolak')
                                    <span class="bg-rose-50 text-rose-700 border border-rose-200 text-[11px] font-bold px-3 py-1 rounded-full uppercase">Ditolak</span>
                                @else
                                    <span class="bg-blue-50 text-blue-700 border border-blue-200 text-[11px] font-bold px-3 py-1 rounded-full uppercase">Menunggu</span>
                                @endif
                            </td>

                            <td class="p-4 text-center">
                                <a href="{{ route('super-admin.laporan.cetak-pdf', $r->id) }}" target="_blank" class="inline-flex items-center gap-1 bg-slate-50 hover:bg-slate-900 text-slate-700 hover:text-white border border-slate-200 text-[11px] font-bold px-4 py-1.5 rounded-full transition shadow-sm" title="Cetak Surat Laporan PDF">
                                    🖨️ PDF
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                <div class="p-3 border-t border-slate-100 bg-slate-50/30">
                    {{ $dataRekap->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
