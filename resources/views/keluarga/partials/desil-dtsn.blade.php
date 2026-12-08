@php
    $desilHistory = $keluarga->desilDtsn->sortBy(fn ($item) => sprintf('%04d-%d', $item->tahun, $item->triwulan))->values();
    $desilTerbaru = $desilHistory->last();
    $chartWidth = 760;
    $chartHeight = 290;
    $chartLeft = 48;
    $chartRight = 18;
    $chartTop = 18;
    $chartBottom = 58;
    $plotWidth = $chartWidth - $chartLeft - $chartRight;
    $plotHeight = $chartHeight - $chartTop - $chartBottom;
    $chartPoints = $desilHistory->map(function ($item, $index) use ($chartLeft, $plotWidth, $plotHeight, $chartTop, $desilHistory) {
        $x = $desilHistory->count() === 1 ? $chartLeft + ($plotWidth / 2) : $chartLeft + ($index * $plotWidth / ($desilHistory->count() - 1));
        $y = $chartTop + $plotHeight - (($item->desil->nilai - 1) * $plotHeight / 9);

        return ['x' => round($x, 2), 'y' => round($y, 2), 'nilai' => $item->desil->nilai, 'label' => $item->labelPeriode()];
    });
@endphp

<section class="master-desil-card detail-family-card space-y-6 bg-white p-6 shadow-sm ring-1 ring-slate-200">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
        <div>
            <p class="detail-section-label text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Master desil DTSN</p>
            <h2 class="detail-heading mt-2 text-xl font-semibold text-slate-900">Riwayat Desil Keluarga</h2>
            <p class="mt-1 text-sm text-slate-500">Pembaruan per triwulan dari SIKS-NG tanpa menghapus histori sebelumnya.</p>
        </div>
        <div class="master-desil-badge rounded-lg bg-teal-50 px-4 py-3 text-center ring-1 ring-teal-100">
            <p class="text-xs font-semibold uppercase tracking-wide text-teal-700">Desil terbaru</p>
            <p class="mt-1 text-2xl font-bold text-teal-900">{{ $desilTerbaru?->desil?->nilai ?? '-' }}</p>
            <p class="text-xs text-teal-700">{{ $desilTerbaru?->labelPeriode() ?? 'Belum ditetapkan' }}</p>
        </div>
    </div>

    @if ($desilHistory->isEmpty())
        <p class="text-sm text-slate-500">Belum ada histori desil DTSN untuk keluarga ini.</p>
    @else
        <div class="master-desil-chart overflow-x-auto rounded-lg border border-slate-200 p-3">
            <svg viewBox="0 0 {{ $chartWidth }} {{ $chartHeight }}" role="img" aria-label="Grafik riwayat desil keluarga" class="min-w-[640px] w-full">
                @foreach (range(1, 10) as $nilai)
                    @php $y = $chartTop + $plotHeight - (($nilai - 1) * $plotHeight / 9); @endphp
                    <line x1="{{ $chartLeft }}" y1="{{ $y }}" x2="{{ $chartWidth - $chartRight }}" y2="{{ $y }}" stroke="#e2e8f0" stroke-width="1" />
                    <text x="{{ $chartLeft - 10 }}" y="{{ $y + 4 }}" text-anchor="end" font-size="11" fill="#64748b">{{ $nilai }}</text>
                @endforeach
                @if ($chartPoints->count() > 1)
                    <polyline points="{{ $chartPoints->map(fn ($point) => $point['x'].','.$point['y'])->implode(' ') }}" fill="none" stroke="#0f9f9a" stroke-width="3" stroke-linejoin="round" stroke-linecap="round" />
                @endif
                @foreach ($chartPoints as $point)
                    <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="6" fill="#20b2aa" stroke="#0f766e" stroke-width="2">
                        <title>{{ $point['label'] }}: Desil {{ $point['nilai'] }}</title>
                    </circle>
                    <text x="{{ $point['x'] }}" y="{{ $chartHeight - 25 }}" text-anchor="middle" font-size="10" fill="#475569">{{ $point['label'] }}</text>
                @endforeach
            </svg>
        </div>

    @endif
</section>
