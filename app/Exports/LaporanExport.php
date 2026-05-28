<?php

namespace App\Exports;

use App\Models\Laporan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class LaporanExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    // 1. Mengambil semua data laporan beserta relasinya
    public function collection()
    {
        return Laporan::with(['pelapor', 'bidang', 'petugas'])->latest()->get();
    }

    // 2. Membuat Baris Judul Paling Atas (Header) di Excel
    public function headings(): array
    {
        return [
            'ID',
            'Tanggal Masuk',
            'Nama Pelapor',
            'No. HP Warga',
            'Judul Masalah',
            'Deskripsi Lengkap',
            'Lokasi/Alamat',
            'Bidang Penanggung Jawab',
            'Nama Petugas',
            'Status Akhir'
        ];
    }

    // 3. Memasukkan data ke dalam masing-masing kolom
    public function map($laporan): array
    {
        return [
            $laporan->id,
            $laporan->created_at->format('d F Y (H:i)'), // Format tanggal rapi
            $laporan->nama_pelapor,
            $laporan->kontak_pelapor,
            $laporan->judul_laporan,
            $laporan->deskripsi_laporan,
            $laporan->alamat,
            $laporan->bidang->nama_bidang ?? 'Belum disalurkan',
            $laporan->petugas->name ?? 'Belum ada',
            strtoupper(str_replace('_', ' ', $laporan->status)) // Ubah 'menunggu_validasi' jadi 'MENUNGGU VALIDASI'
        ];
    }
}
