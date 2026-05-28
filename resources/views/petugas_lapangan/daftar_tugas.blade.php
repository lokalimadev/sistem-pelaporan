@extends('layouts.internal')

@section('internal_title', 'Jendela Perintah Jalan')

@section('internal_content')

    @if(session('sukses'))
        <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl shadow-sm text-sm text-emerald-800 font-bold mb-6">
            {{ session('sukses') }}
        </div>
    @endif

    <h2 class="text-sm font-black text-slate-500 uppercase tracking-widest mb-4">Daftar Penugasan Aktif Hari Ini</h2>

    @if($daftarTugas->isEmpty())
        <div class="bg-white rounded-2xl p-10 text-center border border-slate-200 shadow-sm flex flex-col items-center">
            <span class="text-5xl mb-4">🌴</span>
            <p class="text-slate-400 text-sm font-bold font-mono">🟢 Hari ini bersih! Tidak ada tugas operasional lapangan.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($daftarTugas as $tugas)
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                    <div class="px-6 py-4 bg-slate-50 border-b border-slate-100 flex justify-between items-center">
                        <h3 class="font-extrabold text-slate-800 text-sm truncate">{{ $tugas->judul_laporan }}</h3>
                        <div class="ml-3">
                            @if($tugas->status == 'proses')
                                <span class="bg-blue-100 text-blue-800 text-[10px] font-black px-2.5 py-1 rounded-md uppercase tracking-wider">Eksekusi</span>
                            @else
                                <span class="bg-emerald-100 text-emerald-800 text-[10px] font-black px-2.5 py-1 rounded-md uppercase tracking-wider">Selesai</span>
                            @endif
                        </div>
                    </div>

                    <div class="p-6 space-y-4 text-sm font-medium text-slate-700 flex-1 flex flex-col">
                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-1">
                            <span class="block text-[10px] font-black text-slate-400 uppercase tracking-wider">Lokasi Kejadian (TKP)</span>
                            <span class="text-slate-800 font-bold block">📍 {{ $tugas->alamat }}</span>
                            <p class="text-xs text-slate-500 font-normal leading-relaxed mt-2">{{ $tugas->deskripsi_laporan }}</p>
                        </div>

                        <p class="text-xs text-slate-500 bg-slate-50/50 p-2 rounded border border-slate-100">
                            Kontak Pelapor: <strong class="text-slate-700">{{ $tugas->nama_pelapor }} ({{ $tugas->kontak_pelapor }})</strong>
                        </p>

                        <div class="mt-auto pt-4 border-t border-dashed border-slate-200">
                            @if($tugas->status == 'proses')
                                <form action="{{ route('petugas-lapangan.selesai', $tugas->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                    @csrf
                                    <div>
                                        <label class="block text-xs font-bold text-slate-600 mb-2">Upload Foto Hasil Perbaikan (Asli):</label>
                                        <input type="file" name="foto_bukti_selesai" accept="image/jpeg, image/png, image/jpg" required 
                                            class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#1e3a8a] file:text-white hover:file:bg-blue-800 transition bg-slate-50 border border-slate-300 rounded-xl p-1">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-600 mb-1">Catatan Penanganan Teknis:</label>
                                        <textarea name="catatan_petugas" required placeholder="Tulis rincian tindakan perbaikan..." rows="2" class="w-full text-xs p-2.5 bg-slate-50 border border-slate-300 rounded-xl outline-none focus:ring-2 focus:ring-slate-600 focus:bg-white transition"></textarea>
                                    </div>
                                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-xl text-xs uppercase tracking-wider transition shadow-md">
                                        ✓ Laporkan Tugas Telah Rampung
                                    </button>
                                </form>
                            @else
                                <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-3 text-xs text-emerald-800 font-mono">
                                    <strong>Log Sistem:</strong> <em>"{{ $tugas->catatan_status }}"</em>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

@endsection
