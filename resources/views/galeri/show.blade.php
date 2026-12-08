@extends('layouts.admin')

@section('title', 'Detail Galeri')
@section('page_heading', 'Detail Galeri')
@section('content')
    <div class="admin-glass-page">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div><p class="text-xs font-bold uppercase tracking-[0.14em] text-emerald-700">Website Publik</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-[#17365d]">Detail Dokumentasi</h1></div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.galeri.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-emerald-50">Kembali</a>
            </div>
        </header>
        @if (session('success'))
            <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
        @endif
        <article class="grid overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-sm ring-1 ring-emerald-950/5 lg:grid-cols-[minmax(0,1.3fr)_minmax(20rem,0.7fr)]">
            <div @class([
                'grid content-center gap-3 bg-slate-50 p-4',
                'grid-cols-1' => $galeri->fotos->count() === 1,
                'grid-cols-2' => $galeri->fotos->count() === 2,
                'grid-cols-3' => $galeri->fotos->count() === 3,
            ])>
                @foreach ($galeri->fotos as $foto)
                    <img src="{{ asset('storage/'.ltrim($foto->path_file, '/')) }}" alt="Foto {{ $galeri->judul }} {{ $loop->iteration }}" class="max-h-[38rem] min-h-48 w-full rounded-xl object-contain">
                @endforeach
            </div>
            <div class="space-y-4 p-5 sm:p-7">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <h2 class="text-xl font-bold text-[#17365d]">{{ $galeri->judul }}</h2>
                    <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $galeri->status === 'aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ ucfirst($galeri->status) }}</span>
                </div>
                <p class="whitespace-pre-line text-sm leading-6 text-slate-600">{{ $galeri->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                <p class="text-xs text-slate-400">Dibuat {{ $galeri->created_at->locale('id')->translatedFormat('d F Y H:i') }}</p>
            </div>
        </article>
    </div>
@endsection
