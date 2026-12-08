@extends('layouts.public')

@section('title', 'Status Laporan')

@section('content')
    @php
        $statusLabels = ['MENUNGGU' => 'Menunggu Verifikasi', 'DIPROSES' => 'Sedang Diproses', 'SELESAI' => 'Selesai', 'DITOLAK' => 'Tidak Dapat Ditindaklanjuti'];
        $statusClasses = ['MENUNGGU' => 'border-amber-200 bg-amber-50 text-amber-800', 'DIPROSES' => 'border-blue-200 bg-blue-50 text-blue-800', 'SELESAI' => 'border-emerald-200 bg-emerald-50 text-emerald-800', 'DITOLAK' => 'border-rose-200 bg-rose-50 text-rose-800'];
    @endphp
    <section class="mx-auto max-w-3xl px-5 py-10 sm:px-8 sm:py-14">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
            <div class="flex flex-col justify-between gap-4 border-b border-slate-100 pb-5 sm:flex-row sm:items-start">
                <div>
                    <p class="public-title-eyebrow text-xs font-bold uppercase tracking-wider text-emerald-700">Lapor Bongki</p>
                    <h1 class="public-title mt-1 text-2xl font-black text-[#17365d]">Perkembangan Laporan</h1>
                    <p class="mt-2 text-sm text-slate-500">Kode: <span class="font-mono font-bold text-slate-700">••••••••••••</span></p>
                </div>
                <span class="inline-flex w-fit rounded-full border px-3 py-1.5 text-xs font-bold {{ $statusClasses[$report->status] ?? 'border-slate-200 bg-slate-50 text-slate-700' }}">{{ $statusLabels[$report->status] ?? $report->status }}</span>
            </div>
            <dl class="mt-5 grid gap-3 sm:grid-cols-2">
                <div class="rounded-xl bg-slate-50 p-4">
                    <dt class="text-xs text-slate-500">Kategori laporan</dt>
                    <dd class="mt-1 text-sm font-bold text-slate-800">{{ $report->kategori }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <dt class="text-xs text-slate-500">Tanggal laporan</dt>
                    <dd class="mt-1 text-sm font-bold text-slate-800">{{ $report->created_at->format('d-m-Y H:i') }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 p-4 sm:col-span-2">
                    <dt class="text-xs text-slate-500">Lokasi kejadian</dt>
                    <dd class="mt-1 text-sm font-bold text-slate-800">{{ $report->lokasi }}</dd>
                </div>
            </dl>

            <div class="mt-8">
                <h2 class="text-lg font-black text-[#17365d]">Riwayat tindak lanjut</h2>
                <ol class="relative mt-5 space-y-5 border-l-2 border-emerald-100 pl-5">
                    @forelse ($report->histories as $history)
                        <li class="relative">
                            <span class="absolute -left-[1.68rem] top-1 flex h-4 w-4 items-center justify-center rounded-full border-2 border-white bg-emerald-500 ring-2 ring-emerald-100" aria-hidden="true"></span>
                            <p class="text-sm font-bold text-slate-800">{{ $statusLabels[$history->status] ?? $history->status }}</p>
                            <time class="mt-0.5 block text-xs text-slate-500" datetime="{{ $history->created_at->toIso8601String() }}">{{ $history->created_at->format('d-m-Y H:i') }}</time>
                            @if ($history->catatan_publik)
                                <p class="mt-2 rounded-lg border border-slate-100 bg-slate-50 p-3 text-sm leading-6 text-slate-700">{{ $history->catatan_publik }}</p>
                            @endif
                        </li>
                    @empty
                        <li class="text-sm text-slate-500">Belum ada pembaruan tindak lanjut.</li>
                    @endforelse
                </ol>
            </div>
            <div class="mt-8 flex flex-col gap-3 border-t border-slate-100 pt-5 sm:flex-row">
                <a href="{{ route('public.lapor-bongki.status') }}" class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-700">Cek Laporan Lain</a>
                <a href="{{ route('public.lapor-bongki.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-5 py-3 text-sm font-bold text-slate-700 hover:bg-slate-50">Kembali</a>
            </div>
        </div>
    </section>
@endsection
