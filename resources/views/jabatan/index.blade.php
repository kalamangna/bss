@extends('layouts.admin')

@section('title', 'Jabatan')
@section('page_heading', 'Jabatan')
@section('content')
    <div class="jabatan-page space-y-5">
        <header class="jabatan-page__header flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="mt-1 text-3xl font-bold tracking-tight">Jabatan</h1>
                <p class="mt-1 text-sm">Kelola susunan jabatan dan hierarki organisasi Kelurahan Bongki.</p>
            </div>
            @if (in_array(auth()->user()?->role?->name, ['SUPER ADMIN', 'ADMIN'], true))
                <a href="{{ route('jabatan.create') }}" class="jabatan-add-button inline-flex shrink-0 items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M10 4v12M4 10h12"/></svg>
                    Tambah Jabatan
                </a>
            @endif
        </header>

        <section class="jabatan-card overflow-hidden">
            <div class="jabatan-list-heading flex items-center gap-3 px-5 py-5 sm:px-6">
                <span class="jabatan-heading-icon" aria-hidden="true">
                    <svg viewBox="0 0 20 20"><path d="M10 3v4M5 7h10M5 7v4M15 7v4M5 11h10M5 11v5M10 11v5M15 11v5"/><circle cx="10" cy="4" r="1"/></svg>
                </span>
                <div>
                    <h2 class="text-lg font-bold">Daftar Jabatan</h2>
                    <p class="mt-1 text-sm">{{ $jabatans->count() }} jabatan ditampilkan.</p>
                </div>
            </div>
            <div class="w-full overflow-x-auto">
                <table class="w-full table-fixed text-sm">
                    <thead class="text-center text-xs font-bold uppercase tracking-wide">
                        <tr><th class="px-5 py-4">No.</th><th class="px-5 py-4">Jabatan</th><th class="px-5 py-4">Atasan</th><th class="px-5 py-4">Urutan</th><th class="px-5 py-4">Status</th><th class="px-5 py-4">Aparatur</th><th class="px-5 py-4">Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($jabatans as $jabatan)
                            <tr>
                                <td class="px-3 py-4 text-center">{{ $loop->iteration }}</td>
                                <td class="break-words px-3 py-4 text-center font-semibold sm:px-5">{{ $jabatan->nama }}</td>
                                <td class="break-words px-3 py-4 text-center sm:px-5">{{ $jabatan->parent?->nama ?? '—' }}</td>
                                <td class="px-5 py-4 text-center">{{ $jabatan->urutan }}</td>
                                <td class="px-5 py-4 text-center"><span class="jabatan-status {{ $jabatan->status_aktif ? 'jabatan-status--active' : 'jabatan-status--inactive' }}">{{ $jabatan->status_aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td class="px-5 py-4 text-center">{{ $jabatan->aparatur->count() }}</td>
                                <td class="px-5 py-4 text-center">
                                    <a href="{{ route('jabatan.show', $jabatan) }}" aria-label="Lihat {{ $jabatan->nama }}" title="Lihat detail" class="jabatan-detail-link inline-flex h-9 w-9 items-center justify-center rounded-xl">
                                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M2.5 10s2.7-5 7.5-5 7.5 5 7.5 5-2.7 5-7.5 5-7.5-5-7.5-5Z"/><circle cx="10" cy="10" r="2"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-5 py-10 text-center">Belum ada data jabatan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
    <style>
        .jabatan-page {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            margin: -0.5rem;
            padding: clamp(1rem, 2.2vw, 2rem);
            border: 1px solid rgba(255, 255, 255, 0.62);
            border-radius: 1.5rem;
            background: rgba(235, 225, 210, 0.22);
        }

        .jabatan-page::before {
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

        .jabatan-page__header {
            padding: 1.1rem 1.25rem;
            border: 1px solid rgba(255, 255, 255, 0.74);
            border-radius: 1.1rem;
            background: rgba(255, 250, 243, 0.57);
            box-shadow: 0 10px 28px rgba(67, 48, 31, 0.08);
            backdrop-filter: blur(18px) saturate(125%);
        }

        .jabatan-page__header p:first-child { color: #a45e37; }
        .jabatan-page__header h1 { color: #293d45; }
        .jabatan-page__header p:last-child { color: #59696d; }

        .jabatan-card {
            border: 1px solid rgba(255, 255, 255, 0.76);
            border-radius: 1rem;
            background: rgba(255, 252, 247, 0.72);
            box-shadow: 0 12px 30px rgba(67, 48, 31, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(18px) saturate(130%);
            -webkit-backdrop-filter: blur(18px) saturate(130%);
        }

        .jabatan-card h2 { color: #293d45; }
        .jabatan-card p { color: #59696d; }

        .jabatan-heading-icon {
            display: grid;
            width: 2.6rem;
            height: 2.6rem;
            flex: 0 0 auto;
            place-items: center;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.68);
            color: #a45e37;
        }

        .jabatan-heading-icon svg {
            width: 1.3rem;
            height: 1.3rem;
            fill: none;
            stroke: currentColor;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-width: 1.7;
        }

        .jabatan-list-heading { border-bottom: 1px solid rgba(121, 104, 85, 0.16); }
        .jabatan-page table { width: 100%; table-layout: fixed; }
        .jabatan-page th,
        .jabatan-page td { padding-left: 0.75rem; padding-right: 0.75rem; }
        .jabatan-page thead th { background: rgba(239, 232, 220, 0.58); color: #697779; }
        .jabatan-page tbody td { background: transparent; color: #34494d; }
        .jabatan-page tbody tr { border-bottom: 1px solid rgba(121, 104, 85, 0.14); transition: background-color 180ms ease; }
        .jabatan-page tbody tr:last-child { border-bottom: 0; }
        .jabatan-page tbody tr:hover { background: rgba(255, 255, 255, 0.36); }

        .jabatan-status {
            display: inline-flex;
            align-items: center;
            border-radius: 9999px;
            padding: 0.3rem 0.65rem;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .jabatan-status--active { background: rgba(79, 129, 120, 0.14); color: #367366; }
        .jabatan-status--inactive { background: rgba(121, 104, 85, 0.12); color: #6b7474; }

        .jabatan-detail-link {
            border: 1px solid rgba(82, 123, 145, 0.2);
            background: rgba(82, 123, 145, 0.1);
            color: #527b91;
            transition: background-color 180ms ease, color 180ms ease;
        }

        .jabatan-detail-link:hover { background: rgba(82, 123, 145, 0.2); color: #314c5b; }

        .jabatan-add-button {
            border: 1px solid #a45e37;
            background: #a45e37;
            color: #fff;
            box-shadow: 0 6px 18px rgba(67, 48, 31, 0.14);
            transition: background-color 180ms ease, border-color 180ms ease, transform 180ms ease;
        }

        .jabatan-add-button:hover { transform: translateY(-1px); border-color: #874b2d; background: #874b2d; }

        body.dark-mode .jabatan-page {
            border-color: rgba(71, 85, 105, 0.45);
            background: rgba(2, 6, 23, 0.28);
        }

        body.dark-mode .jabatan-page::before {
            background:
                linear-gradient(115deg, rgba(2, 6, 23, 0.9), rgba(15, 23, 42, 0.84) 52%, rgba(17, 24, 39, 0.9)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
        }

        body.dark-mode .jabatan-page__header,
        body.dark-mode .jabatan-card {
            border-color: rgba(71, 85, 105, 0.58);
            background: rgba(17, 24, 39, 0.82);
        }

        body.dark-mode .jabatan-page__header p:first-child,
        body.dark-mode .jabatan-page__header h1,
        body.dark-mode .jabatan-page__header p:last-child,
        body.dark-mode .jabatan-card h2,
        body.dark-mode .jabatan-card p,
        body.dark-mode .jabatan-page tbody td {
            color: #e2e8f0 !important;
        }

        body.dark-mode .jabatan-heading-icon {
            background: rgba(164, 94, 55, 0.2);
            color: #f0b18b;
        }

        body.dark-mode .jabatan-list-heading { border-color: #334155; }
        body.dark-mode .jabatan-page tbody td { background: transparent !important; }
        body.dark-mode .jabatan-page thead th { background: rgba(30, 41, 59, 0.9); color: #cbd5e1; }
        body.dark-mode .jabatan-page tbody td { background: transparent !important; }
        body.dark-mode .jabatan-page tbody tr { border-color: #24334d; }
        body.dark-mode .jabatan-page tbody tr:hover { background: rgba(51, 65, 85, 0.48); }
        body.dark-mode .jabatan-status--active { background: rgba(16, 185, 129, 0.16); color: #6ee7b7; }
        body.dark-mode .jabatan-status--inactive { background: rgba(148, 163, 184, 0.14); color: #cbd5e1; }
        body.dark-mode .jabatan-detail-link { border-color: rgba(125, 211, 252, 0.2); background: rgba(125, 211, 252, 0.1); color: #7dd3fc; }
        body.dark-mode .jabatan-detail-link:hover { background: rgba(125, 211, 252, 0.2); color: #e0f2fe; }
        body.dark-mode .jabatan-add-button { border-color: #875438; background: #875438; color: #fff; }

        @media (prefers-reduced-motion: reduce) {
            .jabatan-page tbody tr,
            .jabatan-detail-link,
            .jabatan-add-button { transition: none; }
        }
    </style>
@endsection
