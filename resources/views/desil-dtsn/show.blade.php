@extends('layouts.admin')

@section('title', 'Detail Desil DTSN')
@section('page_heading', 'Detail Desil DTSN')
@section('content')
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

    <div class="desil-page space-y-5">
        <header class="desil-page-header flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <a href="{{ route('desil-dtsn.index') }}" class="desil-link text-sm font-semibold">&larr; Kembali ke Desil DTSN</a>
                <p class="desil-eyebrow mt-4 text-xs font-semibold uppercase tracking-[0.2em]">Detail Desil Keluarga</p>
                <h1 class="mt-1 text-3xl font-bold tracking-tight">{{ $keluarga->nama_kepala_keluarga }}</h1>
                <p class="mt-1 text-sm text-slate-500">No. KK {{ $keluarga->no_kk }} · {{ $keluarga->wilayah?->lingkungan ?? '-' }} / RW {{ $keluarga->wilayah?->rw ?? '-' }} / RT {{ $keluarga->wilayah?->rt ?? '-' }}</p>
            </div>
            <a href="{{ route('keluarga.show', $keluarga) }}" class="desil-secondary-action inline-flex items-center justify-center rounded-xl px-4 py-2 text-sm font-semibold">Detail keluarga</a>
        </header>

        @if ($errors->any())
            <div class="border-l-4 border-red-600 bg-red-50 px-4 py-3 text-sm text-red-800">
                <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <section class="grid w-full min-w-0 items-stretch gap-6 lg:grid-cols-[0.8fr_1.2fr]">
            <div class="desil-summary-card min-w-0 space-y-5 rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Status periode terbaru</p>
                    <p class="mt-2 text-5xl font-bold text-teal-700">{{ $desilTerbaru?->desil?->nilai ?? '-' }}</p>
                    <p class="mt-1 text-sm text-slate-500">{{ $desilTerbaru?->labelPeriode() ?? 'Belum ada penetapan' }}</p>
                </div>
                <dl class="space-y-3 border-t border-slate-100 pt-4 text-sm">
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Sumber data</dt><dd class="font-semibold text-slate-800">{{ $desilTerbaru?->sumber_data ?? '-' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Tanggal ditetapkan</dt><dd class="font-semibold text-slate-800">{{ $desilTerbaru?->tanggal_ditetapkan?->format('d/m/Y') ?? '-' }}</dd></div>
                    <div class="flex justify-between gap-4"><dt class="text-slate-500">Jumlah histori</dt><dd class="font-semibold text-slate-800">{{ $desilHistory->count() }} periode</dd></div>
                </dl>
            </div>

            <div class="desil-chart-card min-w-0 w-full rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Perjalanan desil</p>
                <h2 class="mt-2 text-xl font-semibold text-slate-900">Grafik riwayat desil keluarga</h2>
                @if ($desilHistory->isEmpty())
                    <p class="mt-8 text-sm text-slate-500">Belum ada data yang dapat digambarkan.</p>
                @else
                    <div class="mt-4 overflow-x-auto">
                        <svg viewBox="0 0 {{ $chartWidth }} {{ $chartHeight }}" role="img" aria-label="Grafik riwayat desil keluarga" class="min-w-[620px] w-full">
                            @foreach (range(1, 10) as $nilai)
                                @php $y = $chartTop + $plotHeight - (($nilai - 1) * $plotHeight / 9); @endphp
                                <line x1="{{ $chartLeft }}" y1="{{ $y }}" x2="{{ $chartWidth - $chartRight }}" y2="{{ $y }}" stroke="#e2e8f0" stroke-width="1" />
                                <text x="{{ $chartLeft - 10 }}" y="{{ $y + 4 }}" text-anchor="end" font-size="11" fill="#64748b">{{ $nilai }}</text>
                            @endforeach
                            @if ($chartPoints->count() > 1)
                                <polyline points="{{ $chartPoints->map(fn ($point) => $point['x'].','.$point['y'])->implode(' ') }}" fill="none" stroke="#0f9f9a" stroke-width="3" stroke-linejoin="round" stroke-linecap="round" />
                            @endif
                            @foreach ($chartPoints as $point)
                                <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="6" fill="#20b2aa" stroke="#0f766e" stroke-width="2"><title>{{ $point['label'] }}: Desil {{ $point['nilai'] }}</title></circle>
                                <text x="{{ $point['x'] }}" y="{{ $chartHeight - 25 }}" text-anchor="middle" font-size="10" fill="#475569">{{ $point['label'] }}</text>
                            @endforeach
                        </svg>
                    </div>
                @endif
            </div>
        </section>

        <section class="desil-detail-card space-y-5 rounded-xl p-6 shadow-sm ring-1 ring-slate-200">
            <div>
                <p class="desil-eyebrow text-xs font-semibold uppercase tracking-[0.2em]">Pembaruan SIKS-NG</p>
                <h2 class="mt-2 text-xl font-semibold">Tetapkan desil untuk periode baru</h2>
                <p class="mt-1 text-sm text-slate-500">Setiap kombinasi tahun dan triwulan hanya dapat memiliki satu penetapan.</p>
            </div>
            <form method="POST" action="{{ route('keluarga.desil-dtsn.store', $keluarga) }}" class="desil-form-panel grid gap-4 rounded-xl border p-4 md:grid-cols-6">
                @csrf
                <input type="hidden" name="context" value="desil">
                <div class="text-center md:col-span-2"><label for="master_desil_dtsn_id" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kategori desil</label><select id="master_desil_dtsn_id" name="master_desil_dtsn_id" required class="mt-1 w-full rounded-lg border-slate-300 text-center text-sm"><option value="">Pilih desil</option>@foreach ($desilOptions as $option)<option value="{{ $option->id }}">Desil {{ $option->nilai }}</option>@endforeach</select></div>
                <div class="text-center"><label for="tahun" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tahun</label><input id="tahun" name="tahun" type="number" min="2000" max="2100" value="{{ now()->year }}" required class="mt-1 w-full rounded-lg border-slate-300 text-center text-sm"></div>
                <div class="text-center"><label for="triwulan" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Triwulan</label><select id="triwulan" name="triwulan" required class="mt-1 w-full rounded-lg border-slate-300 text-center text-sm">@foreach ([1 => 'TW.I', 2 => 'TW.II', 3 => 'TW.III', 4 => 'TW.IV'] as $value => $label)<option value="{{ $value }}" @selected($value === 3)>{{ $label }}</option>@endforeach</select></div>
                <div class="text-center md:col-span-2"><label for="sumber_data" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Sumber data</label><input id="sumber_data" name="sumber_data" value="siks.kemensos.go.id" readonly required class="mt-1 w-full cursor-not-allowed rounded-lg border-slate-300 bg-slate-100 text-center text-sm text-slate-600"></div>
                <div class="text-center"><label for="tanggal_ditetapkan" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal</label><input id="tanggal_ditetapkan" name="tanggal_ditetapkan" type="date" value="{{ now()->format('Y-m-d') }}" class="mt-1 w-full rounded-lg border-slate-300 text-center text-sm"></div>
                <div class="text-center md:col-span-5"><label for="catatan" class="text-xs font-semibold uppercase tracking-wide text-slate-500">Catatan</label><input id="catatan" name="catatan" class="mt-1 w-full rounded-lg border-slate-300 text-center text-sm"></div>
                <div class="flex items-end"><button type="submit" class="desil-primary-action w-full rounded-xl px-4 py-2 text-sm font-semibold">Simpan desil</button></div>
            </form>
        </section>

        <section class="desil-detail-card overflow-hidden rounded-xl shadow-sm ring-1 ring-slate-200">
            <div class="border-b border-slate-200 px-6 py-5"><h2 class="text-lg font-semibold text-slate-900">Histori penetapan desil</h2></div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-center text-sm"><thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-4 py-3">No. Urut</th><th class="px-4 py-3">No. KK</th><th class="px-4 py-3">Kepala Keluarga</th><th class="px-4 py-3">Periode</th><th class="px-4 py-3">Desil</th><th class="px-4 py-3">Sumber</th><th class="px-4 py-3">Tanggal</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">@forelse ($desilHistory->sortByDesc(fn ($item) => sprintf('%04d-%d', $item->tahun, $item->triwulan)) as $index => $item)<tr><td class="px-4 py-3 font-medium">{{ $index + 1 }}</td><td class="px-4 py-3">{{ $keluarga->no_kk }}</td><td class="px-4 py-3">{{ $keluarga->nama_kepala_keluarga }}</td><td class="px-4 py-3 font-medium">{{ $item->labelPeriode() }}</td><td class="px-4 py-3">Desil {{ $item->desil->nilai }}</td><td class="px-4 py-3">{{ $item->sumber_data }}</td><td class="px-4 py-3">{{ $item->tanggal_ditetapkan?->format('d/m/Y') ?? '-' }}</td></tr>@empty<tr><td colspan="7" class="px-6 py-8 text-center text-sm text-slate-500">Belum ada histori desil DTSN untuk keluarga ini.</td></tr>@endforelse</tbody>
                </table>
            </div>
        </section>
    </div>

    <style>
        body.dark-mode .desil-summary-card,
        body.dark-mode .desil-chart-card {
            background: #111827 !important;
            border-color: #334155 !important;
            color: #e2e8f0 !important;
            box-shadow: none !important;
        }

        body.dark-mode .desil-summary-card .text-slate-500,
        body.dark-mode .desil-chart-card .text-slate-500 {
            color: #cbd5e1 !important;
        }

        body.dark-mode .desil-summary-card .text-slate-800,
        body.dark-mode .desil-chart-card .text-slate-800,
        body.dark-mode .desil-chart-card h2 {
            color: #f8fafc !important;
        }

        body.dark-mode .desil-summary-card .border-slate-100 {
            border-color: #334155 !important;
        }
    </style>
@endsection
