<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $fillable = [
        'nomor_tiket', 'user_id', 'nama_tamu', 'email_tamu', 'phone_tamu',
        'kategori_id', 'bidang_id', 'petugas_id',
        'judul_laporan', 'deskripsi_laporan', 'alamat', 
        'latitude', 'longitude', 'patokan', 
        'foto_bukti_masuk', 'foto_bukti_selesai', 
        'catatan_status', 'status'
    ];

    // Pastikan field virtual/accessor ikut disertakan saat model di-serialize ke JSON/array
    protected $appends = ['nomor_tiket_publik', 'nama_pelapor', 'kontak_pelapor'];

    protected static function booted(): void
    {
        static::created(function (Laporan $laporan): void {
            if (!$laporan->nomor_tiket) {
                $laporan->forceFill([
                    'nomor_tiket' => self::formatNomorTiket($laporan),
                ])->saveQuietly();
            }

            // Pemicu email: Laporan Baru Masuk
            self::kirimEmailNotifikasi($laporan, 'masuk');
        });

        static::updated(function (Laporan $laporan): void {
            // Pemicu email: Status Laporan Berubah (Proses, Selesai, Ditolak)
            if ($laporan->isDirty('status')) {
                self::kirimEmailNotifikasi($laporan, $laporan->status);
            }
        });
    }

    /**
     * Helper internal untuk mengirim email ke pelapor secara aman
     */
    protected static function kirimEmailNotifikasi(Laporan $laporan, string $jenisNotif): void
    {
        // 1. Ambil email: Prioritaskan akun login (user->email), jika tidak ada pakai email tamu (anonim)
        $emailTujuan = $laporan->pelapor->email ?? $laporan->email_tamu;
        
        // 2. Validasi apakah email terisi dan formatnya sah
        if ($emailTujuan && filter_var($emailTujuan, FILTER_VALIDATE_EMAIL)) {
            try {
                \Illuminate\Support\Facades\Mail::to($emailTujuan)
                    ->send(new \App\Mail\StatusLaporanMail($laporan, $jenisNotif));
            } catch (\Exception $e) {
                // Tangkap dan log error agar aplikasi tidak crash (misal jika koneksi SMTP mati)
                \Illuminate\Support\Facades\Log::error("Gagal kirim email SIPP ke {$emailTujuan}: " . $e->getMessage());
            }
        }
    }

    public static function formatNomorTiket(Laporan $laporan): string
    {
        $tanggal = optional($laporan->created_at)->format('Ymd') ?: now()->format('Ymd');

        return 'SIPP-' . $tanggal . '-' . str_pad((string) $laporan->id, 5, '0', STR_PAD_LEFT);
    }

    public function getNomorTiketPublikAttribute(): string
    {
        return $this->nomor_tiket ?: self::formatNomorTiket($this);
    }

    public function getNamaPelaporAttribute(): string
    {
        return $this->pelapor->name ?? $this->nama_tamu ?? 'Tamu Pelapor';
    }

    public function getKontakPelaporAttribute(): string
    {
        return $this->pelapor->phone_number ?? $this->phone_tamu ?? $this->email_tamu ?? '-';
    }

    // Hubungan ke data Pelapor
    public function pelapor() { return $this->belongsTo(User::class, 'user_id'); }

    // Hubungan ke data Kategori
    public function kategori() { return $this->belongsTo(Kategori::class, 'kategori_id'); }

    // Hubungan ke data Bidang
    public function bidang() { return $this->belongsTo(Bidang::class, 'bidang_id'); }

    // Hubungan ke data Petugas
    public function petugas() { return $this->belongsTo(User::class, 'petugas_id'); }

    // Hubungan ke survei kepuasan pelapor
    public function survei() { return $this->hasOne(Survei::class, 'laporan_id'); }

    /**
     * Helper universal untuk mengirim notifikasi ke Telegram Super Admin
     */
    /**
     * Jalur pipa komunikasi HTTP untuk menembak API Telegram Bot
     */
    /**
     * Jalur komunikasi HTTP khusus kirim ke Chat Pribadi & Grup Telegram
     */
    public static function kirimNotifikasiTelegram($pesan)
    {
        \App\Jobs\SendTelegramNotification::dispatch($pesan);
    }
}
