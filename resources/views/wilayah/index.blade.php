@extends('layouts.admin')

@section('title', 'Wilayah')
@section('page_heading', 'Master Wilayah')
@section('content')
    <div class="wilayah-page space-y-5">
        <header class="wilayah-page__header">
            <h1 class="mt-1 text-3xl font-bold tracking-tight leading-tight">Master Wilayah</h1>
            <p class="mt-1 text-sm">Kelola referensi lingkungan, RW, dan RT Kelurahan Bongki.</p>
        </header>

        @if ($errors->any())
            <div class="wilayah-error border-l-4 border-red-600 bg-red-50 px-4 py-3 text-red-800">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="grid items-start gap-5 xl:grid-cols-[minmax(18rem,0.8fr)_minmax(0,1.7fr)]">
            <form action="{{ route('wilayah.store') }}" method="POST" class="wilayah-card wilayah-form space-y-5 p-5 sm:p-6">
                @csrf
                <div>
                    <div class="flex items-center gap-3">
                        <span class="wilayah-heading-icon" aria-hidden="true">
                            <svg viewBox="0 0 20 20"><path d="M10 17s6-4.5 6-9a6 6 0 1 0-12 0c0 4.5 6 9 6 9Z"/><circle cx="10" cy="8" r="2"/></svg>
                        </span>
                        <div>
                            <h2 class="text-lg font-bold">Tambah wilayah</h2>
                            <p class="mt-1 text-sm">Isi satu kombinasi kode wilayah dan RT/RW.</p>
                        </div>
                    </div>
                </div>

                <label class="block text-sm font-medium">
                    Kode wilayah
                    <input name="kode_wilayah" value="{{ old('kode_wilayah') }}" required class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                </label>
                <label class="block text-sm font-medium">
                    Lingkungan
                    <input name="lingkungan" value="{{ old('lingkungan') }}" placeholder="Contoh: Lingkungan Paruntu" required class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                </label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="block text-sm font-medium">
                        RW
                        <input name="rw" value="{{ old('rw') }}" required class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                    </label>
                    <label class="block text-sm font-medium">
                        RT
                        <input name="rt" value="{{ old('rt') }}" required class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                    </label>
                </div>
                <label class="flex items-center gap-3 text-sm font-medium">
                    <input type="checkbox" name="status_aktif" value="1" checked class="border-slate-300 text-amber-600 focus:ring-amber-600">
                    Status aktif
                </label>
                <button type="submit" class="wilayah-submit relative top-2 w-full px-4 py-2.5 text-sm font-semibold">Simpan wilayah</button>
            </form>

            <section class="wilayah-card flex min-w-0 flex-col overflow-hidden">
                <div class="wilayah-list-heading flex shrink-0 items-center justify-between gap-4 px-5 py-5 sm:px-6">
                    <div class="flex items-center gap-3">
                        <span class="wilayah-heading-icon wilayah-heading-icon--list" aria-hidden="true">
                            <svg viewBox="0 0 20 20"><path d="M7 5h9M7 10h9M7 15h9"/><circle cx="4" cy="5" r=".7"/><circle cx="4" cy="10" r=".7"/><circle cx="4" cy="15" r=".7"/></svg>
                        </span>
                        <div>
                            <h2 class="text-lg font-bold">Daftar wilayah</h2>
                            <p class="mt-1 text-sm">{{ $wilayah->total() }} wilayah terdaftar.</p>
                        </div>
                    </div>
                    <span class="wilayah-count">{{ number_format($wilayah->total(), 0, ',', '.') }} data</span>
                </div>
                <div class="min-w-0 overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="text-xs uppercase tracking-wide">
                            <tr>
                                <th class="px-4 py-3 text-center">No.</th>
                                <th class="px-6 py-3 text-center">Kode</th>
                                <th class="px-6 py-3 text-center">Lingkungan</th>
                                <th class="px-6 py-3 text-center">RW</th>
                                <th class="px-6 py-3 text-center">RT</th>
                                <th class="px-6 py-3 text-center">Status</th>
                                <th class="w-28 px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($wilayah as $item)
                                <tr>
                                    <td class="whitespace-nowrap px-4 py-4 text-center">{{ $wilayah->firstItem() + $loop->index }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-center font-medium">{{ $item->kode_wilayah }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-center">{{ $item->lingkungan }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-center">{{ $item->rw }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-center">{{ $item->rt }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-center">
                                        <span class="wilayah-status {{ $item->status_aktif ? 'wilayah-status--active' : 'wilayah-status--inactive' }}">{{ $item->status_aktif ? 'Aktif' : 'Tidak aktif' }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-center">
                                        <div class="relative inline-flex items-center justify-center gap-2 text-left">
                                            <button type="button" class="edit-toggle inline-flex h-9 w-9 items-center justify-center rounded-lg" title="Edit wilayah" aria-label="Edit wilayah">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M12 20h9"/>
                                                    <path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5Z"/>
                                                </svg>
                                            </button>
                                            <form action="{{ route('wilayah.update', $item) }}" method="POST" class="edit-form fixed z-50 hidden max-h-[calc(100vh-2rem)] w-72 space-y-3 overflow-y-auto rounded-xl border border-slate-200 bg-white p-4 text-left shadow-xl ring-1 ring-slate-100">
                                                @csrf
                                                @method('PUT')
                                                <label class="block text-xs font-semibold text-slate-600">Kode wilayah
                                                    <input name="kode_wilayah" value="{{ $item->kode_wilayah }}" required class="mt-1 block w-full border-slate-300 px-2 py-1.5 text-sm">
                                                </label>
                                                <label class="block text-xs font-semibold text-slate-600">Lingkungan
                                                    <input name="lingkungan" value="{{ $item->lingkungan }}" required class="mt-1 block w-full border-slate-300 px-2 py-1.5 text-sm">
                                                </label>
                                                <div class="grid grid-cols-2 gap-2">
                                                    <label class="block text-xs font-semibold text-slate-600">RW
                                                        <input name="rw" value="{{ $item->rw }}" required class="mt-1 block w-full border-slate-300 px-2 py-1.5 text-sm">
                                                    </label>
                                                    <label class="block text-xs font-semibold text-slate-600">RT
                                                        <input name="rt" value="{{ $item->rt }}" required class="mt-1 block w-full border-slate-300 px-2 py-1.5 text-sm">
                                                    </label>
                                                </div>
                                                <label class="flex items-center gap-2 text-xs font-semibold text-slate-600">
                                                    <input type="checkbox" name="status_aktif" value="1" @checked($item->status_aktif)>
                                                    Status aktif
                                                </label>
                                                <button type="submit" class="edit-submit">Simpan</button>
                                            </form>
                                            <form action="{{ route('wilayah.destroy', $item) }}" method="POST" class="inline-block" data-confirm="Hapus wilayah ini? Data keluarga yang terhubung dapat kehilangan wilayahnya.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="delete-toggle inline-flex h-9 w-9 items-center justify-center rounded-lg" title="Hapus wilayah" aria-label="Hapus wilayah">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M4 7h16"/>
                                                        <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12"/>
                                                        <path d="M9 7V4h6v3"/>
                                                        <path d="M10 11v6M14 11v6"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-slate-500">Belum ada data wilayah.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($wilayah->hasPages())
                    <nav class="wilayah-pagination flex shrink-0 items-center justify-between gap-3 px-5 py-3 text-sm" aria-label="Navigasi halaman wilayah">
                        @if ($wilayah->onFirstPage())
                            <span class="cursor-not-allowed rounded-lg border border-slate-200 px-3 py-2 text-slate-400">Sebelumnya</span>
                        @else
                            <a href="{{ $wilayah->previousPageUrl() }}" class="rounded-lg border border-slate-300 px-3 py-2 font-semibold text-slate-700 hover:bg-slate-50">Sebelumnya</a>
                        @endif
                        <span class="text-slate-500">Halaman {{ $wilayah->currentPage() }} dari {{ $wilayah->lastPage() }}</span>
                        @if ($wilayah->hasMorePages())
                            <a href="{{ $wilayah->nextPageUrl() }}" class="rounded-lg border border-slate-300 px-3 py-2 font-semibold text-slate-700 hover:bg-slate-50">Berikutnya</a>
                        @else
                            <span class="cursor-not-allowed rounded-lg border border-slate-200 px-3 py-2 text-slate-400">Berikutnya</span>
                        @endif
                    </nav>
                @endif
            </section>
        </section>
    </div>

    <style>
        .wilayah-page {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            margin: -0.5rem;
            padding: clamp(1rem, 2.2vw, 2rem);
            border: 1px solid rgba(255, 255, 255, 0.62);
            border-radius: 1.5rem;
            background: rgba(235, 225, 210, 0.22);
        }

        .wilayah-page::before {
            position: absolute;
            z-index: -1;
            inset: 0;
            background:
                linear-gradient(115deg, rgba(247, 239, 226, 0.84), rgba(235, 226, 211, 0.68) 52%, rgba(245, 232, 214, 0.8)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
            content: '';
            filter: blur(2px);
            transform: scale(1.02);
        }

        .wilayah-page > .wilayah-page__header {
            padding: 1.1rem 1.25rem;
            border: 1px solid rgba(255, 255, 255, 0.74);
            border-radius: 1.1rem;
            background: rgba(255, 250, 243, 0.57);
            box-shadow: 0 10px 28px rgba(67, 48, 31, 0.08);
            backdrop-filter: blur(18px) saturate(125%);
        }

        .wilayah-page__header p:first-child {
            color: #a45e37;
        }

        .wilayah-page__header h1 {
            color: #293d45;
        }

        .wilayah-page__header p:last-child {
            color: #59696d;
        }

        .wilayah-card {
            border: 1px solid rgba(255, 255, 255, 0.76);
            border-radius: 1rem;
            background: rgba(255, 252, 247, 0.72);
            box-shadow: 0 12px 30px rgba(67, 48, 31, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(18px) saturate(130%);
            -webkit-backdrop-filter: blur(18px) saturate(130%);
        }

        .wilayah-card h2 {
            color: #293d45;
        }

        .wilayah-card p,
        .wilayah-card label {
            color: #59696d;
        }

        .wilayah-heading-icon {
            display: grid;
            width: 2.6rem;
            height: 2.6rem;
            flex: 0 0 auto;
            place-items: center;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.68);
            color: #a45e37;
        }

        .wilayah-heading-icon svg {
            width: 1.3rem;
            height: 1.3rem;
            fill: none;
            stroke: currentColor;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-width: 1.7;
        }

        .wilayah-count {
            flex: 0 0 auto;
            border: 1px solid rgba(164, 94, 55, 0.2);
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.55);
            padding: 0.4rem 0.7rem;
            color: #8d563a;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .wilayah-list-heading {
            border-bottom: 1px solid rgba(121, 104, 85, 0.16);
        }

        .wilayah-page table {
            min-width: 42rem;
        }

        .wilayah-page thead th {
            background: rgba(239, 232, 220, 0.58);
            color: #697779;
        }

        .wilayah-page tbody td {
            background: transparent;
            color: #34494d;
        }

        .wilayah-page tbody tr {
            transition: background-color 180ms ease;
        }

        .wilayah-page tbody tr:hover td {
            background: rgba(255, 255, 255, 0.36);
        }

        .wilayah-status {
            display: inline-flex;
            align-items: center;
            border-radius: 9999px;
            padding: 0.3rem 0.65rem;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .wilayah-status--active {
            background: rgba(79, 129, 120, 0.14);
            color: #367366;
        }

        .wilayah-status--inactive {
            background: rgba(121, 104, 85, 0.12);
            color: #6b7474;
        }

        .wilayah-page button.edit-toggle,
        .wilayah-page button.delete-toggle {
            width: 2.25rem;
            height: 2.25rem;
        }

        .wilayah-page button.edit-toggle svg,
        .wilayah-page button.delete-toggle svg {
            width: 1rem !important;
            height: 1rem !important;
            flex: 0 0 1rem;
            stroke-width: 1.8;
        }

        .wilayah-page .edit-toggle {
            border: 1px solid #86c99d;
            background: #e8f7ed;
            color: #176b3a;
        }

        .wilayah-page .edit-toggle:hover,
        .wilayah-page .edit-toggle:focus-visible {
            border-color: #176b3a;
            background: #176b3a;
            color: #fff;
        }

        .wilayah-page button.delete-toggle {
            border: 1px solid #f0a3a3;
            background: #fff0f0;
            color: #b42318;
        }

        .wilayah-page button.delete-toggle:hover,
        .wilayah-page button.delete-toggle:focus-visible {
            border-color: #b42318;
            background: #b42318;
            color: #fff;
        }

        .wilayah-submit {
            border: 1px solid #a45e37;
            border-radius: 0.75rem;
            background: #a45e37;
            color: #fff;
            box-shadow: 0 6px 18px rgba(67, 48, 31, 0.14);
        }

        .wilayah-page button.wilayah-submit {
            border-color: #a45e37;
            background: #a45e37;
            color: #fff;
        }

        .wilayah-page button.wilayah-submit:hover {
            border-color: #874b2d;
            background: #874b2d;
        }

        .wilayah-page input:focus {
            border-color: #a45e37 !important;
            box-shadow: 0 0 0 3px rgba(164, 94, 55, 0.14) !important;
        }

        .wilayah-pagination {
            border-top: 1px solid rgba(121, 104, 85, 0.16);
        }

        .wilayah-pagination a {
            border-color: rgba(121, 104, 85, 0.25);
            color: #59696d;
        }

        .wilayah-pagination a:hover {
            background: rgba(255, 255, 255, 0.62);
            color: #a45e37;
        }

        .wilayah-error {
            border-radius: 0.75rem;
        }

        body.dark-mode .wilayah-page {
            border-color: rgba(71, 85, 105, 0.45);
            background: rgba(2, 6, 23, 0.28);
        }

        body.dark-mode .wilayah-page::before {
            background:
                linear-gradient(115deg, rgba(2, 6, 23, 0.9), rgba(15, 23, 42, 0.84) 52%, rgba(17, 24, 39, 0.9)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
        }

        body.dark-mode .wilayah-page__header,
        body.dark-mode .wilayah-card {
            border-color: rgba(71, 85, 105, 0.58) !important;
            background: rgba(17, 24, 39, 0.82) !important;
            color: #e2e8f0 !important;
        }

        body.dark-mode .wilayah-page__header p:first-child,
        body.dark-mode .wilayah-page__header h1,
        body.dark-mode .wilayah-page__header p:last-child,
        body.dark-mode .wilayah-card h2,
        body.dark-mode .wilayah-card p,
        body.dark-mode .wilayah-card label {
            color: #e2e8f0 !important;
        }

        body.dark-mode .wilayah-heading-icon {
            background: rgba(164, 94, 55, 0.2);
            color: #f0b18b;
        }

        body.dark-mode .wilayah-count {
            border-color: rgba(240, 177, 139, 0.3);
            background: rgba(164, 94, 55, 0.16);
            color: #f0b18b;
        }

        body.dark-mode .wilayah-list-heading,
        body.dark-mode .wilayah-pagination {
            border-color: #334155 !important;
        }

        body.dark-mode .wilayah-page thead th {
            background: rgba(30, 41, 59, 0.9) !important;
            color: #cbd5e1 !important;
        }

        body.dark-mode .wilayah-page tbody td {
            background: transparent !important;
            color: #dbe5f1 !important;
        }

        body.dark-mode .wilayah-page tbody tr:hover td {
            background: rgba(51, 65, 85, 0.48) !important;
        }

        body.dark-mode .wilayah-status--active {
            background: rgba(16, 185, 129, 0.16);
            color: #6ee7b7;
        }

        body.dark-mode .wilayah-status--inactive {
            background: rgba(148, 163, 184, 0.14);
            color: #cbd5e1;
        }

        body.dark-mode main .wilayah-page .edit-toggle {
            border-color: #347d50;
            background: #163a25;
            color: #a7f3c0;
        }

        body.dark-mode main .wilayah-page .edit-toggle:hover,
        body.dark-mode main .wilayah-page .edit-toggle:focus-visible {
            border-color: #4ade80;
            background: #166534;
            color: #fff;
        }

        body.dark-mode main .wilayah-page button.delete-toggle {
            border-color: #854444;
            background: #3b2024;
            color: #fca5a5;
        }

        body.dark-mode main .wilayah-page button.delete-toggle:hover,
        body.dark-mode main .wilayah-page button.delete-toggle:focus-visible {
            border-color: #f87171;
            background: #991b1b;
            color: #fff;
        }

        body.dark-mode .wilayah-submit {
            border-color: #875438;
            background: #875438;
            color: #fff;
        }

        body.dark-mode .wilayah-pagination a {
            border-color: #475569;
            color: #cbd5e1;
        }

        body.dark-mode .wilayah-pagination a:hover {
            background: #1e293b !important;
            color: #f0b18b !important;
        }

        @media (prefers-reduced-motion: reduce) {
            .wilayah-page tbody tr {
                transition: none;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.edit-toggle').forEach(function (button) {
                const form = button.parentElement.querySelector('.edit-form');
                document.body.appendChild(form);

                function positionForm() {
                    const buttonRect = button.getBoundingClientRect();
                    const formWidth = form.offsetWidth;
                    const formHeight = form.offsetHeight;
                    const gap = 8;
                    const edge = 16;
                    const left = Math.min(buttonRect.right - formWidth, window.innerWidth - formWidth - edge);
                    const top = buttonRect.bottom + gap + formHeight <= window.innerHeight - edge
                        ? buttonRect.bottom + gap
                        : Math.max(edge, buttonRect.top - formHeight - gap);

                    form.style.left = `${Math.max(edge, left)}px`;
                    form.style.top = `${top}px`;
                }

                button.addEventListener('click', function () {
                    const isHidden = form.classList.contains('hidden');
                    document.querySelectorAll('.edit-form').forEach(function (otherForm) {
                        otherForm.classList.add('hidden');
                    });
                    form.classList.toggle('hidden', !isHidden);

                    if (isHidden) {
                        positionForm();
                    }
                });

                form.addEventListener('submit', function () {
                    form.classList.add('hidden');
                });

                window.addEventListener('resize', function () {
                    if (!form.classList.contains('hidden')) {
                        positionForm();
                    }
                });
            });

            document.addEventListener('click', function (event) {
                if (!event.target.closest('.edit-toggle') && !event.target.closest('.edit-form')) {
                    document.querySelectorAll('.edit-form').forEach(function (form) {
                        form.classList.add('hidden');
                    });
                }
            });
        });
    </script>
@endsection
