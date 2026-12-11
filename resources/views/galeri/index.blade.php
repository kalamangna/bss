@extends('layouts.admin')

@section('title', 'Data Galeri')
@section('page_heading', 'Data Galeri')
@section('content')
    <div class="admin-glass-page">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#17365d]">Data Galeri</h1>
                <p class="mt-1 text-sm text-slate-500">Kelola dokumentasi kegiatan Kelurahan Bongki.</p>
            </div>
            <a href="{{ route('admin.galeri.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700">
                <span aria-hidden="true">+</span> Tambah Galeri
            </a>
        </header>

        @if (session('success'))
            <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
        @endif

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-center">No.</th>
                            <th class="px-4 py-3 text-center">Foto</th>
                            <th class="px-4 py-3 text-center">Informasi Dokumentasi</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center">Dibuat pada</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($galeris as $galeri)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-3 text-center text-slate-500">{{ $galeris->firstItem() + $loop->index }}</td>
                                <td class="px-4 py-3">
                                    @if ($galeri->fotos->isNotEmpty())
                                        <div class="flex -space-x-2 justify-center">
                                            @foreach ($galeri->fotos->take(3) as $foto)
                                                <img src="{{ asset('storage/'.ltrim($foto->path_file, '/')) }}" alt="Foto {{ $galeri->judul }} {{ $loop->iteration }}" class="h-14 w-16 rounded-lg border-2 border-white object-cover">
                                            @endforeach
                                        </div>
                                    @else
                                        <img src="{{ asset('storage/'.ltrim($galeri->gambar, '/')) }}" alt="Foto {{ $galeri->judul }}" class="h-14 w-20 rounded-lg border border-slate-200 object-cover">
                                    @endif
                                </td>
                                <td class="min-w-64 px-4 py-3 text-center">
                                    <p class="font-semibold text-slate-800">{{ $galeri->judul }}</p>
                                    <p class="mt-1 max-w-xl text-xs text-slate-500">{{ $galeri->deskripsi ? \Illuminate\Support\Str::limit($galeri->deskripsi, 120) : 'Tidak ada deskripsi' }}</p>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-center">
                                    <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $galeri->status === 'aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ ucfirst($galeri->status) }}</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-center text-xs text-slate-600">{{ $galeri->created_at->locale('id')->translatedFormat('d M Y') }}</td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <a href="{{ route('admin.galeri.show', $galeri) }}" title="Lihat" aria-label="Lihat {{ $galeri->judul }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-sky-50 text-sky-700 hover:bg-sky-100">
                                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M2.5 10s2.7-5 7.5-5 7.5 5 7.5 5-2.7 5-7.5 5-7.5-5-7.5-5Z"/><circle cx="10" cy="10" r="2"/></svg>
                                        </a>
                                        <a href="{{ route('admin.galeri.edit', $galeri) }}" title="Edit" aria-label="Edit {{ $galeri->judul }}" class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-700 hover:bg-amber-100">
                                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="m12 4 4 4M3 17l3.5-.7L16 6.8 13.2 4 4.7 12.5 4 16Z"/></svg>
                                        </a>
                                        <form action="{{ route('admin.galeri.destroy', $galeri) }}" method="POST" data-confirm="Hapus dokumentasi ini? Foto di dalamnya ikut terhapus.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus" aria-label="Hapus {{ $galeri->judul }}" class="galeri-action-delete inline-flex h-8 w-8 items-center justify-center rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100">
                                                <svg class="block h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M5.5 7l1 13h11l1-13M9 7V4h6v3"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-12 text-center text-sm text-slate-500">Belum ada dokumentasi galeri.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($galeris->hasPages())
                <div class="border-t border-slate-100 px-4 py-3">{{ $galeris->links() }}</div>
            @endif
        </section>
    </div>
@endsection
