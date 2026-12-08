@if ($errors->any())
    <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
        <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

@php($currentPhotos = isset($galeri) ? $galeri->fotos : collect())

<div class="grid gap-6 lg:grid-cols-2">
    <div class="space-y-5">
        <label class="block text-sm font-semibold text-slate-700">Judul dokumentasi
            <input name="judul" value="{{ old('judul', $galeri->judul ?? '') }}" maxlength="255" required class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 focus:border-emerald-600 focus:ring-emerald-600">
        </label>
        <label class="block text-sm font-semibold text-slate-700">Deskripsi <span class="font-normal text-slate-500">(opsional)</span>
            <textarea name="deskripsi" rows="7" maxlength="5000" class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 focus:border-emerald-600 focus:ring-emerald-600">{{ old('deskripsi', $galeri->deskripsi ?? '') }}</textarea>
        </label>
    </div>
    <div class="space-y-5">
        <label for="fotos" class="block text-sm font-semibold text-slate-700">Foto kegiatan (pilih maksimal 3 foto; JPG, PNG, atau WEBP; maksimal 2 MB per foto)
            <input id="fotos" type="file" name="fotos[]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple @required(! isset($galeri)) class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-emerald-800">
        </label>
        <p class="-mt-4 text-xs text-slate-500">Pilih satu sampai tiga foto sekaligus. Saat mengedit, pilih foto baru untuk mengganti semua foto yang tersimpan; kosongkan pilihan untuk mempertahankan foto saat ini.</p>
        @if ($currentPhotos->isNotEmpty())
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3">
                <div @class([
                    'grid gap-3',
                    'grid-cols-1' => $currentPhotos->count() === 1,
                    'grid-cols-2' => $currentPhotos->count() === 2,
                    'grid-cols-3' => $currentPhotos->count() === 3,
                ])>
                    @foreach ($currentPhotos as $photo)
                        <img src="{{ asset('storage/'.ltrim($photo->path_file, '/')) }}" alt="Foto {{ $galeri->judul }} {{ $loop->iteration }}" class="h-32 w-full rounded-lg object-cover">
                    @endforeach
                </div>
                <p class="mt-2 text-xs text-slate-500">Foto saat ini.</p>
            </div>
        @endif
        <label class="block text-sm font-semibold text-slate-700">Status publikasi
            <select name="status" required class="mt-1 block w-full rounded-lg border-slate-300 px-3 py-2 focus:border-emerald-600 focus:ring-emerald-600">
                <option value="aktif" @selected(old('status', $galeri->status ?? 'aktif') === 'aktif')>Aktif — tampil di halaman publik</option>
                <option value="nonaktif" @selected(old('status', $galeri->status ?? 'aktif') === 'nonaktif')>Nonaktif — disembunyikan dari publik</option>
            </select>
        </label>
    </div>
</div>
