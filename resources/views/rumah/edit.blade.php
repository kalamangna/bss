@extends('layouts.admin')

@section('title', 'Edit Rumah')
@section('page_heading', 'Edit Rumah')
@section('content')
    <div class="space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">BSS Bongki</p>
                <h1 class="text-3xl font-semibold tracking-tight">Edit rumah</h1>
                <p class="mt-1 text-sm text-slate-500">Perbarui kondisi, kepemilikan, dan lokasi rumah.</p>
            </div>
            <a href="{{ route('rumah.show', $rumah) }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Kembali ke detail
            </a>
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

        @php
            $fotoUrl = fn (?string $path): ?string => $path ? url('storage/'.ltrim($path, '/')) : null;
            $keluargaUtama = $rumah->keluarga->first();
            $wilayahRumah = $keluargaUtama?->wilayah;
            $fotoRumah = [
                'Tampak depan' => $fotoUrl($rumah->foto_tampak_depan),
                'Tampak samping' => $fotoUrl($rumah->foto_tampak_samping),
                'Tampak dalam' => $fotoUrl($rumah->foto_tampak_dalam),
            ];
        @endphp

        <form action="{{ route('rumah.update', $rumah) }}" method="POST" enctype="multipart/form-data" class="space-y-5 bg-white p-6 shadow-sm ring-1 ring-slate-200">
            @csrf
            @method('PUT')

            <div>
                <h2 class="text-lg font-semibold">Form edit rumah</h2>
                <p class="mt-1 text-sm text-slate-500">Perbarui data rumah sesuai kebutuhan verifikasi.</p>
            </div>

            <section class="border border-slate-200 bg-slate-50 p-4">
                <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-700">Alamat dan wilayah rumah</h3>
                <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <dt class="font-semibold text-slate-500">Alamat rumah</dt>
                        <dd class="mt-1 text-slate-800">{{ $keluargaUtama?->alamat_lengkap ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-slate-500">Lingkungan</dt>
                        <dd class="mt-1 text-slate-800">{{ $wilayahRumah?->lingkungan ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold text-slate-500">RW / RT</dt>
                        <dd class="mt-1 text-slate-800">{{ $wilayahRumah ? 'RW '.$wilayahRumah->rw.' / RT '.$wilayahRumah->rt : '-' }}</dd>
                    </div>
                </dl>
            </section>

            <div class="grid gap-4 md:grid-cols-2">
                <label class="block text-sm font-medium md:col-span-2">
                    Status kepemilikan
                    <select name="status_kepemilikan" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                        <option value="">Pilih status kepemilikan</option>
                        @foreach (['Milik sendiri', 'Milik keluarga', 'Sewa', 'Kontrak', 'Dinas', 'Lainnya'] as $status)
                            <option value="{{ $status }}" @selected(old('status_kepemilikan', $rumah->status_kepemilikan) === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="block text-sm font-medium">
                    Kondisi umum
                    <select name="kondisi_umum" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                        <option value="">Pilih kondisi umum</option>
                        @foreach (['Baik', 'Cukup', 'Rusak ringan', 'Rusak sedang', 'Rusak berat'] as $kondisi)
                            <option value="{{ $kondisi }}" @selected(old('kondisi_umum', $rumah->kondisi_umum) === $kondisi)>{{ $kondisi }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="block text-sm font-medium">
                    Keluarga terhubung
                    <select name="keluarga_ids[]" multiple required class="mt-1 block min-h-[120px] w-full border-slate-300 px-3 py-2 text-sm shadow-sm focus:border-amber-600 focus:ring-amber-600">
                        @foreach ($keluarga as $keluargaItem)
                            <option value="{{ $keluargaItem->id }}" @selected(in_array($keluargaItem->id, old('keluarga_ids', $rumah->keluarga->pluck('id')->all())))>{{ $keluargaItem->no_kk }} - {{ $keluargaItem->nama_kepala_keluarga }}</option>
                        @endforeach
                    </select>
                </label>

                <div class="grid gap-4 sm:grid-cols-2 md:col-span-2">
                    <label class="block text-sm font-medium">
                        Jenis lantai
                        <select name="jenis_lantai" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                            <option value="">Pilih jenis lantai</option>
                            @foreach (['Tanah', 'Semen', 'Keramik', 'Marmer', 'Kayu', 'Lainnya'] as $jenis)
                                <option value="{{ $jenis }}" @selected(old('jenis_lantai', $rumah->jenis_lantai) === $jenis)>{{ $jenis }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-sm font-medium">
                        Jenis atap
                        <select name="jenis_atap" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                            <option value="">Pilih jenis atap</option>
                            @foreach (['Seng', 'Genteng', 'Asbes', 'Bambu', 'Lainnya'] as $jenis)
                                <option value="{{ $jenis }}" @selected(old('jenis_atap', $rumah->jenis_atap) === $jenis)>{{ $jenis }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-sm font-medium">
                        Jenis dinding
                        <select name="jenis_dinding" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                            <option value="">Pilih jenis dinding</option>
                            @foreach (['Bambu', 'Kayu', 'Tembok', 'Semi permanen', 'Lainnya'] as $jenis)
                                <option value="{{ $jenis }}" @selected(old('jenis_dinding', $rumah->jenis_dinding) === $jenis)>{{ $jenis }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-sm font-medium">
                        Sumber air
                        <select name="sumber_air" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                            <option value="">Pilih sumber air</option>
                            @foreach (['PDAM', 'Sumur', 'Mata air', 'Lainnya'] as $sumber)
                                <option value="{{ $sumber }}" @selected(old('sumber_air', $rumah->sumber_air) === $sumber)>{{ $sumber }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>

                <label class="block text-sm font-medium">
                    Sumber penerangan
                    <select name="sumber_penerangan" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                        <option value="">Pilih sumber penerangan</option>
                        @foreach (['PLN', 'Generator', 'Listrik non PLN', 'Tanpa listrik'] as $sumber)
                            <option value="{{ $sumber }}" @selected(old('sumber_penerangan', $rumah->sumber_penerangan) === $sumber)>{{ $sumber }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="block text-sm font-medium">
                    Daya listrik
                    <select name="daya_listrik" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                        <option value="">Pilih daya listrik</option>
                        @foreach (['450 VA', '900 VA', '1300 VA', '2200 VA', '3500 VA', '5500 VA', '6600 VA', 'Lainnya'] as $daya)
                            <option value="{{ $daya }}" @selected(old('daya_listrik', $rumah->daya_listrik) === $daya)>{{ $daya }}</option>
                        @endforeach
                    </select>
                </label>

                <div class="grid gap-4 sm:grid-cols-2 md:col-span-2">
                    <label class="flex items-center gap-2 text-sm font-medium">
                        <input type="hidden" name="memiliki_toilet" value="0">
                        <input type="checkbox" name="memiliki_toilet" value="1" @checked((bool) old('memiliki_toilet', $rumah->memiliki_toilet)) class="text-amber-600">
                        Memiliki toilet
                    </label>
                    <label class="flex items-center gap-2 text-sm font-medium">
                        <input type="hidden" name="memiliki_septic_tank" value="0">
                        <input type="checkbox" name="memiliki_septic_tank" value="1" @checked((bool) old('memiliki_septic_tank', $rumah->memiliki_septic_tank)) class="text-amber-600">
                        Memiliki septic tank
                    </label>
                    <label class="flex items-center gap-2 text-sm font-medium">
                        <input type="hidden" name="rawan_banjir" value="0">
                        <input type="checkbox" name="rawan_banjir" value="1" @checked((bool) old('rawan_banjir', $rumah->rawan_banjir)) class="text-amber-600">
                        Rawan banjir
                    </label>
                    <label class="flex items-center gap-2 text-sm font-medium">
                        <input type="hidden" name="membutuhkan_perbaikan" value="0">
                        <input type="checkbox" name="membutuhkan_perbaikan" value="1" @checked((bool) old('membutuhkan_perbaikan', $rumah->membutuhkan_perbaikan)) class="text-amber-600">
                        Membutuhkan perbaikan
                    </label>
                </div>

                <label class="block text-sm font-medium md:col-span-2">
                    Bagian perbaikan
                    <textarea name="bagian_perbaikan" rows="2" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">{{ old('bagian_perbaikan', $rumah->bagian_perbaikan) }}</textarea>
                </label>

                <label class="block text-sm font-medium">
                    Latitude
                    <input name="latitude" value="{{ old('latitude', $rumah->latitude) }}" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                </label>

                <label class="block text-sm font-medium">
                    Longitude
                    <input name="longitude" value="{{ old('longitude', $rumah->longitude) }}" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                </label>

                <label class="block text-sm font-medium md:col-span-2">
                    Lokasi maps
                    <div class="mt-1 flex flex-col gap-2 sm:flex-row">
                        <input id="lokasi-maps-input" name="lokasi_maps" value="{{ old('lokasi_maps', $rumah->lokasi_maps) }}" class="block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                        <button type="button" id="generate-map-button" class="whitespace-nowrap rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Generate lokasi Maps</button>
                    </div>
                    <p id="map-generator-message" class="mt-1 text-xs text-slate-500">Masukkan latitude dan longitude, lalu klik Generate lokasi Maps.</p>
                </label>

                <div id="map-preview-wrapper" class="hidden md:col-span-2">
                    <iframe id="map-preview" title="Peta lokasi rumah" class="h-64 w-full rounded-lg border border-slate-200" loading="lazy"></iframe>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <h3 class="text-sm font-semibold text-slate-700">Foto rumah</h3>
                    <p class="text-xs text-slate-500">Upload foto baru untuk mengganti foto lama.</p>
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    @foreach ([
                        'Tampak depan' => 'foto_tampak_depan',
                        'Tampak samping' => 'foto_tampak_samping',
                        'Tampak dalam' => 'foto_tampak_dalam',
                    ] as $label => $field)
                        <label class="block text-sm font-medium">
                            <span class="block text-center">{{ $label }}</span>
                            @if ($fotoRumah[$label])
                                <img src="{{ $fotoRumah[$label] }}" alt="{{ $label }}" class="mt-2 h-32 w-full rounded-md border border-slate-200 object-cover">
                                <span class="mt-1 block text-xs font-normal text-emerald-700">Foto saat ini tersimpan</span>
                            @else
                                <span class="mt-2 block text-xs font-normal text-slate-500">Belum ada foto</span>
                            @endif
                            <input type="file" name="{{ $field }}" accept="image/*" class="mt-2 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm file:mr-3 file:rounded file:border-0 file:bg-amber-600 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white">
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('rumah.show', $rumah) }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700">Simpan perubahan</button>
            </div>
        </form>
    </div>

    <script>
        const mapLatitudeInput = document.querySelector('input[name="latitude"]');
        const mapLongitudeInput = document.querySelector('input[name="longitude"]');
        const mapLocationInput = document.getElementById('lokasi-maps-input');
        const generateMapButton = document.getElementById('generate-map-button');
        const mapGeneratorMessage = document.getElementById('map-generator-message');
        const mapPreviewWrapper = document.getElementById('map-preview-wrapper');
        const mapPreview = document.getElementById('map-preview');

        const updateMapPreview = () => {
            const latitude = Number.parseFloat(mapLatitudeInput?.value);
            const longitude = Number.parseFloat(mapLongitudeInput?.value);

            if (!Number.isFinite(latitude) || !Number.isFinite(longitude) || latitude < -90 || latitude > 90 || longitude < -180 || longitude > 180) {
                mapPreviewWrapper?.classList.add('hidden');
                return false;
            }

            const delta = 0.005;
            const bbox = `${longitude - delta},${latitude - delta},${longitude + delta},${latitude + delta}`;
            mapPreview.src = `https://www.openstreetmap.org/export/embed.html?bbox=${encodeURIComponent(bbox)}&layer=mapnik&marker=${latitude}%2C${longitude}`;
            mapPreviewWrapper.classList.remove('hidden');
            return { latitude, longitude };
        };

        generateMapButton?.addEventListener('click', () => {
            const coordinates = updateMapPreview();

            if (!coordinates) {
                mapGeneratorMessage.textContent = 'Latitude atau longitude belum valid.';
                mapGeneratorMessage.className = 'mt-1 text-xs text-red-600';
                return;
            }

            mapLocationInput.value = `https://www.google.com/maps/search/?api=1&query=${coordinates.latitude},${coordinates.longitude}`;
            mapGeneratorMessage.textContent = 'Lokasi Maps berhasil dibuat dari koordinat.';
            mapGeneratorMessage.className = 'mt-1 text-xs text-emerald-700';
        });

        mapLatitudeInput?.addEventListener('input', updateMapPreview);
        mapLongitudeInput?.addEventListener('input', updateMapPreview);
        updateMapPreview();
    </script>
@endsection
