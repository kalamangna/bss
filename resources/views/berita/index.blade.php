@extends('layouts.admin')

@section('title', 'Data Berita')
@section('page_heading', 'Data Berita')
@section('content')
    <div class="admin-glass-page">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#17365d]">Data Berita</h1>
                <p class="mt-1 text-sm text-slate-500">Kelola informasi dan berita publik Kelurahan Bongki.</p>
            </div>
            <a href="{{ route('admin.berita.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700">
                <span aria-hidden="true">+</span> Tambah Berita
            </a>
        </header>



        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-center">No.</th>
                            <th class="px-4 py-3 text-center">Gambar</th>
                            <th class="px-4 py-3 text-center">Informasi Berita</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center">Tanggal Publish</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($beritas as $berita)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-3 text-center text-slate-500">{{ $beritas->firstItem() + $loop->index }}</td>
                                <td class="px-4 py-3">
                                    @if ($berita->fotos->isNotEmpty() || $berita->gambar)
                                        <img src="{{ asset('storage/'.ltrim($berita->fotos->first()?->path_file ?? $berita->gambar, '/')) }}" alt="Gambar {{ $berita->judul }}" class="mx-auto h-14 w-20 rounded-lg border border-slate-200 object-cover">
                                    @else
                                        <span class="block text-center text-xs text-slate-400">Tidak ada gambar</span>
                                    @endif
                                </td>
                                <td class="min-w-64 px-4 py-3 text-center">
                                    <p class="font-semibold text-slate-800">{{ $berita->judul }}</p>
                                    <p class="mx-auto mt-1 max-w-xl text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($berita->isi, 120) }}</p>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-center">
                                    <span @class([
                                        'rounded-full px-2.5 py-1 text-xs font-bold',
                                        'bg-emerald-100 text-emerald-800' => $berita->status === 'publish',
                                        'bg-slate-100 text-slate-600' => $berita->status === 'draft',
                                    ])>{{ $berita->status === 'publish' ? 'Publish' : 'Draft' }}</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-center text-xs text-slate-600">
                                    {{ $berita->tanggal_publish?->locale('id')->translatedFormat('d M Y') ?? '—' }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('admin.berita.show', $berita) }}" title="Lihat" aria-label="Lihat {{ $berita->judul }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-sky-50 text-sky-700 hover:bg-sky-100">
                                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M2.5 10s2.7-5 7.5-5 7.5 5 7.5 5-2.7 5-7.5 5-7.5-5-7.5-5Z"/><circle cx="10" cy="10" r="2"/></svg>
                                        </a>
                                        <a href="{{ route('admin.berita.edit', $berita) }}" title="Edit" aria-label="Edit {{ $berita->judul }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100">
                                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="m12 4 4 4M3 17l3.5-.7L16 6.8 13.2 4 4.7 12.5 4 16Z"/></svg>
                                        </a>
                                        <form action="{{ route('admin.berita.destroy', $berita) }}" method="POST" data-confirm="Hapus berita ini? Foto berita ikut terhapus.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus" aria-label="Hapus {{ $berita->judul }}" class="galeri-action-delete inline-flex h-8 w-8 items-center justify-center rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100">
                                                <svg class="block h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M5.5 7l1 13h11l1-13M9 7V4h6v3"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-12 text-center text-sm text-slate-500">Belum ada berita.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($beritas->hasPages())
                <div class="border-t border-slate-100 px-4 py-3">{{ $beritas->links() }}</div>
            @endif
        </section>
    </div>
@endsection
