@php($maximum = max(1, (int) collect($items)->max('total')))

<div class="space-y-3" data-public-bar-chart>
@forelse ($items as $item)
    <button
        type="button"
        class="public-stat-bar group relative block w-full rounded px-1 py-1 text-left transition hover:bg-emerald-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
        data-public-bar-item
        aria-label="{{ $item['label'] }}: {{ number_format($item['total'], 0, ',', '.') }}"
        aria-pressed="false"
    >
        <div class="mb-1 flex items-center justify-between gap-3 text-xs">
            <span class="min-w-0 truncate text-[#526d89]" title="{{ $item['label'] }}">{{ $item['label'] }}</span>
            <span class="shrink-0 font-bold text-[#17365d]">{{ number_format($item['total'], 0, ',', '.') }}</span>
        </div>
        <div class="h-2.5 overflow-hidden rounded-full bg-[#edf2f7]">
            <div class="h-full min-w-[0.35rem] rounded-full transition-[width] duration-300" style="background: {{ $item['color'] ?? '#00a36c' }}; width: {{ $item['total'] > 0 ? max(2, ($item['total'] / $maximum) * 100) : 0 }}%"></div>
        </div>
        <span class="public-stat-tooltip hidden" role="status" aria-live="polite" data-public-bar-tooltip>{{ $item['label'] }}: {{ number_format($item['total'], 0, ',', '.') }}</span>
    </button>
@empty
    <p class="py-6 text-sm text-[#7a8fa7]">Belum ada data untuk ditampilkan.</p>
@endforelse
</div>
