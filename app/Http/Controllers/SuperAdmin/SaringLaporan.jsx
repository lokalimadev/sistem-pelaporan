import React from 'react';
import { Head, usePage, router } from '@inertiajs/react';
import SuperAdminLayout from '@/Layouts/SuperAdminLayout';
import { 
    BarChart3, 
    Clock3, 
    CheckCircle2, 
    XCircle, 
    AlertCircle, 
    TrendingUp, 
    MapPin,
    ArrowRight,
    Search,
    Filter,
    MoreHorizontal,
    ChevronRight
} from 'lucide-react';

export default function SaringLaporan({
    statistik,
    laporanBelumTerfilter,
    laporanPerBidang,
    kataKunci,
    grafikDonat
}) {
    const { flash } = usePage().props;
    const [search, setSearch] = React.useState(kataKunci || '');

    const handleSearch = (e) => {
        e.preventDefault();
        router.get(route('super-admin.dasbor'), { cari: search }, { preserveState: true });
    };

    const getStatusStyle = (status) => {
        const styles = {
            menunggu_validasi: 'bg-amber-50 text-amber-700 border-amber-100',
            proses: 'bg-blue-50 text-blue-700 border-blue-100',
            selesai: 'bg-emerald-50 text-emerald-700 border-emerald-100',
            ditolak: 'bg-rose-50 text-rose-700 border-rose-100',
        };
        return styles[status] || 'bg-slate-50 text-slate-700 border-slate-100';
    };

    return (
        <SuperAdminLayout title="Dasbor Statistik & Validasi">
            <Head title="Dasbor Super Admin - SIPP DISHUB" />

            <div className="space-y-6">
                {/* Header Section */}
                <div className="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h1 className="text-2xl font-extrabold text-slate-900 tracking-tight">Ringkasan Sistem</h1>
                        <p className="text-sm font-medium text-slate-500">Pantau aktivitas laporan masuk dan performa penanganan hari ini.</p>
                    </div>
                    
                    {/* Search Bar */}
                    <form onSubmit={handleSearch} className="relative w-full md:w-96">
                        <Search className="absolute left-4 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
                        <input 
                            type="text" 
                            placeholder="Cari laporan, pelapor, atau lokasi..."
                            className="w-full pl-11 pr-4 py-2.5 bg-white border border-slate-200 rounded-2xl text-sm font-medium focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all outline-none"
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                        />
                    </form>
                </div>

                {/* Notifikasi Flash Message */}
                {flash?.sukses && (
                    <div className="ios-card bg-emerald-50 border border-emerald-100 p-4 flex items-center gap-3 animate-in fade-in slide-in-from-top-4">
                        <CheckCircle2 className="h-5 w-5 text-emerald-600" />
                        <p className="text-sm font-semibold text-emerald-800">{flash.sukses}</p>
                    </div>
                )}

                {/* Stats Grid - iOS Metric Style */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div className="ios-card p-5 bg-white border border-slate-100 shadow-sm">
                        <div className="p-2 bg-blue-50 w-fit rounded-xl text-blue-600 mb-3">
                            <BarChart3 className="h-5 w-5" />
                        </div>
                        <p className="text-3xl font-bold text-slate-900 leading-none">{statistik?.totalLaporan ?? 0}</p>
                        <p className="mt-2 text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Laporan</p>
                    </div>

                    <div className="ios-card p-5 bg-white border border-slate-100 shadow-sm">
                        <div className="p-2 bg-amber-50 w-fit rounded-xl text-amber-600 mb-3">
                            <Clock3 className="h-5 w-5" />
                        </div>
                        <p className="text-3xl font-bold text-slate-900 leading-none">{statistik?.totalMenunggu ?? 0}</p>
                        <p className="mt-2 text-[11px] font-bold uppercase tracking-wider text-slate-500">Menunggu Validasi</p>
                    </div>

                    <div className="ios-card p-5 bg-white border border-slate-100 shadow-sm">
                        <div className="p-2 bg-emerald-50 w-fit rounded-xl text-emerald-600 mb-3">
                            <CheckCircle2 className="h-5 w-5" />
                        </div>
                        <p className="text-3xl font-bold text-slate-900 leading-none">{statistik?.totalSelesai ?? 0}</p>
                        <p className="mt-2 text-[11px] font-bold uppercase tracking-wider text-slate-500">Berhasil Selesai</p>
                    </div>

                    <div className="ios-card p-5 bg-white border border-slate-100 shadow-sm">
                        <div className="p-2 bg-rose-50 w-fit rounded-xl text-rose-600 mb-3">
                            <XCircle className="h-5 w-5" />
                        </div>
                        <p className="text-3xl font-bold text-slate-900 leading-none">{statistik?.totalDitolak ?? 0}</p>
                        <p className="mt-2 text-[11px] font-bold uppercase tracking-wider text-slate-500">Laporan Ditolak</p>
                    </div>
                </div>

                <div className="grid lg:grid-cols-3 gap-6">
                    {/* Kolom Kiri: Antrean & Monitoring */}
                    <div className="lg:col-span-2 space-y-4">
                        {/* Antrean Validasi Baru */}
                        <div className="ios-card bg-white p-6 shadow-sm border border-slate-100 min-h-[400px]">
                            <div className="flex items-center justify-between mb-6">
                                <div className="flex items-center gap-2">
                                    <AlertCircle className="h-5 w-5 text-amber-500" />
                                    <h2 className="text-lg font-bold text-slate-900 tracking-tight">Antrean Validasi Baru</h2>
                                </div>
                                <span className="text-[11px] font-bold bg-amber-50 text-amber-700 px-3 py-1 rounded-full border border-amber-100">
                                    {laporanBelumTerfilter?.total ?? 0} Laporan
                                </span>
                            </div>

                            <div className="space-y-3">
                                {laporanBelumTerfilter?.data?.length > 0 ? (
                                    laporanBelumTerfilter.data.map((laporan) => (
                                        <div key={laporan.id} className="group flex flex-col sm:flex-row sm:items-center justify-between p-4 rounded-2xl border border-slate-50 hover:border-blue-100 hover:bg-blue-50/30 transition-all duration-300">
                                            <div className="mb-3 sm:mb-0">
                                                <h3 className="font-bold text-slate-800 group-hover:text-blue-700 transition-colors">{laporan.judul_laporan}</h3>
                                                <div className="flex items-center gap-3 mt-1 text-[12px] font-medium text-slate-500">
                                                    <span className="flex items-center gap-1">
                                                        <MapPin className="h-3.5 w-3.5 text-slate-400" /> {laporan.kategori?.nama_kategori}
                                                    </span>
                                                    <span>•</span>
                                                    <span>Pelapor: {laporan.pelapor?.name}</span>
                                                </div>
                                            </div>
                                            <button 
                                                onClick={() => router.get(route('super-admin.laporan.detail', laporan.id))}
                                                className="bg-slate-900 text-white px-6 py-2 rounded-full text-[12px] font-bold shadow-sm hover:bg-blue-600 transition-all active:scale-95 flex items-center justify-center gap-2"
                                            >
                                                Validasi <ArrowRight className="h-3 w-3" />
                                            </button>
                                        </div>
                                    ))
                                ) : (
                                    <div className="flex flex-col items-center justify-center py-20">
                                        <div className="h-16 w-16 bg-slate-50 rounded-full flex items-center justify-center mb-4 text-slate-200">
                                            <CheckCircle2 className="h-8 w-8" />
                                        </div>
                                        <p className="text-sm font-bold text-slate-400">Yippie! Tidak ada antrean laporan baru.</p>
                                        <p className="text-[11px] font-medium text-slate-300 mt-1 uppercase tracking-wider">Semua sudah terdistribusi ke bidang</p>
                                    </div>
                                )}
                            </div>

                            {laporanBelumTerfilter?.data?.length > 0 && (
                                <div className="mt-6 pt-4 border-t border-slate-50 flex justify-center">
                                    <button 
                                        onClick={() => router.get(route('super-admin.laporan.daftar'))}
                                        className="text-[13px] font-bold text-blue-600 hover:text-blue-700 transition flex items-center gap-1"
                                    >
                                        Lihat Semua Antrean <ChevronRight className="h-4 w-4" />
                                    </button>
                                </div>
                            )}
                        </div>

                        {/* Monitoring Status Terkini (Table View) */}
                        <div className="ios-card bg-white p-6 shadow-sm border border-slate-100">
                            <div className="flex items-center justify-between mb-6">
                                <div className="flex items-center gap-2">
                                    <Filter className="h-5 w-5 text-blue-600" />
                                    <h2 className="text-lg font-bold text-slate-900 tracking-tight">Monitoring Laporan Terkini</h2>
                                </div>
                            </div>

                            <div className="overflow-x-auto">
                                <table className="w-full text-left border-separate border-spacing-y-2">
                                    <thead>
                                        <tr className="text-[11px] font-bold uppercase tracking-widest text-slate-400">
                                            <th className="px-4 py-2">Laporan</th>
                                            <th className="px-4 py-2 text-center">Status</th>
                                            <th className="px-4 py-2">Bidang</th>
                                            <th className="px-4 py-2 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {laporanPerBidang?.data?.map((laporan) => (
                                            <tr key={laporan.id} className="group hover:bg-slate-50 transition-colors">
                                                <td className="px-4 py-3 first:rounded-l-2xl">
                                                    <p className="font-bold text-slate-800 text-[13px] line-clamp-1">{laporan.judul_laporan}</p>
                                                    <p className="text-[11px] text-slate-500 font-medium">#{laporan.nomor_tiket_public ?? laporan.id}</p>
                                                </td>
                                                <td className="px-4 py-3 text-center">
                                                    <span className={`px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border ${getStatusStyle(laporan.status)}`}>
                                                        {laporan.status.replace('_', ' ')}
                                                    </span>
                                                </td>
                                                <td className="px-4 py-3">
                                                    <p className="text-[12px] font-semibold text-slate-600 italic">
                                                        {laporan.bidang?.nama_bidang ?? 'Belum Ditentukan'}
                                                    </p>
                                                </td>
                                                <td className="px-4 py-3 last:rounded-r-2xl text-right">
                                                    <button 
                                                        onClick={() => router.get(route('super-admin.laporan.detail', laporan.id))}
                                                        className="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all"
                                                    >
                                                        <MoreHorizontal className="h-5 w-5" />
                                                    </button>
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {/* Kolom Kanan: Statistik & Aksi Cepat */}
                    <div className="space-y-6">
                        {/* Distribusi Bidang (Visual Progress) */}
                        <div className="ios-card bg-white p-6 shadow-sm border border-slate-100">
                            <h3 className="text-sm font-bold text-slate-900 mb-4 uppercase tracking-wider">Beban Kerja Bidang</h3>
                            <div className="space-y-4">
                                {grafikDonat?.labels?.map((label, index) => {
                                    const value = grafikDonat.values[index];
                                    const total = statistik?.totalLaporan || 1;
                                    const percentage = Math.round((value / total) * 100);
                                    
                                    return (
                                        <div key={label} className="space-y-1.5">
                                            <div className="flex justify-between items-center text-[11px] font-bold">
                                                <span className="text-slate-600">{label}</span>
                                                <span className="text-slate-900">{value}</span>
                                            </div>
                                            <div className="h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
                                                <div 
                                                    className="h-full bg-blue-500 rounded-full transition-all duration-1000"
                                                    style={{ width: `${percentage}%` }}
                                                />
                                            </div>
                                        </div>
                                    );
                                })}
                                {(!grafikDonat || grafikDonat.labels.length === 0) && (
                                    <div className="text-center py-6">
                                        <p className="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Belum ada data distribusi</p>
                                    </div>
                                )}
                            </div>
                            <button 
                                onClick={() => router.get(route('super-admin.statistik.indeks'))}
                                className="w-full mt-6 py-2.5 text-[12px] font-bold text-blue-600 hover:bg-blue-50 rounded-xl transition border border-transparent hover:border-blue-100"
                            >
                                Analisis Lengkap
                            </button>
                        </div>

                        <div className="ios-card bg-slate-900 p-6 text-white shadow-xl overflow-hidden relative group">
                            <div className="relative z-10">
                                <TrendingUp className="h-8 w-8 text-blue-400 mb-4" />
                                <h3 className="text-xl font-bold tracking-tight">Butuh Rekap Data?</h3>
                                <p className="text-xs text-slate-400 mt-2 font-medium leading-relaxed">Ekspor seluruh data aduan masyarakat ke PDF atau Excel untuk laporan dinas Anda.</p>
                                <button 
                                    onClick={() => router.get(route('super-admin.rekap.indeks'))}
                                    className="mt-6 w-full bg-white text-slate-900 py-3 rounded-2xl text-[13px] font-bold hover:bg-slate-100 transition shadow-sm active:scale-95"
                                >
                                    Pusat Rekapitulasi
                                </button>
                            </div>
                            <div className="absolute -bottom-10 -right-10 h-40 w-40 bg-blue-600/20 rounded-full blur-3xl group-hover:bg-blue-600/30 transition-colors"></div>
                        </div>
                    </div>
                </div>
            </div>
        </SuperAdminLayout>
    );
}