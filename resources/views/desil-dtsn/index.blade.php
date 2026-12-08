@extends('layouts.admin')

@section('title', 'Desil DTSN')
@section('page_heading', 'Desil DTSN')
@section('content')
    @php
        $periodLabel = 'TW.'.['', 'I', 'II', 'III', 'IV'][$filters['triwulan']].' '.$filters['tahun'];
        $maxDistribution = max(1, $distribution->max());
        $canManage = in_array(auth()->user()->role?->name, ['SUPER ADMIN', 'ADMIN', 'PETUGAS'], true);
    @endphp

    <div class="desil-page space-y-5">
        <header class="desil-page-header flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-0.5">
                <h1 class="mt-1 text-3xl font-bold tracking-tight leading-tight">Desil DTSN</h1>
                <p class="-mt-0.5 text-sm text-slate-500">Pemantauan desil keluarga berdasarkan periode pembaruan SIKS-NG.</p>
            </div>
            <div class="desil-period-badge rounded-xl bg-teal-50 px-5 py-3 text-right ring-1 ring-teal-100">
                <p class="text-xs font-semibold uppercase tracking-wide text-teal-700">Periode aktif</p>
                <p class="mt-1 text-lg font-bold text-teal-900">{{ $periodLabel }}</p>
            </div>
        </header>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="desil-index-card rounded-xl bg-white p-5 text-center shadow-sm ring-1 ring-slate-200">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total keluarga</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $keluarga->count() }}</p>
                <p class="mt-1 text-xs text-slate-500">Sesuai filter yang dipilih</p>
            </div>
            <div class="desil-index-card rounded-xl bg-white p-5 text-center shadow-sm ring-1 ring-slate-200">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Sudah memiliki desil</p>
                <p class="mt-2 text-3xl font-bold text-teal-700">{{ $keluarga->whereNotNull('desil_periode')->count() }}</p>
                <p class="mt-1 text-xs text-slate-500">Pada {{ $periodLabel }}</p>
            </div>
            <div class="desil-index-card rounded-xl bg-white p-5 text-center shadow-sm ring-1 ring-slate-200">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Belum diperbarui</p>
                <p class="mt-2 text-3xl font-bold text-amber-600">{{ $keluarga->whereNull('desil_periode')->count() }}</p>
                <p class="mt-1 text-xs text-slate-500">Perlu ditindaklanjuti</p>
            </div>
            <div class="desil-index-card rounded-xl bg-white p-5 text-center shadow-sm ring-1 ring-slate-200">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Desil terbanyak</p>
                @php $topDesil = $distribution->sortDesc()->keys()->first(); @endphp
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $distribution[$topDesil] ? 'Desil '.$topDesil : '-' }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ $distribution[$topDesil] ?? 0 }} keluarga</p>
            </div>
        </section>

        <section class="grid gap-6 xl:grid-cols-[1.1fr_0.9fr]">
            <div class="desil-index-card rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="desil-eyebrow text-xs font-semibold uppercase tracking-[0.2em]">Distribusi keluarga</p>
                        <h2 class="mt-2 text-xl font-semibold text-slate-900">Sebaran Desil {{ $periodLabel }}</h2>
                    </div>
                    <span class="rounded-full bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-700">{{ $keluarga->whereNotNull('desil_periode')->count() }} terdata</span>
                </div>
                <div class="mt-6 grid grid-cols-5 gap-3 sm:grid-cols-10">
                    @foreach ($distribution as $nilai => $jumlah)
                        <div class="flex min-w-0 flex-col items-center gap-2">
                            <div class="desil-chart-track flex h-40 w-full items-end justify-center rounded-lg bg-slate-50 px-1 pt-2">
                                <div class="w-full max-w-8 rounded-t-md bg-teal-500 transition hover:bg-teal-700" style="height: {{ $jumlah ? max(8, ($jumlah / $maxDistribution) * 100) : 2 }}%" title="Desil {{ $nilai }}: {{ $jumlah }} keluarga"></div>
                            </div>
                            <span class="text-xs font-bold text-slate-700">D{{ $nilai }}</span>
                            <span class="text-[11px] text-slate-500">{{ $jumlah }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="desil-index-card desil-filter-card rounded-xl p-6 shadow-sm ring-1 ring-slate-200">
                <div>
                    <p class="desil-eyebrow text-xs font-semibold uppercase tracking-[0.2em]">Penyaringan data</p>
                    <h2 class="mt-2 text-xl font-semibold text-slate-900">Pilih periode dan wilayah</h2>
                </div>
                <form method="GET" action="{{ route('desil-dtsn.index') }}" class="desil-filter-form mt-5 space-y-4">
                    <label class="block text-sm font-semibold text-slate-700">Periode
                        <select name="periode" class="desil-filter-control mt-1 w-full rounded-lg border-slate-300 text-sm" onchange="this.form.tahun.value = this.options[this.selectedIndex].dataset.tahun; this.form.triwulan.value = this.options[this.selectedIndex].dataset.triwulan; this.form.submit()">
                            @foreach ($periodOptions as $period)
                                <option value="{{ $period->tahun.'-'.$period->triwulan }}" data-tahun="{{ $period->tahun }}" data-triwulan="{{ $period->triwulan }}" @selected($period->tahun === $filters['tahun'] && $period->triwulan === $filters['triwulan'])>TW.{{ ['', 'I', 'II', 'III', 'IV'][$period->triwulan] }} {{ $period->tahun }}</option>
                            @endforeach
                        </select>
                        <input type="hidden" name="tahun" value="{{ $filters['tahun'] }}">
                        <input type="hidden" name="triwulan" value="{{ $filters['triwulan'] }}">
                    </label>
                    <label class="block text-sm font-semibold text-slate-700">Desil
                        <select name="desil" class="desil-filter-control mt-1 w-full rounded-lg border-slate-300 text-sm">
                            <option value="">Semua desil</option>
                            @foreach ($desilOptions as $option)
                                <option value="{{ $option->id }}" @selected((string) $filters['desil'] === (string) $option->id)>Desil {{ $option->nilai }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-sm font-semibold text-slate-700">Pencarian
                        <input type="search" name="search" value="{{ $filters['search'] }}" placeholder="No. KK, kepala keluarga, RT/RW" class="desil-filter-control mt-1 w-full rounded-lg border-slate-300 text-sm">
                    </label>
                    <button type="submit" class="bss-filter-control w-full">Terapkan filter</button>
                </form>
            </div>
        </section>

        <section class="desil-index-card overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
            <div class="flex flex-col gap-3 border-b border-slate-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-slate-900">Daftar desil keluarga</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $keluarga->count() }} keluarga pada {{ $periodLabel }}.</p>
                </div>
                <a href="{{ route('keluarga.index') }}" class="desil-link text-sm font-semibold">Buka data keluarga</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-center text-sm">
                    <thead class="bg-slate-50 text-[11px] font-semibold uppercase tracking-[0.12em] text-slate-500">
                        <tr><th class="!text-center px-4 py-3">No.</th><th class="!text-center px-4 py-3">No. KK</th><th class="!text-center px-4 py-3">Kepala keluarga</th><th class="!text-center px-4 py-3">Wilayah</th><th class="!text-center px-4 py-3">Desil</th><th class="!text-center px-4 py-3">Sumber</th><th class="!text-center px-4 py-3">Aksi</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($keluarga as $index => $item)
                            <tr>
                                <td class="px-4 py-4 text-center text-slate-500">{{ $index + 1 }}</td>
                                <td class="!text-center whitespace-nowrap px-4 py-4 font-medium">{{ in_array(auth()->user()->role?->name, ['SUPER ADMIN', 'ADMIN'], true) ? $item->no_kk : substr($item->no_kk, 0, 4).'********'.substr($item->no_kk, -4) }}</td>
                                <td class="!text-center whitespace-nowrap px-4 py-4">{{ $item->nama_kepala_keluarga }}</td>
                                <td class="!text-center whitespace-nowrap px-4 py-4 text-slate-600">{{ $item->wilayah?->lingkungan }} / RW {{ $item->wilayah?->rw }} / RT {{ $item->wilayah?->rt }}</td>
                                <td class="!text-center px-4 py-4">@if ($item->desil_periode)<span class="inline-flex rounded-full bg-teal-50 px-3 py-1 text-xs font-bold text-teal-700">Desil {{ $item->desil_periode->desil->nilai }}</span>@else<span class="text-xs font-semibold text-amber-600">Belum ditetapkan</span>@endif</td>
                                <td class="!text-center px-4 py-4 text-slate-600">{{ $item->desil_periode?->sumber_data ?? '-' }}</td>
                                <td class="!text-center px-4 py-4">
                                    <a href="{{ route('desil-dtsn.show', $item) }}" class="detail-toggle inline-flex h-9 w-9 items-center justify-center rounded-lg" title="Lihat detail desil" aria-label="Lihat detail desil">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 17.99 18.75 12 18.75 2.25 12 2.25 12Zm9.75 3.375A3.375 3.375 0 1 0 12 8.625a3.375 3.375 0 0 0 0 6.75Z"/>
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-6 py-10 text-center text-slate-500">Belum ada keluarga sesuai filter.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <style>
        body:not(.dark-mode).desil-layout main .desil-page .desil-filter-card {
            border-color: rgba(255, 255, 255, 0.58);
            background: rgba(255, 252, 247, 0.72) !important;
            box-shadow: 0 12px 30px rgba(67, 48, 31, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.72);
        }

        body:not(.dark-mode).desil-layout main .desil-page .desil-filter-card .desil-filter-form {
            border: 0;
            border-radius: 0;
            background: transparent !important;
            box-shadow: none !important;
        }

        body:not(.dark-mode).desil-layout main .desil-page .desil-filter-control {
            border-color: #d7c8b3 !important;
            background: linear-gradient(145deg, #f7efe2, #eee0cc) !important;
            box-shadow: inset 0 2px 3px rgba(67, 48, 31, 0.05), 0 3px 7px rgba(67, 48, 31, 0.07) !important;
            transition: border-color 180ms ease, box-shadow 180ms ease, transform 180ms ease;
        }

        body:not(.dark-mode).desil-layout main .desil-page .desil-filter-control:focus {
            border-color: #a45e37 !important;
            box-shadow: inset 0 1px 2px rgba(67, 48, 31, 0.04), 0 0 0 3px rgba(164, 94, 55, 0.12), 0 5px 10px rgba(67, 48, 31, 0.1) !important;
            transform: translateY(-1px);
        }

        body.dark-mode.desil-layout main .desil-page .desil-filter-control {
            border-color: #475569 !important;
            background: linear-gradient(145deg, #253247, #1a2638) !important;
            color: #f8fafc !important;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.3), 0 4px 10px rgba(0, 0, 0, 0.22) !important;
        }

        .desil-primary-action {
            border: 1px solid #a45e37;
            background: #a45e37;
            color: #fff;
            box-shadow: 0 6px 18px rgba(67, 48, 31, 0.14);
        }

        .desil-primary-action:hover {
            border-color: #874b2d;
            background: #874b2d;
        }

        body.dark-mode .desil-index-card {
            background: #111827 !important;
            border-color: #334155 !important;
            color: #e2e8f0 !important;
            box-shadow: none !important;
        }

        body.dark-mode .desil-index-card .text-slate-900,
        body.dark-mode .desil-index-card h2 {
            color: #f8fafc !important;
        }

        body.dark-mode .desil-index-card .text-slate-500,
        body.dark-mode .desil-index-card .text-slate-600,
        body.dark-mode .desil-index-card .text-slate-700 {
            color: #cbd5e1 !important;
        }

        body.dark-mode .desil-index-card .border-slate-200 {
            border-color: #334155 !important;
        }

        body.dark-mode .desil-index-card .desil-chart-track {
            background: #1e293b !important;
        }

        body.dark-mode .desil-index-card thead {
            background: #1e293b !important;
        }

        body.dark-mode .desil-period-badge {
            background: #134e4a !important;
            border-color: #2dd4bf !important;
        }

        body.dark-mode .desil-period-badge .text-teal-700,
        body.dark-mode .desil-period-badge .text-teal-900 {
            color: #ccfbf1 !important;
        }
    </style>
@endsection
