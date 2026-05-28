<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bidang;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DataAwalSeeder extends Seeder
{
    public function run(): void
    {
        // 1. INPUT DATA 3 BIDANG UTAMA
        $bidangLaluLintas = Bidang::create(['nama_bidang' => 'Lalu Lintas']);
        $bidangKeselamatan = Bidang::create(['nama_bidang' => 'Keselamatan']);
        $bidangAngkutan = Bidang::create(['nama_bidang' => 'Angkutan']);

        // 2. INPUT DATA KATEGORI MASALAH (BAHASA AWAM)
        // Otomatis terhubung ke Bidang Lalu Lintas
        Kategori::create([
            'nama_kategori' => 'Kerusakan Lampu Lalu Lintas / APILL',
            'bidang_id' => $bidangLaluLintas->id
        ]);
        Kategori::create([
            'nama_kategori' => 'Marka Jalan Pudar atau Rusak',
            'bidang_id' => $bidangLaluLintas->id
        ]);

        // Otomatis terhubung ke Bidang Keselamatan
        Kategori::create([
            'nama_kategori' => 'Pemasangan Rambu Jalan Baru',
            'bidang_id' => $bidangKeselamatan->id
        ]);
        Kategori::create([
            'nama_kategori' => 'Kecelakaan / Hambatan Jalan Jalur Utama',
            'bidang_id' => $bidangKeselamatan->id
        ]);

        // Otomatis terhubung ke Bidang Angkutan
        Kategori::create([
            'nama_kategori' => 'Pelanggaran Parkir Liar',
            'bidang_id' => $bidangAngkutan->id
        ]);
        Kategori::create([
            'nama_kategori' => 'Masalah Fasilitas Terminal / Angkutan Umum',
            'bidang_id' => $bidangAngkutan->id
        ]);

        // Kategori LAINNYA (bidang_id dikosongkan/NULL agar masuk ke Super Admin dulu)
        Kategori::create([
            'nama_kategori' => 'Lainnya / Umum',
            'bidang_id' => null
        ]);

        // 3. INPUT DATA AKUN SUPER ADMIN UTAMA
        User::create([
            'name' => 'Super Admin SIPP',
            'email' => 'superadmin@dishub.test',
            'password' => Hash::make('password123'), // Password untuk login nanti
            'phone_number' => '081234567890',
            'role' => 'super_admin',
            'bidang_id' => null,
            'status_aktif' => true
        ]);
    }
}