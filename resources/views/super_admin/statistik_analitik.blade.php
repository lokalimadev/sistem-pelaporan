@extends('layouts.internal')

@section('internal_title', 'Pusat Analitik & Statistik')

@section('internal_content')

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 pb-4 border-b border-slate-100">
        <div>
            <h3 class="text-2xl font-bold text-slate-900 tracking-tight">Statistik Penanganan Sistem</h3>
            <p class="text-[13px] font-medium text-slate-500 mt-1">Analisis komparatif performa penyelesaian laporan dan tren pengaduan masyarakat tahun {{ $tahunIni }}.</p>
        </div>
        <span class="text-[11px] font-bold bg-slate-900 text-white px-4 py-2 rounded-full uppercase tracking-wider shadow-sm">
            Data Terbuka Real-Time
        </span>
    </div>

    <div class="ios-card bg-white p-6 mb-6 border border-slate-100">
        <div class="mb-5">
            <h4 class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Tren Volume Pengaduan Masuk (Tahun {{ $tahunIni }})</h4>
            <span class="text-3xl font-bold text-slate-900 tracking-tight block mt-1">{{ \App\Models\Laporan::whereYear('created_at', $tahunIni)->count() }} <span class="text-[13px] font-medium text-slate-500">Total Aduan Masuk</span></span>
        </div>
        <div class="relative h-64 w-full">
            <canvas id="chartTrenPanjang"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6">
        <div class="ios-card bg-white p-6 border border-slate-100">
            <div class="mb-5">
                <h4 class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Komparasi Performa Penyelesaian Kerja Per Bidang</h4>
                <p class="text-[13px] text-slate-500 font-medium mt-1">Membandingkan jumlah laporan yang berhasil dirampungkan (Selesai) vs yang masih dikerjakan (Proses).</p>
            </div>
            <div class="relative h-72 w-full">
                <canvas id="chartPerformaBidang"></canvas>
            </div>
        </div>
    </div>

    <script>
        // 1. DATA PASSING DARI LARAVEL BLADE PHP
        var dataTrenBulanan = {!! json_encode($trenBulanan) !!};
        var labelBidang = {!! json_encode($namaBidangArr) !!};
        var dataSelesaiBidang = {!! json_encode($laporanSelesaiArr) !!};
        var dataProsesBidang = {!! json_encode($laporanProsesArr) !!};

        // 2. RENDER GRAFIK AREA (TREN BULANAN)
        var ctxArea = document.getElementById('chartTrenPanjang').getContext('2d');
        new Chart(ctxArea, {
            type: 'line',
            data: {
                labels: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
                datasets: [{
                    label: 'Jumlah Aduan',
                    data: dataTrenBulanan,
                    borderColor: '#0f172a', // Slate 900
                    backgroundColor: 'rgba(15, 23, 42, 0.03)',
                    borderWidth: 2.5,
                    pointRadius: 4,
                    pointBackgroundColor: '#0f172a',
                    tension: 0.35,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 10, weight: 'bold' } } },
                    y: { border: { display: false }, ticks: { precision: 0, font: { size: 10 } }, beginAtZero: true }
                }
            }
        });

        // 3. RENDER GRAFIK BATANG MULTI (PERFORMA BIDANG)
        var ctxBar = document.getElementById('chartPerformaBidang').getContext('2d');
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: labelBidang,
                datasets: [
                    {
                        label: '✅ Selesai Diperbaiki',
                        data: dataSelesaiBidang,
                        backgroundColor: '#10b981', // Emerald 500
                        borderRadius: 6
                    },
                    {
                        label: '🔄 Sedang Diproses',
                        data: dataProsesBidang,
                        backgroundColor: '#f59e0b', // Amber 500
                        borderRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { boxWidth: 10, usePointStyle: true, font: { size: 11, weight: 'bold' } }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 11, weight: 'bold' } } },
                    y: { border: { display: false }, ticks: { precision: 0 }, beginAtZero: true }
                }
            }
        });
    </script>
@endsection