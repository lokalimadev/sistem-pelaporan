import React, { useEffect, useRef } from 'react';
import { ShieldCheck, MapPin, Inbox, CheckCircle2, XCircle, Search, ArrowRight, BarChart3, PieChart } from 'lucide-react';

export default function SaringLaporan({
    daftarBidang = [],
    daftarPetugas = [],
    laporanBelumTerfilter = { data: [], links: [] },
    laporanPerBidang = { data: [], links: [] },
    laporanKoordinat = [],
    kataKunci = '',
    statistik = {},
    grafikDonat = { labels: [], values: [] },
    grafikTren = { masuk: [], selesai: [] },
    tahunIni = new Date().getFullYear()
}) {
    const chartTrenRef = useRef(null);
    const chartDonatRef = useRef(null);
    const petaRef = useRef(null);

    const statusMeta = {
        menunggu_validasi: { label: 'Menunggu Validasi', badge: 'bg-amber-50 text-amber-700 border-amber-200', dot: 'bg-amber-400' },
        proses: { label: 'Diproses', badge: 'bg-blue-50 text-blue-700 border-blue-200', dot: 'bg-blue-500' },
        selesai: { label: 'Selesai', badge: 'bg-emerald-50 text-emerald-700 border-emerald-200', dot: 'bg-emerald-500' },
        ditolak: { label: 'Ditolak', badge: 'bg-red-50 text-red-700 border-red-200', dot: 'bg-red-500' },
    };

    const donutColors = ['#2563eb', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'];

    useEffect(() => {
        // Render Chart Tren Bulanan
        let trenInst;
        if (chartTrenRef.current && window.Chart) {
            trenInst = new window.Chart(chartTrenRef.current, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                    datasets: [
                        {
                            label: 'Masuk',
                            data: grafikTren.masuk,
                            borderColor: '#2563eb',
                            backgroundColor: 'rgba(37, 99, 235, .12)',
                            borderWidth: 3,
                            tension: .38,
                            fill: true,
                            pointRadius: 3
                        },
                        {
                            label: 'Selesai',
                            data: grafikTren.selesai,
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16, 185, 129, .1)',
                            borderWidth: 3,
                            tension: .38,
                            fill: true,
                            pointRadius: 3
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top', align: 'end', labels: { usePointStyle: true, font: { size: 11, weight: 'bold' } } }
                    },
                    scales: {
                        x: { grid: { display: false } },
                        y: { beginAtZero: true, ticks: { precision: 0 }, border: { display: false } }
                    }
                }
            });
        }

        // Render Chart Donat
        let donatInst;
        if (chartDonatRef.current && window.Chart) {
            donatInst = new window.Chart(chartDonatRef.current, {
                type: 'doughnut',
                data: {
                    labels: grafikDonat.labels,
                    datasets: [{
                        data: grafikDonat.values,
                        backgroundColor: donutColors,
                        borderWidth: 0,
                        cutout: '72%'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } }
                }
            });
        }

        // Render Peta (Leaflet)
        let mapInst;
        if (petaRef.current && window.L) {
            mapInst = window.L.map(petaRef.current, { scrollWheelZoom: false }).setView([-7.152864, 111.880946], 12);
            window.L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(mapInst);

            const bounds = [];
            laporanKoordinat.forEach((lap, index) => {
                if (!lap.latitude || !lap.longitude) return;

                const warna = {
                    menunggu_validasi: '#f59e0b',
                    proses: '#2563eb',
                    selesai: '#10b981',
                    ditolak: '#ef4444'
                }[lap.status] || '#64748b';

                const icon = window.L.divIcon({
                    className: '',
                    html: `<div style="display:grid;place-items:center;width:24px;height:24px;border-radius:999px;border:3px solid #fff;background:${warna};color:white;font-size:10px;font-weight:900;box-shadow:0 10px 20px rgba(15,23,42,.25)">${index + 1}</div>`,
                    iconSize: [24, 24],
                    iconAnchor: [12, 12]
                });

                const latlng = [Number(lap.latitude), Number(lap.longitude)];
                bounds.push(latlng);
                
                const statusStr = String(lap.status || '-').replaceAll('_', ' ');

                window.L.marker(latlng, { icon }).addTo(mapInst).bindPopup(`
                    <div style="min-width:240px;font-family:Inter,ui-sans-serif,system-ui,sans-serif">
                        <div style="font-size:10px;font-weight:900;text-transform:uppercase;letter-spacing:.08em;color:#2563eb">${lap.nomor_tiket_publik || 'Tiket belum tersedia'}</div>
                        <strong style="display:block;margin-top:5px;color:#0f172a">${lap.judul_laporan}</strong>
                        <div style="margin-top:8px;color:#475569;font-size:12px;line-height:1.5">
                            <div><b>Status:</b> ${statusStr}</div>
                            <div><b>Pelapor:</b> ${lap.nama_pelapor || 'Tamu'}</div>
                            <div><b>Bidang:</b> ${lap.bidang?.nama_bidang || 'Belum disalurkan'}</div>
                        </div>
                        <a href="/super-admin/laporan/${lap.id}/detail" style="display:inline-block;margin-top:10px;border-radius:10px;background:#0f172a;color:white;padding:7px 10px;font-size:11px;font-weight:900;text-decoration:none">Buka Detail</a>
                    </div>
                `);
            });

            if (bounds.length > 0) {
                mapInst.fitBounds(bounds, { padding: [24, 24], maxZoom: 14 });
            }
        }

        return () => {
            if (trenInst) trenInst.destroy();
            if (donatInst) donatInst.destroy();
            if (mapInst) mapInst.remove();
        };
    }, [grafikTren, grafikDonat, laporanKoordinat]);

    const stats = [
        { label: 'Total Laporan', value: statistik.totalLaporan, gradient: 'linear-gradient(135deg, #2563eb, #38bdf8)', icon: Inbox },
        { label: 'Perlu Validasi', value: statistik.totalMenunggu, gradient: 'linear-gradient(135deg, #f59e0b, #fb923c)', icon: ShieldCheck },
        { label: 'Diproses', value: statistik.totalProses, gradient: 'linear-gradient(135deg, #4f46e5, #3b82f6)', icon: BarChart3 },
        { label: 'Selesai', value: statistik.totalSelesai, gradient: 'linear-gradient(135deg, #10b981, #14b8a6)', icon: CheckCircle2 },
        { label: 'Ditolak', value: statistik.totalDitolak, gradient: 'linear-gradient(135deg, #ef4444, #f43f5e)', icon: XCircle },
    ];

    const formatTgl = (tglStr) => {
        const d = new Date(tglStr);
        return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
    };

    return (
        <div className="space-y-6 animate-[sippSlideUp_0.5s_ease-out]">
            {/* Hero Section */}
            <section className="relative overflow-hidden rounded-[24px] bg-blue-600 p-8 text-white shadow-md">
                <div className="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
                <div className="absolute -bottom-20 -left-20 h-64 w-64 rounded-full bg-indigo-500/20 blur-3xl"></div>
                
                <div className="relative grid gap-6 xl:grid-cols-[1fr_420px] xl:items-end">
                    <div>
                        <span className="inline-flex items-center gap-2 rounded-full bg-white/20 px-3 py-1.5 text-[10px] font-bold uppercase tracking-widest text-blue-50 border border-white/20">
                            <ShieldCheck className="h-4 w-4" /> Pusat Kendali Laporan
                        </span>
                        <h2 className="mt-5 max-w-3xl text-3xl font-bold leading-tight tracking-tight md:text-4xl">
                            Validasi cepat, pantau progres, dan arahkan laporan ke bidang yang tepat.
                        </h2>
                        <p className="mt-4 max-w-2xl text-sm font-semibold leading-7 text-blue-100">
                            Prioritas kerja hari ini adalah menyelesaikan antrean validasi, memastikan laporan berkoordinat terbaca, dan memonitor tindak lanjut bidang.
                        </p>
                    </div>

                    <div className="grid grid-cols-2 gap-3">
                        <div className="rounded-[20px] border border-white/20 bg-white/10 p-5 backdrop-blur-md transition hover:bg-white/15">
                            <p className="text-4xl font-semibold">{statistik.totalBelumDisalurkan}</p>
                            <p className="mt-2 text-[11px] font-bold uppercase tracking-wider text-blue-100 flex items-center gap-1"><ShieldCheck className="w-4 h-4"/> Perlu Validasi</p>
                        </div>
                        <div className="rounded-[20px] border border-white/20 bg-white/10 p-5 backdrop-blur-md transition hover:bg-white/15">
                            <p className="text-4xl font-semibold">{statistik.totalKoordinat}</p>
                            <p className="mt-2 text-[11px] font-bold uppercase tracking-wider text-blue-100 flex items-center gap-1"><MapPin className="w-4 h-4"/> Titik Peta</p>
                        </div>
                    </div>
                </div>
            </section>

            {/* Metrics */}
            <section className="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
                {stats.map((metric, idx) => {
                    const Icon = metric.icon;
                    return (
                        <div key={idx} className="relative overflow-hidden p-5 transition-transform hover:-translate-y-1 rounded-[20px] shadow-sm border border-white/10" style={{ background: metric.gradient }}>
                            <div className="relative flex items-start justify-between z-10">
                                <div>
                                    <p className="text-3xl font-semibold text-white">{metric.value ?? 0}</p>
                                    <p className="mt-1 text-xs font-bold uppercase tracking-wider text-white/90">{metric.label}</p>
                                </div>
                                <div className="rounded-xl bg-white/20 p-2 text-white shadow-inner">
                                    <Icon className="h-6 w-6" />
                                </div>
                            </div>
                            <div className="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-white/10 blur-xl"></div>
                            <div className="absolute -bottom-6 -left-6 h-24 w-24 rounded-full bg-black/5 blur-xl"></div>
                        </div>
                    )
                })}
            </section>

            {/* Charts Section */}
            <section className="grid gap-6 xl:grid-cols-[1.15fr_.85fr]">
                {/* Tren Line Chart */}
                <div className="ios-card p-6">
                    <div className="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 className="text-base font-bold text-slate-900 flex items-center gap-2"><BarChart3 className="w-5 h-5 text-blue-600"/> Tren Laporan Bulanan</h3>
                            <p className="mt-1 text-xs font-medium text-slate-500">Perbandingan laporan masuk dan selesai pada tahun {tahunIni}.</p>
                        </div>
                        <a href="/super-admin/statistik-analitik" className="inline-flex items-center gap-1 rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-blue-600 transition hover:bg-slate-50 hover:border-slate-300">
                            Buka Statistik <ArrowRight className="w-4 h-4" />
                        </a>
                    </div>
                    <div className="relative h-[280px] w-full">
                        <canvas ref={chartTrenRef}></canvas>
                    </div>
                </div>

                <div className="grid gap-6 lg:grid-cols-2 xl:grid-cols-1">
                    {/* Donut Chart */}
                    <div className="ios-card p-6">
                        <div className="mb-4">
                            <h3 className="text-base font-bold text-slate-900 flex items-center gap-2"><PieChart className="w-5 h-5 text-indigo-600"/> Distribusi Bidang</h3>
                            <p className="mt-1 text-xs font-medium text-slate-500">Laporan menurut bidang tujuan.</p>
                        </div>
                        <div className="grid items-center gap-6 sm:grid-cols-[140px_1fr]">
                            <div className="relative mx-auto h-36 w-36">
                                <canvas ref={chartDonatRef}></canvas>
                            </div>
                            <div className="space-y-2.5 text-xs font-bold text-slate-600">
                                {grafikDonat.labels.map((label, i) => {
                                    const total = grafikDonat.values.reduce((a,b)=>a+b, 0) || 1;
                                    const percent = Math.round((grafikDonat.values[i] / total) * 100);
                                    return (
                                        <div key={i} className="flex items-center justify-between gap-3 p-1.5 rounded-lg hover:bg-slate-100 transition">
                                            <div className="flex min-w-0 items-center gap-2">
                                                <span className="h-3 w-3 shrink-0 rounded-full shadow-sm" style={{ backgroundColor: donutColors[i] }}></span>
                                                <span className="truncate">{label}</span>
                                            </div>
                                            <span className="font-black text-slate-400 bg-slate-100 px-2 py-0.5 rounded-md">{percent}%</span>
                                        </div>
                                    )
                                })}
                                {grafikDonat.labels.length === 0 && <p className="text-xs font-semibold text-slate-400">Belum ada data.</p>}
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* Validation Queue & Map */}
            <section className="grid gap-6 xl:grid-cols-[1fr_380px]">
                {/* Validation Queue */}
                <div className="ios-card p-6 flex flex-col">
                    <div className="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 className="text-base font-bold text-slate-900 flex items-center gap-2"><Inbox className="w-5 h-5 text-amber-500"/> Antrean Validasi</h3>
                            <p className="mt-1 text-xs font-medium text-slate-500">Pilih bidang tujuan atau tolak laporan yang tidak valid.</p>
                        </div>
                        <form action="/super-admin/dasbor" method="GET" className="relative w-full sm:w-72">
                            <div className="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <Search className="h-4 w-4 text-slate-400" />
                            </div>
                            <input type="text" name="cari" defaultValue={kataKunci} placeholder="Cari laporan..." className="w-full rounded-full border border-slate-200 bg-slate-50 pl-10 pr-4 py-2.5 text-[13px] font-medium text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-50" />
                        </form>
                    </div>

                    <div className="space-y-4 flex-1">
                        {laporanBelumTerfilter.data.map(lap => (
                            <article key={lap.id} className="group relative rounded-2xl border border-slate-100 bg-slate-50/50 p-5 transition hover:border-slate-200 hover:bg-slate-50">
                                <div className="grid gap-5 2xl:grid-cols-[1fr_auto] 2xl:items-center">
                                    <div className="min-w-0">
                                        <div className="mb-3 flex flex-wrap items-center gap-2">
                                            <span className="rounded-md bg-slate-200/70 px-2 py-0.5 text-[11px] font-bold text-slate-600">{lap.nomor_tiket_publik}</span>
                                            <span className="rounded-md bg-amber-100 px-2 py-0.5 text-[11px] font-bold text-amber-700 flex items-center gap-1"><ShieldCheck className="w-3 h-3"/> Perlu Validasi</span>
                                            <span className="text-[11px] font-medium text-slate-400">{formatTgl(lap.created_at)}</span>
                                        </div>
                                        <a href={`/super-admin/laporan/${lap.id}/detail`} className="block truncate text-[15px] font-semibold text-slate-900 transition hover:text-blue-600">{lap.judul_laporan}</a>
                                        <p className="mt-1 text-[13px] font-normal leading-relaxed text-slate-500 line-clamp-2">{lap.alamat}</p>
                                        <div className="mt-3 flex flex-wrap gap-2 text-[11px] font-medium text-slate-500">
                                            <span className="rounded-full bg-white border border-slate-200 px-2.5 py-1 text-slate-600">👤 {lap.nama_pelapor}</span>
                                        </div>
                                    </div>

                                    <form action={`/super-admin/laporan/${lap.id}/aksi`} method="POST" className="flex flex-col gap-2 sm:flex-row 2xl:flex-col min-w-[200px]">
                                        <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''} />
                                        <select name="pilihan_aksi" required className="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-[13px] font-medium text-slate-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                            <option value="">-- Pilih Tindakan --</option>
                                            {daftarBidang.map(b => (
                                                <option key={b.id} value={b.id}>Teruskan ke {b.nama_bidang}</option>
                                            ))}
                                            <option value="tolak">Tolak Laporan</option>
                                        </select>
                                        <button type="submit" className="w-full rounded-xl bg-blue-600 px-4 py-2 text-[13px] font-bold text-white shadow-sm transition hover:bg-blue-700">
                                            Proses Validasi
                                        </button>
                                    </form>
                                </div>
                            </article>
                        ))}
                        {laporanBelumTerfilter.data.length === 0 && (
                            <div className="rounded-[20px] border border-dashed border-slate-200 bg-slate-50 p-10 text-center flex flex-col items-center justify-center h-full">
                                <CheckCircle2 className="w-12 h-12 text-emerald-400 mb-3" />
                                <p className="text-[15px] font-semibold text-slate-900">Antrean Bersih!</p>
                                <p className="mt-1 text-[13px] font-medium text-slate-500">Semua laporan baru sudah divalidasi.</p>
                            </div>
                        )}
                    </div>
                </div>

                {/* Map */}
                <div className="ios-card p-6 flex flex-col">
                    <div className="mb-4 flex items-center justify-between gap-3">
                        <div>
                            <h3 className="text-base font-bold text-slate-900 flex items-center gap-2"><MapPin className="w-5 h-5 text-rose-500"/> Peta Sebaran</h3>
                            <p className="mt-1 text-xs font-medium text-slate-500">Titik lokasi laporan.</p>
                        </div>
                        <a href="/super-admin/peta-persebaran" className="rounded-full bg-slate-100 px-3 py-1.5 text-[11px] font-bold text-slate-600 transition hover:bg-slate-200">
                            Penuh
                        </a>
                    </div>
                    <div className="flex-1 min-h-[300px] xl:min-h-0 relative rounded-[16px] border border-slate-100 overflow-hidden bg-slate-50">
                        <div ref={petaRef} className="absolute inset-0 z-0"></div>
                    </div>
                </div>
            </section>

            {/* Monitoring Table */}
            <section className="ios-card overflow-hidden">
                <div className="border-b border-slate-100 p-6 bg-white">
                    <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 className="text-base font-bold text-slate-900">Monitoring Lintas Bidang</h3>
                            <p className="mt-1 text-xs font-medium text-slate-500">Pantau progres laporan yang sudah disalurkan ke bidang.</p>
                        </div>
                        <a href="/super-admin/laporan" className="inline-flex items-center gap-2 rounded-full bg-slate-900 px-4 py-2 text-[13px] font-bold text-white shadow-sm transition hover:bg-slate-800">
                            Lihat Semua <ArrowRight className="w-4 h-4"/>
                        </a>
                    </div>
                </div>

                <div className="overflow-x-auto">
                    <table className="w-full min-w-[860px] text-left text-[13px]">
                        <thead className="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100">
                            <tr>
                                <th className="px-6 py-4">Tiket & Laporan</th>
                                <th className="px-6 py-4">Pelapor</th>
                                <th className="px-6 py-4">Bidang / Petugas</th>
                                <th className="px-6 py-4">Status</th>
                                <th className="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100 bg-white">
                            {laporanPerBidang.data.map(lap => {
                                const meta = statusMeta[lap.status] || statusMeta['menunggu_validasi'];
                                return (
                                    <tr key={lap.id} className="transition hover:bg-slate-50/50">
                                        <td className="px-6 py-4">
                                            <p className="font-mono text-[11px] font-bold text-blue-600 bg-blue-50/50 inline-block px-2 py-0.5 rounded-md border border-blue-100/50">{lap.nomor_tiket_publik}</p>
                                            <a href={`/super-admin/laporan/${lap.id}/detail`} className="mt-2 block max-w-sm truncate font-semibold text-slate-900 transition hover:text-blue-600">{lap.judul_laporan}</a>
                                            <p className="mt-1 max-w-md truncate text-[12px] font-medium text-slate-500">{lap.alamat}</p>
                                        </td>
                                        <td className="px-6 py-4">
                                            <p className="font-semibold text-slate-900">{lap.nama_pelapor}</p>
                                            <p className="mt-1 text-[12px] font-medium text-slate-500">{lap.kontak_pelapor}</p>
                                        </td>
                                        <td className="px-6 py-4">
                                            {!lap.bidang ? (
                                                <form action={`/super-admin/laporan/${lap.id}/lempar`} method="POST" className="flex items-center gap-1">
                                                    <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''} />
                                                    <select name="bidang_id" onChange={(e) => e.target.form.submit()} className="text-[12px] px-2.5 py-1.5 border border-slate-200 rounded-lg outline-none bg-slate-50 cursor-pointer text-slate-700 font-medium w-full max-w-[140px]">
                                                        <option value="">-- Lempar ke Bidang --</option>
                                                        {daftarBidang.map(b => (
                                                            <option key={b.id} value={b.id}>{b.nama_bidang}</option>
                                                        ))}
                                                    </select>
                                                </form>
                                            ) : (
                                                <>
                                                    <div className="mb-2">
                                                        <span className="inline-block text-[11px] font-bold px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 border border-blue-100">
                                                            {lap.bidang.nama_bidang}
                                                        </span>
                                                    </div>
                                                    
                                                    {!lap.petugas ? (
                                                        <form action={`/super-admin/laporan/${lap.id}/tunjuk`} method="POST">
                                                            <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''} />
                                                            <select name="petugas_id" onChange={(e) => e.target.form.submit()} className="text-[12px] px-2.5 py-1.5 border border-amber-200 bg-amber-50 rounded-lg outline-none cursor-pointer w-full max-w-[140px] text-amber-700 font-semibold transition focus:ring-2 focus:ring-amber-200">
                                                                <option value="">-- Tunjuk Petugas --</option>
                                                                {daftarPetugas.filter(p => p.bidang_id === lap.bidang_id).map(p => (
                                                                    <option key={p.id} value={p.id}>{p.name}</option>
                                                                ))}
                                                            </select>
                                                        </form>
                                                    ) : (
                                                        <div className="text-[11px] text-emerald-700 font-bold flex items-center gap-1 bg-emerald-50 border border-emerald-100 px-2.5 py-1 rounded-md w-fit">
                                                            👤 {lap.petugas.name}
                                                        </div>
                                                    )}
                                                </>
                                            )}
                                        </td>
                                        <td className="px-6 py-4">
                                            <form action={`/super-admin/laporan/${lap.id}/ubah-status`} method="POST">
                                                <input type="hidden" name="_token" value={document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''} />
                                                <select name="status_baru" onChange={(e) => e.target.form.submit()} defaultValue={lap.status} className={`inline-flex outline-none cursor-pointer items-center gap-1.5 rounded-full border px-3 py-1.5 text-[11px] font-bold uppercase tracking-wider ${meta.badge}`}>
                                                    <option value="menunggu_validasi">Menunggu Validasi</option>
                                                    <option value="proses">Diproses</option>
                                                    <option value="selesai">Selesai</option>
                                                    <option value="ditolak">Ditolak</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td className="px-6 py-4 text-right">
                                            <a href={`/super-admin/laporan/${lap.id}/detail`} className="inline-flex items-center gap-1 rounded-full bg-white border border-slate-200 px-4 py-1.5 text-[12px] font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 hover:border-slate-300">
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                )
                            })}
                            {laporanPerBidang.data.length === 0 && (
                                <tr>
                                    <td colSpan="5" className="px-6 py-12 text-center text-[13px] font-medium text-slate-400">Belum ada laporan dalam sistem.</td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    );
}
