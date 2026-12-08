@extends('layouts.admin')

@section('title', 'Aparatur')
@section('page_heading', 'Aparatur')
@section('content')
    <div class="aparatur-page space-y-5">
        <header class="aparatur-page-header flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="mt-1 text-3xl font-bold tracking-tight">Aparatur Kelurahan</h1>
                <p class="mt-1 text-sm">Kelola data pejabat dan penempatan jabatan pada struktur organisasi.</p>
            </div>
            @if (in_array(auth()->user()?->role?->name, ['SUPER ADMIN', 'ADMIN'], true))
                <a href="{{ route('aparatur.create') }}" class="aparatur-primary-action inline-flex shrink-0 items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M10 4v12M4 10h12"/></svg>
                    Tambah Aparatur
                </a>
            @endif
        </header>

        <section class="aparatur-card overflow-hidden">
            <div class="flex items-center gap-3 border-b border-slate-200/50 px-5 py-5 sm:px-6">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-white/70 text-[#a45e37]" aria-hidden="true">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="7.5" cy="7" r="2.5"/><circle cx="13" cy="8" r="2"/><path d="M2.5 16c.3-2.8 2-4.2 5-4.2s4.7 1.4 5 4.2M12 12.3c2.5-.5 4.2.8 4.5 3.7"/></svg>
                </span>
                <div>
                    <h2 class="text-lg font-bold">Daftar Aparatur</h2>
                    <p class="mt-1 text-sm">{{ $aparatur->total() }} aparatur terdaftar.</p>
                </div>
            </div>
            <div class="overflow-x-auto">
            <table class="min-w-[760px] w-full divide-y divide-slate-200 text-sm">
                <thead class="text-center text-[11px] font-bold uppercase tracking-wide">
                    <tr><th class="px-4 py-3">Foto</th><th class="px-4 py-3">Nama Lengkap</th><th class="px-4 py-3">NIP</th><th class="px-4 py-3">Jabatan</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($aparatur as $pejabat)
                        <tr>
                            <td class="px-4 py-2.5 text-center">
                                @if ($pejabat->foto_path)
                                    <img src="{{ asset('storage/'.ltrim($pejabat->foto_path, '/')) }}" alt="Foto {{ $pejabat->nama_lengkap }}" class="mx-auto h-9 w-9 rounded-full border border-white/70 object-cover shadow-sm">
                                @else
                                    <span class="mx-auto flex h-9 w-9 items-center justify-center rounded-full bg-[#deeee5] text-xs font-bold text-[#4f8178]">{{ strtoupper(substr($pejabat->nama_lengkap, 0, 1)) }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-2.5 text-center text-[13px]">{{ $pejabat->nama_lengkap }}</td>
                            <td class="px-4 py-2.5 text-center text-[13px]">{{ $pejabat->nip ?: '–' }}</td>
                            <td class="px-4 py-2.5 text-center">{{ $pejabat->jabatan->nama }}</td>
                            <td class="px-4 py-2.5 text-center"><span class="aparatur-status {{ $pejabat->status_aktif ? 'aparatur-status--active' : 'aparatur-status--inactive' }}">{{ $pejabat->status_aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td class="px-4 py-2.5">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('aparatur.show', $pejabat) }}" aria-label="Lihat {{ $pejabat->nama_lengkap }}" title="Lihat detail" class="aparatur-detail-link inline-flex h-9 w-9 items-center justify-center rounded-xl">
                                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M2.5 10s2.7-5 7.5-5 7.5 5 7.5 5-2.7 5-7.5 5-7.5-5-7.5-5Z"/><circle cx="10" cy="10" r="2"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center">Belum ada data aparatur.</td></tr>
                    @endforelse
                </tbody>
            </table>
            </div>
            <div class="aparatur-pagination flex flex-col gap-3 border-t px-4 py-3 text-xs sm:flex-row sm:items-center sm:justify-between">
                <p>Menampilkan {{ $aparatur->firstItem() ?? 0 }} hingga {{ $aparatur->lastItem() ?? 0 }} dari {{ $aparatur->total() }} data</p>
                {{ $aparatur->onEachSide(1)->links() }}
            </div>
        </section>
    </div>
@endsection
