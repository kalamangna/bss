@php($total = (int) collect($items)->sum('total'))

<div class="mt-5 flex w-full flex-col items-center gap-4 px-1 sm:flex-row sm:justify-center sm:gap-4 sm:px-0">
    <div class="relative shrink-0">
        <div
            class="public-stat-donut cursor-pointer outline-none"
            role="button"
            tabindex="{{ $total > 0 ? '0' : '-1' }}"
            aria-disabled="{{ $total === 0 ? 'true' : 'false' }}"
            aria-label="Distribusi {{ $title }}; total {{ number_format($total, 0, ',', '.') }} {{ $unit ?? 'penduduk' }}. Klik bagian diagram untuk melihat rinciannya."
            data-public-donut
            data-total-label="{{ $unit ?? 'penduduk' }}"
        >
            <svg class="public-stat-donut__chart" viewBox="0 0 128 128" aria-hidden="true" data-public-donut-chart></svg>
            <div class="public-stat-donut__center bg-white text-center" data-public-donut-center>
                <strong class="text-2xl leading-tight text-[#17365d]" data-donut-value>{{ number_format($total, 0, ',', '.') }}</strong>
                <span class="max-w-[5rem] truncate text-[10px] text-[#7a8fa7]" data-donut-label>{{ $unit ?? 'penduduk' }}</span>
            </div>
        </div>
        <span class="public-stat-tooltip hidden" role="status" aria-live="polite" data-public-donut-tooltip></span>
    </div>
    <div class="w-full min-w-0 max-w-xs space-y-2">
        @forelse ($items as $item)
            <button
                type="button"
                class="public-stat-legend flex w-full min-w-0 items-center justify-between gap-2 rounded px-1 py-0.5 text-left text-xs transition hover:bg-emerald-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                data-public-donut-item="{{ $loop->index }}"
                data-label="{{ $item['label'] }}"
                data-total="{{ $item['total'] }}"
                data-color="{{ $item['color'] }}"
                data-start="{{ collect($items)->take($loop->index)->sum('total') }}"
                @disabled($total === 0)
                aria-label="{{ $item['label'] }}: {{ number_format($item['total'], 0, ',', '.') }} {{ $unit ?? 'penduduk' }}"
            >
                <span class="flex min-w-0 items-center gap-1.5">
                    <span class="h-2 w-2 shrink-0 rounded-full" style="background: {{ $item['color'] }}"></span>
                    <span class="truncate text-[#526d89]" title="{{ $item['label'] }}">{{ $item['label'] }}</span>
                </span>
                <span class="shrink-0 font-bold text-[#17365d]">{{ number_format($item['total'], 0, ',', '.') }}</span>
            </button>
        @empty
            <p class="py-6 text-center text-sm text-[#7a8fa7]">Belum ada data untuk ditampilkan.</p>
        @endforelse
    </div>
</div>
