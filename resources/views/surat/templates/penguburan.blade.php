@extends('surat.layouts.surat')

@section('content')

@php
    $judul = 'SURAT KETERANGAN PENGUBURAN';
    $data = $permohonan->data_surat ?? [];
    $almarhum = $permohonan->penduduk;
    $tanggalPenguburan = $data['tanggal_penguburan'] ?? $data['tanggal_meninggal'] ?? null;
    $jamPenguburan = $data['jam_penguburan'] ?? $data['jam_meninggal'] ?? null;
    $tempatPenguburan = $data['tempat_penguburan'] ?? '-';
@endphp

@include('surat.partials.nomor')
@include('surat.partials.identitas-pejabat')

<p style="margin-top:8px;margin-bottom:8px;">
    Menerangkan dengan sesungguhnya bahwa :
</p>

<table class="no-border" style="margin-left:35px;margin-bottom:8px;">
    <tr><td width="180">Nama</td><td width="20">:</td><td><strong>{{ strtoupper($almarhum->nama_lengkap ?? '-') }}</strong></td></tr>
    <tr><td>NIK</td><td>:</td><td>{{ $almarhum->nik ?? '-' }}</td></tr>
    <tr><td>Tempat / Tanggal Lahir</td><td>:</td><td>
        {{ $almarhum->tempat_lahir ?? '-' }}        {{ $almarhum?->tanggal_lahir ? ', '.\Carbon\Carbon::parse($almarhum->tanggal_lahir)->locale('id')->translatedFormat('d F Y') : '' }}
    </td></tr>
    <tr><td>Jenis Kelamin</td><td>:</td><td>{{ ($almarhum->jenis_kelamin ?? null) === 'L' ? 'Laki-laki' : (($almarhum->jenis_kelamin ?? null) === 'P' ? 'Perempuan' : '-') }}</td></tr>
    <tr><td>Agama</td><td>:</td><td>{{ $almarhum->agama ?? '-' }}</td></tr>
    <tr><td>Alamat Terakhir</td><td>:</td><td>{{ $almarhum->alamat ?? '-' }}</td></tr>
</table>

<p style="margin-bottom:8px;text-align:justify;">
    Yang tersebut namanya diatas benar telah meninggal dunia dan dikuburkan di :
</p>

<table class="no-border" style="margin-left:35px;margin-bottom:8px;">
    <tr><td width="180">Tempat Penguburan</td><td width="20">:</td><td>{{ $tempatPenguburan }}</td></tr>
    <tr><td>Lingkungan / Dusun</td><td>:</td><td>{{ $almarhum->lingkungan?->nama ?? '-' }}</td></tr>
    <tr><td>Kecamatan</td><td>:</td><td>Sinjai Utara</td></tr>
    <tr><td>Kabupaten</td><td>:</td><td>Sinjai</td></tr>
    <tr><td>Hari / Tanggal</td><td>:</td><td>{{ $data['hari_penguburan'] ?? $data['hari_meninggal'] ?? '-' }}{{ $tanggalPenguburan ? ', '.\Carbon\Carbon::parse($tanggalPenguburan)->locale('id')->translatedFormat('d F Y') : '' }}</td></tr>
    <tr><td>Waktu</td><td>:</td><td>{{ $jamPenguburan ? str_replace(':', '.', $jamPenguburan).' WITA' : '-' }}</td></tr>
</table>

<p style="margin-top:8px;text-align:justify;">
    Demikian surat keterangan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.
</p>

@include('surat.partials.tanda-tangan')

@endsection
