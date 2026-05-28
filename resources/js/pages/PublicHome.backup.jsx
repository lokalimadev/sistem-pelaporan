import React, { useEffect, useMemo, useState } from 'react';
import {
    ArrowRight,
    BarChart3,
    BellRing,
    CheckCircle2,
    Clock3,
    FileText,
    LogIn,
    MapPin,
    Menu,
    MessageSquareText,
    Navigation,
    Search,
    ShieldCheck,
    Star,
    UploadCloud,
    UserCheck,
    X,
} from 'lucide-react';

const defaultCenter = [-7.150975, 111.881016];

function cls(...classes) {
    return classes.filter(Boolean).join(' ');
}

function markerColor(status) {
    return {
        menunggu_validasi: '#f59e0b',
        proses: '#3b82f6',
        selesai: '#10b981',
        ditolak: '#f43f5e',
    }[status] || '#64748b';
}

function Metric({ label, value, tone = 'light' }) {
    const toneClass = {
        blue: 'bg-blue-50 text-blue-700',
        green: 'bg-emerald-50 text-emerald-700',
        orange: 'bg-orange-50 text-orange-700',
        red: 'bg-rose-50 text-rose-700',
        purple: 'bg-violet-50 text-violet-700',
        light: 'bg-white text-slate-900',
        dark: 'bg-slate-900 text-white',
        amber: 'bg-amber-50 text-amber-700',
    }[tone] ?? 'bg-white text-slate-900';

    return (
        <div className={cls('ios-card p-5 border border-slate-100', toneClass)}>
            <p className="text-3xl font-bold tracking-tight">{value}</p>
            <p className={cls('mt-1 text-[12px] font-bold uppercase tracking-wider', tone === 'light' ? 'text-slate-500' : 'opacity-80')}>{label}</p>
        </div>
    );
}

function ProcessStep({ icon: Icon, title, text, tone }) {
    return (
        <div className="relative flex min-h-[150px] flex-col items-center justify-center ios-card bg-white p-6 text-center border border-slate-100">
            <div className={cls('mb-4 grid h-12 w-12 place-items-center rounded-full text-white shadow-sm', tone)}>
                <Icon className="h-6 w-6" />
            </div>
            <h3 className="text-[14px] font-bold text-slate-900">{title}</h3>
            <p className="mt-2 text-[13px] font-medium leading-relaxed text-slate-500">{text}</p>
        </div>
    );
}

function LoginPanel({ open, onClose, auth, routes, csrf, errors = [], success }) {
    return (
        <>
            <div
                className={cls('fixed inset-0 z-[90] bg-slate-900/40 backdrop-blur-sm transition', open ? 'opacity-100' : 'pointer-events-none opacity-0')}
                onClick={onClose}
            />
            <aside className={cls('fixed right-0 top-0 z-[100] h-full w-full max-w-md bg-white shadow-2xl transition-transform duration-300', open ? 'translate-x-0' : 'translate-x-full')}>
                <div className="flex h-full flex-col">
                    <div className="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                        <div>
                            <p className="text-[11px] font-bold uppercase tracking-wider text-blue-600">Akses Sistem</p>
                            <h2 className="mt-1 text-2xl font-bold tracking-tight text-slate-900">Masuk SIPP DISHUB</h2>
                        </div>
                        <button type="button" onClick={onClose} className="grid h-10 w-10 place-items-center rounded-full bg-slate-50 text-slate-500 hover:bg-slate-100 transition" aria-label="Tutup login">
                            <X className="h-4 w-4" />
                        </button>
                    </div>

                    <div className="flex-1 overflow-y-auto px-6 py-6">
                        {success ? <div className="mb-5 rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-[13px] font-semibold text-emerald-700">{success}</div> : null}
                        {errors.length > 0 ? (
                            <div className="mb-5 rounded-2xl border border-rose-100 bg-rose-50 px-4 py-3">
                                {errors.map((error) => <p key={error} className="text-[13px] font-semibold text-rose-700">{error}</p>)}
                            </div>
                        ) : null}

                        {auth?.check ? (
                            <div className="ios-card bg-slate-50 p-6 border border-slate-100">
                                <p className="text-[13px] font-semibold text-slate-500">Anda sudah masuk sebagai</p>
                                <p className="mt-1 text-xl font-bold text-slate-900">{auth.userName}</p>
                                <a href={routes.dashboard} className="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-full bg-slate-900 px-5 py-3 text-[13px] font-bold text-white shadow-sm transition hover:bg-slate-800">
                                    Buka Dasbor <ArrowRight className="h-4 w-4" />
                                </a>
                            </div>
                        ) : (
                            <>
                                <form action={routes.loginProcess} method="POST" className="space-y-4">
                                    <input type="hidden" name="_token" value={csrf} />
                                    <div>
                                        <label htmlFor="login" className="mb-2 block text-[11px] font-bold uppercase tracking-wider text-slate-500">Email atau Username</label>
                                        <input type="text" id="login" name="login" required className="w-full rounded-full border border-slate-200 bg-slate-50 px-5 py-3 text-[13px] font-semibold outline-none transition focus:border-slate-300 focus:bg-white focus:ring-2 focus:ring-slate-900" placeholder="email@contoh.com" />
                                    </div>
                                    <div>
                                        <label htmlFor="password" className="mb-2 block text-[11px] font-bold uppercase tracking-wider text-slate-500">Kata Sandi</label>
                                        <input type="password" id="password" name="password" required className="w-full rounded-full border border-slate-200 bg-slate-50 px-5 py-3 text-[13px] font-semibold outline-none transition focus:border-slate-300 focus:bg-white focus:ring-2 focus:ring-slate-900" placeholder="********" />
                                    </div>
                                    <div className="flex items-center justify-between gap-3 text-[12px] font-bold">
                                        <a href={routes.forgotPassword} className="text-slate-900 hover:underline">Lupa sandi</a>
                                        <a href={routes.register} className="text-slate-500 hover:text-slate-900">Daftar pelapor</a>
                                    </div>
                                    <button type="submit" className="inline-flex w-full items-center justify-center gap-2 rounded-full bg-slate-900 px-5 py-3.5 text-[13px] font-bold text-white shadow-sm transition hover:bg-slate-800">
                                        <LogIn className="h-4 w-4" /> Masuk
                                    </button>
                                </form>

                                <div className="my-6 flex items-center gap-3">
                                    <div className="h-px flex-1 bg-slate-100" />
                                    <span className="text-[10px] font-bold uppercase tracking-widest text-slate-400">atau</span>
                                    <div className="h-px flex-1 bg-slate-100" />
                                </div>

                                <a href={routes.google} className="flex w-full items-center justify-center gap-3 rounded-full border border-slate-200 bg-white px-5 py-3.5 text-[13px] font-bold text-slate-700 shadow-sm transition hover:bg-slate-50">
                                    <span className="grid h-5 w-5 place-items-center rounded-full bg-white text-[10px] shadow-sm font-bold border border-slate-100">G</span>
                                    Masuk dengan Google
                                </a>

                                <a href={routes.laporPublik} className="mt-3 flex w-full items-center justify-center gap-2 rounded-full border border-slate-200 bg-white px-5 py-3.5 text-[13px] font-bold text-slate-700 shadow-sm transition hover:bg-slate-50">
                                    Lapor Sebagai Tamu
                                </a>
                            </>
                        )}
                    </div>
                </div>
            </aside>
        </>
    );
}

function LeafletMap({ id, points, compact = false }) {
    useEffect(() => {
        if (!window.L) return undefined;

        const map = window.L.map(id, {
            zoomControl: !compact,
            scrollWheelZoom: false,
        }).setView(defaultCenter, 12);

        window.L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap',
        }).addTo(map);

        const bounds = [];
        points.forEach((point) => {
            if (!point.lat || !point.lng) return;

            const icon = window.L.divIcon({
                className: '',
                html: `<div style="background:${markerColor(point.status)}; width:14px; height:14px; border-radius:50%; border:2px solid white; box-shadow: 0 1px 4px rgba(0,0,0,0.2);"></div>`,
                iconSize: [14, 14],
                iconAnchor: [7, 7],
            });
            const marker = window.L.marker([point.lat, point.lng], { icon }).addTo(map);
            marker.bindPopup(`
                <div style="min-width:180px">
                    <span style="display:block;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:#64748b">Permasalahan</span>
                    <strong style="display:block;margin-top:4px;color:#0f172a;font-size:13px">${point.judul}</strong>
                </div>
            `);
            bounds.push([point.lat, point.lng]);
        });

        if (bounds.length > 0) {
            map.fitBounds(bounds, { padding: [28, 28], maxZoom: 14 });
        }

        return () => map.remove();
    }, [id, points, compact]);

    return <div id={id} className="relative z-0 h-full w-full" />;
}

export default function PublicHome({
    auth = {},
    csrf = '',
    routes = {},
    stats = {},
    points = [],
    statusLabels = {},
    flash = {},
    errors = [],
}) {
    const [loginOpen, setLoginOpen] = useState(false);
    const [mobileOpen, setMobileOpen] = useState(false);
    const [activeHash, setActiveHash] = useState('#informasi');

    const navItems = useMemo(() => [
        ['Informasi', '#informasi'],
        ['Lacak Aduan', '#lacak-aduan'],
        ['Statistik', '#statistik'],
        ['Peta Aduan', '#peta'],
        ['Cara Melapor', '#cara-melapor'],
        ['Survei', '#survei'],
        ['Kontak', '#kontak'],
    ], []);

    useEffect(() => {
        if (window.location.hash === '#login' || errors.length > 0) {
            setLoginOpen(true);
        }
    }, [errors.length]);

    useEffect(() => {
        const sectionIds = navItems.map(([, href]) => href.slice(1));

        const updateActiveSection = () => {
            const scrollPoint = window.scrollY + 140;
            const current = sectionIds
                .map((id) => document.getElementById(id))
                .filter(Boolean)
                .reverse()
                .find((section) => section.offsetTop <= scrollPoint);

            if (current) {
                setActiveHash(`#${current.id}`);
            }
        };

        updateActiveSection();
        window.addEventListener('scroll', updateActiveSection, { passive: true });
        window.addEventListener('hashchange', updateActiveSection);

        return () => {
            window.removeEventListener('scroll', updateActiveSection);
            window.removeEventListener('hashchange', updateActiveSection);
        };
    }, [navItems]);

    return (
        <div className="min-h-screen overflow-x-hidden bg-slate-50 text-slate-800 antialiased font-sans">
            <LoginPanel open={loginOpen} onClose={() => setLoginOpen(false)} auth={auth} routes={routes} csrf={csrf} errors={errors} success={flash.success} />

            <header className="fixed inset-x-0 top-0 z-50 px-4 pt-4 sm:px-6">
                <div className="mx-auto flex h-16 max-w-7xl items-center justify-between rounded-full border border-slate-200/80 bg-white/80 px-6 shadow-sm backdrop-blur-lg">
                    <a href="#informasi" className="flex items-center gap-3">
                        <img src="/images/logo-sipp.png" alt="Logo SIPP" className="h-8 w-auto object-contain drop-shadow-sm" />
                        <div>
                            <p className="text-lg font-bold leading-none tracking-tight text-slate-900">SIPP</p>
                            <p className="mt-0.5 text-[8px] font-bold uppercase tracking-wider text-slate-500">Dishub Bojonegoro</p>
                        </div>
                    </a>

                    <nav className="hidden items-center gap-1 text-[13px] font-semibold text-slate-600 lg:flex">
                        {navItems.map(([label, href], index) => (
                            <a
                                key={href}
                                href={href}
                                onClick={() => setActiveHash(href)}
                                className={cls('rounded-full px-4 py-2 transition hover:bg-slate-100 hover:text-slate-900', activeHash === href ? 'bg-slate-100 text-slate-900' : '')}
                            >
                                {label}
                            </a>
                        ))}
                    </nav>

                    <div className="flex items-center gap-2">
                        <button type="button" onClick={() => setLoginOpen(true)} className="inline-flex items-center gap-2 rounded-full bg-slate-900 px-5 py-2 text-[12px] font-bold text-white shadow-sm transition hover:bg-slate-800">
                            <LogIn className="h-3.5 w-3.5" /> Login
                        </button>
                        <button type="button" onClick={() => setMobileOpen((value) => !value)} className="grid h-9 w-9 place-items-center rounded-full border border-slate-200 bg-white text-slate-700 lg:hidden" aria-label="Buka menu">
                            {mobileOpen ? <X className="h-4 w-4" /> : <Menu className="h-4 w-4" />}
                        </button>
                    </div>
                </div>
                {mobileOpen ? (
                    <nav className="mx-auto mt-2 max-w-7xl rounded-3xl border border-slate-200 bg-white/95 px-4 py-3 shadow-sm lg:hidden backdrop-blur-md">
                        <div className="mx-auto grid gap-1">
                            {navItems.map(([label, href]) => (
                                <a
                                    key={href}
                                    href={href}
                                    onClick={() => {
                                        setActiveHash(href);
                                        setMobileOpen(false);
                                    }}
                                    className={cls('rounded-2xl px-3 py-2.5 text-[13px] font-bold hover:bg-slate-50 hover:text-slate-900', activeHash === href ? 'bg-slate-50 text-slate-900' : 'text-slate-600')}
                                >
                                    {label}
                                </a>
                            ))}
                        </div>
                    </nav>
                ) : null}
            </header>

            <main className="pt-24 pb-10">
                <section id="informasi" className="px-4 sm:px-6">
                    <div className="mx-auto grid min-h-[640px] max-w-7xl items-center gap-10 rounded-[2.5rem] bg-white px-6 pb-12 pt-16 shadow-sm border border-slate-100 sm:px-10 lg:grid-cols-[1fr_1fr] lg:px-12">
                        <div>
                            <div className="inline-flex rounded-full border border-slate-200 bg-slate-50 px-4 py-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-600">
                                Portal Pengaduan Prasarana Perhubungan
                            </div>
                            <h1 className="mt-8 max-w-4xl text-5xl font-bold leading-[1.1] tracking-tight text-slate-900 sm:text-6xl">
                                Sampaikan Laporan Anda dengan <span className="text-blue-600">Mudah.</span>
                            </h1>
                            <p className="mt-6 max-w-2xl text-[15px] font-medium leading-relaxed text-slate-500">
                                Kami siap melayani laporan masyarakat secara cepat, transparan, dan terintegrasi melalui dashboard pengaduan modern.
                            </p>
                            <div className="mt-10 flex flex-col gap-3 sm:flex-row">
                                <a href={routes.laporPublik} className="inline-flex items-center justify-center gap-2 rounded-full bg-slate-900 px-8 py-3.5 text-[14px] font-bold text-white shadow-sm transition hover:bg-slate-800">
                                    Buat Laporan <ArrowRight className="h-4 w-4" />
                                </a>
                                {auth.check ? (
                                    <a href={routes.dashboard} className="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white px-8 py-3.5 text-[14px] font-bold text-slate-700 shadow-sm transition hover:bg-slate-50">Buka Dasbor</a>
                                ) : (
                                    <button type="button" onClick={() => setLoginOpen(true)} className="inline-flex items-center justify-center rounded-full border border-slate-200 bg-white px-8 py-3.5 text-[14px] font-bold text-slate-700 shadow-sm transition hover:bg-slate-50">Login Riwayat</button>
                                )}
                            </div>
                        </div>

                        <div className="space-y-4">
                            <div className="grid grid-cols-2 gap-4 sm:grid-cols-2">
                                <Metric label="Laporan Masuk" value={stats.totalLaporan ?? 0} tone="light" />
                                <Metric label="Laporan Selesai" value={stats.laporanSelesai ?? 0} tone="blue" />
                            </div>
                            <div className="h-72 overflow-hidden rounded-3xl border border-slate-100 bg-slate-50 p-2 shadow-sm">
                                <LeafletMap id="heroMapReact" points={points} compact />
                            </div>
                        </div>
                    </div>
                </section>

                <section id="lacak-aduan" className="mt-6 px-4 sm:px-6">
                    <div className="mx-auto grid max-w-7xl gap-6 rounded-3xl border border-slate-100 bg-white px-6 py-10 shadow-sm sm:px-10 lg:grid-cols-[1fr_1.5fr] lg:items-center">
                        <div>
                            <p className="text-[11px] font-bold uppercase tracking-wider text-blue-600">Lacak Aduan</p>
                            <h2 className="mt-2 text-2xl font-bold tracking-tight text-slate-900">Pantau status dengan tiket</h2>
                        </div>
                        <form action={routes.track} method="GET" className="flex flex-col gap-3 sm:flex-row">
                            <input type="text" id="nomor_tiket" name="nomor_tiket" required className="min-w-0 flex-1 rounded-full border border-slate-200 bg-slate-50 px-6 py-3.5 text-[14px] font-bold uppercase tracking-wider text-slate-800 outline-none transition focus:border-slate-300 focus:bg-white focus:ring-2 focus:ring-slate-900" placeholder="SIPP-20260525-00005" />
                            <button type="submit" className="inline-flex items-center justify-center gap-2 rounded-full bg-slate-900 px-8 py-3.5 text-[13px] font-bold text-white shadow-sm transition hover:bg-slate-800">
                                <Search className="h-4 w-4" /> Lacak
                            </button>
                        </form>
                    </div>
                </section>

                <section id="statistik" className="mt-6 px-4 sm:px-6">
                    <div className="mx-auto grid max-w-7xl grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        {[
                            ['Laporan Masuk', stats.totalLaporan, BarChart3, 'bg-blue-50 text-blue-600'],
                            ['Diproses', stats.laporanProses, Clock3, 'bg-amber-50 text-amber-600'],
                            ['Diselesaikan', stats.laporanSelesai, CheckCircle2, 'bg-emerald-50 text-emerald-600'],
                            ['Rata-rata Survei', stats.rataRating, Star, 'bg-purple-50 text-purple-600'],
                        ].map(([label, value, Icon, colorClass]) => (
                            <div key={label} className="ios-card bg-white p-6 border border-slate-100">
                                <div className={cls('mb-4 grid h-10 w-10 place-items-center rounded-full', colorClass)}>
                                    <Icon className="h-5 w-5" />
                                </div>
                                <p className="text-3xl font-bold text-slate-900">{value ?? 0}</p>
                                <p className="mt-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">{label}</p>
                            </div>
                        ))}
                    </div>
                </section>

                <section id="peta" className="mt-6 px-4 sm:px-6">
                    <div className="mx-auto max-w-7xl rounded-[2.5rem] border border-slate-100 bg-white px-6 py-12 shadow-sm sm:px-10">
                        <div className="mb-8 flex flex-col justify-between gap-5 lg:flex-row lg:items-end">
                            <div>
                                <p className="text-[11px] font-bold uppercase tracking-wider text-blue-600">Peta Sebaran</p>
                                <h2 className="mt-2 text-3xl font-bold tracking-tight text-slate-900">Titik laporan publik</h2>
                            </div>
                            <p className="max-w-md text-[14px] font-medium leading-relaxed text-slate-500">Titik diambil dari laporan yang menyertakan koordinat lokasi.</p>
                        </div>
                        <div className="grid gap-6 lg:grid-cols-[1fr_280px]">
                            <div className="relative z-0 h-[460px] overflow-hidden rounded-3xl border border-slate-200 bg-slate-50 p-2 shadow-sm">
                                <LeafletMap id="mainMapReact" points={points} />
                            </div>
                            <div className="grid gap-4 content-start">
                                {Object.entries(statusLabels).map(([status, label]) => (
                                    <div key={status} className="ios-card bg-white p-5 border border-slate-100 flex items-center gap-4">
                                        <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-full" style={{ backgroundColor: `${markerColor(status)}15`, color: markerColor(status) }}>
                                            <MapPin className="h-4 w-4" />
                                        </div>
                                        <div>
                                            <p className="text-xl font-bold text-slate-900">{stats.statusCounts?.[status] ?? 0}</p>
                                            <p className="text-[11px] font-bold uppercase tracking-wider text-slate-500">{label}</p>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                </section>

                <section id="cara-melapor" className="mt-6 px-4 sm:px-6">
                    <div className="mx-auto max-w-7xl rounded-[2.5rem] border border-slate-100 bg-white px-6 py-12 shadow-sm sm:px-10">
                        <div className="mb-10 text-center max-w-2xl mx-auto">
                            <h2 className="text-3xl font-bold tracking-tight text-slate-900">Alur Proses Laporan</h2>
                            <p className="mt-4 text-[14px] font-medium text-slate-500">Langkah-langkah penanganan dari masyarakat hingga diselesaikan.</p>
                        </div>
                        <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                            <ProcessStep icon={FileText} title="Buat Laporan" text="Isi kategori, lokasi, dan bukti foto." tone="bg-blue-600" />
                            <ProcessStep icon={ShieldCheck} title="Validasi Admin" text="Diperiksa & diarahkan ke bidang." tone="bg-indigo-600" />
                            <ProcessStep icon={UserCheck} title="Penugasan" text="Petugas lapangan menangani." tone="bg-violet-600" />
                            <ProcessStep icon={CheckCircle2} title="Selesai" text="Hasil penanganan dilaporkan." tone="bg-emerald-600" />
                        </div>
                    </div>
                </section>

                <section id="survei" className="mt-6 px-4 sm:px-6">
                    <div className="mx-auto grid max-w-7xl gap-8 rounded-3xl border border-slate-100 bg-slate-900 px-6 py-12 text-white shadow-sm sm:px-10 lg:grid-cols-[1fr_1fr] lg:items-center">
                        <div>
                            <p className="text-[11px] font-bold uppercase tracking-wider text-slate-400">Survei Kepuasan</p>
                            <h2 className="mt-2 text-3xl font-bold tracking-tight">Kualitas Layanan Kami</h2>
                            <p className="mt-4 max-w-lg text-[14px] font-medium leading-relaxed text-slate-400">Pelapor dapat memberi rating setelah laporan selesai ditangani.</p>
                            <div className="mt-8">
                                {auth.check ? (
                                    <a href={routes.pelaporRiwayat} className="inline-flex items-center gap-2 rounded-full bg-white px-7 py-3.5 text-[13px] font-bold text-slate-900 shadow-sm transition hover:bg-slate-50">
                                        <MessageSquareText className="h-4 w-4" /> Isi Survei
                                    </a>
                                ) : (
                                    <button type="button" onClick={() => setLoginOpen(true)} className="inline-flex items-center gap-2 rounded-full bg-white px-7 py-3.5 text-[13px] font-bold text-slate-900 shadow-sm transition hover:bg-slate-50">
                                        <LogIn className="h-4 w-4" /> Login Pelapor
                                    </button>
                                )}
                            </div>
                        </div>
                        <div className="grid grid-cols-2 gap-4">
                            <Metric label="Survei Masuk" value={stats.totalSurvei ?? 0} tone="dark" />
                            <Metric label="Rata Rating" value={stats.rataRating ?? '0.0'} tone="dark" />
                        </div>
                    </div>
                </section>

                <section id="kontak" className="mt-6 px-4 sm:px-6">
                    <div className="mx-auto max-w-7xl rounded-3xl border border-slate-100 bg-white p-8 shadow-sm sm:px-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                        <div>
                            <p className="text-[11px] font-bold uppercase tracking-wider text-blue-600">Kontak</p>
                            <h2 className="mt-1 text-xl font-bold tracking-tight text-slate-900">Dinas Perhubungan Bojonegoro</h2>
                            <p className="mt-2 text-[13px] font-medium text-slate-500">Senin-Jumat, 08.00-16.00 WIB &bull; dishub@bojonegorokab.go.id</p>
                        </div>
                        <div className="flex h-12 w-12 items-center justify-center rounded-full bg-slate-50 text-slate-400 border border-slate-200">
                            <Navigation className="h-5 w-5" />
                        </div>
                    </div>
                </section>
            </main>

            <footer className="border-t border-slate-200 bg-white px-4 py-8 sm:px-6">
                <div className="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 sm:flex-row">
                    <p className="text-[12px] font-bold text-slate-500">&copy; {new Date().getFullYear()} SIPP DISHUB Bojonegoro.</p>
                    <div className="flex gap-6 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <a href="#informasi" className="hover:text-slate-900">Beranda</a>
                        <a href="#kontak" className="hover:text-slate-900">Kontak</a>
                    </div>
                </div>
            </footer>
        </div>
    );
}
