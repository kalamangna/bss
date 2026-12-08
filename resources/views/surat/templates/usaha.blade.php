@extends('surat.layouts.surat')

@section('content')


@php
    $judul = 'SURAT KETERANGAN USAHA';
    $usaha = $permohonan->data_surat ?? [];

    $pemohonNama = optional($permohonan->penduduk)->nama_lengkap
        ?? data_get($usaha, 'nama_lengkap')
        ?? data_get($usaha, 'nama_pemohon')
        ?? data_get($usaha, 'nama_pemilik')
        ?? '-';

    $pemohonNik = optional($permohonan->penduduk)->nik
        ?? data_get($usaha, 'nik')
        ?? '-';

    $pemohonTempatLahir = optional($permohonan->penduduk)->tempat_lahir
        ?? data_get($usaha, 'tempat_lahir')
        ?? '-';

    $pemohonTanggalLahir = optional($permohonan->penduduk)->tanggal_lahir
        ?? data_get($usaha, 'tanggal_lahir');

    $pemohonJenisKelamin = optional($permohonan->penduduk)->jenis_kelamin
        ?? data_get($usaha, 'jenis_kelamin');

    $pemohonPekerjaan = optional($permohonan->penduduk)->pekerjaan
        ?? data_get($usaha, 'pekerjaan')
        ?? '-';

    $pemohonAlamat = optional($permohonan->penduduk)->alamat
        ?? data_get($usaha, 'alamat')
        ?? '-';
    $pemohonAlamat = $pemohonAlamat && trim($pemohonAlamat) !== '-'
        ? \Illuminate\Support\Str::title(\Illuminate\Support\Str::lower(trim($pemohonAlamat)))
        : '-';
@endphp

@include('surat.partials.nomor')

@include('surat.partials.identitas-pejabat')

<p style="margin-top:18px;margin-bottom:16px;">Menerangkan dengan sebenarnya bahwa :</p>

<table class="table-borderless" style="margin-left:35px;margin-bottom:20px;">

    <tr>
        <td width="180">Nama</td>
        <td width="20">:</td>
        <td><strong>{{ strtoupper($pemohonNama) }}</strong></td>
    </tr>

    <tr>
        <td>NIK</td>
        <td>:</td>
        <td>{{ $pemohonNik }}</td>
    </tr>

    <tr>
        <td>Tempat / Tanggal Lahir</td>
        <td>:</td>
        <td>
            {{ $pemohonTempatLahir }},
            {{ $pemohonTanggalLahir ? \Carbon\Carbon::parse($pemohonTanggalLahir)->locale('id')->translatedFormat('d F Y') : '-' }}
        </td>
    </tr>

    <tr>
        <td>Jenis Kelamin</td>
        <td>:</td>
        <td>
            {{ $pemohonJenisKelamin === 'L' ? 'Laki-laki' : ($pemohonJenisKelamin === 'P' ? 'Perempuan' : '-') }}
        </td>
    </tr>

    <tr>
        <td>Pekerjaan</td>
        <td>:</td>
        <td>{{ $pemohonPekerjaan }}</td>
    </tr>

    <tr>
        <td>Alamat</td>
        <td>:</td>
        <td>{{ $pemohonAlamat }}</td>
    </tr>

</table>

<p style="margin-bottom:12px;">Yang bersangkutan benar memiliki usaha sebagai berikut :</p>

<table class="table-borderless" style="margin-left:35px;margin-bottom:20px;">

    <tr>
        <td width="180">Nama Usaha</td>
        <td width="20">:</td>
        <td>
            <strong>{{ \Illuminate\Support\Str::upper($usaha['nama_usaha'] ?? '-') }}</strong>
        </td>
    </tr>

    <tr>
        <td>Jenis Usaha</td>
        <td>:</td>
        <td>{{ $usaha['jenis_usaha'] ?? '-' }}</td>
    </tr>

    <tr>
        <td>Alamat Usaha</td>
        <td>:</td>
        <td>{{ $usaha['alamat_usaha'] ?? '-' }}</td>
    </tr>

    <tr>
        <td>Lama Usaha</td>
        <td>:</td>
        <td>{{ $usaha['lama_usaha'] ?? '-' }}</td>
    </tr>

</table>

<p style="text-align:justify;">

    Berdasarkan hasil pengamatan Pemerintah Kelurahan Bongki, usaha tersebut
    benar berada di wilayah Kelurahan Bongki Kecamatan Sinjai Utara
    Kabupaten Sinjai dan sampai saat ini masih aktif menjalankan kegiatan
    usahanya.

</p>

<p style="margin-top:15px;text-align:justify;">

    Demikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.

</p>

@include('surat.partials.tanda-tangan')

@endsection