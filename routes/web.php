<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OtentikasiController;
use App\Http\Controllers\LacakAduanController;
use App\Http\Controllers\LaporanPublikController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\Pelapor\LaporanSayaController;
use App\Http\Controllers\SuperAdmin\KelolaLaporanController;
use App\Http\Controllers\AdminBidang\DisposisiLaporanController;
use App\Http\Controllers\PetugasLapangan\TugasLapanganController;

/*
|--------------------------------------------------------------------------
| 1. RUTE LUAR / PUBLIK (TANPA LOGIN)
|--------------------------------------------------------------------------
*/
Route::get('/dev-migrate', function() {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        return \Illuminate\Support\Facades\Artisan::output();
    } catch (\Exception $e) {
        return $e->getMessage();
    }
});

Route::get('/', function () {
    return view('welcome_simple');
})->name('beranda');


 // Otentikasi Masuk (Login)
 Route::get('/login', [OtentikasiController::class, 'tampilkanFormLogin'])->name('login');
 Route::post('/login', [OtentikasiController::class, 'prosesLogin'])->name('Login.proses');
 Route::get('/auth/google', [OtentikasiController::class, 'redirectGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [OtentikasiController::class, 'callbackGoogle'])->name('google.callback');
Route::get('/daftar', [OtentikasiController::class, 'tampilkanFormDaftar'])->name('daftar');
Route::post('/daftar', [OtentikasiController::class, 'prosesDaftar'])->name('daftar.proses');
Route::get('/lupa-sandi', [OtentikasiController::class, 'tampilkanFormResetPassword'])->name('lupa-sandi');
Route::post('/lupa-sandi', [OtentikasiController::class, 'prosesResetEmail'])->name('lupa-sandi.email');
Route::get('/reset-sandi/{token}', [OtentikasiController::class, 'tampilkanFormResetToken'])->name('password.reset');
Route::post('/reset-sandi', [OtentikasiController::class, 'prosesResetSandi'])->name('password.update');
Route::get('/lacak-aduan', [LacakAduanController::class, 'tampilkan'])->name('lacak-aduan');
Route::get('/lapor', [LaporanPublikController::class, 'buat'])->name('lapor.publik');
Route::post('/lapor', [LaporanPublikController::class, 'simpan'])->name('lapor.publik.simpan');

// Otentikasi Keluar (Logout)
Route::get('/keluar', [OtentikasiController::class, 'prosesKeluar'])->name('keluar.get');
Route::post('/keluar', [OtentikasiController::class, 'prosesKeluar'])->name('keluar');


/*
|--------------------------------------------------------------------------
| 2. GRUP RUTE INTERNAL (WAJIB LOGIN / MIDDLEWARE AUTH)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/webpush/subscribe', [\App\Http\Controllers\WebPushController::class, 'subscribe'])->name('webpush.subscribe');
    Route::post('/webpush/unsubscribe', [\App\Http\Controllers\WebPushController::class, 'unsubscribe'])->name('webpush.unsubscribe');

    /**
     * === RUTE PROFIL UNIVERSAL ===
     * Dapat diakses bersama oleh Super Admin, Admin Bidang, & Petugas Lapangan.
     * Menggunakan file kesepakatan: resources/views/profile/edit.blade.php
     */
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::post('/profil/perbarui', [ProfilController::class, 'updateProfil'])->name('profil.perbarui');
    Route::post('/profil/perbarui-sandi', [ProfilController::class, 'updateSandi'])->name('profil.perbaruiSandi');

    /**
     * === GRUP MULTI-ROLE: SUPER ADMIN ===
     */
    Route::prefix('super-admin')->middleware('role:super_admin')->group(function () {
        // Dashboard & Penanganan Inti Laporan
        Route::get('/dasbor', [KelolaLaporanController::class, 'indeks'])->name('super-admin.dasbor');
        Route::get('/laporan/daftar', [KelolaLaporanController::class, 'daftarLaporan'])->name('super-admin.laporan.daftar');
        Route::get('/laporan/{id}/detail', [KelolaLaporanController::class, 'detail'])->name('super-admin.laporan.detail');
        Route::post('/laporan/{id}/lempar', [KelolaLaporanController::class, 'lemparkanKeBidang'])->name('super-admin.laporan.lempar');
        Route::post('/laporan/{id}/tolak', [KelolaLaporanController::class, 'tolakLaporan'])->name('super-admin.laporan.tolak');
        Route::post('/laporan/{id}/aksi', [KelolaLaporanController::class, 'prosesAksi'])->name('super-admin.laporan.aksi');
        Route::post('/laporan/{id}/tunjuk-petugas', [KelolaLaporanController::class, 'tunjukPetugas'])->name('super-admin.laporan.tunjuk');
        Route::post('/laporan/{id}/ubah-status', [KelolaLaporanController::class, 'ubahStatus'])->name('super-admin.laporan.ubah-status');
        
        // Ekstraksi Berkas Dokumen (Rekap, PDF, & Excel)
        Route::get('/rekap-laporan', [KelolaLaporanController::class, 'pusatRekap'])->name('super-admin.rekap.indeks');
        Route::get('/rekap-laporan/cetak-pdf', [KelolaLaporanController::class, 'cetakRekapPdf'])->name('super-admin.rekap.pdf');
        Route::get('/laporan/cetak-pdf/{id}', [KelolaLaporanController::class, 'cetakPdf'])->name('super-admin.laporan.cetak-pdf');
        Route::get('/laporan/ekspor-excel', [KelolaLaporanController::class, 'eksporExcel'])->name('super-admin.laporan.ekspor');
        
        // Fitur Monitoring (Statistik & Peta Geospasial)
        Route::get('/peta-persebaran', [KelolaLaporanController::class, 'petaPersebaran'])->name('super-admin.peta.indeks');
        Route::get('/statistik-analitik', [KelolaLaporanController::class, 'statistikAnalitik'])->name('super-admin.statistik.indeks');
        Route::get('/survei-kepuasan', [KelolaLaporanController::class, 'surveiKepuasan'])->name('super-admin.survei.indeks');

        // CRUD Manajemen Rumpun Bidang
        Route::get('/bidang', [KelolaLaporanController::class, 'indeksBidang'])->name('super-admin.bidang.indeks');
        Route::post('/bidang/simpan', [KelolaLaporanController::class, 'simpanBidang'])->name('super-admin.bidang.simpan');
        Route::post('/bidang/perbarui/{id}', [KelolaLaporanController::class, 'perbaruiBidang'])->name('super-admin.bidang.perbarui');
        Route::delete('/bidang/hapus/{id}', [KelolaLaporanController::class, 'hapusBidang'])->name('super-admin.bidang.hapus');
        
        // CRUD Manajemen Anggota Petugas
        Route::get('/petugas', [KelolaLaporanController::class, 'indeksPetugas'])->name('super-admin.petugas.indeks');
        Route::post('/petugas/simpan', [KelolaLaporanController::class, 'simpanPetugas'])->name('super-admin.petugas.simpan');
        Route::post('/petugas/perbarui/{id}', [KelolaLaporanController::class, 'perbaruiPetugas'])->name('super-admin.petugas.perbarui');
        Route::post('/petugas/toggle-status/{id}', [KelolaLaporanController::class, 'toggleStatusPetugas'])->name('super-admin.petugas.toggle');
        Route::delete('/petugas/hapus/{id}', [KelolaLaporanController::class, 'hapusPetugas'])->name('super-admin.petugas.hapus');
        
        // Kontrol Manajemen User / Masyarakat Pelapor
        Route::get('/user-pelapor', [KelolaLaporanController::class, 'indeksUser'])->name('super-admin.user.indeks');
        Route::post('/user-pelapor/toggle-status/{id}', [KelolaLaporanController::class, 'toggleStatusUser'])->name('super-admin.user.toggle');
        Route::delete('/user-pelapor/hapus/{id}', [KelolaLaporanController::class, 'hapusUser'])->name('super-admin.user.hapus');
    });

    /**
     * === GRUP MULTI-ROLE: ADMIN BIDANG ===
     */
    Route::prefix('admin-bidang')->middleware('role:admin_bidang')->group(function () {
        Route::get('/dasbor', [DisposisiLaporanController::class, 'indeks'])->name('admin-bidang.dasbor');
        Route::get('/laporan-masuk', [DisposisiLaporanController::class, 'laporanMasuk'])->name('admin-bidang.laporan.masuk');
        Route::post('/laporan/{id}/tunjuk-petugas', [DisposisiLaporanController::class, 'tunjukPetugas'])->name('admin-bidang.laporan.tunjuk');
        Route::get('/penugasan-petugas', [DisposisiLaporanController::class, 'penugasanPetugas'])->name('admin-bidang.penugasan.indeks');
        Route::get('/riwayat-laporan', [DisposisiLaporanController::class, 'riwayatLaporan'])->name('admin-bidang.riwayat.indeks');
    });

    /**
     * === GRUP MULTI-ROLE: PETUGAS LAPANGAN ===
     */
    Route::prefix('petugas-lapangan')->middleware('role:petugas_lapangan')->group(function () {
        Route::get('/dasbor', [TugasLapanganController::class, 'indeks'])->name('petugas-lapangan.dasbor');
        Route::get('/laporan/{id}/detail', [TugasLapanganController::class, 'detailLaporan'])->name('petugas-lapangan.laporan.detail');
        Route::post('/laporan/{id}/selesai', [TugasLapanganController::class, 'selesaikanTugas'])->name('petugas-lapangan.selesai');
        Route::get('/tugas-lapangan', [TugasLapanganController::class, 'katalogTugas'])->name('petugas-lapangan.tugas.indeks');
        Route::get('/riwayat-kerja', [TugasLapanganController::class, 'riwayatKerja'])->name('petugas-lapangan.riwayat.indeks');
    });

    /**
     * === GRUP ROLE: WARGA / PELAPOR MASYARAKAT ===
     */
    Route::prefix('pelapor')->middleware('role:user')->group(function () {
        Route::get('/riwayat', [LaporanSayaController::class, 'indeks'])->name('pelapor.riwayat');
        Route::get('/buat-laporan', [LaporanSayaController::class, 'buat'])->name('pelapor.buat');
        Route::post('/buat-laporan', [LaporanSayaController::class, 'simpan'])->name('pelapor.simpan');
        Route::post('/laporan/{id}/survei', [LaporanSayaController::class, 'simpanSurvei'])->name('pelapor.survei.simpan');
    });

});
