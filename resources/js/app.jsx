import React from 'react';
import { createRoot } from 'react-dom/client';
import PublicHome from './pages/PublicHome.jsx';
import SaringLaporan from './pages/SuperAdmin/SaringLaporan.jsx';

const publicHome = document.getElementById('public-home');

if (publicHome) {
    const propsScript = document.getElementById('public-home-props');
    const props = propsScript ? JSON.parse(propsScript.textContent) : {};

    createRoot(publicHome).render(
        <React.StrictMode>
            <PublicHome {...props} />
        </React.StrictMode>,
    );
}

// ------------------------------------------------------------------
// Super Admin Components
// ------------------------------------------------------------------

// 1. Saring Laporan (Dashboard)
const saringLaporanRoot = document.getElementById('react-saring-laporan');
if (saringLaporanRoot) {
    const propsScript = document.getElementById('saring-laporan-props');
    const props = propsScript ? JSON.parse(propsScript.textContent) : {};
    
    createRoot(saringLaporanRoot).render(
        <React.StrictMode>
            <SaringLaporan {...props} />
        </React.StrictMode>
    );
}
