@extends('layouts.admin')
@section('title', 'Pengaturan')
@section('page_heading', 'Pengaturan')
@section('content')
<header class="mb-2 space-y-0.5"><p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">BSS Bongki</p><h2 class="text-2xl font-bold leading-tight text-[#17365d]">Pengaturan Sistem</h2><p class="-mt-0.5 text-sm text-[#7a8fa7]">Konfigurasi dasar aplikasi BSS Bongki.</p></header>
<form action="{{ route('settings.update') }}" method="POST" class="max-w-2xl space-y-5 rounded-xl border bg-white p-6">@csrf @method('PUT')<label class="block text-sm font-medium">Nama sistem<input name="site_name" value="{{ $settings->firstWhere('key', 'site_name')?->value ?? 'BSS Bongki' }}" required class="mt-1 block w-full border px-3 py-2"></label><label class="block text-sm font-medium">Sumber import default<input name="default_import_source" value="{{ $settings->firstWhere('key', 'default_import_source')?->value ?? 'CSV' }}" required class="mt-1 block w-full border px-3 py-2"></label><button class="bg-slate-900 px-5 py-2 font-semibold text-white">Simpan pengaturan</button></form>
@endsection
