@extends('layouts.admin')

@section('title', 'Tambah Aparatur')
@section('page_heading', 'Tambah Aparatur')
@section('content')
    <div class="aparatur-page mx-auto max-w-3xl space-y-5">
        <header class="aparatur-page-header flex items-center justify-between gap-4">
            <div><p class="text-xs font-bold uppercase tracking-[0.14em]">Pemerintahan</p><h1 class="mt-1 text-3xl font-bold tracking-tight">Tambah Aparatur</h1></div>
            <a href="{{ route('aparatur.index') }}" class="text-sm font-bold text-[#8d563a] hover:text-[#704329]">Kembali</a>
        </header>
        <form action="{{ route('aparatur.store') }}" method="POST" enctype="multipart/form-data" class="aparatur-card space-y-5 p-6">
            @csrf
            @include('aparatur._form')
            <div class="flex justify-end"><button class="aparatur-primary-action rounded-xl px-4 py-2.5 text-sm font-bold">Simpan Aparatur</button></div>
        </form>
    </div>
@endsection
