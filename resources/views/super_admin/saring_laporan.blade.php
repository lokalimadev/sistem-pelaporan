@extends('layouts.internal')

@section('internal_title', 'Dashboard Super Admin')

@section('internal_content')
    <div id="react-saring-laporan"></div>

    <script id="saring-laporan-props" type="application/json">
        {!! json_encode([
            'daftarBidang' => $daftarBidang,
            'daftarPetugas' => $daftarPetugas,
            'laporanBelumTerfilter' => $laporanBelumTerfilter,
            'laporanPerBidang' => $laporanPerBidang,
            'laporanKoordinat' => $laporanKoordinat,
            'kataKunci' => $kataKunci,
            'statistik' => $statistik,
            'grafikDonat' => $grafikDonat,
            'grafikTren' => $grafikTren,
            'tahunIni' => $tahunIni
        ]) !!}
    </script>
@endsection
