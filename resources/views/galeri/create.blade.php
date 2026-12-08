@extends('layouts.admin')

@section('title', 'Tambah Galeri')
@section('page_heading', 'Tambah Galeri')
@section('content')
    <div class="admin-glass-page">
        <header class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold tracking-tight text-[#17365d]">Tambah Galeri</h1>
                <p class="mt-1 text-sm text-slate-500">Tambahkan dokumentasi kegiatan Kelurahan Bongki.</p>
            </div>
            <a href="{{ route('admin.galeri.index') }}" class="text-sm font-semibold text-slate-600 hover:text-emerald-700">Kembali</a>
        </header>
        <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data" class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm ring-1 ring-emerald-950/5 sm:p-6">
            @csrf
            @include('galeri._form')
            <div class="mt-6 flex justify-end border-t border-slate-100 pt-5"><button type="submit" class="rounded-xl bg-[#078f83] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#06776e]">Simpan Galeri</button></div>
        </form>
    </div>
@endsection
