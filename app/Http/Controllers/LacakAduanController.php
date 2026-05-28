<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class LacakAduanController extends Controller
{
    public function tampilkan(Request $request)
    {
        $nomorTiket = trim((string) $request->query('nomor_tiket'));
        $laporan = null;

        if ($nomorTiket !== '') {
            $laporan = Laporan::with(['kategori', 'bidang', 'petugas'])
                ->where('nomor_tiket', strtoupper($nomorTiket))
                ->first();
        }

        return view('lacak_aduan', compact('laporan', 'nomorTiket'));
    }
}
