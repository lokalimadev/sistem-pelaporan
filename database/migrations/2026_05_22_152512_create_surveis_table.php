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
        Schema::create('surveis', function (Blueprint $table) {
            $table->id();
            
            // Satu laporan hanya boleh memiliki satu survei kepuasan (Unique)
            $table->foreignId('laporan_id')->unique()->constrained('laporans')->onDelete('cascade');
            
            $table->integer('rating'); // Skala bintang 1 sampai 5
            $table->text('kritik_saran')->nullable(); // Kolom bebas kritik dan saran
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surveis');
    }
};
