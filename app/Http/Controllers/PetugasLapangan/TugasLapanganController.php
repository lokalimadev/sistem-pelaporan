<?php

namespace App\Http\Controllers\PetugasLapangan;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TugasLapanganController extends Controller
{
    // Menampilkan daftar tugas yang diberikan kepada petugas yang sedang login
    /**
     * Menampilkan Dasbor Kerja Petugas Lapangan
     */
    public function indeks()
    {
        $idPetugas = auth()->id();

        // 1. Ambil tugas yang sedang aktif dialokasikan ke petugas ini (Status: proses)
        $tugasAktif = \App\Models\Laporan::with(['pelapor', 'kategori', 'bidang'])
            ->where('petugas_id', $idPetugas)
            ->where('status', 'proses')
            ->latest()
            ->get();

        // 2. Ambil riwayat tugas yang sudah sukses dirampungkan oleh petugas ini (Status: selesai)
        $riwayatSelesai = \App\Models\Laporan::with(['pelapor', 'kategori'])
            ->where('petugas_id', $idPetugas)
            ->where('status', 'selesai')
            ->latest()
            ->paginate(5, ['*'], 'halaman_riwayat')->withQueryString();

        return view('petugas_lapangan.dasbor', compact('tugasAktif', 'riwayatSelesai'));
    }

    /**
     * Menampilkan Katalog Semua Tugas Lapangan Petugas (Menu Sidebar Kedua)
     */
    public function katalogTugas(\Illuminate\Http\Request $request)
    {
        $idPetugas = auth()->id();
        $cari = $request->get('cari');
        $status = $request->get('status');

        // Query dasar mengambil seluruh penugasan milik petugas yang sedang login
        $query = \App\Models\Laporan::with(['pelapor', 'kategori'])
            ->where('petugas_id', $idPetugas)
            ->latest();

        // 1. Logika Filter Status (Jika dipilih)
        if ($status && $status !== 'semua') {
            $query->where('status', $status);
        }

        // 2. Logika Pencarian Kata Kunci (Judul Laporan / Alamat TKP)
        if ($cari) {
            $query->where(function($q) use ($cari) {
                $q->where('judul_laporan', 'like', "%{$cari}%")
                  ->orWhere('alamat', 'like', "%{$cari}%");
            });
        }

        // Eksekusi pagination ringkas 10 data per halaman
        $daftarTugas = $query->paginate(10)->withQueryString();

        return view('petugas_lapangan.katalog_tugas', compact('daftarTugas', 'cari', 'status'));
    }

    // Memproses penyelesaian tugas dan mengunggah foto bukti dari lapangan
    /**
     * Menampilkan Detail Lengkap Laporan Penugasan
     */
    public function detailLaporan($id)
    {
        $idPetugas = auth()->id();

        // Ambil data laporan spesifik beserta data terkait, pastikan ini milik petugas tersebut
        $laporan = \App\Models\Laporan::with(['pelapor', 'kategori', 'bidang', 'petugas'])
            ->where('id', $id)
            ->where('petugas_id', $idPetugas)
            ->firstOrFail();

        $daftarBidang = \App\Models\Bidang::all(); // Dibutuhkan untuk form disposisi di view detail (meski disembunyikan untuk petugas)

        return view('super_admin.detail_laporan', compact('laporan', 'daftarBidang'));
    }

    /**
     * AKSI: Petugas Lapangan Menyelesaikan Tugas dengan Wajib Mengunggah Foto Bukti Fisik
     */
    public function selesaikanTugas(Request $request, $id)
    {
        // 1. Validasi wajib mengunggah file gambar (maksimal 5MB)
        $request->validate([
            'foto_bukti_selesai' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'catatan_petugas'    => 'nullable|string'
        ], [
            'foto_bukti_selesai.required' => 'Wajib mengunggah foto bukti fisik perbaikan selesai!',
            'foto_bukti_selesai.image'    => 'Berkas berkas harus berupa gambar!',
            'foto_bukti_selesai.max'      => 'Ukuran foto maksimal adalah 5 Megabytes.'
        ]);

        // 2. Ambil data laporan terkait
        $laporan = \App\Models\Laporan::where('id', $id)
            ->where('petugas_id', auth()->id())
            ->where('status', 'proses')
            ->firstOrFail();

        // 3. Proses Simpan File Gambar ke Storage
        $pathFotoSelesai = $request->file('foto_bukti_selesai')->store('laporan_selesai', 'public');

        // 4. Update status laporan di database beserta bukti & catatan barunya
        $laporan->update([
            'status'             => 'selesai',
            'foto_bukti_selesai' => $pathFotoSelesai, // Pastikan kolom ini sudah ada di migrasi tabel Anda
            'catatan_status'     => $request->catatan_petugas ?? 'Pekerjaan perbaikan fasilitas telah selesai ditangani oleh petugas lapangan.',
            'updated_at'         => now()
        ]);

        return redirect()->route('petugas-lapangan.dasbor')->with('sukses', 'Selamat! Tugas berhasil diselesaikan dan bukti foto fisik telah berhasil diunggah.');
    }
    /**
     * Menampilkan Riwayat Tugas Lapangan yang Telah Selesai (Menu Sidebar Ketiga)
     */
    public function riwayatKerja(\Illuminate\Http\Request $request)
    {
        $idPetugas = auth()->id();
        $cari = $request->get('cari');

        // Query khusus mengambil penugasan milik petugas yang bersangkutan dengan status 'selesai'
        $query = \App\Models\Laporan::with(['pelapor', 'kategori'])
            ->where('petugas_id', $idPetugas)
            ->where('status', 'selesai')
            ->latest();

        // Fitur pencarian kata kunci opsional (judul laporan atau lokasi jalan)
        if ($cari) {
            $query->where(function($q) use ($cari) {
                $q->where('judul_laporan', 'like', "%{$cari}%")
                  ->orWhere('alamat', 'like', "%{$cari}%");
            });
        }

        // Eksekusi pagination 10 baris arsip per halaman
        $dataRiwayat = $query->paginate(10)->withQueryString();

        return view('petugas_lapangan.riwayat_kerja', compact('dataRiwayat', 'cari'));
    }
}
