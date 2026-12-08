@php
    $wilayahMap = [];
    foreach ($wilayahOptions as $wilayah) {
        $wilayahMap[$wilayah->lingkungan][$wilayah->rw][] = $wilayah->rt;
    }
@endphp

@extends('layouts.admin')

@section('title', 'Keluarga')
@section('page_heading', 'Data Keluarga')
@section('content')
    <div class="family-page space-y-5">
        <header class="family-page__header flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="mt-1 text-3xl font-bold tracking-tight leading-tight">Daftar keluarga</h1>
                <p class="mt-1 text-sm">Cari dan kelola data keluarga berdasarkan wilayah.</p>
            </div>
            <a href="{{ route('keluarga.create') }}" class="family-add-button add-family-btn inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M10 4v12M4 10h12"/></svg>
                Tambah keluarga
            </a>
        </header>

        @if ($errors->any())
            <div class="family-error border-l-4 border-red-600 bg-red-50 px-4 py-3 text-red-800">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="family-card overflow-visible">
            <div class="family-card-heading flex flex-col gap-4 px-5 py-5 sm:px-6">
                <div class="flex items-center gap-3">
                    <span class="family-heading-icon" aria-hidden="true">
                        <svg viewBox="0 0 20 20"><circle cx="7.5" cy="7" r="2.5"/><circle cx="13" cy="8" r="2"/><path d="M2.5 16c.3-2.8 2-4.2 5-4.2s4.7 1.4 5 4.2M12 12.3c2.5-.5 4.2.8 4.5 3.7"/></svg>
                    </span>
                    <div>
                        <h2 class="text-lg font-bold">Daftar keluarga</h2>
                        <p class="mt-1 text-sm">{{ $keluarga->count() }} keluarga terdaftar.</p>
                    </div>
                </div>

                <form method="GET" action="{{ route('keluarga.index') }}" class="family-filters grid gap-3 xl:grid-cols-[minmax(0,1.2fr)_minmax(0,1fr)_minmax(0,0.7fr)_minmax(0,0.7fr)_auto] xl:items-end">
                    <label class="family-filter-label family-filter-label--pink block text-[12px] font-bold xl:text-center">
                        <span class="family-filter-label__title"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>Pencarian</span>
                        <input type="search" name="search" value="{{ $filters['search'] }}" placeholder="Cari No KK, nama, RT, RW, lingkungan" class="mt-1 block w-full rounded-lg border px-3 py-2 text-center text-sm font-normal">
                    </label>

                    <label class="family-filter-label family-filter-label--blue block text-[12px] font-bold xl:text-center">
                        <span class="family-filter-label__title"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16l-6.5 7.2V19l-3 1v-7.8L4 5Z"/></svg>Lingkungan</span>
                        <select id="filter-lingkungan" name="lingkungan" class="mt-1 block w-full rounded-lg border px-3 py-2 text-center text-sm font-normal">
                            <option value="">Semua lingkungan</option>
                            @foreach ($lingkunganOptions as $item)
                                <option value="{{ $item }}" @selected($filters['lingkungan'] === $item)>{{ $item }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="family-filter-label family-filter-label--violet block text-[12px] font-bold xl:text-center">
                        <span class="family-filter-label__title"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v14H4z"/><path d="M8 9h8M8 13h5"/></svg>RW</span>
                        <select id="filter-rw" name="rw" class="mt-1 block w-full rounded-lg border px-3 py-2 text-center text-sm font-normal">
                            <option value="">Semua RW</option>
                            @foreach ($rwOptions as $item)
                                <option value="{{ $item }}" @selected($filters['rw'] === $item)>{{ $item }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="family-filter-label family-filter-label--purple block text-[12px] font-bold xl:text-center">
                        <span class="family-filter-label__title"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v14H4z"/><path d="M8 9h8M8 13h5"/></svg>RT</span>
                        <select id="filter-rt" name="rt" class="mt-1 block w-full rounded-lg border px-3 py-2 text-center text-sm font-normal">
                            <option value="">Semua RT</option>
                            @foreach ($rtOptions as $item)
                                <option value="{{ $item }}" @selected($filters['rt'] === $item)>{{ $item }}</option>
                            @endforeach
                        </select>
                    </label>

                    <div class="family-filter-submit flex items-center justify-end xl:self-center">
                        <button type="submit" class="bss-filter-control">Cari</button>
                    </div>
                </form>
            </div>
            <div class="family-table-shell overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="text-[11px] font-bold uppercase tracking-[0.12em]">
                        <tr>
                            <th class="px-4 py-3 text-center">No.</th>
                            <th class="px-6 py-3 text-center">No. KK</th>
                            <th class="px-6 py-3 text-center">NIK</th>
                            <th class="px-6 py-3 text-center">Kepala keluarga</th>
                            <th class="px-6 py-3 text-center">Wilayah</th>
                            <th class="px-6 py-3 text-center">Anggota</th>
                            <th class="px-6 py-3 text-center">Status</th>
                            <th class="px-6 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($keluarga as $index => $item)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-4 text-center">{{ $index + 1 }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-center font-medium">{{ in_array(auth()->user()->role?->name, ['SUPER ADMIN', 'ADMIN'], true) ? $item->no_kk : substr($item->no_kk, 0, 4).'********'.substr($item->no_kk, -4) }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-center font-medium">{{ in_array(auth()->user()->role?->name, ['SUPER ADMIN', 'ADMIN'], true) ? ($item->nik_kepala_keluarga ?? '-') : (isset($item->nik_kepala_keluarga) ? substr($item->nik_kepala_keluarga, 0, 4).'********'.substr($item->nik_kepala_keluarga, -4) : '-') }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-center">{{ $item->nama_kepala_keluarga }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-center">{{ $item->wilayah?->lingkungan }} / RW {{ $item->wilayah?->rw }} / RT {{ $item->wilayah?->rt }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-center">{{ $item->anggota_count ?? $item->penduduk()->count() }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-center"><span class="family-status {{ $item->status_aktif ? 'family-status--active' : 'family-status--inactive' }}">{{ $item->status_aktif ? 'Aktif' : 'Tidak aktif' }}</span></td>
                                <td class="whitespace-nowrap px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('keluarga.show', $item) }}" class="detail-toggle inline-flex h-9 w-9 items-center justify-center rounded-lg" title="Lihat detail keluarga" aria-label="Lihat detail keluarga">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 17.99 18.75 12 18.75 2.25 12 2.25 12Zm9.75 3.375A3.375 3.375 0 1 0 12 8.625a3.375 3.375 0 0 0 0 6.75Z"/>
                                            </svg>
                                        </a>
                                        <form action="{{ route('keluarga.destroy', $item) }}" method="POST" onsubmit="return confirm('{{ $item->status_aktif ? 'Nonaktifkan' : 'Hapus permanen' }} data keluarga ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="delete-toggle inline-flex h-9 w-9 items-center justify-center rounded-lg" title="{{ $item->status_aktif ? 'Nonaktifkan keluarga' : 'Hapus permanen keluarga' }}" aria-label="{{ $item->status_aktif ? 'Nonaktifkan keluarga' : 'Hapus permanen keluarga' }}">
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
                            <tr><td colspan="8" class="px-6 py-10 text-center">Belum ada data keluarga sesuai filter.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <style>
        .family-page {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            margin: -0.5rem;
            padding: clamp(1rem, 2.2vw, 2rem);
            border: 1px solid rgba(255, 255, 255, 0.62);
            border-radius: 1.5rem;
            background: rgba(235, 225, 210, 0.22);
        }

        .family-page::before {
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

        .family-page__header {
            padding: 1.1rem 1.25rem;
            border: 1px solid rgba(255, 255, 255, 0.74);
            border-radius: 1.1rem;
            background: rgba(255, 250, 243, 0.57);
            box-shadow: 0 10px 28px rgba(67, 48, 31, 0.08);
            backdrop-filter: blur(18px) saturate(125%);
        }

        .family-page__header p:first-child { color: #a45e37; }
        .family-page__header h1 { color: #293d45; }
        .family-page__header p:last-child { color: #59696d; }

        .family-card {
            border: 1px solid rgba(255, 255, 255, 0.76);
            border-radius: 1rem;
            background: rgba(255, 252, 247, 0.72);
            box-shadow: 0 12px 30px rgba(67, 48, 31, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(18px) saturate(130%);
            -webkit-backdrop-filter: blur(18px) saturate(130%);
        }

        .family-table-shell {
            border-radius: 0 0 1rem 1rem;
        }

        .family-card h2 { color: #293d45; }
        .family-card p { color: #59696d; }
        .family-card-heading { border-bottom: 1px solid rgba(121, 104, 85, 0.16); }
        .family-page form.family-filters {
            border: 0;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
        }

        .family-heading-icon {
            display: grid;
            width: 2.6rem;
            height: 2.6rem;
            flex: 0 0 auto;
            place-items: center;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.68);
            color: #a45e37;
        }

        .family-heading-icon svg {
            width: 1.3rem;
            height: 1.3rem;
            fill: none;
            stroke: currentColor;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-width: 1.7;
        }

        .family-filter-label {
            --filter-color: #078f83;
            --filter-tint: #effbf6;
            --filter-border: #b9ead4;
            min-width: 0;
            min-height: 5.1rem;
            padding: 0.7rem;
            border: 1px solid var(--filter-border);
            border-radius: 0.8rem;
            background: var(--filter-tint);
            color: #53636b;
        }

        .family-filter-label--blue {
            --filter-color: #2878d0;
            --filter-tint: #f1f7ff;
            --filter-border: #c8def8;
        }

        .family-filter-label--violet {
            --filter-color: #7458cf;
            --filter-tint: #f6f3ff;
            --filter-border: #ddd4fb;
        }

        .family-filter-label--purple {
            --filter-color: #8b5bd1;
            --filter-tint: #faf5ff;
            --filter-border: #e8d5fa;
        }

        .family-filter-label--pink {
            --filter-color: #d34b83;
            --filter-tint: #fff3f7;
            --filter-border: #f5d0df;
        }

        .family-filter-label__title {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.3rem;
            color: var(--filter-color);
            font-weight: 700;
        }

        .family-filter-label__title svg {
            width: 0.9rem;
            height: 0.9rem;
            fill: none;
            stroke: var(--filter-color);
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .family-filter-label select,
        .family-filter-label input {
            width: 100%;
            border-color: var(--filter-border);
            background-color: #fff;
            text-align: center;
        }

        .family-filter-label select { text-align-last: center; }

        .family-filter-submit {
            border: 0;
            background: transparent;
            box-shadow: none;
        }

        body.dark-mode .family-filter-label {
            --filter-tint: #13253d;
            --filter-border: #294665;
            color: #e2e8f0;
        }

        body.dark-mode .family-filter-label:not(.family-filter-label--blue):not(.family-filter-label--violet):not(.family-filter-label--purple):not(.family-filter-label--pink) {
            --filter-color: #5eead4;
            --filter-tint: #102b2b;
            --filter-border: #28645c;
        }

        body.dark-mode .family-filter-label--blue {
            --filter-color: #93c5fd;
            --filter-tint: #142a42;
            --filter-border: #315a82;
        }

        body.dark-mode .family-filter-label--violet {
            --filter-color: #c4b5fd;
            --filter-tint: #272143;
            --filter-border: #51427e;
        }

        body.dark-mode .family-filter-label--purple {
            --filter-color: #d8b4fe;
            --filter-tint: #291e3c;
            --filter-border: #62437f;
        }

        body.dark-mode .family-filter-label--pink {
            --filter-color: #f9a8d4;
            --filter-tint: #351e30;
            --filter-border: #7d3c64;
        }

        body.dark-mode .family-filter-label__title { color: var(--filter-color); }

        body.dark-mode .family-filter-label select,
        body.dark-mode .family-filter-label input {
            border-color: #475569 !important;
            background: linear-gradient(145deg, #253247, #1a2638) !important;
            color: #f8fafc !important;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.3), 0 4px 10px rgba(0, 0, 0, 0.22) !important;
        }

        .family-page table thead th { background: rgba(239, 232, 220, 0.58); color: #697779; }
        .family-page table tbody td { background: transparent; color: #34494d; }
        .family-page table tbody tr { border-bottom: 1px solid rgba(121, 104, 85, 0.14); transition: background-color 180ms ease; }
        .family-page table tbody tr:last-child { border-bottom: 0; }
        .family-page table tbody tr:hover { background: rgba(255, 255, 255, 0.36); }

        .family-status {
            display: inline-flex;
            align-items: center;
            border-radius: 9999px;
            padding: 0.3rem 0.65rem;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .family-status--active { background: rgba(79, 129, 120, 0.14); color: #367366; }
        .family-status--inactive { background: rgba(121, 104, 85, 0.12); color: #6b7474; }

        .family-page .detail-toggle,
        .family-page button.delete-toggle {
            width: 2.25rem;
            height: 2.25rem;
        }

        .family-page .detail-toggle svg,
        .family-page button.delete-toggle svg {
            width: 1rem !important;
            height: 1rem !important;
            flex: 0 0 1rem;
        }

        .family-add-button,
        .family-search-button {
            border: 1px solid #a45e37 !important;
            background: #a45e37 !important;
            color: #fff !important;
            box-shadow: 0 6px 18px rgba(67, 48, 31, 0.14);
        }

        .family-add-button:hover,
        .family-search-button:hover { border-color: #874b2d !important; background: #874b2d !important; }
        .family-error { border-radius: 0.75rem; }

        body.dark-mode .family-page {
            border-color: rgba(71, 85, 105, 0.45);
            background: rgba(2, 6, 23, 0.28);
        }

        body.dark-mode .family-page::before {
            background:
                linear-gradient(115deg, rgba(2, 6, 23, 0.9), rgba(15, 23, 42, 0.84) 52%, rgba(17, 24, 39, 0.9)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
        }

        body.dark-mode .family-page__header,
        body.dark-mode .family-card {
            border-color: rgba(71, 85, 105, 0.58);
        }

        body.dark-mode .family-card {
            background: rgba(17, 24, 39, 0.82);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.24), inset 0 1px 0 rgba(148, 163, 184, 0.08);
        }

        body.dark-mode .family-page__header {
            background: rgba(17, 24, 39, 0.82);
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.22);
            color: #e2e8f0;
        }

        body.dark-mode .family-page form.family-filters {
            border: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
        }

        body.dark-mode .family-page__header p:first-child,
        body.dark-mode .family-page__header h1,
        body.dark-mode .family-page__header p:last-child,
        body.dark-mode .family-card h2,
        body.dark-mode .family-card p,
        body.dark-mode .family-page table tbody td { color: #e2e8f0 !important; }

        body.dark-mode .family-heading-icon { background: rgba(164, 94, 55, 0.2); color: #f0b18b; }
        body.dark-mode .family-card-heading { border-color: #334155; }
        body.dark-mode .family-page table thead th { background: rgba(30, 41, 59, 0.9); color: #cbd5e1; }
        body.dark-mode .family-page table tbody td { background: transparent !important; }
        body.dark-mode .family-page table tbody tr { border-color: #24334d; }
        body.dark-mode .family-page table tbody tr:hover { background: rgba(51, 65, 85, 0.48); }
        body.dark-mode .family-status--active { background: rgba(16, 185, 129, 0.16); color: #6ee7b7; }
        body.dark-mode .family-status--inactive { background: rgba(148, 163, 184, 0.14); color: #cbd5e1; }

        @media (prefers-reduced-motion: reduce) {
            .family-page table tbody tr { transition: none; }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const lingkunganSelect = document.getElementById('filter-lingkungan');
            const rwSelect = document.getElementById('filter-rw');
            const rtSelect = document.getElementById('filter-rt');
            const wilayahMap = @json($wilayahMap);

            const buildOptions = (select, options, fallbackLabel) => {
                const currentValue = select.dataset.value || select.value;
                select.innerHTML = '<option value="">' + fallbackLabel + '</option>';

                options.forEach((option) => {
                    const optionEl = document.createElement('option');
                    optionEl.value = option;
                    optionEl.textContent = option;
                    if (currentValue === option) {
                        optionEl.selected = true;
                    }
                    select.appendChild(optionEl);
                });

                select.dataset.value = currentValue;
            };

            const refreshRwOptions = () => {
                const selectedLingkungan = lingkunganSelect.value;
                const rwValues = selectedLingkungan && wilayahMap[selectedLingkungan]
                    ? Object.keys(wilayahMap[selectedLingkungan]).sort()
                    : [];
                const currentRw = rwSelect.value;

                buildOptions(rwSelect, rwValues, 'Semua RW');
                if (rwValues.includes(currentRw)) {
                    rwSelect.value = currentRw;
                }
                refreshRtOptions();
            };

            const refreshRtOptions = () => {
                const selectedLingkungan = lingkunganSelect.value;
                const selectedRw = rwSelect.value;
                const rtValues = [];

                if (selectedLingkungan && selectedRw && wilayahMap[selectedLingkungan] && wilayahMap[selectedLingkungan][selectedRw]) {
                    rtValues.push(...wilayahMap[selectedLingkungan][selectedRw].sort());
                }

                const currentRt = rtSelect.value;
                buildOptions(rtSelect, rtValues, 'Semua RT');
                if (rtValues.includes(currentRt)) {
                    rtSelect.value = currentRt;
                }
            };

            lingkunganSelect.addEventListener('change', refreshRwOptions);
            rwSelect.addEventListener('change', refreshRtOptions);

            refreshRwOptions();
            refreshRtOptions();
        });
    </script>
@endsection
