<div class="space-y-4">
    <header class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-xl font-bold tracking-tight text-slate-900">Laporan Kependudukan</h2>
            <p class="text-xs text-slate-500">Statistik dan rekapitulasi data penduduk Kelurahan Bongki.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('reports.index') }}" class="inline-flex h-9 items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                <span aria-hidden="true">←</span> Kembali
            </a>
            <a href="{{ route('reports.preview', request()->query()) }}" class="inline-flex h-9 items-center gap-1.5 rounded-xl bg-emerald-600 px-3 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-700">
                <span aria-hidden="true">▣</span> Cetak
            </a>
        </div>
    </header>

    <section class="admin-glass-card-grid grid gap-3 sm:grid-cols-3" aria-label="Statistik penduduk">
        @foreach ([
            ['label' => 'Total Penduduk', 'value' => $pendudukReport['statistics']['total'], 'tone' => 'blue', 'icon' => '<path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="10" cy="7" r="4"/><path d="M20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>'],
            ['label' => 'Laki-laki', 'value' => $pendudukReport['statistics']['laki'], 'tone' => 'teal', 'icon' => '<circle cx="10" cy="7" r="4"/><path d="M4 21v-2a6 6 0 0 1 12 0v2"/>'],
            ['label' => 'Perempuan', 'value' => $pendudukReport['statistics']['perempuan'], 'tone' => 'violet', 'icon' => '<circle cx="10" cy="7" r="4"/><path d="M4 21v-2a6 6 0 0 1 12 0v2"/>'],
        ] as $stat)
            <article class="report-stat-card report-stat-card--{{ $stat['tone'] }} rounded-xl border">
                <span class="report-stat-card__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $stat['icon'] !!}</svg>
                </span>
                <span class="min-w-0">
                    <span class="report-stat-card__label block">{{ $stat['label'] }}</span>
                    <span class="report-stat-card__value block">{{ number_format($stat['value'], 0, ',', '.') }}</span>
                </span>
            </article>
        @endforeach
    </section>

    <form method="GET" action="{{ route('reports.index') }}" class="rounded-2xl border border-slate-200 bg-white p-3 shadow-sm">
        <input type="hidden" name="type" value="penduduk">
        <div class="report-population-filter-grid grid grid-cols-1 gap-2">
            <label class="relative block min-w-0">
                <span class="sr-only">Cari nama atau NIK</span>
                <svg class="report-population-search-icon pointer-events-none absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-slate-400" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="8.5" cy="8.5" r="5.5"/><path d="m13 13 4 4"/></svg>
                <input type="search" name="keyword" value="{{ $filters['keyword'] ?? '' }}" placeholder="Cari Nama atau NIK..." class="report-population-search-input h-10 w-full rounded-lg border border-slate-200 bg-slate-50 pl-9 pr-3 text-xs placeholder:text-slate-400 focus:border-sky-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-100">
            </label>

            <label class="block min-w-0">
                <span class="sr-only">Lingkungan</span>
                <select name="lingkungan" class="h-10 w-full min-w-0 rounded-lg border border-slate-200 bg-slate-50 px-3 text-xs text-slate-700 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-100">
                    <option value="">Semua Lingkungan</option>
                    @foreach ($lingkungans as $lingkungan)
                        <option value="{{ $lingkungan }}" @selected(($filters['lingkungan'] ?? '') === $lingkungan)>{{ $lingkungan }}</option>
                    @endforeach
                </select>
            </label>

            <label class="block min-w-0">
                <span class="sr-only">Status penduduk</span>
                <select name="status" class="h-10 w-full min-w-0 rounded-lg border border-slate-200 bg-slate-50 px-3 text-xs text-slate-700 focus:border-sky-400 focus:outline-none focus:ring-2 focus:ring-sky-100">
                    <option value="">Semua Status</option>
                    <option value="aktif" @selected(($filters['status'] ?? '') === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(($filters['status'] ?? '') === 'nonaktif')>Tidak Aktif</option>
                </select>
            </label>

            <div class="flex items-center justify-end gap-2">
                <button type="submit" class="inline-flex h-10 items-center justify-center gap-1.5 rounded-xl bg-emerald-600 px-4 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-700">
                    <span aria-hidden="true">⚑</span> Filter
                </button>
                <a href="{{ route('reports.index', ['type' => 'penduduk']) }}" class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </div>

        <details class="mt-3 border-t border-slate-100 pt-2">
            <summary class="w-fit cursor-pointer text-[11px] font-semibold text-slate-500 hover:text-slate-700">Filter periode</summary>
            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                <label class="text-xs font-medium text-slate-600">
                    Dari tanggal
                    <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="mt-1 block h-9 w-full rounded-lg border border-slate-200 px-3 text-xs">
                </label>
                <label class="text-xs font-medium text-slate-600">
                    Sampai tanggal
                    <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="mt-1 block h-9 w-full rounded-lg border border-slate-200 px-3 text-xs">
                </label>
            </div>
        </details>
    </form>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-4 py-3">
            <h3 class="text-xs font-bold text-slate-800">Rekap Penduduk per Lingkungan</h3>
        </div>
        <div class="grid gap-2 p-3 sm:grid-cols-2 xl:grid-cols-4">
            @forelse ($pendudukReport['environmentCounts'] as $lingkungan => $count)
                <article class="rounded-lg border border-slate-100 bg-slate-50/60 px-3 py-3 text-center">
                    <p class="truncate text-[10px] font-medium text-slate-600">Lingkungan {{ $lingkungan }}</p>
                    <p class="mt-1 text-lg font-black leading-none text-emerald-600">{{ number_format($count, 0, ',', '.') }}</p>
                    <p class="mt-1 text-[9px] text-slate-400">Penduduk</p>
                </article>
            @empty
                <p class="col-span-full py-4 text-center text-xs text-slate-500">Belum ada data lingkungan.</p>
            @endforelse
        </div>
    </section>

    <section class="admin-glass-card-grid grid items-stretch gap-3 md:grid-cols-3" aria-label="Rekapitulasi penduduk">
        @foreach ([
            ['title' => 'Berdasarkan Agama', 'items' => $pendudukReport['religion']],
            ['title' => 'Berdasarkan Pendidikan', 'items' => $pendudukReport['education']],
            ['title' => 'Berdasarkan Pekerjaan', 'items' => $pendudukReport['occupation']],
        ] as $group)
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <h3 class="border-b border-slate-100 px-4 py-3 text-[11px] font-bold text-slate-800">{{ $group['title'] }}</h3>
                <div class="space-y-2 px-4 py-3">
                    @forelse ($group['items'] as $item)
                        <div class="flex items-start justify-between gap-3 text-[11px]">
                            <span class="text-slate-600">{{ $item['label'] }}</span>
                            <strong class="shrink-0 text-slate-900">{{ number_format($item['count'], 0, ',', '.') }}</strong>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Tidak ada data.</p>
                    @endforelse
                </div>
            </article>
        @endforeach
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
            <h3 class="text-xs font-bold text-slate-800">Data Penduduk</h3>
            <span class="rounded-full bg-sky-50 px-2.5 py-1 text-[10px] font-bold text-sky-700">{{ number_format($rows->count(), 0, ',', '.') }} data</span>
        </div>
        <div class="overflow-x-auto">
            @if ($rows->isNotEmpty())
                <table class="min-w-full text-center text-xs">
                    <thead class="bg-slate-50 text-[10px] uppercase tracking-wide text-slate-500">
                        <tr>
                            @foreach (array_keys($rows->first()) as $heading)
                                <th class="whitespace-nowrap px-4 py-3 text-center font-bold">{{ $heading }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($rows as $row)
                            <tr>
                                @foreach ($row as $value)
                                    <td class="whitespace-nowrap px-4 py-3 text-center text-slate-700">{{ $value ?: '-' }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="px-4 py-10 text-center text-xs text-slate-500">Tidak ada data penduduk sesuai filter.</p>
            @endif
        </div>
    </section>
</div>
