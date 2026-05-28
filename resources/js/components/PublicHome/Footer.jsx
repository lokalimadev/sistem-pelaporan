import React from 'react';
import { Mail, Phone, MapPin } from 'lucide-react';

export default function Footer() {
    const currentYear = new Date().getFullYear();

    return (
        <footer className="bg-slate-900 text-white">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div className="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                    {/* Brand */}
                    <div>
                        <div className="flex items-center space-x-3 mb-4">
                            <img 
                                src="/images/logo-sipp.png" 
                                alt="SIPP Logo" 
                                className="h-12 w-auto brightness-0 invert"
                            />
                            <div>
                                <h3 className="text-lg font-bold">SIPP DISHUB</h3>
                                <p className="text-sm text-slate-400">Bojonegoro</p>
                            </div>
                        </div>
                        <p className="text-sm text-slate-400 leading-relaxed">
                            Sistem Pelayanan Informasi dan Pengaduan Prasarana Dinas Perhubungan Kabupaten Bojonegoro
                        </p>
                    </div>

                    {/* Contact */}
                    <div>
                        <h4 className="text-sm font-bold uppercase tracking-wider mb-4">Kontak Kami</h4>
                        <div className="space-y-3">
                            <div className="flex items-start gap-3">
                                <MapPin className="w-5 h-5 text-blue-400 flex-shrink-0 mt-0.5" />
                                <p className="text-sm text-slate-400">
                                    Jl. Teuku Umar No.43, Bojonegoro, Jawa Timur
                                </p>
                            </div>
                            <div className="flex items-center gap-3">
                                <Phone className="w-5 h-5 text-blue-400 flex-shrink-0" />
                                <p className="text-sm text-slate-400">(0353) 881234</p>
                            </div>
                            <div className="flex items-center gap-3">
                                <Mail className="w-5 h-5 text-blue-400 flex-shrink-0" />
                                <p className="text-sm text-slate-400">dishub@bojonegorokab.go.id</p>
                            </div>
                        </div>
                    </div>

                    {/* Quick Links */}
                    <div>
                        <h4 className="text-sm font-bold uppercase tracking-wider mb-4">Tautan Cepat</h4>
                        <ul className="space-y-2">
                            <li>
                                <a href="#" className="text-sm text-slate-400 hover:text-white transition-colors">
                                    Tentang Kami
                                </a>
                            </li>
                            <li>
                                <a href="#" className="text-sm text-slate-400 hover:text-white transition-colors">
                                    Panduan Penggunaan
                                </a>
                            </li>
                            <li>
                                <a href="#" className="text-sm text-slate-400 hover:text-white transition-colors">
                                    FAQ
                                </a>
                            </li>
                            <li>
                                <a href="#" className="text-sm text-slate-400 hover:text-white transition-colors">
                                    Kebijakan Privasi
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                {/* Bottom Bar */}
                <div className="pt-8 border-t border-slate-800">
                    <div className="flex flex-col md:flex-row justify-between items-center gap-4">
                        <p className="text-sm text-slate-400">
                            © {currentYear} Dinas Perhubungan Kabupaten Bojonegoro. All rights reserved.
                        </p>
                        <p className="text-sm text-slate-400">
                            Made with ❤️ for better infrastructure
                        </p>
                    </div>
                </div>
            </div>
        </footer>
    );
}
