@php($berita = $berita ?? null)
@php($currentPhotos = $berita?->fotos ?? collect())
@if ($currentPhotos->isEmpty() && $berita?->gambar)
    @php($currentPhotos = collect([(object) ['path_file' => $berita->gambar]]))
@endif

@if ($errors->any())
    <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
        <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<div class="grid gap-6 lg:grid-cols-2">
    <div class="space-y-5">
        <label class="block text-sm font-semibold text-slate-700">Judul berita
            <input name="judul" value="{{ old('judul', $berita?->judul ?? '') }}" maxlength="255" required class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 focus:border-emerald-600 focus:ring-emerald-600">
        </label>
        <label class="block text-sm font-semibold text-slate-700">Isi berita
            <textarea name="isi" rows="10" maxlength="1000000" required class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 focus:border-emerald-600 focus:ring-emerald-600">{{ old('isi', $berita?->isi ?? '') }}</textarea>
            <span class="mt-1 block text-xs font-normal text-slate-500">Teks akan ditampilkan aman sebagai teks biasa di halaman publik.</span>
        </label>
    </div>

    <div class="space-y-5">
        <div>
            @if ($currentPhotos->isNotEmpty())
                <div class="mb-3 rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <p class="text-sm font-semibold text-slate-700">Gambar saat ini</p>
                    <div class="mt-2 grid grid-cols-2 gap-3 sm:grid-cols-3">
                        @foreach ($currentPhotos as $photo)
                            <img src="{{ asset('storage/'.ltrim($photo->path_file, '/')) }}" alt="Foto berita {{ $berita->judul }} {{ $loop->iteration }}" class="h-28 w-full rounded-lg border border-slate-200 object-cover">
                        @endforeach
                    </div>
                </div>
            @endif
            <label for="fotos" class="block text-sm font-semibold text-slate-700">Foto berita (maksimal 3; JPG, PNG, atau WEBP; maksimal 2 MB per foto)
                <input id="fotos" type="file" name="fotos[]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-emerald-800">
            </label>
            @if ($currentPhotos->isNotEmpty())
                <p class="text-xs text-slate-500">Pilih satu sampai tiga foto baru untuk mengganti semua foto saat ini; kosongkan pilihan untuk mempertahankan foto.</p>
            @endif
        </div>

        <div class="space-y-5">
            <label class="block text-sm font-semibold text-slate-700">Status publikasi
                <select name="status" required class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 focus:border-emerald-600 focus:ring-emerald-600">
                    <option value="draft" @selected(old('status', $berita->status ?? 'draft') === 'draft')>Draft — tidak tampil untuk publik</option>
                    <option value="publish" @selected(old('status', $berita->status ?? 'draft') === 'publish')>Publish — tampil untuk publik</option>
                </select>
            </label>
            <label class="block text-sm font-semibold text-slate-700">Tanggal publikasi
                <input type="date" name="tanggal_publish" value="{{ old('tanggal_publish', $berita?->tanggal_publish?->format('Y-m-d') ?? '') }}" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 focus:border-emerald-600 focus:ring-emerald-600">
                <span class="mt-1 block text-xs font-normal text-slate-500">Tanggal di masa depan akan menahan berita hingga tanggal tersebut.</span>
            </label>
        </div>
    </div>
</div>
