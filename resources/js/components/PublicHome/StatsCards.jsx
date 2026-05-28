import React from 'react';
import { FileText, Clock, CheckCircle2, Star } from 'lucide-react';

export default function StatsCards({ stats }) {
    const cards = [
        {
            icon: FileText,
            label: 'Total Laporan',
            value: stats?.totalLaporan || 0,
            color: 'from-blue-500 to-blue-600',
            bgColor: 'bg-blue-50',
            textColor: 'text-blue-600'
        },
        {
            icon: Clock,
            label: 'Sedang Diproses',
            value: stats?.laporanProses || 0,
            color: 'from-amber-500 to-amber-600',
            bgColor: 'bg-amber-50',
            textColor: 'text-amber-600'
        },
        {
            icon: CheckCircle2,
            label: 'Selesai Ditangani',
            value: stats?.laporanSelesai || 0,
            color: 'from-green-500 to-green-600',
            bgColor: 'bg-green-50',
            textColor: 'text-green-600'
        },
        {
            icon: Star,
            label: 'Rating Kepuasan',
            value: `${stats?.rataRating || '0.0'}/5`,
            color: 'from-purple-500 to-purple-600',
            bgColor: 'bg-purple-50',
            textColor: 'text-purple-600'
        }
    ];

    return (
        <section className="py-16 bg-white">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                {/* Section Header */}
                <div className="text-center mb-12">
                    <h2 className="text-3xl sm:text-4xl font-bold text-slate-900 mb-4">
                        Statistik Real-Time
                    </h2>
                    <p className="text-lg text-slate-600 max-w-2xl mx-auto">
                        Data terkini pengaduan masyarakat yang telah kami terima dan tangani
                    </p>
                </div>

                {/* Stats Grid */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    {cards.map((card, index) => {
                        const Icon = card.icon;
                        return (
                            <div
                                key={index}
                                className="group relative overflow-hidden rounded-3xl bg-white border border-slate-200 p-6 hover:shadow-xl transition-all duration-300 hover:-translate-y-1"
                            >
                                {/* Icon Container */}
                                <div className={`inline-flex items-center justify-center w-14 h-14 rounded-2xl ${card.bgColor} mb-4`}>
                                    <Icon className={`w-7 h-7 ${card.textColor}`} />
                                </div>

                                {/* Value */}
                                <div className="mb-2">
                                    <p className="text-4xl font-bold text-slate-900">
                                        {card.value}
                                    </p>
                                </div>

                                {/* Label */}
                                <p className="text-sm font-semibold text-slate-500 uppercase tracking-wide">
                                    {card.label}
                                </p>

                                {/* Decorative Gradient */}
                                <div className={`absolute -right-8 -bottom-8 w-32 h-32 bg-gradient-to-br ${card.color} opacity-5 rounded-full group-hover:scale-150 transition-transform duration-500`}></div>
                            </div>
                        );
                    })}
                </div>

                {/* Additional Info */}
                <div className="mt-12 text-center">
                    <p className="text-sm text-slate-500">
                        Data diperbarui secara otomatis setiap laporan masuk
                    </p>
                </div>
            </div>
        </section>
    );
}
