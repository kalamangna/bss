@extends('surat.layouts.surat')

@section('content')

@php
    $judul = 'SURAT KETERANGAN';
    $suratData = $permohonan->data_surat ?? [];

    $pemohonNama = optional($permohonan->penduduk)->nama_lengkap
        ?? data_get($suratData, 'nama_lengkap')
        ?? data_get($suratData, 'nama_pemohon')
        ?? '-';

    $pemohonNik = optional($permohonan->penduduk)->nik
        ?? data_get($suratData, 'nik')
        ?? '-';

    $pemohonTempatLahir = optional($permohonan->penduduk)->tempat_lahir
        ?? data_get($suratData, 'tempat_lahir')
        ?? '-';

    $pemohonTanggalLahir = optional($permohonan->penduduk)->tanggal_lahir
        ?? data_get($suratData, 'tanggal_lahir');

    $pemohonJenisKelamin = optional($permohonan->penduduk)->jenis_kelamin
        ?? data_get($suratData, 'jenis_kelamin');

    $pemohonAgama = optional($permohonan->penduduk)->agama
        ?? data_get($suratData, 'agama')
        ?? '-';

    $pemohonPekerjaan = optional($permohonan->penduduk)->pekerjaan
        ?? data_get($suratData, 'pekerjaan')
        ?? '-';

    $pemohonAlamat = optional($permohonan->penduduk)->alamat
        ?? data_get($suratData, 'alamat')
        ?? '-';
    $pemohonAlamat = $pemohonAlamat && trim($pemohonAlamat) !== '-'
        ? \Illuminate\Support\Str::title(\Illuminate\Support\Str::lower(trim($pemohonAlamat)))
        : '-';

    $pemohonLingkungan = optional(optional($permohonan->penduduk)->lingkungan)->nama
        ?? data_get($suratData, 'lingkungan')
        ?? '-';
@endphp

@include('surat.partials.nomor')

@include('surat.partials.identitas-pejabat')

<p style="margin-top:18px; margin-bottom:16px; margin-left:0;">
    Menerangkan dengan sesungguhnya bahwa :
</p>

<table class="no-border" style="margin-left:35px; margin-bottom:20px;">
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
        <td>Agama</td>
        <td>:</td>
        <td>{{ $pemohonAgama }}</td>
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

    <tr>
        <td>Lingkungan</td>
        <td>:</td>
        <td>{{ $pemohonLingkungan }}</td>
    </tr>
</table>

<p style="margin-left:2px; text-align:justify;">
    Yang tersebut namanya di atas adalah benar penduduk Kelurahan Bongki,
    Kecamatan Sinjai Utara, Kabupaten Sinjai, dan berdasarkan data administrasi
    kependudukan yang ada pada Kelurahan Bongki, yang bersangkutan benar-benar
    <strong>berdomisili / berdasar keterangan yang dimaksud</strong>.
</p>

<p style="margin-top:15px; margin-left:2px; text-align:justify;">
    Demikian surat keterangan ini dibuat dengan sebenar-benarnya dan untuk
    dipergunakan sebagaimana mestinya.
</p>

@include('surat.partials.tanda-tangan')

@endsection
