@extends('layouts.internal')

@section('internal_title', 'Katalog Penugasan Lapangan')

@section('internal_content')

    @if(session('sukses'))
        <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">
            🎉 {{ session('sukses') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold space-y-1">
            ⚠️ Gagal memproses data:
            <ul class="list-disc pl-4 font-medium">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 pb-4 border-b border-slate-100">
        <div>
            <h3 class="text-sm font-black text-slate-900">Katalog Kendali Tugas Lapangan</h3>
            <p class="text-[11px] font-medium text-slate-400 mt-0.5">Daftar rekaman log kerja, pelacakan instruksi disposisi, dan pelaporan mandiri penugasan Anda.</p>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm mb-6">
        <form action="{{ route('petugas-lapangan.tugas.indeks') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs font-bold">
            <div>
                <label class="block text-slate-400 mb-1 font-semibold text-[10px] uppercase">Saring Status</label>
                <select name="status" class="w-full p-2 border border-slate-200 rounded-xl bg-slate-50 text-slate-700 font-bold outline-none focus:bg-white transition">
                    <option value="semua">Semua Status Kerja</option>
                    <option value="proses" {{ $status == 'proses' ? 'selected' : '' }}>🔄 Dalam Perbaikan (Aktif)</option>
                    <option value="selesai" {{ $status == 'selesai' ? 'selected' : '' }}>✅ Sukses Dirampungkan</option>
                </select>
            </div>

            <div class="md:col-span-2 flex items-end gap-2">
                <div class="flex-1">
                    <label class="block text-slate-400 mb-1 font-semibold text-[10px] uppercase">Cari Subjek / Alamat TKP</label>
                    <div class="relative flex items-center">
                        <span class="absolute left-3 text-slate-400 text-xs">🔍</span>
                        <input type="text" name="cari" value="{{ $cari ?? '' }}" placeholder="Ketik kata kunci nama jalan atau kerusakan sarpras..." class="w-full pl-8 pr-3 py-2 border border-slate-200 rounded-xl bg-slate-50 font-semibold text-slate-700 outline-none focus:bg-white transition">
                    </div>
                </div>
                <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-xl text-xs font-black uppercase tracking-wider transition h-[34px]">
                    Saring
                </button>
            </div>
        </form>
    </div>

    <div class="border border-slate-200 rounded-2xl bg-white overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            @if($daftarTugas->isEmpty())
                <div class="p-16 text-center text-slate-400 font-medium text-xs">
                    📁 Tidak ada arsip penugasan operasional yang cocok dengan saringan filter Anda saat ini.
                </div>
            @else
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[10px] font-black uppercase tracking-wider text-slate-400">
                            <th class="p-4 pl-6 w-32">Tiket</th>
                            <th class="p-4">Tanggal Masuk</th>
                            <th class="p-4">Subjek Masalah Infrastruktur</th>
                            <th class="p-4 text-center">Status Kerja</th>
                            <th class="p-4 text-center">Navigasi Rute</th>
                            <th class="p-4 text-center">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-semibold">
                        @foreach($daftarTugas as $tugas)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="p-4 pl-6 font-mono font-black text-slate-900">{{ $tugas->nomor_tiket_publik }}</td>
                            
                            <td class="p-4 text-slate-500 font-medium">{{ $tugas->created_at->format('d/m/Y H:i') }} WIB</td>
                            
                            <td class="p-4">
                                <a href="{{ route('petugas-lapangan.laporan.detail', $tugas->id) }}" class="text-slate-900 hover:text-blue-600 font-black text-xs block transition">
                                    {{ $tugas->judul_laporan }}
                                </a>
                                <div class="text-[10px] text-slate-400 font-normal mt-0.5 truncate max-w-sm">📍 TKP: {{ $tugas->alamat }}</div>
                            </td>

                            <td class="p-4 text-center whitespace-nowrap">
                                @if($tugas->status == 'selesai')
                                    <span class="bg-emerald-50 text-emerald-700 border border-emerald-100 text-[10px] font-bold px-2.5 py-0.5 rounded-md uppercase">Rampung 100%</span>
                                @else
                                    <span class="bg-amber-50 text-amber-700 border border-amber-100 text-[10px] font-bold px-2.5 py-0.5 rounded-md uppercase">Dalam Perbaikan</span>
                                @endif
                            </td>

                            <td class="p-4 text-center whitespace-nowrap">
                                @if($tugas->latitude && $tugas->longitude)
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ $tugas->latitude }},{{ $tugas->longitude }}" target="_blank" title="{{ $tugas->nomor_tiket_publik }} - {{ $tugas->judul_laporan }} | Status: {{ $tugas->status }} | Alamat: {{ $tugas->alamat }}" class="inline-flex items-center gap-1 bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-100 text-[10px] font-black px-2.5 py-1 rounded-lg transition uppercase tracking-wider">
                                        🗺️ Buka Maps
                                    </a>
                                @else
                                    <span class="text-slate-300 font-normal italic text-[10px]">Titik Koordinat Kosong</span>
                                @endif
                            </td>

                            <td class="p-4 text-center whitespace-nowrap">
                                @if($tugas->status == 'proses')
                                    <button type="button" onclick="bukaModalSelesai({{ $tugas->id }})" class="bg-emerald-600 hover:bg-emerald-700 text-white text-[10px] font-black px-3 py-1.5 rounded-lg uppercase tracking-wide transition shadow-sm">
                                        ✅ Selesaikan
                                    </button>
                                @else
                                    <span class="text-slate-400 text-[10px] italic font-normal">No Action</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                <div class="p-3 border-t border-slate-100 bg-slate-50/30">
                    {{ $daftarTugas->links() }}
                </div>
            @endif
        </div>
    </div>

    <div id="modal-selesai-tugas" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 flex items-center justify-center p-4 backdrop-blur-sm animate-fadeIn">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl max-w-md w-full p-6 text-xs font-semibold text-slate-700">
            
            <div class="flex justify-between items-center border-b border-slate-100 pb-3 mb-4">
                <h4 class="text-sm font-black text-slate-900">Laporan Penyelesaian Tugas</h4>
                <button type="button" onclick="tutupModalSelesai()" class="text-slate-400 hover:text-slate-600 font-bold text-sm">✕</button>
            </div>
            
            <form id="form-eksekusi-selesai" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block text-slate-500 mb-1.5">📸 Unggah Foto Bukti Hasil Perbaikan (Wajib)</label>
                    <input type="file" name="foto_bukti_selesai" required accept="image/jpeg,image/png,image/jpg" class="w-full p-2 border border-slate-200 rounded-xl bg-slate-50 font-bold text-slate-700 outline-none focus:bg-white transition text-xs">
                    <span class="text-[10px] text-slate-400 font-normal mt-1 block">Menerima format dokumen gambar JPG, JPEG, atau PNG (Maksimal file 5MB).</span>
                </div>

                <div>
                    <label class="block text-slate-500 mb-1.5">📝 Catatan Teknis / Hasil Penanganan Lapangan</label>
                    <textarea name="catatan_petugas" rows="3" required placeholder="Contoh: Lampu PJU Merk LED 50W sudah diganti baru, kabel putus sudah disambung kembali dan menyala normal..." class="w-full p-2.5 border border-slate-200 rounded-xl bg-slate-50 font-medium text-slate-700 outline-none focus:bg-white transition resize-none text-xs"></textarea>
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="tutupModalSelesai()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 rounded-xl transition font-bold text-slate-600">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-black uppercase tracking-wider transition shadow-sm">
                        🚀 Kirim Laporan Selesai
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function bukaModalSelesai(idTugas) {
            // Menyisipkan URL route secara dinamis berdasarkan ID laporan penugasan yang dipilih
            document.getElementById('form-eksekusi-selesai').action = `/petugas-lapangan/laporan/${idTugas}/selesai`;
            document.getElementById('modal-selesai-tugas').classList.remove('hidden');
        }

        function tutupModalSelesai() {
            document.getElementById('modal-selesai-tugas').classList.add('hidden');
            document.getElementById('form-eksekusi-selesai').reset();
        }
    </script>
@endsection
