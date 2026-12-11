@extends('layouts.admin')

@section('title', 'Detail Jabatan')
@section('page_heading', 'Detail Jabatan')
@section('content')
    @php
        $canManageJabatan = in_array(auth()->user()?->role?->name, ['SUPER ADMIN', 'ADMIN'], true);
    @endphp

    <div class="space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Detail Jabatan</h1>
                <p class="mt-1 text-sm text-slate-500">Informasi jabatan dan hierarki organisasi.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('jabatan.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M16 10H4m0 0 5-5m-5 5 5 5"/></svg>
                    Kembali
                </a>
                @if ($canManageJabatan)
                    <a href="{{ route('jabatan.edit', $jabatan) }}" class="inline-flex items-center gap-2 rounded-xl border border-amber-300 bg-amber-50 px-4 py-2.5 text-sm font-semibold text-amber-800 shadow-sm hover:bg-amber-100">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m12.5 4.5 3 3M4 16l3.5-.7L16 6.8 13.2 4 4.7 12.5 4 16Z"/></svg>
                        Edit
                    </a>
                    <form action="{{ route('jabatan.destroy', $jabatan) }}" method="POST" data-confirm="Hapus jabatan ini? Aparatur yang memakai jabatan ini perlu diperbarui.">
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

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 bg-slate-50/80 px-6 py-5">
                <h2 class="font-bold text-slate-800">Informasi Jabatan</h2>
            </div>
            <dl class="grid gap-x-8 gap-y-7 p-6 sm:grid-cols-2 sm:p-8">
                <div>
                    <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Nama Jabatan</dt>
                    <dd class="mt-2 font-semibold text-slate-800">{{ $jabatan->nama }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Atasan</dt>
                    <dd class="mt-2 font-semibold text-slate-800">{{ $jabatan->parent?->nama ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Urutan</dt>
                    <dd class="mt-2 font-semibold text-slate-800">{{ $jabatan->urutan }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Status</dt>
                    <dd class="mt-2"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $jabatan->status_aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $jabatan->status_aktif ? 'Aktif' : 'Nonaktif' }}</span></dd>
                </div>
                <div>
                    <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Jumlah Aparatur</dt>
                    <dd class="mt-2 font-semibold text-slate-800">{{ $jabatan->aparatur->count() }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-bold uppercase tracking-wide text-slate-500">Jumlah Jabatan Turunan</dt>
                    <dd class="mt-2 font-semibold text-slate-800">{{ $jabatan->children->count() }}</dd>
                </div>
            </dl>
        </section>
    </div>
@endsection
