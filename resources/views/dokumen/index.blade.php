@extends('layouts.admin')

@section('title', 'Arsip Dokumen')
@section('page_heading', 'Arsip Dokumen')

@section('content')
    <div class="admin-glass-page">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-emerald-700">Dokumen &amp; Histori</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#17365d]">Arsip Dokumen Kelurahan</h1>
                <p class="mt-1 text-sm text-slate-500">Simpan dan kelola arsip digital dokumen resmi Kelurahan Bongki.</p>
            </div>
        </header>

        @if (session('success'))
            <p role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">{{ session('success') }}</p>
        @endif

        <section class="grid items-start gap-6 {{ auth()->user()?->role?->hasPermission('domain.manage') ? 'xl:grid-cols-[minmax(18rem,0.8fr)_minmax(0,1.8fr)]' : '' }}">
            @if (auth()->user()?->role?->hasPermission('domain.manage'))
            <form action="{{ route('dokumen.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm ring-1 ring-emerald-950/5 sm:p-6">
                @csrf
                <div>
                    <h3 class="text-lg font-bold text-[#17365d]">Unggah arsip</h3>
                    <p class="mt-1 text-sm text-slate-500">PDF, Word, Excel, JPG, atau PNG. Maksimal 20 MB.</p>
                </div>

                <label class="block text-sm font-medium text-slate-700">
                    Judul dokumen
                    <input name="judul" value="{{ old('judul') }}" required maxlength="255" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 focus:border-emerald-600 focus:ring-emerald-600">
                    @error('judul')<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror
                </label>

                <label class="block text-sm font-medium text-slate-700">
                    Jenis dokumen
                    <input name="jenis" value="{{ old('jenis') }}" required maxlength="100" placeholder="Contoh: Surat Keputusan (SK)" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 focus:border-emerald-600 focus:ring-emerald-600">
                    @error('jenis')<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror
                </label>

                <label class="block text-sm font-medium text-slate-700">
                    Nomor dokumen <span class="font-normal text-slate-400">(opsional)</span>
                    <input name="nomor" value="{{ old('nomor') }}" maxlength="100" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 focus:border-emerald-600 focus:ring-emerald-600">
                    @error('nomor')<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror
                </label>

                <label class="block text-sm font-medium text-slate-700">
                    Tahun
                    <input type="number" name="tahun" value="{{ old('tahun', now()->year) }}" required min="1900" max="{{ now()->year }}" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 focus:border-emerald-600 focus:ring-emerald-600">
                    @error('tahun')<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror
                </label>

                <label class="block text-sm font-medium text-slate-700">
                    File dokumen
                    <input type="file" name="file" required accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-emerald-800">
                    @error('file')<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror
                </label>

                <button type="submit" class="w-full rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2">
                    Unggah arsip
                </button>
            </form>
            @endif

        <section class="min-w-0 overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-sm ring-1 ring-emerald-950/5">
            <div class="border-b border-emerald-100 px-5 py-4">
                <h3 class="text-lg font-bold text-[#17365d]">Daftar arsip</h3>
                <p class="mt-1 text-sm text-slate-500">{{ $arsip->total() }} arsip ditemukan.</p>
            </div>

            <form action="{{ route('dokumen.index') }}" method="GET" class="archive-filter-toolbar grid gap-3 border-b border-emerald-100 p-4 sm:grid-cols-2 xl:grid-cols-4">
                <label class="archive-filter-label archive-filter-label--pink block text-center text-xs font-bold">
                    <span class="archive-filter-label__title">Judul</span>
                    <input name="judul" value="{{ $filters['judul'] ?? '' }}" placeholder="Cari judul..." class="mt-1 block w-full rounded-lg border px-3 py-2 text-center text-sm font-normal focus:border-emerald-600 focus:ring-emerald-600">
                </label>
                <label class="archive-filter-label archive-filter-label--blue block text-center text-xs font-bold">
                    <span class="archive-filter-label__title">Jenis</span>
                    <select name="jenis" class="mt-1 block w-full rounded-lg border px-3 py-2 text-center text-sm font-normal focus:border-emerald-600 focus:ring-emerald-600">
                        <option value="">Semua jenis</option>
                        @foreach ($jenisArsip as $jenis)
                            <option value="{{ $jenis }}" @selected(($filters['jenis'] ?? '') === $jenis)>{{ $jenis }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="archive-filter-label archive-filter-label--violet block text-center text-xs font-bold">
                    <span class="archive-filter-label__title">Nomor</span>
                    <input name="nomor" value="{{ $filters['nomor'] ?? '' }}" placeholder="Cari nomor..." class="mt-1 block w-full rounded-lg border px-3 py-2 text-center text-sm font-normal focus:border-emerald-600 focus:ring-emerald-600">
                </label>
                <label class="archive-filter-label archive-filter-label--orange block text-center text-xs font-bold">
                    <span class="archive-filter-label__title">Tahun</span>
                    <input type="number" name="tahun" value="{{ $filters['tahun'] ?? '' }}" min="1900" max="{{ now()->year }}" placeholder="Semua tahun" class="mt-1 block w-full rounded-lg border px-3 py-2 text-center text-sm font-normal focus:border-emerald-600 focus:ring-emerald-600">
                </label>
                <div class="flex gap-2 sm:col-span-2 xl:col-span-4">
                    <button type="submit" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm font-bold text-emerald-800 shadow-sm transition hover:bg-emerald-100">Terapkan filter</button>
                    <a href="{{ route('dokumen.index') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Reset</a>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="min-w-full text-center text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3 text-center">No.</th>
                            <th class="px-5 py-3 text-center">Arsip</th>
                            <th class="px-5 py-3 text-center">Jenis</th>
                            <th class="px-5 py-3 text-center">Nomor / Tahun</th>
                            <th class="px-5 py-3 text-center">File</th>
                            <th class="px-5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($arsip as $item)
                            <tr>
                                <td class="whitespace-nowrap px-5 py-4 text-center text-slate-500">{{ $arsip->firstItem() + $loop->index }}</td>
                                <td class="px-5 py-4 text-center">
                                    <p class="font-semibold text-[#17365d]">{{ $item->judul }}</p>
                                    <p class="mt-1 text-xs text-slate-500">Diunggah {{ $item->created_at?->format('d/m/Y') ?? '-' }}{{ $item->uploader ? ' oleh '.$item->uploader->name : '' }}</p>
                                </td>
                                <td class="px-5 py-4 text-center text-slate-700">{{ $item->jenis }}</td>
                                <td class="px-5 py-4 text-center text-slate-700">{{ $item->nomor ?: '-' }}<span class="block text-xs text-slate-500">{{ $item->tahun }}</span></td>
                                <td class="px-5 py-4 text-center text-slate-700">
                                    <span class="mx-auto block max-w-48 truncate" title="{{ $item->nama_file }}">{{ $item->nama_file }}</span>
                                    <span class="text-xs text-slate-500">{{ number_format($item->ukuran_file / 1024, 0) }} KB</span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex justify-center gap-2 whitespace-nowrap">
                                        @if ($item->canPreview())
                                            <a href="{{ route('dokumen.preview', $item) }}" target="_blank" rel="noopener noreferrer" title="Lihat/pratinjau {{ $item->judul }}" aria-label="Lihat/pratinjau {{ $item->judul }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-sky-50 text-sky-700 transition hover:bg-sky-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                            </a>
                                        @endif
                                        <a href="{{ route('dokumen.download', $item) }}" title="Unduh {{ $item->judul }}" aria-label="Unduh {{ $item->judul }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 transition hover:bg-emerald-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-600">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4"/><path d="M5 17v3h14v-3"/></svg>
                                        </a>
                                        @if (auth()->user()?->role?->hasPermission('domain.manage'))
                                            <form action="{{ route('dokumen.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus arsip beserta file-nya? Tindakan ini tidak dapat dibatalkan.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Hapus {{ $item->judul }}" aria-label="Hapus {{ $item->judul }}" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-rose-200 bg-rose-50 text-rose-700 transition hover:bg-rose-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rose-600">
                                                    <svg class="block h-[18px] w-[18px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2m3 0-1 14H6L5 6"/><path d="M10 11v5m4-5v5"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-slate-500">
                                    Belum ada arsip yang sesuai. Unggah dokumen atau sesuaikan filter pencarian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($arsip->hasPages())
                <div class="border-t border-slate-100 px-5 py-4">{{ $arsip->links() }}</div>
            @endif
        </section>
        </section>
    </div>
    <style>
        .archive-filter-toolbar {
            background: linear-gradient(100deg, #effbf6 0%, #f1f7ff 58%, #f6f3ff 100%);
        }

        .archive-filter-label {
            --filter-color: #078f83;
            --filter-tint: #effbf6;
            --filter-border: #b9ead4;
            min-height: 5.1rem;
            padding: 0.7rem;
            border: 1px solid var(--filter-border);
            border-radius: 0.8rem;
            background: var(--filter-tint);
            color: #334155;
        }

        .archive-filter-label--blue {
            --filter-color: #2878d0;
            --filter-tint: #f1f7ff;
            --filter-border: #c8def8;
        }

        .archive-filter-label--violet {
            --filter-color: #7458cf;
            --filter-tint: #f6f3ff;
            --filter-border: #ddd4fb;
        }

        .archive-filter-label--orange {
            --filter-color: #d97706;
            --filter-tint: #fff8ed;
            --filter-border: #f6d9ae;
        }

        .archive-filter-label--pink {
            --filter-color: #d34b83;
            --filter-tint: #fff3f7;
            --filter-border: #f5d0df;
        }

        .archive-filter-label__title {
            color: var(--filter-color);
        }

        .archive-filter-label input,
        .archive-filter-label select {
            border-color: var(--filter-border);
            background-color: #fff;
        }

        body.dark-mode.complaint-layout main .admin-glass-page .archive-filter-toolbar {
            border-color: #334155;
            background: #1e293b;
        }

        body.dark-mode.complaint-layout main .admin-glass-page .archive-filter-label {
            --filter-tint: #13253d;
            --filter-border: #294665;
            border-color: #294665;
            background: #13253d;
            color: #cbd5e1 !important;
        }

        body.dark-mode.complaint-layout main .admin-glass-page .archive-filter-label__title {
            color: var(--filter-color) !important;
        }

        body.dark-mode.complaint-layout main .admin-glass-page .archive-filter-label input,
        body.dark-mode.complaint-layout main .admin-glass-page .archive-filter-label select {
            border-color: #475569 !important;
            background: #1e293b !important;
            color: #f8fafc !important;
        }

        body.dark-mode.complaint-layout main .admin-glass-page .archive-filter-label input::placeholder {
            color: #94a3b8 !important;
        }

        body.dark-mode.complaint-layout main .admin-glass-page .archive-filter-toolbar button {
            border-color: #0f766e;
            background: #123c35;
            color: #a7f3d0;
        }

        body.dark-mode.complaint-layout main .admin-glass-page .archive-filter-toolbar button:hover {
            background: #115e59;
        }

        body.dark-mode.complaint-layout main .admin-glass-page .archive-filter-toolbar a {
            border-color: #475569;
            background: #1e293b;
            color: #cbd5e1;
        }

        body.dark-mode.complaint-layout main .admin-glass-page .archive-filter-toolbar a:hover {
            background: #334155;
        }
    </style>
@endsection
