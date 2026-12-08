@extends('layouts.public')

@section('title', 'Laporan Terkirim')

@section('content')
    <section class="mx-auto max-w-2xl px-5 py-10 sm:px-8 sm:py-16">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm sm:p-9">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-50 text-emerald-600" aria-hidden="true">
                <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/></svg>
            </span>
            <p class="public-title-eyebrow mt-4">Lapor Bongki</p>
            <h1 class="public-title mt-4 text-2xl font-black text-[#17365d]">Laporan Berhasil Dikirim</h1>
            <p class="public-title-description mt-2 text-sm leading-6 text-slate-600">Simpan kode berikut untuk memeriksa perkembangan laporan. Kode ini tidak dapat ditampilkan kembali jika halaman ditutup.</p>
            <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-5">
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-800">Kode Lapor Bongki</p>
                <p class="mt-2 break-all font-mono text-xl font-black tracking-wide text-emerald-900">{{ $submission['kode'] }}</p>
                <p class="mt-2 text-xs text-emerald-800">Salin dan simpan kode ini dengan aman.</p>
            </div>
            <dl class="mt-4 grid gap-3 text-left sm:grid-cols-2">
                <div class="rounded-lg bg-slate-50 p-3">
                    <dt class="text-xs text-slate-500">Kategori</dt>
                    <dd class="mt-1 text-sm font-bold text-slate-800">{{ $submission['kategori'] }}</dd>
                </div>
                <div class="rounded-lg bg-slate-50 p-3">
                    <dt class="text-xs text-slate-500">Waktu pengiriman</dt>
                    <dd class="mt-1 text-sm font-bold text-slate-800">{{ $submission['waktu'] }}</dd>
                </div>
            </dl>
            <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                <form action="{{ route('public.lapor-bongki.status.check') }}" method="POST">
                    @csrf
                    <input type="hidden" name="kode" value="{{ $submission['kode'] }}">
                    <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-700 sm:w-auto">Lihat Status Laporan</button>
                </form>
                <a href="{{ route('public.lapor-bongki.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-5 py-3 text-sm font-bold text-slate-700 hover:bg-slate-50">Kembali ke Lapor Bongki</a>
            </div>
        </div>
    </section>
@endsection
