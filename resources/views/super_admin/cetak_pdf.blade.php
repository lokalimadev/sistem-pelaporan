<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan - {{ $laporan->id }}</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; line-height: 1.5; color: #000; }
        .kop-surat { text-align: center; border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop-surat h1 { font-size: 16pt; margin: 0; font-weight: bold; text-transform: uppercase; }
        .kop-surat h2 { font-size: 14pt; margin: 0; font-weight: bold; }
        .kop-surat p { font-size: 10pt; margin: 0; font-style: italic; }
        .judul-dokumen { text-align: center; font-weight: bold; font-size: 14pt; margin-bottom: 20px; text-decoration: underline; }
        table { w-full; border-collapse: collapse; margin-bottom: 20px; width: 100%; }
        .table-data td { padding: 8px; vertical-align: top; }
        .table-data .label { font-weight: bold; width: 25%; }
        .table-data .titik-dua { width: 2%; text-align: center; }
        .foto-container { text-align: center; margin-top: 20px; }
        /* Menggunakan public_path agar DOMPDF bisa membaca gambar dari server */
        .foto-bukti { max-width: 400px; max-height: 300px; border: 1px solid #333; } 
        .ttd-area { width: 100%; margin-top: 50px; text-align: right; }
        .ttd-box { display: inline-block; text-align: center; width: 300px; }
        .ttd-nama { font-weight: bold; text-decoration: underline; margin-top: 70px; }
    </style>
</head>
<body>

    <div class="kop-surat">
        <h1>PEMERINTAH KABUPATEN BOJONEGORO</h1>
        <h2>DINAS PERHUBUNGAN</h2>
        <p>Jl. Diponegoro No.XX, Bojonegoro, Jawa Timur | Email: info@dishub.bojonegorokab.go.id</p>
    </div>

    <div class="judul-dokumen">
        BERITA ACARA PENGADUAN MASYARAKAT
        <br>
        <span style="font-size: 11pt; font-weight: normal; text-decoration: none;">Nomor: SIPP-DISHUB / {{ date('Y/m', strtotime($laporan->created_at)) }} / {{ str_pad($laporan->id, 4, '0', STR_PAD_LEFT) }}</span>
    </div>

    <table class="table-data">
        <tr>
            <td class="label">Tanggal Pengaduan</td>
            <td class="titik-dua">:</td>
            <td>{{ \Carbon\Carbon::parse($laporan->created_at)->translatedFormat('l, d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Nama Pelapor</td>
            <td class="titik-dua">:</td>
            <td>{{ $laporan->nama_pelapor }} ({{ $laporan->kontak_pelapor }})</td>
        </tr>
        <tr>
            <td class="label">Kategori Laporan</td>
            <td class="titik-dua">:</td>
            <td><strong>{{ $laporan->kategori->nama_kategori }}</strong></td>
        </tr>
        <tr>
            <td class="label">Lokasi Kejadian</td>
            <td class="titik-dua">:</td>
            <td>{{ $laporan->alamat }} {{ $laporan->patokan ? '('.$laporan->patokan.')' : '' }}</td>
        </tr>
        <tr>
            <td class="label">Deskripsi Kejadian</td>
            <td class="titik-dua">:</td>
            <td>{{ $laporan->deskripsi_laporan }}</td>
        </tr>
        <tr>
            <td class="label">Status Saat Ini</td>
            <td class="titik-dua">:</td>
            <td><strong>{{ strtoupper(str_replace('_', ' ', $laporan->status)) }}</strong></td>
        </tr>
        @if($laporan->bidang)
        <tr>
            <td class="label">Ditugaskan Kepada</td>
            <td class="titik-dua">:</td>
            <td>Bidang {{ $laporan->bidang->nama_bidang }} (Petugas: {{ $laporan->petugas->name ?? 'Belum Ditunjuk' }})</td>
        </tr>
        @endif
    </table>

    <p style="text-align: justify; text-indent: 30px;">
        Demikian berita acara laporan pengaduan masyarakat ini dicetak melalui Sistem Informasi Pelayanan Terintegrasi (SIPP) Dinas Perhubungan Bojonegoro sebagai dokumen resmi untuk ditindaklanjuti sebagaimana mestinya.
    </p>

    @if($laporan->foto_bukti_masuk)
    <div class="foto-container">
        <p style="font-weight: bold; margin-bottom: 5px;">Lampiran Foto Bukti Lapangan:</p>
        <img src="{{ public_path('storage/' . $laporan->foto_bukti_masuk) }}" class="foto-bukti" alt="Foto Laporan">
    </div>
    @endif

    <div class="ttd-area">
        <div class="ttd-box">
            Bojonegoro, {{ date('d F Y') }}<br>
            Mengetahui,<br>
            <strong>Kepala Dinas Perhubungan</strong>
            <br><br><br><br>
            <div class="ttd-nama">Andik Sudjarwo, S.STP., M.Si.</div>
            <div>NIP. 19800512 200012 1 001</div>
        </div>
    </div>

</body>
</html>
