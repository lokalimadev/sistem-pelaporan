@extends('layouts.internal')

@section('internal_title', 'Peta Geospasial Pengaduan')

@section('internal_content')

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 pb-4 border-b border-slate-100">
        <div>
            <h3 class="text-2xl font-bold text-slate-900 tracking-tight">Peta Taktis Persebaran Gangguan</h3>
            <p class="text-[13px] font-medium text-slate-500 mt-1">Pemantauan titik lokasi laporan infrastruktur jalan dan fasilitas perhubungan secara real-time.</p>
        </div>
        <div class="flex gap-2">
            <span class="text-[12px] font-bold text-slate-600 bg-slate-50 border border-slate-200 px-4 py-2 rounded-full flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-blue-600 animate-pulse"></span> {{ $laporanMaps->count() }} Titik Terpetakan
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-4 gap-6 h-[550px]">
        
        <div class="xl:col-span-3 ios-card overflow-hidden bg-slate-50 relative z-10 h-full border border-slate-100">
            <div id="peta-taktis-layar" class="w-full h-full"></div>
        </div>

        <div class="xl:col-span-1 ios-card bg-slate-50/50 p-5 flex flex-col justify-between h-full overflow-hidden border border-slate-100">
            <div class="flex flex-col h-full">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-4">Informasi Titik Terpilih</span>
                
                <div id="panel-kosong" class="flex-1 flex flex-col items-center justify-center text-center p-6 text-slate-400 italic text-[13px]">
                    📍 <span class="mt-2 block font-medium">Silakan klik salah satu marker titik pada peta untuk melihat detail informasi pengaduan.</span>
                </div>

                <div id="panel-detail" class="hidden flex-col justify-between h-full space-y-4">
                    <div class="space-y-4 overflow-y-auto pr-1 custom-scrollbar">
                        <div>
                            <span id="detail-status" class="inline-block text-[11px] font-bold px-3 py-1 rounded-full uppercase tracking-wide border"></span>
                        </div>
                        <div>
                            <h4 id="detail-judul" class="text-lg font-bold text-slate-900 leading-tight"></h4>
                            <p id="detail-tiket" class="text-[12px] text-blue-700 mt-1 font-bold uppercase tracking-wider"></p>
                            <p id="detail-pelapor" class="text-[13px] text-slate-500 mt-1 font-semibold"></p>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-white border border-slate-100 p-3 rounded-xl text-[12px] text-slate-700 leading-relaxed font-semibold">
                                <span class="font-bold text-slate-400 uppercase text-[10px] tracking-wider block mb-1">Bidang:</span>
                                <span id="detail-bidang"></span>
                            </div>
                            <div class="bg-white border border-slate-100 p-3 rounded-xl text-[12px] text-slate-700 leading-relaxed font-semibold">
                                <span class="font-bold text-slate-400 uppercase text-[10px] tracking-wider block mb-1">Petugas:</span>
                                <span id="detail-petugas"></span>
                            </div>
                        </div>
                        <div class="bg-white border border-slate-100 p-3 rounded-xl text-[12px] text-slate-700 leading-relaxed font-semibold">
                            <span class="font-bold text-slate-400 uppercase text-[10px] tracking-wider block mb-1">📍 Alamat TKP:</span>
                            <span id="detail-alamat"></span>
                        </div>
                        <div class="bg-white border border-slate-100 p-3 rounded-xl text-[12px] text-slate-700 leading-relaxed font-semibold">
                            <span class="font-bold text-slate-400 uppercase text-[10px] tracking-wider block mb-1">Koordinat:</span>
                            <span id="detail-koordinat"></span>
                        </div>
                        <div class="text-[13px] text-slate-600 font-medium leading-relaxed bg-white border border-slate-100 p-3 rounded-xl">
                            <span class="font-bold text-slate-400 uppercase text-[10px] tracking-wider block mb-1">📝 Kronologi Aduan:</span>
                            <span id="detail-deskripsi"></span>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-200">
                        <a id="detail-link" href="#" class="w-full text-center block bg-slate-900 hover:bg-slate-800 text-white text-[13px] font-bold py-3 rounded-full transition shadow-sm">
                            Buka Berkas Detail
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script id="json-maps-data" type="application/json">
        {!! json_encode($laporanMaps) !!}
    </script>

    <script>
        // Inisialisasi Peta Taktis berpusat di Bojonegoro Kota
        var petaLayar = L.map('peta-taktis-layar').setView([-7.152864, 111.880946], 12);
        
        // Load lapisan tiles maps minimalis openstreetmap
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap DISHUB SIPP'
        }).addTo(petaLayar);

        // Ambil data dari tag script json laravel
        var dataLaporanMaps = JSON.parse(document.getElementById('json-maps-data').textContent);

        // Loop dan petakan marker titik koordinat
        dataLaporanMaps.forEach(function(lap, indeks) {
            if (lap.latitude && lap.longitude) {
                
                // Atur variasi warna marker bulat minimalis sesuai status operasional
                var warnaMarker = '#3b82f6'; // Default Menunggu (Biru)
                if (lap.status === 'selesai') warnaMarker = '#10b981'; // Selesai (Hijau)
                if (lap.status === 'proses') warnaMarker = '#f59e0b'; // Proses (Oranye)
                if (lap.status === 'ditolak') warnaMarker = '#ef4444'; // Ditolak (Merah)

                // Gunakan divIcon agar tampilan marker seirama dengan tema minimalis kita
                var customIcon = L.divIcon({
                    className: 'custom-map-marker',
                    html: `<div style='background-color:${warnaMarker}; width:14px; height:14px; border-radius:50%; border:2px solid white; box-shadow: 0 0 8px rgba(0,0,0,0.25); cursor:pointer;'></div>`,
                    iconSize: [14, 14],
                    iconAnchor: [7, 7]
                });

                // Gambar marker ke peta dan pasang event trigger click
                var marker = L.marker([lap.latitude, lap.longitude], { icon: customIcon }).addTo(petaLayar);
                
                marker.on('click', function() {
                    // Sembunyikan placeholder kosong, munculkan panel detail kanan
                    document.getElementById('panel-kosong').classList.add('hidden');
                    document.getElementById('panel-detail').classList.remove('hidden');
                    document.getElementById('panel-detail').classList.add('flex');

                    // Suntik data objek laporan ke elemen HTML sidebar kanan secara berkala
                    var pelapor = lap.pelapor ? lap.pelapor.name : (lap.nama_tamu || 'Tamu Pelapor');
                    var kontak = lap.pelapor ? (lap.pelapor.phone_number || lap.pelapor.email || '-') : (lap.phone_tamu || lap.email_tamu || '-');
                    document.getElementById('detail-judul').textContent = lap.judul_laporan;
                    document.getElementById('detail-tiket').textContent = lap.nomor_tiket || 'Tiket belum tersedia';
                    document.getElementById('detail-pelapor').textContent = "Pelapor: " + pelapor + " | Kontak: " + kontak;
                    document.getElementById('detail-bidang').textContent = lap.bidang ? lap.bidang.nama_bidang : 'Belum disalurkan';
                    document.getElementById('detail-petugas').textContent = lap.petugas ? lap.petugas.name : 'Belum ditugaskan';
                    document.getElementById('detail-alamat').textContent = lap.alamat;
                    document.getElementById('detail-koordinat').textContent = lap.latitude + ', ' + lap.longitude;
                    document.getElementById('detail-deskripsi').textContent = lap.deskripsi_laporan ? lap.deskripsi_laporan : 'Tidak ada catatan kronologi tertulis.';
                    document.getElementById('detail-link').href = `/super-admin/laporan/${lap.id}/detail`;

                    // Set styling badge status dinamis
                    var badgeStatus = document.getElementById('detail-status');
                    badgeStatus.textContent = lap.status.replace('_', ' ');
                    
                    if (lap.status === 'selesai') {
                        badgeStatus.className = "inline-block text-[11px] font-bold px-3 py-1 rounded-full uppercase bg-emerald-50 text-emerald-700 border border-emerald-200";
                    } else if (lap.status === 'proses') {
                        badgeStatus.className = "inline-block text-[11px] font-bold px-3 py-1 rounded-full uppercase bg-amber-50 text-amber-700 border border-amber-200";
                    } else if (lap.status === 'ditolak') {
                        badgeStatus.className = "inline-block text-[11px] font-bold px-3 py-1 rounded-full uppercase bg-rose-50 text-rose-700 border border-rose-200";
                    } else {
                        badgeStatus.className = "inline-block text-[11px] font-bold px-3 py-1 rounded-full uppercase bg-blue-50 text-blue-700 border border-blue-200";
                    }
                });
            }
        });
    </script>
@endsection
