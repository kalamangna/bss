@extends('layouts.admin')

@section('title', 'Persuratan')
@section('page_heading', 'Persuratan')

@section('content')
    @php
        $statusStyles = [
            'MENUNGGU' => 'bg-amber-100 text-amber-800',
            'DIPROSES' => 'bg-sky-100 text-sky-800',
            'SELESAI' => 'bg-emerald-100 text-emerald-800',
            'DITOLAK' => 'bg-rose-100 text-rose-800',
        ];
        $summaryCards = [
            ['status' => 'MENUNGGU', 'label' => 'Menunggu', 'icon' => '◷', 'iconClass' => 'bg-amber-50 text-amber-600'],
            ['status' => 'DIPROSES', 'label' => 'Diproses', 'icon' => '↻', 'iconClass' => 'bg-sky-50 text-sky-600'],
            ['status' => 'SELESAI', 'label' => 'Selesai', 'icon' => '✓', 'iconClass' => 'bg-emerald-50 text-emerald-600'],
            ['status' => 'DITOLAK', 'label' => 'Ditolak', 'icon' => '×', 'iconClass' => 'bg-rose-50 text-rose-600'],
        ];
    @endphp

    <div class="admin-glass-page">
    <header class="space-y-1">
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Persuratan</h1>
        <p class="text-sm text-slate-500">Kelola data permohonan surat masuk dan status pelayanannya.</p>
    </header>

    <section class="admin-glass-card-grid grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan status permohonan">
        @foreach ($summaryCards as $card)
            <article class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl text-xl font-bold {{ $card['iconClass'] }}" aria-hidden="true">{{ $card['icon'] }}</span>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-slate-500">{{ $card['label'] }}</p>
                    <p class="mt-0.5 text-2xl font-bold leading-none text-slate-900">{{ number_format((int) ($counts[$card['status']] ?? 0)) }} <span class="text-xs font-medium text-slate-400">Permohonan</span></p>
                </div>
            </article>
        @endforeach
    </section>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <form method="GET" action="{{ route('permohonan-layanan.index') }}" class="grid gap-3 border-b border-slate-100 p-4 sm:grid-cols-2 xl:grid-cols-[minmax(15rem,1.4fr)_minmax(10rem,0.8fr)_minmax(10rem,0.8fr)_minmax(9rem,0.7fr)_auto]">
            <label class="sr-only" for="search">Cari nomor permohonan atau nama pemohon</label>
            <input id="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari No. Permohonan atau Nama Pemohon" class="min-w-0 rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm shadow-sm">
            <label class="sr-only" for="pemohon">Filter pemohon</label>
            <select id="pemohon" name="pemohon" class="rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm">
                <option value="">Semua Pemohon</option>
                <option value="bongki" @selected(($filters['pemohon'] ?? '') === 'bongki')>Penduduk Bongki</option>
                <option value="luar" @selected(($filters['pemohon'] ?? '') === 'luar')>Penduduk Luar Bongki</option>
            </select>
            <label class="sr-only" for="jenis_layanan">Filter jenis surat</label>
            <select id="jenis_layanan" name="jenis_layanan" class="rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm">
                <option value="">Semua Jenis Surat</option>
                @foreach ($jenisLayanan as $layanan)
                    <option value="{{ $layanan->slug }}" @selected(($filters['jenis_layanan'] ?? '') === $layanan->slug)>{{ $layanan->nama_layanan }}</option>
                @endforeach
            </select>
            <label class="sr-only" for="status">Filter status</label>
            <select id="status" name="status" class="rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm">
                <option value="">Semua Status</option>
                @foreach (['MENUNGGU', 'DIPROSES', 'SELESAI', 'DITOLAK'] as $status)
                    <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <button type="submit" class="bss-filter-control w-full xl:w-auto">Cari</button>
                @if ($filters !== [])
                    <a href="{{ route('permohonan-layanan.index') }}" class="bss-filter-control">Reset</a>
                @endif
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-center text-sm">
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th scope="col" class="px-5 py-4">No</th>
                        <th scope="col" class="px-5 py-4">No. Permohonan</th>
                        <th scope="col" class="px-5 py-4">Tanggal</th>
                        <th scope="col" class="px-5 py-4">Pemohon</th>
                        <th scope="col" class="px-5 py-4">Jenis Surat</th>
                        <th scope="col" class="px-5 py-4">Status</th>
                        <th scope="col" class="px-5 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($permohonan as $item)
                        <tr class="hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-4 text-slate-500">{{ $permohonan->firstItem() + $loop->index }}</td>
                            <td class="whitespace-nowrap px-5 py-4 font-mono text-xs font-semibold text-slate-800">{{ $item->nomor_permohonan }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $item->created_at->format('d/m/Y') }}</td>
                            <td class="min-w-48 px-5 py-4">
                                <p class="font-bold text-slate-900">{{ $item->nama_pemohon }}</p>
                                @if (isset($item->data_layanan['warga_kelurahan']))
                                    <span class="mt-1 inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-bold text-emerald-700">{{ $item->data_layanan['warga_kelurahan'] ? 'Penduduk Bongki' : 'Penduduk Luar Bongki' }}</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-md border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">{{ $item->jenisLayanan->nama_layanan }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-full px-3 py-1.5 text-[11px] font-extrabold {{ $statusStyles[$item->status] ?? 'bg-slate-100 text-slate-700' }}">{{ $item->status }}</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <a href="{{ route('permohonan-layanan.show', $item) }}" aria-label="Lihat detail permohonan {{ $item->nomor_permohonan }}" title="Lihat detail" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-teal-700 transition hover:border-teal-200 hover:bg-teal-50 hover:text-teal-900 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path d="M10 4.5c-4.2 0-7.7 2.9-9 5.5 1.3 2.6 4.8 5.5 9 5.5s7.7-2.9 9-5.5c-1.3-2.6-4.8-5.5-9-5.5Zm0 9a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7Zm0-1.5a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"/>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-12 text-center text-sm text-slate-500">Belum ada permohonan yang sesuai dengan filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($permohonan->hasPages())
            <div class="border-t border-slate-100 p-5">{{ $permohonan->links() }}</div>
        @endif
    </section>
    </div>
@endsection
