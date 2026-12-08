@extends('layouts.admin')

@section('title', 'Tambah Jabatan')
@section('page_heading', 'Tambah Jabatan')
@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <header class="flex items-end justify-between">
            <div><p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-700">Master Data</p><h1 class="mt-2 text-3xl font-semibold tracking-tight">Tambah Jabatan</h1></div>
            <a href="{{ route('jabatan.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">Kembali</a>
        </header>
        <form action="{{ route('jabatan.store') }}" method="POST" class="space-y-5 rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            @csrf
            @include('jabatan._form')
            <div class="flex justify-end"><button class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700">Simpan Jabatan</button></div>
        </form>
    </div>
@endsection
