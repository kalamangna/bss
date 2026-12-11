@extends('layouts.admin')

@section('title', 'Profil Aparatur')
@section('page_heading', 'Profil Aparatur')
@section('content')
    @php
        $canManageAparatur = in_array(auth()->user()?->role?->name, ['SUPER ADMIN', 'ADMIN'], true);
    @endphp

    <div class="aparatur-page space-y-5">
        <header class="aparatur-page-header flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.14em]">Pemerintahan</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight">Profil Aparatur</h1>
                <p class="mt-1 text-sm">Informasi lengkap aparatur kelurahan</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('aparatur.index') }}" class="aparatur-secondary-action inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M16 10H4m0 0 5-5m-5 5 5 5"/></svg>
                    Kembali
                </a>
                @if ($canManageAparatur)
                    <a href="{{ route('aparatur.edit', $aparatur) }}" class="aparatur-secondary-action inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m12.5 4.5 3 3M4 16l3.5-.7L16 6.8 13.2 4 4.7 12.5 4 16Z"/></svg>
                        Edit
                    </a>
                    <form action="{{ route('aparatur.destroy', $aparatur) }}" method="POST" data-confirm="Hapus data aparatur ini? Data tidak dapat dikembalikan.">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-rose-700">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M4 6h12M8 6V4h4v2m-6 0 1 10h6l1-10M8.5 9v4m3-4v4"/></svg>
                            Hapus
                        </button>
                    </form>
                @endif
            </div>
        </header>

        <div class="grid gap-5 lg:grid-cols-[minmax(280px,0.8fr)_minmax(0,1.6fr)]">
            <section class="aparatur-card flex min-h-[360px] flex-col items-center justify-center px-6 py-10 text-center">
                <div class="relative">
                    @if ($aparatur->foto_path)
                        <img src="{{ asset('storage/'.ltrim($aparatur->foto_path, '/')) }}" alt="Foto {{ $aparatur->nama_lengkap }}" class="h-40 w-40 rounded-full border-4 border-emerald-50 object-cover shadow-md">
                    @else
                        <span class="flex h-40 w-40 items-center justify-center rounded-full border-4 border-emerald-50 bg-emerald-100 text-5xl font-bold text-emerald-800">{{ strtoupper(substr($aparatur->nama_lengkap, 0, 1)) }}</span>
                    @endif
                    <span class="absolute bottom-2 right-1 h-6 w-6 rounded-full border-4 border-white {{ $aparatur->status_aktif ? 'bg-emerald-500' : 'bg-slate-400' }}" aria-hidden="true"></span>
                </div>
                <h2 class="mt-5 text-xl font-bold text-slate-900">{{ $aparatur->nama_lengkap }}</h2>
                <p class="mt-1 text-base font-medium text-emerald-700">{{ $aparatur->jabatan->nama }}</p>
                <span class="mt-4 inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold {{ $aparatur->status_aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 1.3a6.7 6.7 0 1 0 0 13.4A6.7 6.7 0 0 0 8 1.3Zm3.1 5.1-3.6 3.8a.7.7 0 0 1-1 0L4.8 8.5a.7.7 0 1 1 1-1l1.2 1.2 3.1-3.2a.7.7 0 0 1 1 1Z"/></svg>
                    {{ $aparatur->status_aktif ? 'Aktif Menjabat' : 'Tidak Aktif' }}
                </span>
            </section>

            <section class="aparatur-card overflow-hidden">
                <div class="border-b border-slate-200/50 bg-white/20 px-6 py-5">
                    <h2 class="font-bold text-slate-800">Identitas Kepegawaian</h2>
                </div>
                <dl class="grid gap-x-8 gap-y-7 p-6 sm:grid-cols-2 sm:p-8">
                    @foreach ([
                        ['Nama Lengkap', $aparatur->nama_lengkap],
                        ['Nomor Induk Pegawai (NIP)', $aparatur->nip ?: '–'],
                        ['Tempat Lahir', $aparatur->tempat_lahir ?: '–'],
                        ['Tanggal Lahir', $aparatur->tanggal_lahir?->format('d-m-Y') ?? '–'],
                        ['Agama', $aparatur->agama ?: '–'],
                        ['Pendidikan Terakhir', $aparatur->pendidikan_terakhir ?: '–'],
                        ['Pangkat / Golongan', $aparatur->pangkat_golongan ?: '–'],
                        ['Nomor Keputusan Pengangkatan', $aparatur->nomor_sk_pengangkatan ?: '–'],
                        ['Nomor Keputusan Pemberhentian', $aparatur->nomor_sk_pemberhentian ?: '–'],
                    ] as [$label, $value])
                        <div>
                            <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ $label }}</dt>
                            <dd class="mt-2 font-semibold text-slate-800">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>
        </div>
    </div>
@endsection
