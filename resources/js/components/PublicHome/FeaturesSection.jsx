import React from 'react';
import { FileText, UserCheck, Wrench, CheckCircle2 } from 'lucide-react';

export default function FeaturesSection() {
    const steps = [
        {
            icon: FileText,
            title: 'Buat Laporan',
            description: 'Laporkan masalah infrastruktur dengan foto dan lokasi yang jelas',
            color: 'bg-blue-500',
            delay: '0'
        },
        {
            icon: UserCheck,
            title: 'Validasi Admin',
            description: 'Tim kami akan memverifikasi dan meneruskan ke bidang terkait',
            color: 'bg-purple-500',
            delay: '100'
        },
        {
            icon: Wrench,
            title: 'Penanganan',
            description: 'Petugas lapangan akan menindaklanjuti dan memperbaiki',
            color: 'bg-amber-500',
            delay: '200'
        },
        {
            icon: CheckCircle2,
            title: 'Selesai',
            description: 'Anda akan mendapat notifikasi saat masalah telah ditangani',
            color: 'bg-green-500',
            delay: '300'
        }
    ];

    return (
        <section className="py-20 bg-gradient-to-b from-white to-slate-50">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                {/* Section Header */}
                <div className="text-center mb-16">
                    <div className="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold mb-4">
                        <span>Mudah & Cepat</span>
                    </div>
                    <h2 className="text-3xl sm:text-4xl font-bold text-slate-900 mb-4">
                        Cara Kerja SIPP
                    </h2>
                    <p className="text-lg text-slate-600 max-w-2xl mx-auto">
                        Proses pelaporan yang sederhana dan transparan untuk kemudahan Anda
                    </p>
                </div>

                {/* Steps Grid */}
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 relative">
                    {/* Connection Lines (Desktop) */}
                    <div className="hidden lg:block absolute top-20 left-0 right-0 h-0.5 bg-gradient-to-r from-blue-200 via-purple-200 via-amber-200 to-green-200"></div>

                    {steps.map((step, index) => {
                        const Icon = step.icon;
                        return (
                            <div
                                key={index}
                                className="relative"
                                style={{ animationDelay: `${step.delay}ms` }}
                            >
                                {/* Card */}
                                <div className="relative bg-white rounded-3xl p-8 border border-slate-200 hover:shadow-xl transition-all duration-300 hover:-translate-y-2 h-full">
                                    {/* Step Number */}
                                    <div className="absolute -top-4 -right-4 w-10 h-10 rounded-full bg-slate-900 text-white flex items-center justify-center text-sm font-bold shadow-lg">
                                        {index + 1}
                                    </div>

                                    {/* Icon */}
                                    <div className={`inline-flex items-center justify-center w-16 h-16 rounded-2xl ${step.color} text-white mb-6 shadow-lg relative z-10`}>
                                        <Icon className="w-8 h-8" />
                                    </div>

                                    {/* Content */}
                                    <h3 className="text-xl font-bold text-slate-900 mb-3">
                                        {step.title}
                                    </h3>
                                    <p className="text-slate-600 leading-relaxed">
                                        {step.description}
                                    </p>

                                    {/* Decorative Element */}
                                    <div className={`absolute bottom-0 right-0 w-24 h-24 ${step.color} opacity-5 rounded-tl-full`}></div>
                                </div>

                                {/* Arrow (Mobile) */}
                                {index < steps.length - 1 && (
                                    <div className="lg:hidden flex justify-center my-4">
                                        <svg className="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                        </svg>
                                    </div>
                                )}
                            </div>
                        );
                    })}
                </div>

                {/* CTA */}
                <div className="mt-16 text-center">
                    <p className="text-slate-600 mb-6">
                        Siap melaporkan masalah di lingkungan Anda?
                    </p>
                    <a
                        href="#hero"
                        className="inline-flex items-center gap-2 px-8 py-4 rounded-2xl bg-blue-600 text-white text-base font-semibold hover:bg-blue-700 transition-all shadow-lg hover:shadow-xl"
                    >
                        <span>Mulai Lapor Sekarang</span>
                        <svg className="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                </div>
            </div>
        </section>
    );
}
