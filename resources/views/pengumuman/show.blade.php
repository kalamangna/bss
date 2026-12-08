@extends('layouts.admin')

@section('title', 'Detail Pengumuman')
@section('page_heading', 'Detail Pengumuman')
@section('content')
    <div class="admin-glass-page">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-emerald-700">Website Publik</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#17365d]">Detail Pengumuman</h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.pengumuman.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-emerald-50">Kembali</a>
            </div>
        </header>
        <article class="mt-5 overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-sm ring-1 ring-emerald-950/5">
            @if ($pengumuman->gambar)
                <div class="pt-3">
                    <img src="{{ asset('storage/'.ltrim($pengumuman->gambar, '/')) }}" alt="Gambar {{ $pengumuman->judul }}" class="max-h-[32rem] w-full bg-slate-50 object-contain">
                </div>
            @endif
            <div class="space-y-4 p-5 sm:p-7">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <h2 class="text-xl font-bold text-[#17365d]">{{ $pengumuman->judul }}</h2>
                    <span @class([
                        'rounded-full px-2.5 py-1 text-xs font-bold',
                        'bg-emerald-100 text-emerald-800' => $pengumuman->status === 'publish',
                        'bg-slate-100 text-slate-600' => $pengumuman->status === 'draft',
                    ])>{{ $pengumuman->status === 'publish' ? 'Publish' : 'Draft' }}</span>
                </div>
                <p class="text-xs text-slate-500">Tanggal publikasi: {{ $pengumuman->tanggal_publish?->locale('id')->translatedFormat('d F Y') ?? 'Belum ditentukan' }}</p>
                <div class="space-y-2 text-justify text-sm leading-7 text-slate-700">
                    @foreach (preg_split('/\R\s*\R/u', trim($pengumuman->isi)) as $paragraf)
                        <p class="whitespace-pre-line">{{ $paragraf }}</p>
                    @endforeach
                </div>
                <p class="border-t border-slate-100 pt-3 text-xs text-slate-400">Dibuat {{ $pengumuman->created_at->locale('id')->translatedFormat('d F Y H:i') }}</p>
            </div>
        </article>
    </div>
@endsection