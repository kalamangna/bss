@extends('layouts.admin')

@section('title', 'Lapor Bongki')

@section('content')
    <style>
        .lapor-admin-filter-field {
            min-height: 2.5rem;
            padding: 0.625rem 0.875rem;
            border: 1px solid #dbe4ef;
            background: linear-gradient(180deg, #fff 0%, #f8fafc 100%);
            box-shadow: inset 0 1px 2px rgb(15 23 42 / 7%), 0 2px 3px rgb(15 23 42 / 9%);
            transition: border-color 180ms ease, box-shadow 180ms ease, background 180ms ease;
        }

        .lapor-admin-filter-field:focus {
            border-color: #86b8a5;
            background: linear-gradient(180deg, #fff 0%, #f8fafc 100%);
            box-shadow: inset 0 1px 2px rgb(15 23 42 / 5%), 0 2px 4px rgb(15 23 42 / 9%), 0 0 0 3px rgb(16 185 129 / 12%);
            outline: none;
        }
    </style>
    @php
        $statusLabels = ['MENUNGGU' => 'Menunggu', 'DIPROSES' => 'Diproses', 'SELESAI' => 'Selesai', 'DITOLAK' => 'Ditolak'];
        $statusClasses = ['MENUNGGU' => 'bg-amber-100 text-amber-800', 'DIPROSES' => 'bg-blue-100 text-blue-800', 'SELESAI' => 'bg-emerald-100 text-emerald-800', 'DITOLAK' => 'bg-rose-100 text-rose-800'];
        $statusCards = [
            ['status' => 'MENUNGGU', 'label' => 'Menunggu', 'count_label' => 'Laporan', 'icon' => '<circle cx="12" cy="12" r="8"/><path d="M12 7v5l3 2"/>', 'icon_class' => 'bg-amber-50 text-amber-600'],
            ['status' => 'DIPROSES', 'label' => 'Diproses', 'count_label' => 'Laporan', 'icon' => '<path d="M20 7v5h-5M4 17v-5h5"/><path d="M5.6 9a7 7 0 0 1 11.6-2L20 12M4 12l2.8 5a7 7 0 0 0 11.6-2"/>', 'icon_class' => 'bg-sky-50 text-sky-600'],
            ['status' => 'SELESAI', 'label' => 'Selesai', 'count_label' => 'Laporan', 'icon' => '<path d="m5 12 4 4L19 6"/>', 'icon_class' => 'bg-emerald-50 text-emerald-600'],
            ['status' => 'DITOLAK', 'label' => 'Ditolak', 'count_label' => 'Laporan', 'icon' => '<path d="m7 7 10 10M17 7 7 17"/>', 'icon_class' => 'bg-rose-50 text-rose-600'],
        ];
    @endphp
    <div class="admin-glass-page">
        <header>
            <h1 class="mt-1 text-2xl font-black text-[#17365d]">Lapor Bongki</h1>
            <p class="mt-1 text-sm text-slate-500">Tinjau laporan warga dan perbarui status tindak lanjut.</p>
        </header>

        <section class="admin-glass-card-grid grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan status laporan">
            @foreach ($statusCards as $card)
                <article class="lapor-status-card flex items-center gap-4 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $card['icon_class'] }}" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $card['icon'] !!}</svg>
                    </span>
                    <div class="min-w-0">
                        <p class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ $card['label'] }}</p>
                        <div class="mt-0.5 flex items-baseline gap-2">
                            <p class="text-2xl font-black leading-none text-slate-900">{{ number_format((int) ($counts[$card['status']] ?? 0), 0, ',', '.') }}</p>
                            <span class="text-xs text-slate-400">{{ $card['count_label'] }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <form method="GET" action="{{ route('lapor-bongki-admin.index') }}" class="grid gap-3 border-b border-slate-100 p-4 sm:grid-cols-2 xl:grid-cols-[minmax(15rem,1.4fr)_minmax(10rem,0.8fr)_minmax(10rem,0.8fr)_auto]">
                <label for="search" class="sr-only">Cari ID laporan, nama pelapor, NIK, lokasi, atau uraian</label>
                <input id="search" name="search" value="{{ $filters['search'] ?? '' }}" maxlength="100" placeholder="Cari kode laporan, nama pelapor, atau uraian..." class="lapor-admin-filter-field min-w-0 w-full rounded-xl text-sm placeholder:text-slate-400 focus:ring-emerald-100" />
                <label for="kategori" class="sr-only">Filter kategori</label>
                <select id="kategori" name="kategori" class="lapor-admin-filter-field w-full rounded-xl text-sm focus:ring-emerald-100">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category }}" @selected(($filters['kategori'] ?? '') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
                <label for="status" class="sr-only">Filter status</label>
                <select id="status" name="status" class="lapor-admin-filter-field w-full rounded-xl text-sm focus:ring-emerald-100">
                    <option value="">Semua status</option>
                    @foreach ($statusLabels as $status => $label)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bss-filter-control w-full xl:w-auto">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M8.5 3a5.5 5.5 0 1 0 3.46 9.78l3.63 3.63a.75.75 0 1 0 1.06-1.06l-3.63-3.63A5.5 5.5 0 0 0 8.5 3ZM4.5 8.5a4 4 0 1 1 8 0 4 4 0 0 1-8 0Z" clip-rule="evenodd"/></svg>
                    Cari
                </button>
            </form>
            <div class="overflow-x-auto">
                <table class="min-w-[980px] text-center text-xs">
                    <thead class="bg-slate-50/80">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Kode Laporan</th>
                            <th class="px-4 py-3">Nama Pelapor</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Lokasi</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reports as $report)
                            <tr class="border-t border-slate-100 transition hover:bg-slate-50/70">
                                <td class="px-4 py-3 text-slate-500">{{ $reports->firstItem() + $loop->index }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-xs font-normal text-slate-700">{{ $report->kode_laporan ?? 'Tidak tersedia' }}</td>
                                <td class="px-4 py-3">
                                    <p class="text-xs font-normal text-slate-800">{{ $report->nama_pelapor }}</p>
                                    <p class="mt-1 text-xs font-normal text-slate-400">••••••••••••{{ substr($report->nik_pelapor, -4) }}</p>
                                </td>
                                <td class="px-4 py-3 text-xs font-normal text-slate-700">{{ $report->kategori }}</td>
                                <td class="max-w-40 truncate px-4 py-3 text-xs font-normal text-slate-600" title="{{ $report->lokasi }}">{{ $report->lokasi }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-normal {{ $statusClasses[$report->status] ?? 'bg-slate-100 text-slate-700' }}">{{ $statusLabels[$report->status] ?? $report->status }}</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-xs font-normal text-slate-600">
                                    <p>{{ $report->created_at->locale('id')->translatedFormat('d M Y') }}</p>
                                    <p class="mt-1 text-xs font-normal text-slate-400">{{ $report->created_at->format('H:i') }} WITA</p>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('lapor-bongki-admin.show', $report) }}" aria-label="Lihat laporan #{{ $report->id }}" title="Lihat detail" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-sky-600 transition hover:bg-sky-50 hover:text-sky-800">
                                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 4.5c-4.1 0-7.3 3.1-8.5 5.5 1.2 2.4 4.4 5.5 8.5 5.5s7.3-3.1 8.5-5.5C17.3 7.6 14.1 4.5 10 4.5Zm0 9a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7Zm0-1.5a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-10 text-center text-sm text-slate-500">Belum ada laporan yang sesuai dengan filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($reports->hasPages())
                <div class="border-t border-slate-100 px-4 py-3">{{ $reports->links() }}</div>
            @endif
        </section>
    </div>
@endsection
