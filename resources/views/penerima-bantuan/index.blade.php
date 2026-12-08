@extends('layouts.admin')

@section('title', 'Penerima Bantuan')
@section('page_heading', 'Penerima Bantuan')
@section('content')
    <div class="assistance-page space-y-4">
        <header class="assistance-page-header space-y-0.5">
            <h1 class="text-3xl font-semibold tracking-tight leading-tight">Penerima Bantuan</h1>
            <p class="-mt-0.5 text-sm text-slate-500">Hubungkan keluarga dengan satu atau lebih program bantuan.</p>
        </header>
        @if ($errors->any())<div class="border-l-4 border-red-600 bg-red-50 px-4 py-3 text-red-800"><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        <form method="GET" action="{{ route('penerima-bantuan.index') }}" class="assistance-card grid gap-3 p-4 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-end">
            <label class="block text-sm font-medium">
                Cari penerima bantuan
                <input type="search" name="search" value="{{ $search }}" placeholder="No. KK atau nama kepala keluarga" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
            </label>
            <div class="flex gap-2">
                <button type="submit" class="bss-filter-control">Cari</button>
                <a href="{{ route('penerima-bantuan.index') }}" class="bss-filter-control">Reset</a>
            </div>
        </form>

        <section id="penerima-registered-card" class="assistance-card overflow-hidden">
            <div class="flex items-center justify-between gap-4 border-b border-slate-200 px-6 py-5">
                <div>
                    <h2 class="text-lg font-semibold">Daftar penerima</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $penerima->count() }} catatan bantuan.</p>
                </div>
                <button type="button" id="toggle-penerima-form" class="penerima-region-action inline-flex h-10 items-center justify-center px-4 text-sm font-semibold">
                    + Tambah penerima
                </button>
            </div>
            <div class="overflow-x-auto"><table class="min-w-full text-left text-sm"><thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-6 py-3 text-center">No.</th><th class="px-6 py-3 text-center">No. KK</th><th class="px-6 py-3 text-center">KEPALA KELUARGA</th><th class="px-6 py-3 text-center">Bantuan</th><th class="px-6 py-3 text-center">Status</th><th class="px-6 py-3 text-center">Periode</th><th class="px-6 py-3 text-center">Aksi</th></tr></thead><tbody class="divide-y divide-slate-100">@forelse ($penerima as $item)<tr><td class="whitespace-nowrap px-6 py-4 text-center text-slate-600">{{ $loop->iteration }}</td><td class="whitespace-nowrap px-6 py-4 text-center">{{ $item->keluarga->no_kk }}</td><td class="whitespace-nowrap px-6 py-4 text-center">{{ $item->keluarga->nama_kepala_keluarga ?: '-' }}</td><td class="px-6 py-4 text-center">{{ $item->jenisBantuan->nama_bantuan }}</td><td class="px-6 py-4 text-center">{{ $item->status }}</td><td class="px-6 py-4 text-center">{{ $item->tanggal_mulai?->format('d/m/Y') ?: '-' }} - {{ $item->tanggal_selesai?->format('d/m/Y') ?: 'berjalan' }}</td><td class="px-6 py-4 text-center"><div class="flex items-center justify-center gap-2"><a href="{{ route('penerima-bantuan.edit', $item) }}" class="edit-toggle inline-flex h-9 w-9 items-center justify-center rounded-lg" title="Edit penerima bantuan" aria-label="Edit penerima bantuan"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4 16.5-.7 3.2 3.2-.7L18 7.5 15.5 5 4 16.5Z"/><path d="m14.5 6 3.5 3.5"/></svg></a><form action="{{ route('penerima-bantuan.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus data penerima bantuan ini? Data keluarga dan penduduk tetap aman.')">@csrf @method('DELETE')<button type="submit" class="penerima-delete-toggle inline-flex h-9 w-9 items-center justify-center rounded-lg" title="Hapus penerima bantuan" aria-label="Hapus penerima bantuan"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2L19 7"/><path d="M9 7V4h6v3"/><path d="M10 11v5M14 11v5"/></svg></button></form></div></td></tr>@empty<tr><td colspan="7" class="px-6 py-10 text-center text-slate-500">Belum ada penerima bantuan.</td></tr>@endforelse</tbody></table></div>
        </section>

        <form id="penerima-form" action="{{ route('penerima-bantuan.store') }}" method="POST" class="assistance-card {{ $errors->any() ? '' : 'hidden ' }}space-y-5 p-6">
                @csrf
                <div class="flex items-start justify-between gap-4">
                    <h2 class="text-lg font-semibold">Tambah penerima</h2>
                    <button type="button" id="cancel-penerima-form" class="assistance-secondary-action rounded-lg px-3 py-2 text-sm font-semibold">Kembali</button>
                </div>
                <label class="block text-sm font-medium">Keluarga<select name="keluarga_id" required class="mt-1 block w-full border-slate-300 px-3 py-2"><option value="">Pilih keluarga</option>@foreach ($keluarga as $item)<option value="{{ $item->id }}">{{ $item->no_kk }} - {{ $item->nama_kepala_keluarga }}</option>@endforeach</select></label>
                <fieldset class="block text-sm font-medium"><legend>Jenis bantuan</legend><div class="mt-2 grid gap-2 sm:grid-cols-2">@foreach ($jenisBantuan as $item)<label class="assistance-option flex items-center gap-2 border px-3 py-2 font-normal"><input type="checkbox" name="bantuan_ids[]" value="{{ $item->id }}" @checked(in_array($item->id, old('bantuan_ids', []), true)) class="border-slate-300 text-amber-600 focus:ring-amber-600">{{ $item->nama_bantuan }}</label>@endforeach</div></fieldset>
                <label class="block text-sm font-medium">Status<input name="status" value="{{ old('status', 'AKTIF') }}" required class="mt-1 block w-full border-slate-300 px-3 py-2"></label>
                <div class="grid grid-cols-2 gap-3"><label class="block text-sm font-medium">Mulai<input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" class="mt-1 block w-full border-slate-300 px-3 py-2"></label><label class="block text-sm font-medium">Selesai<input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" class="mt-1 block w-full border-slate-300 px-3 py-2"></label></div>
                <label class="block text-sm font-medium">Keterangan<textarea name="keterangan" rows="3" class="mt-1 block w-full border-slate-300 px-3 py-2">{{ old('keterangan') }}</textarea></label>
                <button type="submit" class="assistance-primary-action w-full rounded-lg px-4 py-2.5 text-sm font-semibold">Simpan penerima</button>
            </form>
    </div>

    <style>
        .assistance-page .penerima-delete-toggle {
            display: inline-flex;
            flex: 0 0 2.25rem;
            width: 2.25rem !important;
            min-width: 2.25rem;
            height: 2.25rem !important;
            padding: 0 !important;
            align-items: center;
            justify-content: center;
        }

        .assistance-page .penerima-delete-toggle svg {
            display: block;
            flex: 0 0 1.25rem;
            width: 1.25rem !important;
            height: 1.25rem !important;
            stroke-width: 2.2 !important;
        }

        .assistance-page .penerima-region-action {
            height: 2.5rem;
            border: 1px solid #a45e37;
            border-radius: 0.75rem;
            background: #a45e37;
            color: #fff;
            padding: 0 1rem;
            box-shadow: 0 6px 18px rgba(67, 48, 31, 0.14);
            transition: background-color 180ms ease, border-color 180ms ease, box-shadow 180ms ease, transform 180ms ease;
        }

        .assistance-page .penerima-region-action:hover,
        .assistance-page .penerima-region-action:focus-visible {
            border-color: #874b2d;
            background: #874b2d;
            color: #fff;
        }

        body.dark-mode .assistance-page .penerima-region-action {
            border-color: #875438;
            background: #875438;
            color: #fff;
        }

        body.dark-mode .assistance-page .penerima-region-action:hover,
        body.dark-mode .assistance-page .penerima-region-action:focus-visible {
            border-color: #a45e37;
            background: #a45e37;
            color: #fff;
        }

    </style>

    <script>
        const togglePenerimaForm = document.getElementById('toggle-penerima-form');
        const penerimaForm = document.getElementById('penerima-form');
        const penerimaRegisteredCard = document.getElementById('penerima-registered-card');
        const cancelPenerimaForm = document.getElementById('cancel-penerima-form');

        togglePenerimaForm?.addEventListener('click', () => {
            penerimaRegisteredCard?.classList.add('hidden');
            penerimaForm?.classList.remove('hidden');
            penerimaForm?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });

        cancelPenerimaForm?.addEventListener('click', () => {
            penerimaForm?.classList.add('hidden');
            penerimaRegisteredCard?.classList.remove('hidden');
            penerimaRegisteredCard?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });

        @if ($errors->any())
            penerimaRegisteredCard?.classList.add('hidden');
        @endif
    </script>
@endsection
