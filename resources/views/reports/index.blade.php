@extends('layouts.admin')

@section('title', 'Laporan')
@section('page_heading', 'Laporan')

@section('content')
    <div class="admin-glass-page report-page">
    @if ($type === 'penduduk')
        @include('reports.penduduk')
    @else
    @php
        $reportCards = [
            [
                'type' => 'penduduk',
                'title' => 'Laporan Kependudukan',
                'description' => 'Rekapitulasi data penduduk berdasarkan wilayah.',
                'tone' => 'blue',
            ],
            [
                'type' => 'keluarga',
                'title' => 'Laporan Kartu Keluarga',
                'description' => 'Rekapitulasi kartu keluarga dan anggota keluarga.',
                'tone' => 'teal',
            ],
            [
                'type' => 'bantuan',
                'title' => 'Laporan Bantuan',
                'description' => 'Rekapitulasi penerima dan status bantuan keluarga.',
                'tone' => 'orange',
            ],
            [
                'type' => 'kesehatan',
                'title' => 'Laporan Kesehatan',
                'description' => 'Rekapitulasi kondisi kesehatan penduduk.',
                'tone' => 'violet',
            ],
        ];
    @endphp

    <header class="mb-5 space-y-1">
        <h2 class="text-2xl font-bold tracking-tight text-[#17365d]">Laporan</h2>
        <p class="text-sm text-slate-500">Ringkasan data dan akses cepat ke laporan BSS Bongki.</p>
    </header>

    <section class="admin-glass-card-grid mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan data laporan">
        @foreach ([
            ['label' => 'Penduduk', 'value' => $statistics['penduduk'], 'icon' => 'people', 'tone' => 'blue'],
            ['label' => 'Kartu Keluarga', 'value' => $statistics['keluarga'], 'icon' => 'home', 'tone' => 'teal'],
            ['label' => 'Permohonan Layanan', 'value' => $statistics['permohonan'], 'icon' => 'inbox', 'tone' => 'orange'],
            ['label' => 'Jenis Layanan Aktif', 'value' => $statistics['jenis_layanan'], 'icon' => 'folder', 'tone' => 'violet'],
        ] as $stat)
            <article class="report-summary-card report-summary-card--{{ $stat['tone'] }} flex min-h-[86px] items-center gap-3 rounded-xl border px-4 py-4">
                <span class="report-summary-card__icon flex h-11 w-11 shrink-0 items-center justify-center" aria-hidden="true">
                    @if ($stat['icon'] === 'people')
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    @elseif ($stat['icon'] === 'home')
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 10 9-7 9 7"/><path d="M5 9v12h14V9M9 21v-7h6v7"/></svg>
                    @elseif ($stat['icon'] === 'inbox')
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16l2 10v6H2v-6L4 4Z"/><path d="M2 14h6l2 3h4l2-3h6M9 8h6M12 6v5m-2-2 2 2 2-2"/></svg>
                    @else
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h6l2 2h8a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/><path d="M2 10h20"/></svg>
                    @endif
                </span>
                <div class="min-w-0">
                    <p class="report-summary-card__label text-[11px] font-bold uppercase tracking-[0.12em]">{{ $stat['label'] }}</p>
                    <p class="report-summary-card__value mt-0.5 text-2xl font-black leading-none">{{ number_format($stat['value'], 0, ',', '.') }}</p>
                </div>
            </article>
        @endforeach
    </section>

    <section class="admin-glass-card-grid mb-7 grid items-stretch gap-4 md:grid-cols-2 xl:grid-cols-4" aria-label="Akses laporan">
        @foreach ($reportCards as $card)
            <article @class([
                'dashboard-card report-access-card report-access-card--'.$card['tone'].' flex h-full flex-col items-center rounded-xl border p-5 text-center transition',
                'ring-2 ring-emerald-100' => $type === $card['type'],
            ])>
                <span class="report-access-card__icon mb-4 flex h-11 w-11 items-center justify-center" aria-hidden="true">
                    @if ($card['type'] === 'penduduk')
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    @elseif ($card['type'] === 'keluarga')
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 10 9-7 9 7"/><path d="M5 9v12h14V9M9 21v-7h6v7"/></svg>
                    @elseif ($card['type'] === 'bantuan')
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v18M17 7H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    @else
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/></svg>
                    @endif
                </span>

                <h3 class="w-full text-base font-bold text-slate-900">{{ $card['title'] }}</h3>
                <p class="mt-1 min-h-10 w-full text-sm leading-5 text-slate-500">{{ $card['description'] }}</p>

                <div class="mt-auto flex w-full flex-wrap justify-center gap-2 pt-4">
                    <a href="{{ route('reports.index', ['type' => $card['type']]) }}#report-filter"
                       @class([
                           'report-access-card__action inline-flex h-9 items-center gap-2 rounded-xl px-3 text-xs font-bold text-white shadow-sm transition',
                       ])>
                        Buka Laporan
                    </a>
                    @if ($canExport)
                        <a href="{{ route('reports.export.xlsx', ['type' => $card['type']]) }}" class="report-access-card__secondary inline-flex h-9 items-center rounded-xl border px-3 text-xs font-semibold shadow-sm transition">
                            Export Excel
                        </a>
                    @endif
                </div>
            </article>
        @endforeach
    </section>

    @if (request()->has('type'))
    <form id="report-filter" method="GET" action="{{ route('reports.index') }}" class="mb-7 grid scroll-mt-6 gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:grid-cols-2 xl:grid-cols-4 2xl:grid-cols-[repeat(4,minmax(0,1fr))_auto]">
        <label class="block min-w-0 text-sm font-medium">
            Dataset
            <select name="type" class="mt-1 block w-full min-w-0 border-slate-300 px-3 py-2">
                <option value="keluarga" @selected($type === 'keluarga')>Keluarga</option>
                <option value="penduduk" @selected($type === 'penduduk')>Penduduk</option>
                <option value="bantuan" @selected($type === 'bantuan')>Bantuan</option>
                <option value="kesehatan" @selected($type === 'kesehatan')>Kesehatan</option>
            </select>
        </label>

        <label class="block min-w-0 text-sm font-medium">
            Wilayah
            <select name="wilayah_id" class="mt-1 block w-full min-w-0 border-slate-300 px-3 py-2">
                <option value="">Semua wilayah</option>
                @foreach ($wilayah as $item)
                    <option value="{{ $item->id }}" @selected(($filters['wilayah_id'] ?? null) == $item->id)>
                        {{ $item->lingkungan }} / RW {{ $item->rw }} / RT {{ $item->rt }}
                    </option>
                @endforeach
            </select>
        </label>

        <label class="block min-w-0 text-sm font-medium">
            Dari tanggal
            <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="mt-1 block w-full min-w-0 border-slate-300 px-3 py-2">
        </label>

        <label class="block min-w-0 text-sm font-medium">
            Sampai tanggal
            <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="mt-1 block w-full min-w-0 border-slate-300 px-3 py-2">
        </label>

        <div class="flex min-w-0 flex-wrap items-end justify-end gap-2 sm:col-span-2 xl:col-span-4 2xl:col-span-1 2xl:flex-nowrap">
            <button type="submit" class="h-10 min-w-[7rem] flex-none rounded-xl bg-emerald-600 px-4 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700">Terapkan</button>
            <a href="{{ route('reports.preview', request()->query()) }}" class="inline-flex h-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">Pratinjau cetak</a>
            @if ($canExport)
                <a href="{{ route('reports.export', request()->query()) }}" class="inline-flex h-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">CSV</a>
                <a href="{{ route('reports.export.xlsx', request()->query()) }}" class="inline-flex h-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">XLSX</a>
                <a href="{{ route('reports.export.pdf', request()->query()) }}" class="inline-flex h-10 shrink-0 items-center justify-center rounded-xl border border-rose-200 bg-rose-50 px-3 text-sm font-semibold text-rose-700 shadow-sm transition hover:bg-rose-100">PDF</a>
            @endif
        </div>
    </form>

    <section id="report-results" class="scroll-mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <h3 class="text-lg font-bold text-[#17365d]">Hasil laporan</h3>
            <p class="mt-1 text-sm text-slate-500">{{ $rows->count() }} baris ditemukan.</p>
        </div>
        <div class="overflow-x-auto">
            @if ($rows->isNotEmpty())
                <table class="min-w-full text-center text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            @foreach (array_keys($rows->first()) as $heading)
                                <th class="px-6 py-3 text-center">{{ $heading }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-center">
                        @foreach ($rows as $row)
                            <tr>
                                @foreach ($row as $value)
                                    <td class="whitespace-nowrap px-6 py-4 text-center">{{ $value ?? '-' }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="px-6 py-12 text-center text-slate-500">Belum ada data sesuai filter.</div>
            @endif
        </div>
    </section>
    @endif
    @endif
    </div>
@endsection
