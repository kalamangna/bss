@extends('layouts.admin')

@section('title', 'Detail Rumah')
@section('page_heading', 'Detail Rumah')
@section('content')
    <div class="house-detail-page detail-page-shell space-y-6">
        <header class="house-detail-page-header flex items-center justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">BSS Bongki</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight">Detail Rumah</h1>
                <p class="mt-1 text-sm text-slate-500">Lihat kondisi fisik, fasilitas, foto, dan lokasi rumah.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('rumah.edit', $rumah) }}" class="house-detail-primary-action rounded-lg px-4 py-2 text-sm font-semibold">Edit</a>
                <a href="{{ route('rumah.index') }}" class="house-detail-secondary-action rounded-lg px-4 py-2 text-sm font-semibold">Kembali</a>
            </div>
        </header>

        @php
            $fotoUrl = fn (?string $path): ?string => $path ? url('storage/'.ltrim($path, '/')) : null;
            $keluargaUtama = $rumah->keluarga->first();
            $wilayahRumah = $keluargaUtama?->wilayah;
            $fotoDepan = $fotoUrl($rumah->foto_tampak_depan);
            $fotoSamping = $fotoUrl($rumah->foto_tampak_samping);
            $fotoDalam = $fotoUrl($rumah->foto_tampak_dalam);
        @endphp

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="house-detail-card detail-panel flex h-full flex-col space-y-5 p-6">
                <div>
                    <p class="detail-section-label text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Informasi utama</p>
                    <h2 class="detail-heading mt-2 text-2xl font-semibold text-slate-900">Profil fisik rumah</h2>
                </div>

                <dl class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2 border-b border-slate-200 pb-2">
                        <h3 class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Kepemilikan dan kondisi</h3>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Status kepemilikan</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $rumah->status_kepemilikan ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Kondisi umum</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $rumah->kondisi_umum ?: '-' }}</dd>
                    </div>
                    <div class="sm:col-span-2 border-b border-slate-200 pb-2 pt-2">
                        <h3 class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Struktur rumah</h3>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Jenis lantai</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $rumah->jenis_lantai ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Jenis dinding</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $rumah->jenis_dinding ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Jenis atap</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $rumah->jenis_atap ?: '-' }}</dd>
                    </div>
                    <div class="sm:col-span-2 border-b border-slate-200 pb-2 pt-2">
                        <h3 class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Utilitas rumah</h3>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Sumber air</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $rumah->sumber_air ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Sumber penerangan</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $rumah->sumber_penerangan ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Daya listrik</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $rumah->daya_listrik ?: '-' }}</dd>
                    </div>
                    <div class="sm:col-span-2 border-b border-slate-200 pb-2 pt-2">
                        <h3 class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Fasilitas dan risiko</h3>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Memiliki toilet</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $rumah->memiliki_toilet ? 'Ya' : 'Tidak' }}</dd>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Memiliki septic tank</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $rumah->memiliki_septic_tank ? 'Ya' : 'Tidak' }}</dd>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Rawan banjir</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $rumah->rawan_banjir ? 'Ya' : 'Tidak' }}</dd>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Perlu perbaikan</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $rumah->membutuhkan_perbaikan ? 'Ya' : 'Tidak' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Bagian perbaikan</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $rumah->bagian_perbaikan ?: '-' }}</dd>
                    </div>
                    <div class="sm:col-span-2 border-b border-slate-200 pb-2 pt-2">
                        <h3 class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Lokasi rumah</h3>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Latitude</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $rumah->latitude ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Longitude</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $rumah->longitude ?: '-' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Lokasi Maps</dt>
                        <dd class="mt-1 text-sm font-medium text-slate-800">
                            @if ($rumah->lokasi_maps)
                                <a href="{{ $rumah->lokasi_maps }}" target="_blank" rel="noopener" class="text-blue-700 underline hover:text-blue-900">Buka lokasi di Google Maps</a>
                            @else
                                <span class="detail-value">-</span>
                            @endif
                        </dd>
                    </div>
                </dl>

                @if ($rumah->latitude !== null && $rumah->longitude !== null)
                    @php
                        $mapDelta = 0.005;
                        $mapBbox = implode(',', [
                            (float) $rumah->longitude - $mapDelta,
                            (float) $rumah->latitude - $mapDelta,
                            (float) $rumah->longitude + $mapDelta,
                            (float) $rumah->latitude + $mapDelta,
                        ]);
                        $mapEmbedUrl = 'https://www.openstreetmap.org/export/embed.html?bbox='.urlencode($mapBbox).'&layer=mapnik&marker='.$rumah->latitude.'%2C'.$rumah->longitude;
                    @endphp
                    <div class="border-t border-slate-200 pt-5">
                        <p class="detail-section-label text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Peta lokasi rumah</p>
                        <iframe src="{{ $mapEmbedUrl }}" title="Peta lokasi rumah" class="mt-4 h-64 w-full rounded-lg border border-slate-200" loading="lazy"></iframe>
                    </div>
                @endif

                <div class="border-t border-slate-200 pt-5">
                    <p class="detail-section-label text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Alamat dan wilayah</p>
                    <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Alamat rumah</dt>
                            <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $keluargaUtama?->alamat_lengkap ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Lingkungan</dt>
                            <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $wilayahRumah?->lingkungan ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">RW / RT</dt>
                            <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $wilayahRumah ? 'RW '.$wilayahRumah->rw.' / RT '.$wilayahRumah->rt : '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </section>

            <section class="house-detail-card detail-panel h-fit self-start space-y-5 p-6">
                <div>
                    <p class="detail-section-label text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Relasi keluarga</p>
                    <h2 class="detail-heading mt-2 text-xl font-semibold text-slate-900">Keluarga yang terhubung</h2>
                </div>

                @if ($rumah->keluarga->isEmpty())
                    <p class="detail-value text-sm text-slate-500">Belum ada keluarga yang terhubung ke rumah ini.</p>
                @else
                    <ul class="space-y-3">
                        @foreach ($rumah->keluarga as $keluarga)
                            <li class="rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700">
                                <span class="font-semibold text-slate-900">{{ $keluarga->nama_kepala_keluarga }}</span>
                                <span class="text-slate-500">- No. KK {{ $keluarga->no_kk }}</span>
                                @if ($keluarga->penduduk->isNotEmpty())
                                    <ul class="mt-2 space-y-1 border-t border-slate-200 pt-2">
                                        @foreach ($keluarga->penduduk as $penduduk)
                                            <li class="flex flex-wrap justify-between gap-x-3 text-xs">
                                                <span class="font-medium text-slate-800">{{ $penduduk->nama_lengkap }}</span>
                                                <span class="text-slate-500">{{ $penduduk->hubungan_keluarga ?: 'Anggota keluarga' }}{{ $penduduk->usiaLabel() ? ' · '.$penduduk->usiaLabel() : '' }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif

                <div class="mt-auto border-t border-slate-200 pt-5">
                    <p class="detail-section-label text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Foto rumah</p>
                    <div class="mt-4 grid grid-cols-1 gap-4">
                        @foreach ([
                            'Tampak depan' => $fotoDepan,
                            'Tampak samping' => $fotoSamping,
                            'Tampak dalam' => $fotoDalam,
                        ] as $label => $foto)
                            <div class="house-photo-card min-w-0 rounded-lg border border-slate-200 p-3">
                                <p class="mb-2 text-center text-sm font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</p>
                                @if ($foto)
                                    <button type="button" class="house-photo-trigger block w-full cursor-zoom-in" data-photo-src="{{ $foto }}" data-photo-alt="{{ $label }}" aria-label="Perbesar foto {{ strtolower($label) }}">
                                        <img src="{{ $foto }}" alt="{{ $label }}" class="h-64 w-full rounded object-cover transition hover:opacity-90">
                                    </button>
                                @else
                                    <div class="flex h-64 items-center justify-center rounded border border-dashed border-slate-300 text-center text-sm text-slate-400">Belum ada foto</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
    </div>

    <div id="house-photo-lightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/85 p-4" role="dialog" aria-modal="true" aria-label="Pratinjau foto rumah">
        <button type="button" id="house-photo-close" class="absolute right-4 top-4 inline-flex h-10 w-10 items-center justify-center rounded-full bg-white text-2xl leading-none text-slate-800 shadow-lg hover:bg-slate-100" aria-label="Tutup foto">&times;</button>
        <img id="house-photo-lightbox-image" src="" alt="" class="max-h-[90vh] max-w-full rounded-lg object-contain shadow-2xl">
    </div>

    <script>
        const housePhotoLightbox = document.getElementById('house-photo-lightbox');
        const housePhotoLightboxImage = document.getElementById('house-photo-lightbox-image');
        const housePhotoClose = document.getElementById('house-photo-close');
        const housePhotoTriggers = document.querySelectorAll('.house-photo-trigger');

        const closeHousePhoto = () => {
            housePhotoLightbox?.classList.add('hidden');
            housePhotoLightbox?.classList.remove('flex');
            if (housePhotoLightboxImage) {
                housePhotoLightboxImage.src = '';
            }
        };

        housePhotoTriggers.forEach((trigger) => {
            trigger.addEventListener('click', () => {
                housePhotoLightboxImage.src = trigger.dataset.photoSrc;
                housePhotoLightboxImage.alt = trigger.dataset.photoAlt;
                housePhotoLightbox.classList.remove('hidden');
                housePhotoLightbox.classList.add('flex');
            });
        });

        housePhotoClose?.addEventListener('click', closeHousePhoto);
        housePhotoLightbox?.addEventListener('click', (event) => {
            if (event.target === housePhotoLightbox) {
                closeHousePhoto();
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeHousePhoto();
            }
        });
    </script>

    <style>
        body.dark-mode .house-detail-page .detail-panel {
            color: #e2e8f0 !important;
        }

        body.dark-mode .house-detail-page .detail-section-label,
        body.dark-mode .house-detail-page .detail-label {
            color: #cbd5e1 !important;
        }

        body.dark-mode .house-detail-page .detail-heading,
        body.dark-mode .house-detail-page .detail-value,
        body.dark-mode .house-detail-page .detail-panel h2,
        body.dark-mode .house-detail-page .detail-panel p,
        body.dark-mode .house-detail-page .detail-panel dt,
        body.dark-mode .house-detail-page .detail-panel dd,
        body.dark-mode .house-detail-page .detail-panel li {
            color: #f8fafc !important;
        }

        body.dark-mode .house-detail-page .detail-panel li {
            border-color: #334155 !important;
            background: rgba(15, 23, 42, 0.7) !important;
        }

        body.dark-mode .house-detail-page .detail-panel .text-slate-500,
        body.dark-mode .house-detail-page .detail-panel .text-slate-700,
        body.dark-mode .house-detail-page .detail-panel .text-slate-800,
        body.dark-mode .house-detail-page .detail-panel .text-slate-900 {
            color: #cbd5e1 !important;
        }

        body.dark-mode .house-detail-page .detail-panel .detail-section-label,
        body.dark-mode .house-detail-page .detail-panel .detail-label {
            color: #cbd5e1 !important;
        }

        body.dark-mode .house-detail-page .detail-panel li .font-semibold,
        body.dark-mode .house-detail-page .detail-panel li span.font-semibold {
            color: #f8fafc !important;
        }

        body.dark-mode .house-detail-page .detail-panel li .text-slate-500,
        body.dark-mode .house-detail-page .detail-panel li span.text-slate-500 {
            color: #cbd5e1 !important;
        }

        body.dark-mode .house-detail-page .detail-panel .border-slate-200,
        body.dark-mode .house-detail-page .detail-panel .border-slate-300 {
            border-color: #475569 !important;
        }

        body.dark-mode .house-detail-page .detail-panel .text-slate-400 {
            color: #94a3b8 !important;
        }
    </style>
@endsection
