<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class LaporanPublikController extends Controller
{
    public function buat()
    {
        return view('publik.buat_laporan');
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nama_tamu'         => Auth::check() ? 'nullable|string|max:255' : 'required|string|max:255',
            'email_tamu'        => Auth::check() ? 'nullable|email|max:255' : 'required|email|max:255',
            'phone_tamu'        => 'nullable|string|max:20',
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
        $kategoriTerpilih = $this->petaKategori($request->kategori_id);

        $laporan = Laporan::create([
            'user_id'           => Auth::id(),
            'nama_tamu'         => Auth::check() ? null : $request->nama_tamu,
            'email_tamu'        => Auth::check() ? null : $request->email_tamu,
            'phone_tamu'        => Auth::check() ? null : $request->phone_tamu,
            'kategori_id'       => $kategoriTerpilih['kategori_id'],
            'bidang_id'         => $kategoriTerpilih['bidang_id'],
            'judul_laporan'     => $request->judul_laporan,
            'deskripsi_laporan' => $request->deskripsi_laporan,
            'alamat'            => $request->alamat,
            'patokan'           => $request->patokan,
            'latitude'          => $request->latitude,
            'longitude'         => $request->longitude,
            'foto_bukti_masuk'  => $pathFoto,
            'status'            => $kategoriTerpilih['bidang_id'] ? 'proses' : 'menunggu_validasi',
            'catatan_status'    => $kategoriTerpilih['bidang_id'] 
                ? 'Laporan diterima dan diteruskan otomatis ke Admin Bidang terkait.' 
                : 'Laporan diterima sistem. Menunggu verifikasi berkas oleh Super Admin.',
        ]);

        $this->kirimEmailTiket($laporan, Auth::user()?->email ?? $request->email_tamu);

        Laporan::kirimNotifikasiTelegram($this->pesanTelegram($laporan, $kategoriTerpilih['label']));

        // Web Push Notification untuk Super Admin
        $superAdmins = \App\Models\User::where('role', 'super_admin')->get();
        foreach ($superAdmins as $sa) {
            \App\Models\PushSubscription::sendToUser($sa->id, 'Laporan Publik: ' . $laporan->judul_laporan, "Pelapor: {$laporan->nama_pelapor}", route('super-admin.laporan.daftar'));
        }

        // Web Push Notification untuk Admin Bidang
        if ($kategoriTerpilih['bidang_id']) {
            $adminBidangs = \App\Models\User::where('role', 'admin_bidang')->where('bidang_id', $kategoriTerpilih['bidang_id'])->get();
            foreach ($adminBidangs as $ab) {
                \App\Models\PushSubscription::sendToUser($ab->id, 'Tugas Masuk: ' . $laporan->judul_laporan, "Sistem telah meneruskan laporan ke bidang Anda.", route('admin-bidang.laporan.masuk'));
            }
        }
        if (Auth::check()) {
            return redirect()
                ->route('pelapor.riwayat')
                ->with('sukses', 'Laporan berhasil dikirim dengan nomor tiket ' . $laporan->nomor_tiket_publik . '.');
        }

        return redirect()
            ->route('lacak-aduan', ['nomor_tiket' => $laporan->nomor_tiket_publik])
            ->with('sukses', 'Laporan berhasil dikirim. Nomor tiket juga dikirim ke email Anda.');
    }

    private function petaKategori(string $kategori): array
    {
        return [
            'lalu_lintas' => ['kategori_id' => 1, 'bidang_id' => 1, 'label' => 'Lalu Lintas'],
            'keselamatan' => ['kategori_id' => 4, 'bidang_id' => 2, 'label' => 'Keselamatan'],
            'angkutan' => ['kategori_id' => 5, 'bidang_id' => 3, 'label' => 'Angkutan'],
            'lainnya' => ['kategori_id' => 6, 'bidang_id' => null, 'label' => 'Umum / Lainnya'],
        ][$kategori];
    }

    private function kirimEmailTiket(Laporan $laporan, ?string $email): void
    {
        if (!$email) {
            return;
        }

        try {
            Mail::raw(
                "Laporan Anda berhasil diterima.\n\n"
                . "Nomor tiket: {$laporan->nomor_tiket_publik}\n"
                . "Judul: {$laporan->judul_laporan}\n"
                . "Status awal: " . ($laporan->status === 'proses' ? 'Diteruskan ke Bidang' : 'Menunggu Validasi') . "\n\n"
                . "Lacak aduan: " . route('lacak-aduan', ['nomor_tiket' => $laporan->nomor_tiket_publik]),
                function ($message) use ($email, $laporan): void {
                    $message->to($email)
                        ->subject('Nomor Tiket Aduan SIPP DISHUB - ' . $laporan->nomor_tiket_publik);
                }
            );
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email nomor tiket laporan.', [
                'laporan_id' => $laporan->id,
                'email' => $email,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function pesanTelegram(Laporan $laporan, string $labelKategori): string
    {
        $header = $laporan->status === 'proses' 
            ? "🏢 *TUGAS BARU UNTUK ADMIN BIDANG: " . strtoupper($labelKategori) . "*\n\n"
            : "🚨 *MASUK PENGADUAN BARU SIPP DISHUB!* \n\n";

        return $header
            . "*Nomor Tiket:* {$laporan->nomor_tiket_publik}\n"
            . "*Pelapor:* {$laporan->nama_pelapor}\n"
            . "*Klasifikasi Masalah:* {$labelKategori}\n"
            . "*Subjek:* {$laporan->judul_laporan}\n"
            . "*TKP:* {$laporan->alamat}\n\n"
            . ($laporan->status === 'proses' ? "_Laporan ini telah diotomatisasi dan masuk ke antrean Anda. Mohon segera tunjuk Petugas Lapangan._" : "_Segera buka Dashboard Super Admin untuk validasi final berkas._");
    }
}
