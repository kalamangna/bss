@extends('layouts.admin')

@section('title', 'Detail Profil Ekonomi')
@section('page_heading', 'Detail Profil Ekonomi')
@section('content')
    <div class="economy-page space-y-6">
        <header class="economy-page-header flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">BSS Bongki</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight">Detail Profil Ekonomi</h1>
                <p class="mt-1 text-sm text-slate-500">Lihat rincian kondisi ekonomi, usaha, dan aset keluarga.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('ekonomi-keluarga.index') }}" class="economy-secondary-action rounded-lg px-4 py-2 text-sm font-semibold">Kembali</a>
                <a href="{{ route('ekonomi-keluarga.edit', $ekonomi) }}" class="economy-primary-action rounded-lg px-4 py-2 text-sm font-semibold">Edit</a>
            </div>
        </header>

        <section class="economy-card bg-white p-6">
            <div class="border-b border-slate-200 pb-5">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Keluarga</p>
                <h2 class="mt-2 text-2xl font-semibold text-slate-900">{{ $ekonomi->keluarga->nama_kepala_keluarga ?: '-' }}</h2>
                <p class="mt-1 text-sm text-slate-500">No. KK {{ $ekonomi->keluarga->no_kk ?: '-' }}</p>
            </div>

            <dl class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">NIK kepala keluarga</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $ekonomi->keluarga->nik_kepala_keluarga ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Wilayah</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $ekonomi->keluarga->wilayah?->lingkungan ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">RW / RT</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $ekonomi->keluarga->wilayah ? 'RW '.$ekonomi->keluarga->wilayah->rw.' / RT '.$ekonomi->keluarga->wilayah->rt : '-' }}</dd>
                </div>
                <div class="sm:col-span-2 lg:col-span-3">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Alamat</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $ekonomi->keluarga->alamat_lengkap ?: '-' }}</dd>
                </div>
            </dl>
        </section>

        <section class="economy-card bg-white p-6">
            <div class="border-b border-slate-200 pb-4">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Data ekonomi</p>
                <h2 class="mt-2 text-xl font-semibold text-slate-900">Informasi ekonomi keluarga</h2>
            </div>

            <dl class="mt-6 grid gap-5 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Penghasilan keluarga</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $ekonomi->penghasilanRangeLabel() ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Penghasilan tetap</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $ekonomi->penghasilan_tetap ? 'Ya' : 'Tidak' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Anggota produktif tidak bekerja</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $ekonomi->anggota_produktif_tidak_bekerja ? 'Ya' : 'Tidak' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Memiliki usaha</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $ekonomi->memiliki_usaha ? 'Ya' : 'Tidak' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Jenis usaha</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $ekonomi->jenis_usaha ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Usaha di Bongki</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $ekonomi->usaha_di_bongki ? 'Ya' : 'Tidak' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Memiliki aset</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $ekonomi->memiliki_aset ? 'Ya' : 'Tidak' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Aset produktif</dt>
                    <dd class="mt-1 whitespace-pre-line font-medium text-slate-800">{{ $ekonomi->aset_produktif ?: '-' }}</dd>
                </div>
            </dl>
        </section>
    </div>

@endsection
