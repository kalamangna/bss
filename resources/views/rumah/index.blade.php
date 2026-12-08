@extends('layouts.admin')

@section('title', 'Rumah')
@section('page_heading', 'Data Rumah')
@section('content')
    <div class="house-detail-page space-y-4">
        <header class="house-detail-page-header flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-0.5">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">BSS Bongki</p>
                <h1 class="text-3xl font-semibold tracking-tight leading-tight">Daftar rumah</h1>
                <p class="-mt-0.5 text-sm text-slate-500">Kelola data rumah dan hubungan rumah dengan keluarga.</p>
            </div>
            <button type="button" id="toggle-rumah-form" class="house-detail-primary-action add-family-btn inline-flex h-10 items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-slate-200 focus:ring-offset-0 sm:translate-y-2">
                + Tambah rumah
            </button>
        </header>

        @if ($errors->any())
            <div class="border-l-4 border-red-600 bg-red-50 px-4 py-3 text-red-800">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="GET" action="{{ route('rumah.index') }}" class="house-detail-card grid gap-3 p-4 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-end">
            <label class="block text-sm font-medium">
                Cari rumah
                <input type="search" name="search" value="{{ $search }}" placeholder="NIK, No. KK, atau nama" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
            </label>
            <div class="flex gap-2">
                <button type="submit" class="bss-filter-control">Cari</button>
                <a href="{{ route('rumah.index') }}" class="bss-filter-control">Reset</a>
            </div>
        </form>

        <section class="house-detail-card overflow-visible">
            <div class="border-b border-slate-200 px-6 py-5">
                <h2 class="text-lg font-semibold">Daftar rumah</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $rumah->count() }} rumah terdaftar.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-center align-middle">No.</th>
                            <th class="px-6 py-3 text-center align-middle">No. KK</th>
                            <th class="px-6 py-3 text-center align-middle">NIK</th>
                            <th class="px-6 py-3 text-center align-middle">Kepala keluarga</th>
                            <th class="px-6 py-3 text-center align-middle">Kepemilikan</th>
                            <th class="px-6 py-3 text-center align-middle">Kondisi</th>
                            <th class="px-6 py-3 text-center align-middle">Lantai / Atap</th>
                            <th class="px-6 py-3 text-center align-middle">Banjir</th>
                            <th class="px-6 py-3 text-center align-middle">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($rumah as $item)
                            @php
                                $linkedKeluarga = $item->keluarga->pluck('id')->all();
                                $kepalaKeluarga = $item->keluarga->first()->nama_kepala_keluarga ?? '-';
                                $noKk = $item->keluarga->first()->no_kk ?? '-';
                                $nikKepala = $item->keluarga->first()?->penduduk->firstWhere('hubungan_keluarga', 'Kepala Keluarga')?->nik ?? '-';
                            @endphp
                            <tr>
                                <td class="px-4 py-4 text-center font-medium text-slate-500 align-middle">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 text-center align-middle">{{ $noKk }}</td>
                                <td class="px-6 py-4 text-center align-middle">{{ $nikKepala }}</td>
                                <td class="px-6 py-4 text-center align-middle">{{ $kepalaKeluarga }}</td>
                                <td class="px-6 py-4 text-center align-middle">{{ $item->status_kepemilikan ?: '-' }}</td>
                                <td class="px-6 py-4 text-center align-middle">{{ $item->kondisi_umum ?: '-' }}</td>
                                <td class="px-6 py-4 text-center align-middle">{{ $item->jenis_lantai ?: '-' }} / {{ $item->jenis_atap ?: '-' }}</td>
                                <td class="px-6 py-4 text-center align-middle">{{ $item->rawan_banjir ? 'Ya' : 'Tidak' }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-center align-middle">
                                    <div class="flex items-center justify-center">
                                        <a href="{{ route('rumah.show', $item) }}" class="detail-toggle inline-flex h-8 w-8 items-center justify-center rounded-full bg-emerald-100 text-emerald-700 transition hover:bg-emerald-200" title="Lihat detail rumah" aria-label="Lihat detail rumah">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 17.99 18.75 12 18.75 2.25 12 2.25 12Zm9.75 3.375A3.375 3.375 0 1 0 12 8.625a3.375 3.375 0 0 0 0 6.75Z"/>
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-6 py-10 text-center text-slate-500">Belum ada data rumah.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <form id="rumah-form" action="{{ route('rumah.store') }}" method="POST" enctype="multipart/form-data" class="house-detail-card hidden space-y-5 p-6">
            @csrf
            <div>
                <h2 class="text-lg font-semibold">Tambah rumah</h2>
                <p class="mt-1 text-sm text-slate-500">Pilih minimal satu keluarga yang menempati rumah ini.</p>
            </div>
            <label class="block text-sm font-medium">
                Status kepemilikan
                <select name="status_kepemilikan" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                    <option value="">Pilih status kepemilikan</option>
                    @foreach (['Milik sendiri', 'Milik keluarga', 'Sewa', 'Kontrak', 'Dinas', 'Lainnya'] as $status)
                        <option value="{{ $status }}" @selected(old('status_kepemilikan') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block text-sm font-medium">
                Kondisi umum
                <select name="kondisi_umum" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                    <option value="">Pilih kondisi umum</option>
                    @foreach (['Baik', 'Cukup', 'Rusak ringan', 'Rusak sedang', 'Rusak berat'] as $kondisi)
                        <option value="{{ $kondisi }}" @selected(old('kondisi_umum') === $kondisi)>{{ $kondisi }}</option>
                    @endforeach
                </select>
            </label>
            <div class="grid grid-cols-2 gap-4">
                <label class="block text-sm font-medium">
                    Jenis lantai
                    <select name="jenis_lantai" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                        <option value="">Pilih jenis lantai</option>
                        @foreach (['Tanah', 'Semen', 'Keramik', 'Marmer', 'Kayu', 'Lainnya'] as $jenis)
                            <option value="{{ $jenis }}" @selected(old('jenis_lantai') === $jenis)>{{ $jenis }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    Jenis atap
                    <select name="jenis_atap" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                        <option value="">Pilih jenis atap</option>
                        @foreach (['Seng', 'Genteng', 'Asbes', 'Bambu', 'Lainnya'] as $jenis)
                            <option value="{{ $jenis }}" @selected(old('jenis_atap') === $jenis)>{{ $jenis }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    Jenis dinding
                    <select name="jenis_dinding" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                        <option value="">Pilih jenis dinding</option>
                        @foreach (['Bambu', 'Kayu', 'Tembok', 'Semi permanen', 'Lainnya'] as $jenis)
                            <option value="{{ $jenis }}" @selected(old('jenis_dinding') === $jenis)>{{ $jenis }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
            <label class="block text-sm font-medium">
                Sumber air
                <select name="sumber_air" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                    <option value="">Pilih sumber air</option>
                    @foreach (['PDAM', 'Sumur', 'Mata air', 'Lainnya'] as $sumber)
                        <option value="{{ $sumber }}" @selected(old('sumber_air') === $sumber)>{{ $sumber }}</option>
                    @endforeach
                </select>
            </label>
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="block text-sm font-medium">
                    Sumber penerangan
                    <select name="sumber_penerangan" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                        <option value="">Pilih sumber penerangan</option>
                        @foreach (['PLN', 'Generator', 'Listrik non PLN', 'Tanpa listrik'] as $sumber)
                            <option value="{{ $sumber }}" @selected(old('sumber_penerangan') === $sumber)>{{ $sumber }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    Daya listrik
                    <select name="daya_listrik" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                        <option value="">Pilih daya listrik</option>
                        @foreach (['450 VA', '900 VA', '1300 VA', '2200 VA', '3500 VA', '5500 VA', '6600 VA', 'Lainnya'] as $daya)
                            <option value="{{ $daya }}" @selected(old('daya_listrik') === $daya)>{{ $daya }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
            <label class="block text-sm font-medium">
                Keluarga terhubung
                <select name="keluarga_ids[]" multiple required class="mt-1 block w-full border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-amber-600 focus:ring-amber-600">
                    @foreach ($keluarga as $keluargaItem)
                        <option value="{{ $keluargaItem->id }}" @selected(in_array($keluargaItem->id, old('keluarga_ids', [])))>{{ $keluargaItem->no_kk }} - {{ $keluargaItem->nama_kepala_keluarga }}</option>
                    @endforeach
                </select>
            </label>
            <div class="grid grid-cols-2 gap-3 text-sm">
                <label class="flex items-center gap-2"><input type="checkbox" name="memiliki_toilet" value="1" class="text-amber-600"> Memiliki toilet</label>
                <label class="flex items-center gap-2"><input type="checkbox" name="rawan_banjir" value="1" class="text-amber-600"> Rawan banjir</label>
                <label class="flex items-center gap-2"><input type="checkbox" name="memiliki_septic_tank" value="1" class="text-amber-600"> Septic tank</label>
                <label class="flex items-center gap-2"><input type="checkbox" name="membutuhkan_perbaikan" value="1" class="text-amber-600"> Perlu perbaikan</label>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="block text-sm font-medium">Bagian perbaikan<textarea name="bagian_perbaikan" rows="2" class="mt-1 block w-full border-slate-300 px-3 py-2">{{ old('bagian_perbaikan') }}</textarea></label>
                <label class="block text-sm font-medium">Latitude<input id="create-map-latitude" name="latitude" value="{{ old('latitude') }}" class="mt-1 block w-full border-slate-300 px-3 py-2"></label>
                <label class="block text-sm font-medium">Longitude<input id="create-map-longitude" name="longitude" value="{{ old('longitude') }}" class="mt-1 block w-full border-slate-300 px-3 py-2"></label>
                <label class="block text-sm font-medium sm:col-span-2">
                    Lokasi Maps
                    <div class="mt-1 flex flex-col gap-2 sm:flex-row">
                        <input id="create-map-location" name="lokasi_maps" value="{{ old('lokasi_maps') }}" class="block w-full border-slate-300 px-3 py-2">
                        <button type="button" id="create-generate-map" class="house-detail-primary-action whitespace-nowrap rounded-lg px-4 py-2 text-sm font-semibold">Generate lokasi Maps</button>
                    </div>
                    <p id="create-map-message" class="mt-1 text-xs text-slate-500">Masukkan latitude dan longitude, lalu klik Generate lokasi Maps.</p>
                </label>
                <div id="create-map-wrapper" class="hidden sm:col-span-2"><iframe id="create-map-preview" title="Peta lokasi rumah" class="h-64 w-full rounded-lg border border-slate-200" loading="lazy"></iframe></div>
            </div>
            <div class="space-y-4">
                <div>
                    <h3 class="text-sm font-semibold text-slate-700">Foto rumah</h3>
                    <p class="text-xs text-slate-500">Upload tampak depan, samping, dan dalam rumah.</p>
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <label class="block text-sm font-medium">
                        Tampak depan
                        <input type="file" name="foto_tampak_depan" accept="image/*" class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm file:mr-3 file:rounded file:border-0 file:bg-amber-600 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                    </label>
                    <label class="block text-sm font-medium">
                        Tampak samping
                        <input type="file" name="foto_tampak_samping" accept="image/*" class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm file:mr-3 file:rounded file:border-0 file:bg-amber-600 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                    </label>
                    <label class="block text-sm font-medium">
                        Tampak dalam
                        <input type="file" name="foto_tampak_dalam" accept="image/*" class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm file:mr-3 file:rounded file:border-0 file:bg-amber-600 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                    </label>
                </div>
            </div>
            <button type="submit" class="house-detail-primary-action w-full rounded-lg px-4 py-2.5 text-sm font-semibold">Simpan rumah</button>
        </form>
    </div>

    <script>
        const toggleRumahForm = document.getElementById('toggle-rumah-form');
        const rumahForm = document.getElementById('rumah-form');

        if (toggleRumahForm && rumahForm) {
            toggleRumahForm.addEventListener('click', () => {
                rumahForm.classList.toggle('hidden');
                rumahForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        }

        const createMapLatitude = document.getElementById('create-map-latitude');
        const createMapLongitude = document.getElementById('create-map-longitude');
        const createMapLocation = document.getElementById('create-map-location');
        const createGenerateMap = document.getElementById('create-generate-map');
        const createMapMessage = document.getElementById('create-map-message');
        const createMapWrapper = document.getElementById('create-map-wrapper');
        const createMapPreview = document.getElementById('create-map-preview');

        const updateCreateMap = () => {
            const latitude = Number.parseFloat(createMapLatitude?.value);
            const longitude = Number.parseFloat(createMapLongitude?.value);

            if (!Number.isFinite(latitude) || !Number.isFinite(longitude) || latitude < -90 || latitude > 90 || longitude < -180 || longitude > 180) {
                createMapWrapper?.classList.add('hidden');
                return false;
            }

            const delta = 0.005;
            const bbox = `${longitude - delta},${latitude - delta},${longitude + delta},${latitude + delta}`;
            createMapPreview.src = `https://www.openstreetmap.org/export/embed.html?bbox=${encodeURIComponent(bbox)}&layer=mapnik&marker=${latitude}%2C${longitude}`;
            createMapWrapper.classList.remove('hidden');
            return { latitude, longitude };
        };

        createGenerateMap?.addEventListener('click', () => {
            const coordinates = updateCreateMap();
            if (!coordinates) {
                createMapMessage.textContent = 'Latitude atau longitude belum valid.';
                createMapMessage.className = 'mt-1 text-xs text-red-600';
                return;
            }

            createMapLocation.value = `https://www.google.com/maps/search/?api=1&query=${coordinates.latitude},${coordinates.longitude}`;
            createMapMessage.textContent = 'Lokasi Maps berhasil dibuat dari koordinat.';
            createMapMessage.className = 'mt-1 text-xs text-emerald-700';
        });

        createMapLatitude?.addEventListener('input', updateCreateMap);
        createMapLongitude?.addEventListener('input', updateCreateMap);
    </script>
@endsection
