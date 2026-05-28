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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone_number')->nullable()->after('email'); // Nomor WA
            $table->enum('role', ['super_admin', 'admin_bidang', 'petugas_lapangan', 'user'])->default('user')->after('phone_number');
            $table->foreignId('bidang_id')->nullable()->after('role')->constrained('bidangs')->onDelete('set null');
            $table->string('avatar')->nullable()->after('bidang_id'); // Foto Profil
            $table->string('google_id')->nullable()->after('password'); // Untuk Login Google
            $table->boolean('status_aktif')->default(true)->after('google_id'); // Untuk menonaktifkan akun staf
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
