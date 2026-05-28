<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\Bidang;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Inertia\Inertia;

class KelolaLaporanController extends Controller
{
    /**
     * Menampilkan dasbor utama (Menu 1)
     */
    public function indeks(Request $request)
    {
        $daftarBidang = Bidang::all();
        
        // 1. Tangkap kata kunci pencarian dari kolom input
        $kataKunci = $request->input('cari');

        // 2. Query untuk Antrean Validasi Awal (Belum Terfilter)
        $queryBelum = Laporan::with(['pelapor', 'kategori'])
            ->whereNull('bidang_id')
            ->where('status', 'menunggu_validasi')
            ->latest();

        // 3. Query untuk Monitoring Semua Pengaduan
        $querySemua = Laporan::with(['pelapor', 'kategori', 'bidang', 'petugas'])
            ->latest();

        // 4. Logika Jika Ada Kata Kunci Pencarian
        if ($kataKunci) {
            // Cari di antrean awal
            $queryBelum->where(function($q) use ($kataKunci) {
                $q->where('judul_laporan', 'like', "%{$kataKunci}%")
                  ->orWhere('deskripsi_laporan', 'like', "%{$kataKunci}%");
            });

            // Cari di monitoring semua laporan (bisa cari nama pelapor juga)
            $querySemua->where(function($q) use ($kataKunci) {
                $q->where('judul_laporan', 'like', "%{$kataKunci}%")
                  ->orWhere('deskripsi_laporan', 'like', "%{$kataKunci}%")
                  ->orWhere('alamat', 'like', "%{$kataKunci}%")
                  ->orWhereHas('pelapor', function($pelaporQuery) use ($kataKunci) {
                      $pelaporQuery->where('name', 'like', "%{$kataKunci}%");
                  });
            });
        }

        // 5. Eksekusi Pagination (5 baris untuk antrean, 10 baris untuk monitoring)
        $laporanBelumTerfilter = $queryBelum->paginate(5, ['*'], 'halaman_antrean')->withQueryString();
        $laporanPerBidang = $querySemua->paginate(10, ['*'], 'halaman_semua')->withQueryString();

        // 6. Data Peta (Tetap ambil semua yang ada koordinatnya)
        $laporanKoordinat = Laporan::with(['kategori', 'pelapor', 'bidang', 'petugas'])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        // 7. Hitung Statistik untuk React
        $statistik = [
            'totalLaporan' => Laporan::count(),
            'totalMenunggu' => Laporan::where('status', 'menunggu_validasi')->count(),
            'totalProses' => Laporan::where('status', 'proses')->count(),
            'totalSelesai' => Laporan::where('status', 'selesai')->count(),
            'totalDitolak' => Laporan::where('status', 'ditolak')->count(),
            'totalBelumDisalurkan' => Laporan::whereNull('bidang_id')->where('status', 'menunggu_validasi')->count(),
            'totalKoordinat' => $laporanKoordinat->count()
        ];

        // 8. Data Grafik Donat (Distribusi Bidang)
        $semuaLaporanUntukGrafik = Laporan::with('bidang')->get();
        $kategoriData = [];
        foreach ($semuaLaporanUntukGrafik as $item) {
            $namaKategori = $item->bidang ? $item->bidang->nama_bidang : 'Belum Disalurkan';
            $kategoriData[$namaKategori] = ($kategoriData[$namaKategori] ?? 0) + 1;
        }
        arsort($kategoriData);
        $grafikDonat = [
            'labels' => array_slice(array_keys($kategoriData), 0, 5),
            'values' => array_slice(array_values($kategoriData), 0, 5)
        ];

        // 9. Data Grafik Tren Bulanan
        $tahunIni = date('Y');
        $grafikTren = ['masuk' => [], 'selesai' => []];
        for ($b = 1; $b <= 12; $b++) {
            $grafikTren['masuk'][] = Laporan::whereYear('created_at', $tahunIni)->whereMonth('created_at', $b)->count();
            $grafikTren['selesai'][] = Laporan::whereYear('created_at', $tahunIni)->whereMonth('created_at', $b)->where('status', 'selesai')->count();
        }

        // 10. Ambil daftar petugas lapangan untuk opsi penunjukan di dashboard
        $daftarPetugas = \App\Models\User::where('role', 'petugas_lapangan')->get();

        return view('super_admin.saring_laporan', compact(
            'daftarBidang', 
            'daftarPetugas',
            'laporanBelumTerfilter', 
            'laporanPerBidang',
            'laporanKoordinat',
            'kataKunci',
            'statistik',
            'grafikDonat',
            'grafikTren',
            'tahunIni'
        ));
    }

    /**
     * Katalog Daftar Pengaduan dengan Ganda Filter (Menu 2)
     */
    public function daftarLaporan(Request $request)
    {
        $status = $request->get('status');
        $bidangId = $request->get('bidang_id');
        $cari = $request->get('cari');

        // Query dasar dengan relasi terikat
        $query = Laporan::with(['pelapor', 'bidang', 'petugas'])->latest();

        // 1. Filter Per Bidang (Jika dipilih)
        if ($bidangId && $bidangId !== 'semua') {
            if ($bidangId === 'belum_disalurkan') {
                $query->whereNull('bidang_id');
            } else {
                $query->where('bidang_id', $bidangId);
            }
        }

        // 2. Filter Per Status (Jika dipilih)
        if ($status && $status !== 'semua') {
            $query->where('status', $status);
        }

        // 3. Filter Kolom Pencarian Kata Kunci
        if ($cari) {
            $query->where(function($q) use ($cari) {
                $q->where('judul_laporan', 'like', "%{$cari}%")
                ->orWhere('alamat', 'like', "%{$cari}%")
                ->orWhereHas('pelapor', function($queryPelapor) use ($cari) {
                    $queryPelapor->where('name', 'like', "%{$cari}%");
                });
            });
        }

        // Eksekusi Pagination (10 data per halaman)
        $semuaLaporan = $query->paginate(10)->withQueryString();
        
        // Ambil daftar semua bidang untuk opsi dropdown filter
        $daftarBidang = Bidang::all();
        
        // Ambil daftar petugas lapangan (tanpa admin bidang) untuk opsi penunjukan
        $daftarPetugas = \App\Models\User::where('role', 'petugas_lapangan')->get();

        return view('super_admin.daftar_laporan', compact('semuaLaporan', 'daftarBidang', 'daftarPetugas', 'status', 'bidangId', 'cari'));
    }
    
    /**
     * Menampilkan Detail Laporan Pengaduan
     */
    public function detail($id)
    {
        // Ambil data laporan spesifik beserta data terkait
        $laporan = Laporan::with(['pelapor', 'kategori', 'bidang', 'petugas'])->findOrFail($id);
        
        // Ambil data bidang untuk form disposisi
        $daftarBidang = Bidang::all();

        return view('super_admin.detail_laporan', compact('laporan', 'daftarBidang'));
    }

    /**
     * Fungsi tunggal untuk memproses dropdown aksi pada antrean umum
     */
    public function prosesAksi(Request $request, $id)
    {
        $request->validate([
            'pilihan_aksi' => 'required|string'
        ]);

        $laporan = Laporan::findOrFail($id);
        $pilihan = $request->pilihan_aksi;

        // Jika memilih opsi tolak
        if ($pilihan === 'tolak') {
            $laporan->update([
                'status' => 'ditolak',
                'catatan_status' => 'Laporan ditolak oleh Super Admin karena data tidak valid atau spam.'
            ]);
            return redirect()->back()->with('sukses', 'Laporan pengaduan berhasil ditolak!');
        }

        // Jika memilih angka ID Bidang, otomatis arahkan bidang dan ubah status menjadi proses
        if (is_numeric($pilihan)) {
            $laporan->update([
                'bidang_id' => $pilihan,
                'status' => 'proses',
                'catatan_status' => 'Laporan divalidasi oleh Super Admin dan otomatis diteruskan ke bidang terkait.'
            ]);

            $bidang = \App\Models\Bidang::find($pilihan);
            if ($bidang) {
                $pesan = "🏢 *TUGAS BARU UNTUK ADMIN BIDANG: " . strtoupper($bidang->nama_bidang) . "*\n\n"
                       . "Ada laporan baru yang dilimpahkan oleh Super Admin ke bidang Anda.\n"
                       . "Tiket: " . $laporan->nomor_tiket_publik . "\n"
                       . "Judul: " . $laporan->judul_laporan . "\n\n"
                       . "Mohon segera login sebagai Admin Bidang untuk menunjuk Petugas Lapangan yang akan turun ke lokasi.";
                Laporan::kirimNotifikasiTelegram($pesan);

                $adminBidangs = \App\Models\User::where('role', 'admin_bidang')->where('bidang_id', $bidang->id)->get();
                foreach ($adminBidangs as $ab) {
                    \App\Models\PushSubscription::sendToUser($ab->id, 'Tugas Bidang: ' . $laporan->judul_laporan, "Diteruskan oleh Super Admin", route('admin-bidang.laporan.masuk'));
                }
            }

            return redirect()->back()->with('sukses', 'Laporan berhasil diverifikasi dan dipindahkan ke bidang terkait!');
        }

        return redirect()->back()->with('error', 'Pilihan tindakan tidak valid.');
    }

    /**
     * Meneruskan laporan ke bidang tertentu secara eksplisit
     */
    public function lemparkanKeBidang(Request $request, $id)
    {
        $request->validate([
            'bidang_id' => 'required|exists:bidangs,id'
        ]);

        $laporan = Laporan::findOrFail($id);
        $laporan->update([
            'bidang_id' => $request->bidang_id,
            'status' => 'proses',
            'catatan_status' => 'Laporan divalidasi oleh Super Admin dan diteruskan ke bidang terkait.'
        ]);

        $bidang = \App\Models\Bidang::find($request->bidang_id);
        if ($bidang) {
            $pesan = "🏢 *TUGAS BARU UNTUK ADMIN BIDANG: " . strtoupper($bidang->nama_bidang) . "*\n\n"
                   . "Ada laporan baru yang dilimpahkan oleh Super Admin ke bidang Anda.\n"
                   . "Tiket: " . $laporan->nomor_tiket_publik . "\n"
                   . "Judul: " . $laporan->judul_laporan . "\n\n"
                   . "Mohon segera login sebagai Admin Bidang untuk menunjuk Petugas Lapangan yang akan turun ke lokasi.";
            Laporan::kirimNotifikasiTelegram($pesan);

            $adminBidangs = \App\Models\User::where('role', 'admin_bidang')->where('bidang_id', $bidang->id)->get();
            foreach ($adminBidangs as $ab) {
                \App\Models\PushSubscription::sendToUser($ab->id, 'Tugas Bidang: ' . $laporan->judul_laporan, "Diteruskan oleh Super Admin", route('admin-bidang.laporan.masuk'));
            }
        }

        return redirect()->back()->with('sukses', 'Laporan berhasil diteruskan ke bidang terkait!');
    }

    /**
     * Menunjuk petugas lapangan untuk laporan tertentu
     */
    public function tunjukPetugas(Request $request, $id)
    {
        $request->validate([
            'petugas_id' => 'required|exists:users,id'
        ]);

        $laporan = Laporan::findOrFail($id);
        
        $petugas = \App\Models\User::find($request->petugas_id);
        
        $laporan->update([
            'petugas_id' => $request->petugas_id,
            'status' => 'proses',
            'catatan_status' => 'Laporan diteruskan ke petugas lapangan: ' . $petugas->name
        ]);

        if ($petugas) {
            $pesan = "👷‍♂️ *PENUGASAN UNTUK PETUGAS LAPANGAN: " . strtoupper($petugas->name) . "*\n\n"
                   . "Anda telah ditunjuk oleh Super Admin untuk menangani sebuah laporan.\n"
                   . "Tiket: " . $laporan->nomor_tiket_publik . "\n"
                   . "Judul: " . $laporan->judul_laporan . "\n"
                   . "Lokasi: " . $laporan->alamat . "\n\n"
                   . "Silakan login dan segera tangani masalah di lapangan.";
            Laporan::kirimNotifikasiTelegram($pesan);
        }

        return redirect()->back()->with('sukses', 'Petugas lapangan berhasil ditunjuk!');
    }

    /**
     * Menolak laporan pengaduan secara eksplisit
     */
    public function tolakLaporan($id)
    {
        $laporan = Laporan::findOrFail($id);
        $laporan->update([
            'status' => 'ditolak',
            'catatan_status' => 'Laporan ditolak oleh Super Admin karena data tidak valid atau spam.'
        ]);

        return redirect()->back()->with('sukses', 'Laporan pengaduan berhasil ditolak!');
    }

    /**
     * Mengubah status laporan secara langsung lewat dropdown pemantauan
     */
    public function ubahStatus(Request $request, $id)
    {
        $request->validate([
            'status_baru' => 'required|in:menunggu_validasi,proses,selesai,ditolak'
        ]);

        $laporan = Laporan::findOrFail($id);
        $statusBaru = $request->status_baru;
        
        $catatan = 'Status operasional laporan diubah manual oleh Super Admin menjadi ' . str_replace('_', ' ', $statusBaru);
        
        $updateData = [
            'status' => $statusBaru,
            'catatan_status' => $catatan
        ];
        
        // Jika status dikembalikan ke menunggu_validasi, reset bidang dan petugas lapangan menjadi kosong kembali
        if ($statusBaru === 'menunggu_validasi') {
            $updateData['bidang_id'] = null;
            $updateData['petugas_id'] = null;
        }

        $laporan->update($updateData);

        return redirect()->back()->with('sukses', 'Status penanganan laporan berhasil diperbarui!');
    }

    /**
     * Cetak Berkas Dokumen ke PDF
     */
    public function cetakPdf($id)
    {
        $laporan = Laporan::with(['pelapor', 'kategori', 'bidang', 'petugas'])->findOrFail($id);

        // Memuat file desain (view) cetak_pdf.blade.php dan mengirim data laporan
        $pdf = Pdf::loadView('super_admin.cetak_pdf', compact('laporan'));
        
        // Mengatur ukuran kertas menjadi A4 Potret
        $pdf->setPaper('a4', 'portrait');

        // Menggunakan ->stream() agar PDF terbuka di tab browser baru (bukan otomatis terdownload)
        return $pdf->stream('Dokumen_Laporan_SIPP_'.$laporan->id.'.pdf');
    }

    /**
     * Ekspor Seluruh Data ke Rekap Excel (.xlsx)
     */
    public function eksporExcel()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\LaporanExport, 'Rekap_SIPP_DISHUB_Bojonegoro.xlsx');
    }

    /**
     * Menampilkan Halaman Utama Manajemen Bidang
     */
    public function indeksBidang()
    {
        // Ambil semua bidang dan hitung jumlah laporan di masing-masing bidang secara real-time
        $dataBidang = \App\Models\Bidang::withCount('laporans')->get();
        return view('super_admin.manajemen_bidang', compact('dataBidang'));
    }

   /**
     * Menyimpan Bidang Baru ke Database
     */
    public function simpanBidang(Request $request)
    {
        $request->validate([
            'nama_bidang' => 'required|string|max:100|unique:bidangs,nama_bidang',
        ]);

        \App\Models\Bidang::create([
            'nama_bidang' => $request->nama_bidang,
        ]);

        return redirect()->back()->with('sukses', 'Rumpun Bidang baru berhasil didaftarkan ke sistem!');
    }

    /**
     * Memperbarui Data Bidang
     */
    public function perbaruiBidang(Request $request, $id)
    {
        $bidang = \App\Models\Bidang::findOrFail($id);

        $request->validate([
            'nama_bidang' => 'required|string|max:100|unique:bidangs,nama_bidang,' . $id,
        ]);

        $bidang->update([
            'nama_bidang' => $request->nama_bidang,
        ]);

        return redirect()->back()->with('sukses', 'Informasi bidang berhasil diperbarui!');
    }

    /**
     * Menghapus Bidang dari Sistem
     */
    public function hapusBidang($id)
    {
        $bidang = \App\Models\Bidang::findOrFail($id);
        
        // Proteksi jika bidang masih memiliki data laporan tertinggal
        if ($bidang->laporans()->count() > 0) {
            return redirect()->back()->with('error', 'Gagal menghapus! Bidang ini masih memegang penanganan laporan aktif.');
        }

        $bidang->delete();
        return redirect()->back()->with('sukses', 'Data rumpun bidang berhasil dihapus dari sistem.');
    }

    /**
     * Menampilkan Halaman Utama Manajemen Petugas
     */
    public function indeksPetugas()
    {
        // Ambil pengguna yang rolenya 'petugas_lapangan' atau 'admin_bidang' beserta bidang tempat mereka bernaung
        $dataPetugas = \App\Models\User::with('bidang')
            ->whereIn('role', ['petugas_lapangan', 'admin_bidang'])
            ->latest()
            ->get();

        // Ambil daftar bidang untuk dropdown opsi pilihan di form
        $daftarBidang = \App\Models\Bidang::all();

        return view('super_admin.manajemen_petugas', compact('dataPetugas', 'daftarBidang'));
    }

    /**
     * Menyimpan Data Petugas Lapangan Baru
     */
    public function simpanPetugas(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'bidang_id' => 'required|exists:bidangs,id',
            'phone_number' => 'nullable|string|max:15',
            'role' => 'required|in:petugas_lapangan,admin_bidang'
        ]);

        \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
            'bidang_id' => $request->bidang_id,
            'phone_number' => $request->phone_number,
        ]);

        return redirect()->back()->with('sukses', 'Akun Personil baru berhasil didaftarkan!');
    }

    /**
     * Memperbarui Data Petugas Lapangan
     */
    public function perbaruiPetugas(Request $request, $id)
    {
        $petugas = \App\Models\User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'bidang_id' => 'required|exists:bidangs,id',
            'phone_number' => 'nullable|string|max:15',
            'password' => 'nullable|string|min:6', // Password bersifat opsional saat diubah
            'role' => 'required|in:petugas_lapangan,admin_bidang'
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'bidang_id' => $request->bidang_id,
            'phone_number' => $request->phone_number,
            'role' => $request->role,
        ];

        // Jika kolom sandi diisi, ikut perbarui kodenya
        if ($request->filled('password')) {
            $updateData['password'] = bcrypt($request->password);
        }

        $petugas->update($updateData);

        return redirect()->back()->with('sukses', 'Informasi akun personil berhasil diperbarui!');
    }

    /**
     * Fitur Suspend / Aktivasi Status Akun Petugas
     */
    public function toggleStatusPetugas($id)
    {
        $petugas = \App\Models\User::findOrFail($id);

        $statusBaru = $petugas->status_aktif ? 0 : 1;
        $petugas->update(['status_aktif' => $statusBaru]);

        $pesan = $statusBaru ? 'Akun personil berhasil diaktifkan kembali!' : 'Akun personil berhasil dinonaktifkan (suspend)!';

        return redirect()->back()->with('sukses', $pesan);
    }

    /**
     * Menghapus Akun Petugas
     */
    public function hapusPetugas($id)
    {
        $petugas = \App\Models\User::findOrFail($id);
        $petugas->delete();

        return redirect()->back()->with('sukses', 'Akun petugas lapangan berhasil dihapus dari sistem.');
    }

    /**
     * Menampilkan Daftar User / Pelapor Masyarakat (Menu 7)
     */
    public function indeksUser(Request $request)
    {
        $cari = $request->get('cari');

        // Query khusus mengambil pengguna dengan role 'user' atau pelapor umum
        $query = \App\Models\User::where('role', 'user')->latest();

        // Fitur pencarian cerdas berdasarkan nama, email, atau nomor HP
        if ($cari) {
            $query->where(function($q) use ($cari) {
                $q->where('name', 'like', "%{$cari}%")
                  ->orWhere('email', 'like', "%{$cari}%")
                  ->orWhere('phone_number', 'like', "%{$cari}%");
            });
        }

        // Ambil data dengan pagination (10 user per halaman)
        $dataUser = $query->paginate(10)->withQueryString();

        return view('super_admin.manajemen_user', compact('dataUser', 'cari'));
    }

    /**
     * Fitur Suspend / Aktivasi Status Akun Pelapor
     */
    public function toggleStatusUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        
        // Membalikkan status (Jika 1/aktif jadi 0/nonaktif, begitu sebaliknya)
        // Default field database diasumsikan menggunakan nilai boolean atau integer (1 dan 0)
        $statusBaru = $user->status_aktif ? 0 : 1;
        $user->update(['status_aktif' => $statusBaru]);

        $pesan = $statusBaru ? 'Akun masyarakat berhasil diaktifkan kembali!' : 'Akun masyarakat berhasil dinonaktifkan (suspend)!';

        return redirect()->back()->with('sukses', $pesan);
    }

    /**
     * Menghapus Akun Pelapor dari Sistem
     */
    public function hapusUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        
        // Proteksi preventif agar database tidak crash jika warga sudah pernah melapor
        // Diasumsikan nama relasi di model User Anda menuju Laporan adalah laporans() atau sejenisnya
        if (method_exists($user, 'laporans') && $user->laporans()->count() > 0) {
            return redirect()->back()->with('error', 'Akun tidak bisa dihapus karena riwayat pengaduan warga ini terekam di sistem. Gunakan fitur suspend saja!');
        }

        $user->delete();
        return redirect()->back()->with('sukses', 'Data akun pelapor berhasil dibersihkan dari sistem.');
    }

    /**
     * Menampilkan Halaman Peta Persebaran Geospasial Penuh (Menu 3)
     */
    public function petaPersebaran()
    {
        // Ambil semua laporan yang memiliki koordinat GPS valid beserta data pelapor dan bidangnya
        $laporanMaps = \App\Models\Laporan::with(['pelapor', 'bidang', 'petugas', 'kategori'])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->latest()
            ->get();

        return view('super_admin.peta_persebaran', compact('laporanMaps'));
    }

    /**
     * Menampilkan Halaman Pusat Statistik & Grafik Analitik (Menu 4)
     */
    public function statistikAnalitik()
    {
        $tahunIni = date('Y');

        // 1. HITUNG TREN ADUAN BULANAN (12 Bulan)
        $trenBulanan = [];
        for ($b = 1; $b <= 12; $b++) {
            $trenBulanan[] = \App\Models\Laporan::whereYear('created_at', $tahunIni)->whereMonth('created_at', $b)->count();
        }

        // 2. HITUNG PERFORMA PENYELESAIAN PER BIDANG
        $daftarBidang = \App\Models\Bidang::all();
        $namaBidangArr = [];
        $laporanSelesaiArr = [];
        $laporanProsesArr = [];

        foreach ($daftarBidang as $bidang) {
            $namaBidangArr[] = $bidang->nama_bidang;
            $laporanSelesaiArr[] = \App\Models\Laporan::where('bidang_id', $bidang->id)->where('status', 'selesai')->count();
            $laporanProsesArr[] = \App\Models\Laporan::where('bidang_id', $bidang->id)->where('status', 'proses')->count();
        }

        return view('super_admin.statistik_analitik', compact(
            'tahunIni',
            'trenBulanan',
            'namaBidangArr',
            'laporanSelesaiArr',
            'laporanProsesArr'
        ));
    }

    /**
     * Menampilkan hasil survei kepuasan pelapor.
     */
    public function surveiKepuasan(Request $request)
    {
        $cari = $request->get('cari');
        $rating = $request->get('rating');

        $query = \App\Models\Survei::with(['laporan.pelapor', 'laporan.bidang', 'laporan.petugas'])
            ->latest();

        if ($rating && $rating !== 'semua') {
            $query->where('rating', $rating);
        }

        if ($cari) {
            $query->whereHas('laporan', function ($q) use ($cari) {
                $q->where('judul_laporan', 'like', "%{$cari}%")
                  ->orWhere('alamat', 'like', "%{$cari}%")
                  ->orWhereHas('pelapor', function ($pelaporQuery) use ($cari) {
                      $pelaporQuery->where('name', 'like', "%{$cari}%");
                  });
            });
        }

        $totalSurvei = \App\Models\Survei::count();
        $rataRating = round((float) \App\Models\Survei::avg('rating'), 2);
        $ratingTertinggi = \App\Models\Survei::where('rating', 5)->count();
        $ratingRendah = \App\Models\Survei::where('rating', '<=', 2)->count();
        $distribusiRating = [];

        for ($i = 5; $i >= 1; $i--) {
            $distribusiRating[$i] = \App\Models\Survei::where('rating', $i)->count();
        }

        $dataSurvei = $query->paginate(10)->withQueryString();

        return view('super_admin.survei_kepuasan', compact(
            'dataSurvei',
            'totalSurvei',
            'rataRating',
            'ratingTertinggi',
            'ratingRendah',
            'distribusiRating',
            'cari',
            'rating'
        ));
    }

    /**
     * Menampilkan Halaman Pusat Rekap Laporan Bulanan & Satuan (Menu 9)
     */
    public function pusatRekap(Request $request)
    {
        // Ambil parameter filter dari request browser
        $bidangId = $request->get('bidang_id');
        $status = $request->get('status');
        $tanggalMulai = $request->get('tanggal_mulai');
        $tanggalSelesai = $request->get('tanggal_selesai');
        $cariSatuan = $request->get('cari_satuan');

        // Query dasar dengan relasi terikat
        $query = \App\Models\Laporan::with(['pelapor', 'bidang', 'petugas'])->latest();

        // --- SEKSI 1: LOGIKA FILTER REKAP BULANAN/GLOBAL ---
        if ($bidangId && $bidangId !== 'semua') {
            $query->where('bidang_id', $bidangId);
        }

        if ($status && $status !== 'semua') {
            $query->where('status', $status);
        }

        if ($tanggalMulai && $tanggalSelesai) {
            $query->whereBetween('created_at', [$tanggalMulai . ' 00:00:00', $tanggalSelesai . ' 23:59:59']);
        }

        // --- SEKSI 2: LOGIKA FILTER REKAP SATUAN (PENCARIAN CERDAS) ---
        if ($cariSatuan) {
            $query->where(function($q) use ($cariSatuan) {
                $q->where('id', 'like', "%{$cariSatuan}%")
                  ->orWhere('judul_laporan', 'like', "%{$cariSatuan}%")
                  ->orWhereHas('pelapor', function($qp) use ($cariSatuan) {
                      $qp->where('name', 'like', "%{$cariSatuan}%");
                  });
            });
        }

        // Jalankan eksekusi data dengan pagination 15 baris data per halaman
        $dataRekap = $query->paginate(15)->withQueryString();
        $daftarBidang = \App\Models\Bidang::all();

        return view('super_admin.pusat_rekap', compact(
            'dataRekap', 
            'daftarBidang', 
            'bidangId', 
            'status', 
            'tanggalMulai', 
            'tanggalSelesai', 
            'cariSatuan'
        ));
    }

    /**
     * Mencetak rekap laporan ke PDF sesuai filter yang sedang aktif.
     */
    public function cetakRekapPdf(Request $request)
    {
        $bidangId = $request->get('bidang_id');
        $status = $request->get('status');
        $tanggalMulai = $request->get('tanggal_mulai');
        $tanggalSelesai = $request->get('tanggal_selesai');
        $cariSatuan = $request->get('cari_satuan');

        $query = \App\Models\Laporan::with(['pelapor', 'bidang', 'petugas'])->latest();

        if ($bidangId && $bidangId !== 'semua') {
            $query->where('bidang_id', $bidangId);
        }

        if ($status && $status !== 'semua') {
            $query->where('status', $status);
        }

        if ($tanggalMulai && $tanggalSelesai) {
            $query->whereBetween('created_at', [$tanggalMulai . ' 00:00:00', $tanggalSelesai . ' 23:59:59']);
        }

        if ($cariSatuan) {
            $query->where(function($q) use ($cariSatuan) {
                $q->where('id', 'like', "%{$cariSatuan}%")
                  ->orWhere('judul_laporan', 'like', "%{$cariSatuan}%")
                  ->orWhereHas('pelapor', function($qp) use ($cariSatuan) {
                      $qp->where('name', 'like', "%{$cariSatuan}%");
                  });
            });
        }

        $dataRekap = $query->get();
        $namaBidang = 'Semua Rumpun';

        if ($bidangId && $bidangId !== 'semua') {
            $namaBidang = \App\Models\Bidang::find($bidangId)->nama_bidang ?? 'Bidang Tidak Ditemukan';
        }

        $ringkasanFilter = [
            'bidang' => $namaBidang,
            'status' => $status && $status !== 'semua' ? ucwords(str_replace('_', ' ', $status)) : 'Semua Status',
            'periode' => ($tanggalMulai && $tanggalSelesai) ? $tanggalMulai . ' s/d ' . $tanggalSelesai : 'Semua Periode',
            'pencarian' => $cariSatuan ?: '-',
        ];

        $pdf = Pdf::loadView('super_admin.rekap_pdf', compact('dataRekap', 'ringkasanFilter'));
        $pdf->setPaper('a4', 'landscape');

        return $pdf->stream('Rekap_Laporan_SIPP_DISHUB.pdf');
    }

    /**
     * Menampilkan Halaman Pengaturan Profil Akun (Universal)
     */
    public function editProfil()
    {
        // Mengambil data user yang sedang login saat ini (siapa pun role-nya)
        $user = auth()->user();
        
        // Diarahkan ke resources/views/profile/edit.blade.php
        return view('profile.edit', compact('user'));
    }
}
