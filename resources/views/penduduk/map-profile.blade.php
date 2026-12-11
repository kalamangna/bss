@extends('layouts.admin')

@section('title', 'Profil Penduduk')
@section('page_heading', 'Profil Penduduk')
@section('content')
    @php
        $keluarga = $penduduk->keluarga;
        $wilayah = $keluarga?->wilayah;
        $fotoRumahPath = $keluarga?->rumah?->first()?->foto_tampak_depan;
        $fotoRumah = $fotoRumahPath ? url('storage/'.ltrim($fotoRumahPath, '/')) : null;
        $nik = (string) ($penduduk->nik ?: '-');
        $noKk = (string) ($keluarga?->no_kk ?: '-');
        $canViewFullNik = $canViewFullNik ?? false;
    @endphp

    <div class="map-profile-page space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">Peta Penduduk Kelurahan Bongki</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight text-slate-900">Profil Penduduk</h1>
                <p class="mt-1 text-sm text-slate-500">Informasi penduduk dan lokasi rumah berdasarkan pin pada peta.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('penduduk.map') }}" class="inline-flex items-center justify-center rounded-lg border border-emerald-600 bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Kembali ke peta</a>
                <a href="{{ route('penduduk.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Data penduduk</a>
            </div>
        </header>

        <section class="map-profile-hero rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                <div class="map-profile-avatar" aria-hidden="true">{{ strtoupper(substr($penduduk->nama_lengkap ?: '?', 0, 1)) }}</div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Penduduk Kelurahan Bongki</p>
                    <h2 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">{{ $penduduk->nama_lengkap ?: 'Tanpa nama' }}</h2>
                    <p class="mt-2 text-sm text-slate-500">{{ $penduduk->hubungan_keluarga ?: 'Hubungan keluarga belum diisi' }} &middot; {{ $penduduk->jenis_kelamin ?: 'Jenis kelamin belum diisi' }}</p>
                </div>
            </div>
        </section>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1.2fr)_minmax(20rem,0.8fr)]">
            <section class="map-profile-panel rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Identitas umum</p>
                <h2 class="mt-2 text-xl font-bold text-slate-900">Data penduduk</h2>
                <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div><dt>NIK</dt><dd>{{ $canViewFullNik ? $nik : ($nik === '-' ? '-' : substr($nik, 0, 4).'********'.substr($nik, -4)) }}</dd></div>
                    <div><dt>No. KK</dt><dd>{{ $canViewFullNik || $noKk === '-' ? $noKk : substr($noKk, 0, 4).'********'.substr($noKk, -4) }}</dd></div>
                    <div><dt>Nama lengkap</dt><dd>{{ $penduduk->nama_lengkap ?: '-' }}</dd></div>
                    <div><dt>Jenis kelamin</dt><dd>{{ $penduduk->jenis_kelamin ?: '-' }}</dd></div>
                    <div><dt>Tempat dan tanggal lahir</dt><dd>{{ $penduduk->tempat_lahir ?: '-' }}{{ $penduduk->tanggal_lahir ? ', '.$penduduk->tanggal_lahir->format('d-m-Y') : '' }}</dd></div>
                    <div><dt>Umur</dt><dd>{{ $penduduk->usiaLabel() ?: '-' }}</dd></div>
                    <div><dt>Status perkawinan</dt><dd>{{ $penduduk->status_perkawinan ?: '-' }}</dd></div>
                    <div><dt>Agama</dt><dd>{{ $penduduk->agama ?: '-' }}</dd></div>
                    <div><dt>Pekerjaan</dt><dd>{{ $penduduk->pekerjaan_utama ?: '-' }}</dd></div>
                    <div><dt>Pendidikan</dt><dd>{{ $penduduk->pendidikan_terakhir ?: '-' }}</dd></div>
                    <div class="sm:col-span-2"><dt>Alamat</dt><dd>{{ $keluarga?->alamat_lengkap ?: '-' }}</dd></div>
                </dl>
            </section>

            <section class="map-profile-panel rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Wilayah</p>
                <h2 class="mt-2 text-xl font-bold text-slate-900">Lokasi keluarga</h2>
                <dl class="mt-5 space-y-3">
                    <div><dt>Lingkungan</dt><dd>{{ $wilayah?->lingkungan ?: '-' }}</dd></div>
                    <div><dt>RT / RW</dt><dd>{{ $wilayah ? $wilayah->rt.' / '.$wilayah->rw : '-' }}</dd></div>
                    <div><dt>Status keluarga</dt><dd>{{ $keluarga?->status_aktif ? 'Aktif' : 'Tidak aktif' }}</dd></div>
                    <div><dt>Rumah terhubung</dt><dd>{{ $keluarga?->rumah?->count() ?? 0 }}</dd></div>
                </dl>
            </section>
        </div>

        <section class="map-profile-panel rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Rumah keluarga</p>
                    <h2 class="mt-2 text-xl font-bold text-slate-900">Foto Rumah</h2>
                </div>
            </div>
            <div class="mt-5">
                @if ($fotoRumah)
                    <img src="{{ $fotoRumah }}" alt="Foto rumah {{ $penduduk->nama_lengkap }}" class="max-h-[34rem] w-full rounded-lg object-contain ring-1 ring-slate-200">
                @else
                    <div class="flex h-72 items-center justify-center rounded-lg border border-dashed border-slate-300 bg-slate-50 text-sm text-slate-400">Belum ada foto rumah</div>
                @endif
            </div>
        </section>
    </div>

    <style>
        .map-profile-avatar { display: flex; width: 4.5rem; height: 4.5rem; align-items: center; justify-content: center; border-radius: 1rem; background: #e8f8f2; color: #008d5d; font-size: 2rem; font-weight: 800; }
        .map-profile-panel dt { color: #64748b; font-size: 0.72rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; }
        .map-profile-panel dd { margin-top: 0.25rem; color: #1e293b; font-size: 0.9rem; font-weight: 600; line-height: 1.45; }
        body.dark-mode .map-profile-hero,
        body.dark-mode .map-profile-panel { border-color: #334155; background: #0f172a; }
        body.dark-mode .map-profile-page h1,
        body.dark-mode .map-profile-page h2,
        body.dark-mode .map-profile-panel dd { color: #f8fafc; }
        body.dark-mode .map-profile-panel dt { color: #94a3b8; }
        body.dark-mode .map-profile-avatar { background: #123b35; color: #6ee7b7; }
    </style>
@endsection
