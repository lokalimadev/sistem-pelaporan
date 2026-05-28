<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->string('nomor_tiket')->nullable()->unique()->after('id');
        });

        DB::table('laporans')
            ->select('id', 'created_at')
            ->orderBy('id')
            ->get()
            ->each(function ($laporan): void {
                $tanggal = $laporan->created_at
                    ? Carbon::parse($laporan->created_at)->format('Ymd')
                    : now()->format('Ymd');

                DB::table('laporans')
                    ->where('id', $laporan->id)
                    ->update([
                        'nomor_tiket' => 'SIPP-' . $tanggal . '-' . str_pad((string) $laporan->id, 5, '0', STR_PAD_LEFT),
                    ]);
            });
    }

    public function down(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->dropUnique(['nomor_tiket']);
            $table->dropColumn('nomor_tiket');
        });
    }
};
