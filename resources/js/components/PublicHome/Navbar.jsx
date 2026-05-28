import React from 'react';
import { Menu, X, LogIn, UserPlus } from 'lucide-react';

export default function Navbar({ onLoginClick, onRegisterClick, auth, dashboardUrl }) {
    const [mobileMenuOpen, setMobileMenuOpen] = React.useState(false);

    return (
        <nav className="fixed top-0 left-0 right-0 z-50 backdrop-blur-xl bg-white/80 border-b border-slate-200/50">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div className="flex items-center justify-between h-16">
                    {/* Logo */}
                    <div className="flex items-center space-x-3">
                        <img 
                            src="/images/logo-sipp.png" 
                            alt="SIPP Logo" 
                            className="h-10 w-auto"
                        />
                        <div className="hidden sm:block">
                            <h1 className="text-lg font-bold text-slate-900">SIPP DISHUB</h1>
                            <p className="text-xs text-slate-500">Bojonegoro</p>
                        </div>
                    </div>

                    {/* Desktop Menu */}
                    <div className="hidden md:flex items-center space-x-2">
                        {auth?.check ? (
                            <a
                                href={dashboardUrl}
                                className="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition-all shadow-sm hover:shadow-md"
                            >
                                <span>Dashboard</span>
                                <svg className="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        ) : (
                            <>
                                <button
                                    onClick={onRegisterClick}
                                    className="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200 transition-all"
                                >
                                    <UserPlus className="w-4 h-4" />
                                    <span>Daftar</span>
                                </button>
                                <button
                                    onClick={onLoginClick}
                                    className="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition-all shadow-sm hover:shadow-md"
                                >
                                    <LogIn className="w-4 h-4" />
                                    <span>Masuk</span>
                                </button>
                            </>
                        )}
                    </div>

                    {/* Mobile Menu Button */}
                    <button
                        onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
                        className="md:hidden p-2 rounded-full bg-slate-100 text-slate-700 hover:bg-slate-200 transition-all"
                    >
                        {mobileMenuOpen ? <X className="w-5 h-5" /> : <Menu className="w-5 h-5" />}
                    </button>
                </div>
            </div>

            {/* Mobile Menu */}
            {mobileMenuOpen && (
                <div className="md:hidden border-t border-slate-200/50 bg-white/95 backdrop-blur-xl">
                    <div className="px-4 py-4 space-y-2">
                        {auth?.check ? (
                            <a
                                href={dashboardUrl}
                                className="flex items-center justify-center gap-2 w-full px-4 py-3 rounded-2xl bg-blue-600 text-white text-sm font-semibold"
                            >
                                <span>Buka Dashboard</span>
                            </a>
                        ) : (
                            <>
                                <button
                                    onClick={() => {
                                        onRegisterClick();
                                        setMobileMenuOpen(false);
                                    }}
                                    className="flex items-center justify-center gap-2 w-full px-4 py-3 rounded-2xl bg-slate-100 text-slate-700 text-sm font-semibold"
                                >
                                    <UserPlus className="w-4 h-4" />
                                    <span>Daftar Akun</span>
                                </button>
                                <button
                                    onClick={() => {
                                        onLoginClick();
                                        setMobileMenuOpen(false);
                                    }}
                                    className="flex items-center justify-center gap-2 w-full px-4 py-3 rounded-2xl bg-blue-600 text-white text-sm font-semibold"
                                >
                                    <LogIn className="w-4 h-4" />
                                    <span>Masuk</span>
                                </button>
                            </>
                        )}
                    </div>
                </div>
            )}
        </nav>
    );
}
