@php($pengumuman = $pengumuman ?? null)

@if ($errors->any())
    <div role="alert" class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
        <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<div class="grid gap-6 lg:grid-cols-2">
    <div class="space-y-5">
        <label class="block text-sm font-semibold text-slate-700">Judul pengumuman
            <input name="judul" value="{{ old('judul', $pengumuman?->judul ?? '') }}" maxlength="255" required class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 focus:border-emerald-600 focus:ring-emerald-600">
        </label>
        <label class="block text-sm font-semibold text-slate-700">Isi pengumuman
            <textarea name="isi" rows="12" maxlength="1000000" required class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 focus:border-emerald-600 focus:ring-emerald-600">{{ old('isi', $pengumuman?->isi ?? '') }}</textarea>
            <span class="mt-1 block text-xs font-normal text-slate-500">Isi ditampilkan sebagai teks biasa di halaman publik.</span>
        </label>
    </div>
    <div class="space-y-5">
        @if ($pengumuman?->gambar)
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                <p class="text-sm font-semibold text-slate-700">Gambar saat ini</p>
                <img src="{{ asset('storage/'.ltrim($pengumuman->gambar, '/')) }}" alt="Gambar {{ $pengumuman->judul }}" class="mt-2 h-40 w-full rounded-lg object-cover">
            </div>
        @endif
        <label class="block text-sm font-semibold text-slate-700">Gambar pengumuman (JPG, PNG, atau WEBP; maksimal 2 MB)
            <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-emerald-800">
        </label>
        @if ($pengumuman?->gambar)
            <p class="-mt-3 text-xs text-slate-500">Kosongkan pilihan gambar untuk mempertahankan gambar saat ini.</p>
        @endif
        <label class="block text-sm font-semibold text-slate-700">Status publikasi
            <select name="status" required class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 focus:border-emerald-600 focus:ring-emerald-600">
                <option value="draft" @selected(old('status', $pengumuman->status ?? 'draft') === 'draft')>Draft — tidak tampil untuk publik</option>
                <option value="publish" @selected(old('status', $pengumuman->status ?? 'draft') === 'publish')>Publish — tampil untuk publik</option>
            </select>
        </label>
        <label class="block text-sm font-semibold text-slate-700">Tanggal publikasi
            <input type="date" name="tanggal_publish" value="{{ old('tanggal_publish', $pengumuman?->tanggal_publish?->format('Y-m-d') ?? '') }}" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 focus:border-emerald-600 focus:ring-emerald-600">
            <span class="mt-1 block text-xs font-normal text-slate-500">Tanggal masa depan menahan pengumuman sampai tanggal tersebut.</span>
        </label>
    </div>
</div>