<?php

namespace App\Http\Controllers\AdminBidang;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DisposisiLaporanController extends Controller
{
    // Menampilkan halaman utama dashboard Admin Bidang
    /**
     * Menampilkan Dasbor Kerja Disposisi Admin Bidang
     */
    public function indeks()
    {
        // 1. Ambil ID bidang dari Admin yang sedang login
        $bidangIdAdmin = auth()->user()->bidang_id;
        $namaBidangAdmin = auth()->user()->bidang?->nama_bidang ?? 'Internal Dinas';

        // 2. Query Antrean Tugas Masuk ke Bidang Ini (Status: proses, tapi belum ditunjuk petugasnya)
        $antreanDisposisi = \App\Models\Laporan::with(['pelapor', 'kategori'])
            ->where('bidang_id', $bidangIdAdmin)
            ->where('status', 'proses')
            ->whereNull('petugas_id')
            ->latest()
            ->get();

        // 3. Query Monitoring Tugas yang Sedang Berjalan dikerjakan di Bidang Ini
        $monitoringTugas = \App\Models\Laporan::with(['pelapor', 'kategori', 'petugas'])
            ->where('bidang_id', $bidangIdAdmin)
            ->whereNotNull('petugas_id')
            ->latest()
            ->paginate(10, ['*'], 'halaman_monitoring')->withQueryString();

        // 4. Ambil daftar semua personil lapangan khusus yang bernaung di bawah bidang ini saja
        $daftarPetugasLapangan = \App\Models\User::where('role', 'petugas_lapangan')
            ->where('bidang_id', $bidangIdAdmin)
            ->get();

        return view('admin_bidang.dasbor', compact(
            'namaBidangAdmin', 
            'antreanDisposisi', 
            'monitoringTugas', 
            'daftarPetugasLapangan'
        ));
    }

    // Memproses penunjukan Petugas Lapangan untuk menangani laporan
    public function tunjukPetugas(Request $request, $idLaporan)
    {
        $request->validate([
            'petugas_id' => 'required|exists:users,id'
        ]);

        $laporan = Laporan::findOrFail($idLaporan);
        
        // Perbarui data dengan memasukkan ID petugas lapangan yang ditunjuk
        $laporan->update([
            'petugas_id' => $request->petugas_id,
            'catatan_status' => 'Admin Bidang telah menunjuk petugas lapangan untuk melakukan pengecekan dan perbaikan.'
        ]);

        $petugas = \App\Models\User::find($request->petugas_id);
        if ($petugas) {
            $pesan = "👷‍♂️ *PENUGASAN UNTUK PETUGAS LAPANGAN: " . strtoupper($petugas->name) . "*\n\n"
                   . "Anda telah ditugaskan oleh Admin Bidang untuk menangani sebuah laporan di lapangan.\n"
                   . "Tiket: " . $laporan->nomor_tiket_publik . "\n"
                   . "Judul: " . $laporan->judul_laporan . "\n"
                   . "Lokasi: " . $laporan->alamat . "\n\n"
                   . "Silakan login aplikasi dan segera tangani laporan ini.";
            Laporan::kirimNotifikasiTelegram($pesan);

            \App\Models\PushSubscription::sendToUser(
                $petugas->id,
                'Tugas Baru: ' . $laporan->judul_laporan,
                "Anda ditugaskan di lokasi: " . $laporan->alamat,
                route('petugas-lapangan.dasbor')
            );
        }

        return redirect()->back()->with('sukses', 'Petugas lapangan berhasil ditunjuk untuk tugas ini!');
    }
    /**
     * Menampilkan Halaman Menu 2: Antrean Laporan Masuk yang Belum Didisposisikan
     */
    public function laporanMasuk()
    {
        $bidangIdAdmin = auth()->user()->bidang_id;

        // Mengambil aduan masuk khusus rumpun bidang ini yang BELUM ditunjuk petugasnya
        $antreanDisposisi = \App\Models\Laporan::with(['pelapor', 'kategori'])
            ->where('bidang_id', $bidangIdAdmin)
            ->where('status', 'proses')
            ->whereNull('petugas_id')
            ->latest()
            ->get();

        // Mengambil daftar personil petugas lapangan khusus di bawah bidang ini untuk opsi dropdown
        $daftarPetugasLapangan = \App\Models\User::where('role', 'petugas_lapangan')
            ->where('bidang_id', $bidangIdAdmin)
            ->get();

        return view('admin_bidang.laporan_masuk', compact('antreanDisposisi', 'daftarPetugasLapangan'));
    }
    /**
     * MENU 3: Menampilkan Pemantauan Progres Tugas yang Sedang Berjalan (Monitoring)
     */
    public function penugasanPetugas()
    {
        $bidangIdAdmin = auth()->user()->bidang_id;

        // Ambil laporan yang berstatus 'proses' dan sudah memegang ID petugas lapangan
        $daftarPenugasan = \App\Models\Laporan::with(['pelapor', 'kategori', 'petugas'])
            ->where('bidang_id', $bidangIdAdmin)
            ->where('status', 'proses')
            ->whereNotNull('petugas_id')
            ->latest()
            ->paginate(10, ['*'], 'halaman_penugasan')->withQueryString();

        return view('admin_bidang.penugasan_petugas', compact('daftarPenugasan'));
    }
    /**
     * MENU 4: Menampilkan Riwayat Arsip Laporan yang Sudah Selesai Ditangani
     */
    public function riwayatLaporan()
    {
        $bidangIdAdmin = auth()->user()->bidang_id;

        // Ambil laporan khusus bidang ini yang status akhirnya sudah 'selesai' atau 'ditolak'
        $arsipRiwayat = \App\Models\Laporan::with(['pelapor', 'kategori', 'petugas'])
            ->where('bidang_id', $bidangIdAdmin)
            ->whereIn('status', ['selesai', 'ditolak'])
            ->latest()
            ->paginate(15, ['*'], 'halaman_riwayat')->withQueryString();

        return view('admin_bidang.riwayat_laporan', compact('arsipRiwayat'));
    }
}