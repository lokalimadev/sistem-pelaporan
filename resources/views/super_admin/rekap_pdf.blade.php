<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Laporan SIPP DISHUB</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #111827;
        }

        .kop {
            text-align: center;
            border-bottom: 3px solid #111827;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .kop h1 {
            margin: 0;
            font-size: 17px;
            text-transform: uppercase;
        }

        .kop h2 {
            margin: 3px 0 0;
            font-size: 15px;
            text-transform: uppercase;
        }

        .kop p {
            margin: 4px 0 0;
            font-size: 10px;
        }

        .judul {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .meta {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .meta td {
            padding: 3px 5px;
            vertical-align: top;
        }

        .meta .label {
            width: 90px;
            font-weight: bold;
        }

        .rekap {
            width: 100%;
            border-collapse: collapse;
        }

        .rekap th,
        .rekap td {
            border: 1px solid #cbd5e1;
            padding: 6px;
            vertical-align: top;
        }

        .rekap th {
            background: #e2e8f0;
            font-size: 9px;
            text-transform: uppercase;
        }

        .center {
            text-align: center;
        }

        .status {
            font-weight: bold;
            text-transform: uppercase;
        }

        .footer {
            margin-top: 18px;
            width: 100%;
            font-size: 10px;
        }

        .ttd {
            width: 260px;
            float: right;
            text-align: center;
        }

        .nama {
            margin-top: 58px;
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="kop">
        <h1>Pemerintah Kabupaten Bojonegoro</h1>
        <h2>Dinas Perhubungan</h2>
        <p>Rekapitulasi Sistem Informasi Pelayanan Pengaduan</p>
    </div>

    <div class="judul">Rekap Laporan Pengaduan Masyarakat</div>

    <table class="meta">
        <tr>
            <td class="label">Bidang</td>
            <td>: {{ $ringkasanFilter['bidang'] }}</td>
            <td class="label">Status</td>
            <td>: {{ $ringkasanFilter['status'] }}</td>
        </tr>
        <tr>
            <td class="label">Periode</td>
            <td>: {{ $ringkasanFilter['periode'] }}</td>
            <td class="label">Pencarian</td>
            <td>: {{ $ringkasanFilter['pencarian'] }}</td>
        </tr>
        <tr>
            <td class="label">Total Data</td>
            <td>: {{ $dataRekap->count() }} laporan</td>
            <td class="label">Dicetak</td>
            <td>: {{ now()->format('d/m/Y H:i') }} WIB</td>
        </tr>
    </table>

    <table class="rekap">
        <thead>
            <tr>
                <th style="width: 32px;">No</th>
                <th style="width: 62px;">ID</th>
                <th style="width: 82px;">Tanggal</th>
                <th style="width: 120px;">Pelapor</th>
                <th>Subjek Laporan</th>
                <th>Lokasi</th>
                <th style="width: 115px;">Bidang</th>
                <th style="width: 115px;">Petugas</th>
                <th style="width: 72px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataRekap as $index => $laporan)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td class="center">#{{ $laporan->id }}</td>
                    <td>{{ $laporan->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        {{ $laporan->nama_pelapor }}<br>
                        {{ $laporan->kontak_pelapor }}
                    </td>
                    <td>{{ $laporan->judul_laporan }}</td>
                    <td>{{ $laporan->alamat }}</td>
                    <td>{{ $laporan->bidang->nama_bidang ?? 'Belum Diklasifikasi' }}</td>
                    <td>{{ $laporan->petugas->name ?? '-' }}</td>
                    <td class="center status">{{ str_replace('_', ' ', $laporan->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="center">Tidak ada data laporan sesuai filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <div class="ttd">
            Bojonegoro, {{ now()->format('d/m/Y') }}<br>
            Mengetahui,<br>
            Kepala Dinas Perhubungan
            <div class="nama">Andik Sudjarwo, S.STP., M.Si.</div>
            NIP. 19800512 200012 1 001
        </div>
    </div>
</body>
</html>
