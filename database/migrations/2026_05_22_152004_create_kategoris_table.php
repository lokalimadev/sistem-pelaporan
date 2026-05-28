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
        Schema::create('kategoris', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori'); // Contoh: Lampu Jalan Rusak, Parkir Liar, Lainnya
            
            // Foreign key ke tabel bidang. Menggunakan nullable() karena kategori 'Lainnya' akan bernilai NULL
            $table->foreignId('bidang_id')->nullable()->constrained('bidangs')->onDelete('set null');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kategoris');
    }
};
