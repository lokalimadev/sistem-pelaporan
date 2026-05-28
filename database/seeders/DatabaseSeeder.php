<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Bidang;
use App\Models\Kategori;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. BUAT DATA BIDANG (Divisi Internal)
        $bidangLLAJ = Bidang::create(['nama_bidang' => 'Lalu Lintas dan Angkutan Jalan (LLAJ)']);
        $bidangPrasarana = Bidang::create(['nama_bidang' => 'Prasarana Perhubungan']);
        $bidangKeselamatan = Bidang::create(['nama_bidang' => 'Keselamatan Transportasi']);

        // 2. BUAT DATA KATEGORI MASALAH
        Kategori::create(['nama_kategori' => 'Lampu Lalu Lintas Mati/Error']);
        Kategori::create(['nama_kategori' => 'Rambu Lalu Lintas Rusak/Hilang']);
        Kategori::create(['nama_kategori' => 'Jalan Berlubang/Rusak']);
        Kategori::create(['nama_kategori' => 'Penerangan Jalan Umum (PJU) Padam']);
        Kategori::create(['nama_kategori' => 'Parkir Liar / Kemacetan']);
        Kategori::create(['nama_kategori' => 'Lainnya (Umum)']);

        // 3. BUAT AKUN SUPER ADMIN (Pusat)
        User::create([
            'name' => 'Super Admin Pusat',
            'email' => 'superadmin@dishub.test',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
            'phone_number' => '08111111111',
        ]);

        // 4. BUAT AKUN ADMIN BIDANG (Kepala Divisi LLAJ)
        User::create([
            'name' => 'Admin Bidang LLAJ',
            'email' => 'adminllaj@dishub.test',
            'password' => Hash::make('password123'),
            'role' => 'admin_bidang',
            'bidang_id' => $bidangLLAJ->id,
            'phone_number' => '08222222222',
        ]);

        // 5. BUAT AKUN PETUGAS LAPANGAN (Regu LLAJ)
        User::create([
            'name' => 'Rege Petugas Lapangan',
            'email' => 'petugas1@dishub.test',
            'password' => Hash::make('password123'),
            'role' => 'petugas_lapangan',
            'bidang_id' => $bidangLLAJ->id,
            'phone_number' => '08333333333',
        ]);

        // 6. BUAT AKUN WARGA (Pelapor)
        User::create([
            'name' => 'Warga Bojonegoro',
            'email' => 'warga@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'phone_number' => '08555555555',
        ]);
    }
}