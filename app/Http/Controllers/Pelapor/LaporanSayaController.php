<?php

namespace App\Http\Controllers\Pelapor;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Laporan;
use App\Models\Survei;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanSayaController extends Controller
{
    public function indeks()
    {
        $riwayatLaporan = Laporan::with(['kategori', 'bidang', 'survei'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('pelapor.riwayat_laporan', compact('riwayatLaporan'));
    }

    public function buat()
    {
        $daftarKategori = Kategori::all();

        return view('pelapor.buat_laporan', compact('daftarKategori'));
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'kategori_id'       => 'required|in:lalu_lintas,keselamatan,angkutan,lainnya',
            'judul_laporan'     => 'required|string|max:255',
            'deskripsi_laporan' => 'required|string',
            'alamat'            => 'required|string|max:255',
            'patokan'           => 'nullable|string|max:255',
            'foto_bukti'        => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'latitude'          => 'nullable|string',
            'longitude'         => 'nullable|string',
        ]);

        $pathFoto = $request->file('foto_bukti')->store('laporan', 'public');

        $petaKategori = [
            'lalu_lintas' => [
                'kategori_id' => 1,
                'bidang_id' => 1,
                'label' => 'Lalu Lintas',
            ],
            'keselamatan' => [
                'kategori_id' => 4,
                'bidang_id' => 2,
                'label' => 'Keselamatan',
            ],
            'angkutan' => [
                'kategori_id' => 5,
                'bidang_id' => 3,
                'label' => 'Angkutan',
            ],
            'lainnya' => [
                'kategori_id' => 6,
                'bidang_id' => null,
                'label' => 'Umum / Lainnya',
            ],
        ];

        $kategoriTerpilih = $petaKategori[$request->kategori_id];

        $laporan = Laporan::create([
            'user_id'           => Auth::id(),
            'kategori_id'       => $kategoriTerpilih['kategori_id'],
            'bidang_id'         => $kategoriTerpilih['bidang_id'],
            'judul_laporan'     => $request->judul_laporan,
            'deskripsi_laporan' => $request->deskripsi_laporan,
            'alamat'            => $request->alamat,
            'patokan'           => $request->patokan,
            'latitude'          => $request->latitude,
            'longitude'         => $request->longitude,
            'foto_bukti_masuk'  => $pathFoto,
            'status'            => 'menunggu_validasi',
            'catatan_status'    => 'Laporan berhasil dialokasikan ke rumpun kompetensi ' . $kategoriTerpilih['label'] . '. Menunggu verifikasi berkas oleh Super Admin.',
        ]);

        $namaWarga = Auth::user()->name;
        $formatPesan = "*MASUK PENGADUAN BARU SIPP DISHUB!* \n\n"
            . "*Nomor Tiket:* {$laporan->nomor_tiket_publik}\n"
            . "*Pelapor:* {$namaWarga}\n"
            . "*Klasifikasi Masalah:* {$kategoriTerpilih['label']}\n"
            . "*Subjek:* {$laporan->judul_laporan}\n"
            . "*TKP:* {$laporan->alamat}\n\n"
            . "_Sistem telah mengarahkan otomatis ke Bidang Kerja Terkait. Segera buka Dashboard Super Admin untuk validasi final berkas._";

        Laporan::kirimNotifikasiTelegram($formatPesan);

        return redirect()
            ->route('pelapor.riwayat')
            ->with('sukses', 'Laporan berhasil dikirim dengan nomor tiket ' . $laporan->nomor_tiket_publik . '. Simpan nomor ini untuk melacak aduan Anda.');
    }

    public function simpanSurvei(Request $request, $idLaporan)
    {
        $request->validate([
            'rating'       => 'required|integer|between:1,5',
            'kritik_saran' => 'nullable|string',
        ]);

        $laporan = Laporan::where('id', $idLaporan)
            ->where('user_id', Auth::id())
            ->where('status', 'selesai')
            ->firstOrFail();

        if (Survei::where('laporan_id', $laporan->id)->exists()) {
            return redirect()->back()->with('sukses', 'Survei untuk laporan ini sudah pernah dikirim. Terima kasih atas penilaian Anda.');
        }

        Survei::create([
            'laporan_id'   => $laporan->id,
            'rating'       => $request->rating,
            'kritik_saran' => $request->kritik_saran,
        ]);

        return redirect()->back()->with('sukses', 'Terima kasih! Penilaian Anda sangat berharga bagi peningkatan mutu layanan Dishub Bojonegoro.');
    }
}
