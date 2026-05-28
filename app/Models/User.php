<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// DAFTARKAN KOLOM BARU ANDA DI DALAM ATTRIBUTE FILLABLE DI SINI
#[Fillable([
    'kode_pengguna',
    'name', 
    'username',
    'email', 
    'password', 
    'phone_number', 
    'role', 
    'bidang_id', 
    'avatar', 
    'google_id', 
    'status_aktif'
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status_aktif' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            if (empty($user->kode_pengguna)) {
                $prefix = match($user->role) {
                    'super_admin' => 'SAD',
                    'admin_bidang' => 'ADM',
                    'petugas_lapangan' => 'PTG',
                    'user' => 'USR',
                    default => 'USR'
                };
                
                // Cari urutan terakhir berdasarkan role
                $count = self::where('role', $user->role)->count();
                $user->kode_pengguna = $prefix . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    /**
     * FUNGSI RELASI BARU
     * Menghubungkan user/petugas ke rumpun bidang kerjanya
     */
    public function bidang()
    {
        return $this->belongsTo(Bidang::class, 'bidang_id');
    }

    /**
     * Relasi ke laporan yang dibuat oleh user ini (sebagai pelapor)
     */
    public function laporans()
    {
        return $this->hasMany(Laporan::class, 'user_id');
    }

    /**
     * Relasi ke laporan yang dipegang (jika sebagai petugas lapangan)
     */
    public function tanganiLaporans()
    {
        return $this->hasMany(Laporan::class, 'petugas_id');
    }

    /**
     * Relasi ke push subscription untuk web push notifications
     */
    public function pushSubscriptions()
    {
        return $this->hasMany(PushSubscription::class);
    }
}
