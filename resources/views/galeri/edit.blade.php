@extends('layouts.admin')

@section('title', 'Edit Galeri')
@section('page_heading', 'Edit Galeri')
@section('content')
    <div class="admin-glass-page">
        <header class="flex items-center justify-between gap-4">
            <div><p class="text-xs font-bold uppercase tracking-[0.14em] text-emerald-700">Website Publik</p><h1 class="mt-1 text-2xl font-bold tracking-tight text-[#17365d]">Edit Dokumentasi</h1></div>
            <a href="{{ route('admin.galeri.show', $galeri) }}" class="text-sm font-semibold text-slate-600 hover:text-emerald-700">Kembali</a>
        </header>
        <form action="{{ route('admin.galeri.update', $galeri) }}" method="POST" enctype="multipart/form-data" class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm ring-1 ring-emerald-950/5 sm:p-6">
            @csrf
            @method('PUT')
            @include('galeri._form', ['galeri' => $galeri])
            <div class="mt-6 flex justify-end border-t border-slate-100 pt-5"><button type="submit" class="rounded-xl bg-[#078f83] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#06776e]">Simpan Perubahan</button></div>
        </form>
    </div>
@endsection
