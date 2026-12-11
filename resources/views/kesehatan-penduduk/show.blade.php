@extends('layouts.admin')
@section('title', 'Detail Riwayat Kesehatan')
@section('page_heading', 'Detail Riwayat Kesehatan')
@section('content')
@php
    $isBabyFollowup = $kesehatan->kategori_khusus === 'BAYI_BALITA';
    $isPregnancyFollowup = $kesehatan->kategori_khusus === 'IBU_HAMIL';
    $isElderlyFollowup = $kesehatan->kategori_khusus === 'LANSIA';
    $healthCategoryLabel = config('health.kategori_khusus.'.$kesehatan->kategori_khusus, $kesehatan->kategori_khusus ?: '-');
@endphp
<div class="health-page">
    <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">BSS Bongki</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight leading-tight">Detail riwayat kesehatan</h1>
            <p class="mt-1 text-sm text-slate-500">Rincian catatan kesehatan penduduk yang tersimpan.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if (auth()->user()->role?->hasPermission('domain.manage'))
                <a href="{{ route('kesehatan-penduduk.edit', array_filter(['kesehatanPenduduk' => $kesehatan, 'search' => $search ?: null])) }}" class="resident-health-action resident-health-action--edit inline-flex h-9 items-center justify-center rounded-lg px-4 text-sm font-semibold transition">
                    Edit
                </a>
            @endif
            <a href="{{ route('kesehatan-penduduk.index', $search !== '' ? ['search' => $search] : []) }}" class="resident-health-action resident-health-action--back inline-flex h-9 items-center justify-center rounded-lg px-4 text-sm font-semibold transition">Kembali</a>
        </div>
    </header>

    <section class="resident-health-detail-card space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="border-b border-slate-200 pb-4">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Penduduk</p>
            <h2 class="mt-2 text-2xl font-semibold text-slate-900">{{ $kesehatan->penduduk->nama_lengkap }}</h2>
        </div>
        <dl class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">NIK</dt><dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->penduduk->nik ?: '-' }}</dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Nama ayah</dt><dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->penduduk->nama_ayah ?: '-' }}</dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Nama ibu</dt><dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->penduduk->nama_ibu ?: '-' }}</dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Nomor KK</dt><dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->penduduk->keluarga?->no_kk ?: '-' }}</dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Hubungan keluarga</dt><dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->penduduk->hubungan_keluarga ?: '-' }}</dd></div>
            <div class="sm:col-span-2 lg:col-span-3"><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Alamat rumah</dt><dd class="mt-1 whitespace-pre-line font-medium text-slate-800">{{ $kesehatan->penduduk->keluarga?->alamat_lengkap ?: '-' }}</dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Lingkungan</dt><dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->penduduk->keluarga?->wilayah?->lingkungan ?: '-' }}</dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">RW</dt><dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->penduduk->keluarga?->wilayah?->rw ?: '-' }}</dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">RT</dt><dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->penduduk->keluarga?->wilayah?->rt ?: '-' }}</dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $isBabyFollowup ? 'Status kesehatan bayi dan balita' : ($isElderlyFollowup ? 'Kondisi kesehatan lansia' : 'Status kesehatan') }}</dt><dd class="mt-1 font-medium text-slate-800">{{ config('health.status_kesehatan.'.$kesehatan->status_kesehatan, $kesehatan->status_kesehatan ?: 'Belum dicatat') }}</dd></div>
            <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kategori khusus</dt><dd class="mt-1 font-medium text-slate-800">{{ $healthCategoryLabel }}</dd></div>
            @if ($isBabyFollowup)
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Indikasi stunting</dt><dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->indikasi_stunting ? 'Ya' : 'Tidak' }}</dd></div>
            @endif
            @if ($isPregnancyFollowup)
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status kehamilan</dt><dd class="mt-1 font-medium text-slate-800">{{ config('health.status_kehamilan.'.$kesehatan->status_kehamilan, $kesehatan->status_kehamilan ?: '-') }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Usia kehamilan</dt><dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->usia_kehamilan !== null ? $kesehatan->usia_kehamilan.' minggu' : '-' }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pemeriksaan kehamilan</dt><dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->pemeriksaan_kehamilan ?: '-' }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tempat pemeriksaan</dt><dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->tempat_pemeriksaan ?: '-' }}</dd></div>
            @endif
            <div class="sm:col-span-2 lg:col-span-3"><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $isElderlyFollowup ? 'Kebutuhan pendampingan lansia' : 'Kebutuhan pendampingan' }}</dt><dd class="mt-1 whitespace-pre-line font-medium text-slate-800">{{ $kesehatan->kebutuhan_pendampingan ?: '-' }}</dd></div>
            <div class="sm:col-span-2 lg:col-span-3"><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Keterangan</dt><dd class="mt-1 whitespace-pre-line font-medium text-slate-800">{{ $kesehatan->keterangan ?: '-' }}</dd></div>
        </dl>
    </section>
</div>
<style>
    .resident-health-action--edit {
        border: 1px solid #0f766e;
        background: #0f766e;
        color: #ffffff;
    }

    .resident-health-action--edit:hover {
        background: #115e59;
        color: #ffffff;
    }

    .resident-health-action--back {
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #17365d;
    }

    .resident-health-action--back:hover {
        background: #f1f5f9;
    }

    body.dark-mode .resident-health-action--edit {
        border-color: #0f766e !important;
        background: #064e3b !important;
        color: #a7f3d0 !important;
    }

    body.dark-mode .resident-health-action--edit:hover {
        background: #065f46 !important;
        color: #d1fae5 !important;
    }

    body.dark-mode .resident-health-action--back {
        border-color: #2f7d5f !important;
        background: transparent !important;
        color: #a7f3d0 !important;
    }

    body.dark-mode .resident-health-action--back:hover {
        background: #123c35 !important;
        color: #d1fae5 !important;
    }

    body.dark-mode .resident-health-detail-card {
        border-color: #334155 !important;
        background: #111827 !important;
        color: #e2e8f0 !important;
        box-shadow: none !important;
    }

    body.dark-mode .resident-health-detail-card h2,
    body.dark-mode .resident-health-detail-card dd {
        color: #f8fafc !important;
    }

    body.dark-mode .resident-health-detail-card dt,
    body.dark-mode .resident-health-detail-card .text-slate-500 {
        color: #cbd5e1 !important;
    }

    body.dark-mode .resident-health-detail-card .border-slate-200 {
        border-color: #475569 !important;
    }
</style>
@endsection
