<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel users (Pelapor)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Relasi ke kategori (Bahasa Awam)
            $table->foreignId('kategori_id')->constrained('kategoris')->onDelete('restrict');
            
            // Relasi ke bidang yang menangani (Nullable karena kategori 'Lainnya' awalnya kosong)
            $table->foreignId('bidang_id')->nullable()->constrained('bidangs')->onDelete('set null');
            
            // Relasi ke petugas lapangan yang ditunjuk (Nullable sebelum disposisi)
            $table->foreignId('petugas_id')->nullable()->constrained('users')->onDelete('set null');
            
            // Data isi laporan
            $table->string('judul_laporan');
            $table->text('deskripsi_laporan');
            $table->text('alamat'); // Alamat otomatis dari titik maps
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->string('patokan')->nullable();
            
            // Bukti Media (Foto)
            $table->string('foto_bukti_masuk'); // Wajib dari pelapor
            $table->string('foto_bukti_selesai')->nullable(); // Wajib dari petugas saat selesai
            
            // Catatan Status Pelaporan
            $table->text('catatan_status')->nullable(); 
            
            // Status Pelaporan
            $table->enum('status', ['menunggu_validasi', 'ditolak', 'proses', 'selesai'])->default('menunggu_validasi');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};
