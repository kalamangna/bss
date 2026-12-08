@extends('layouts.admin')

@section('title', 'Detail Wilayah')
@section('page_heading', 'Detail Wilayah')

@section('content')
<div class="space-y-6">
    <header class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-amber-700 hover:text-amber-900">&larr; Kembali ke ringkasan</a>
            <p class="mt-3 text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">Pemetaan kependudukan</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-[#17365d]">{{ $wilayah->lingkungan }}</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $wilayah->kode_wilayah }} · RW {{ $wilayah->rw }} · RT {{ $wilayah->rt }}</p>
        </div>
        <span class="rounded-full px-3 py-1 text-sm font-semibold {{ $wilayah->status_aktif ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $wilayah->status_aktif ? 'Wilayah aktif' : 'Tidak aktif' }}</span>
    </header>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([['Keluarga aktif', $families->count(), 'text-emerald-700'], ['Penduduk aktif', $residents->count(), 'text-blue-700'], ['Wajib pilih', $voters->count(), 'text-violet-700'], ['Keluarga penerima bantuan', $assistance->pluck('keluarga_id')->unique()->count(), 'text-amber-700']] as [$label, $value, $tone])
            <div class="wilayah-summary-card flex min-h-[7.5rem] flex-col items-center justify-center rounded-xl border border-slate-200 bg-white p-5 text-center shadow-sm"><p class="w-full text-center text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</p><p class="mt-2 w-full text-center text-3xl font-bold {{ $tone }}">{{ number_format($value, 0, ',', '.') }}</p></div>
        @endforeach
    </section>

    <section class="grid gap-5 xl:grid-cols-[1.15fr_0.85fr]">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-end justify-between gap-3"><div><p class="text-xs font-bold uppercase tracking-[0.14em] text-emerald-600">Pemetaan usia</p><h2 class="mt-1 text-xl font-bold text-slate-900">Kelompok usia penduduk</h2></div><span class="text-xs text-slate-500">{{ $residents->count() }} penduduk</span></div>
            <div class="mt-5 space-y-4">
                @php $maxAge = max(1, max($ageGroups)); @endphp
                @foreach ($ageGroups as $label => $count)
                    <div><div class="mb-1 flex justify-between gap-3 text-sm"><span class="text-slate-600">{{ $label }}</span><span class="font-bold text-slate-900">{{ number_format($count, 0, ',', '.') }}</span></div><div class="h-3 overflow-hidden rounded-full bg-slate-100"><div class="h-full rounded-full bg-emerald-500" style="width: {{ ($count / $maxAge) * 100 }}%"></div></div></div>
                @endforeach
            </div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-[0.14em] text-emerald-600">Jenis kelamin</p><h2 class="mt-1 text-xl font-bold text-slate-900">Komposisi penduduk</h2>
            <div class="mt-5 space-y-3">@foreach (['Laki-laki' => 'bg-blue-500', 'Perempuan' => 'bg-pink-500', 'Tidak diketahui' => 'bg-slate-400'] as $label => $color)<div class="flex items-center justify-between gap-3 text-sm"><span class="flex items-center gap-2 text-slate-600"><span class="h-3 w-3 rounded-full {{ $color }}"></span>{{ $label }}</span><span class="font-bold text-slate-900">{{ number_format($genderGroups->get($label, 0), 0, ',', '.') }}</span></div>@endforeach</div>
            <div class="mt-6 border-t border-slate-100 pt-5"><p class="text-xs font-bold uppercase tracking-wide text-slate-500">Penerima bantuan</p><p class="mt-1 text-2xl font-bold text-amber-700">{{ number_format($assistance->count(), 0, ',', '.') }}</p><p class="text-xs text-slate-500">riwayat penerimaan keluarga di wilayah ini</p></div>
        </div>
    </section>

    <section class="grid gap-5 xl:grid-cols-2">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm"><p class="text-xs font-bold uppercase tracking-[0.14em] text-emerald-600">Pendidikan</p><h2 class="mt-1 text-xl font-bold text-slate-900">Pendidikan terakhir</h2><div class="mt-5 space-y-3">@forelse ($educationGroups as $label => $count)<div class="flex items-center justify-between border-b border-slate-100 pb-2 text-sm"><span class="text-slate-600">{{ $label }}</span><span class="font-bold text-slate-900">{{ number_format($count, 0, ',', '.') }}</span></div>@empty<p class="text-sm text-slate-500">Belum ada data pendidikan.</p>@endforelse</div></div>
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm"><p class="text-xs font-bold uppercase tracking-[0.14em] text-emerald-600">Bantuan sosial</p><h2 class="mt-1 text-xl font-bold text-slate-900">Bantuan yang tercatat</h2><div class="mt-5 space-y-3">@forelse ($assistance->groupBy(fn ($item) => $item->jenisBantuan?->nama_bantuan ?: 'Jenis bantuan belum diisi')->map->count()->sortDesc() as $label => $count)<div class="flex items-center justify-between border-b border-slate-100 pb-2 text-sm"><span class="text-slate-600">{{ $label }}</span><span class="font-bold text-slate-900">{{ number_format($count, 0, ',', '.') }}</span></div>@empty<p class="text-sm text-slate-500">Belum ada penerima bantuan.</p>@endforelse</div></div>
    </section>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"><div class="border-b border-slate-200 px-6 py-5"><h2 class="text-xl font-bold text-slate-900">Daftar keluarga di wilayah</h2><p class="mt-1 text-sm text-slate-500">{{ $families->count() }} keluarga aktif terhubung ke wilayah ini.</p></div><div class="overflow-x-auto"><table class="min-w-full text-center text-sm"><thead class="bg-slate-50 text-center text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-4 py-3 text-center">No.</th><th class="px-4 py-3 text-center">No KK</th><th class="px-4 py-3 text-center">Kepala keluarga</th><th class="px-4 py-3 text-center">Penduduk</th><th class="px-4 py-3 text-center">Bantuan</th></tr></thead><tbody class="divide-y divide-slate-100 text-center">@forelse ($families as $family)<tr><td class="px-4 py-3 text-center">{{ $loop->iteration }}</td><td class="px-4 py-3 text-center">{{ $family->no_kk }}</td><td class="px-4 py-3 text-center font-medium">{{ $family->nama_kepala_keluarga }}</td><td class="px-4 py-3 text-center">{{ $family->penduduk->count() }}</td><td class="px-4 py-3 text-center">{{ $family->penerimaBantuan->count() }}</td></tr>@empty<tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada keluarga aktif.</td></tr>@endforelse</tbody></table></div></section>
</div>
<style>
    body.dark-mode main .rounded-xl.border-slate-200.bg-white { background: #111827 !important; border-color: #334155 !important; }
    body.dark-mode main .text-slate-900 { color: #f8fafc !important; }
    body.dark-mode main .text-slate-600, body.dark-mode main .text-slate-500 { color: #cbd5e1 !important; }
    body.dark-mode main .border-slate-100, body.dark-mode main .border-slate-200 { border-color: #334155 !important; }
    body.dark-mode main .bg-slate-50, body.dark-mode main .bg-slate-100 { background: #1e293b !important; }
</style>
@endsection
