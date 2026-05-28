<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bidang extends Model
{
    use HasFactory;

    // Pastikan kolom ini sesuai dengan isi fillable Anda sebelumnya
    protected $fillable = [
        'nama_bidang',
    ];

    /**
     * TAMBAHKAN FUNGSI RELASI INI
     * Hubungan satu bidang memiliki banyak penanganan laporan pengaduan
     */
    public function laporans()
    {
        return $this->hasMany(Laporan::class, 'bidang_id');
    }
}