@extends('layouts.admin')

@section('title', 'Detail Keluarga')
@section('page_heading', 'Detail Keluarga')
@section('content')
    <div class="detail-family-shell family-detail-page space-y-5">
        <header class="family-detail-header flex items-center justify-between gap-4">
            <div>
                <p class="family-detail-eyebrow text-xs font-bold uppercase tracking-[0.14em]">Kependudukan</p>
                <h1 class="mt-1 text-3xl font-bold tracking-tight">Detail Keluarga</h1>
                <p class="mt-1 text-sm">Lihat identitas, anggota, rumah, kondisi, dan riwayat keluarga.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('keluarga.index') }}" class="family-detail-back rounded-xl px-4 py-2 text-sm font-bold">Kembali</a>
            </div>
        </header>

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="detail-family-card space-y-5 bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <div>
                    <p class="detail-section-label text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Informasi Utama</p>
                    <h2 class="detail-heading mt-2 text-2xl font-semibold text-slate-900">{{ $keluarga->nama_kepala_keluarga }}</h2>
                </div>

                <dl class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">No. KK</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $keluarga->no_kk }}</dd>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Wilayah</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $keluarga->wilayah?->lingkungan ?? '-' }} / RW {{ $keluarga->wilayah?->rw ?? '-' }} / RT {{ $keluarga->wilayah?->rt ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">NIK Kepala Keluarga</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $keluarga->nik_kepala_keluarga ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Jumlah Anggota</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $keluarga->penduduk->count() ?: 0 }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Alamat</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $keluarga->alamat_lengkap ?: '-' }}</dd>
                    </div>
                </dl>
            </section>

            <section class="detail-family-card space-y-5 bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <div>
                    <p class="detail-section-label text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Ringkasan Keluarga</p>
                    <h2 class="detail-heading mt-2 text-xl font-semibold text-slate-900">Status dan Relasi</h2>
                </div>

                <dl class="grid gap-4 sm:grid-cols-2">
                    <div class="text-center">
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Status Aktif</dt>
                        <dd class="detail-value mt-1 text-sm font-medium {{ $keluarga->status_aktif ? 'text-emerald-700' : 'text-slate-500' }}">{{ $keluarga->status_aktif ? 'Aktif' : 'Tidak aktif' }}</dd>
                    </div>
                    <div class="text-center">
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Anggota Penduduk</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $keluarga->penduduk->count() }}</dd>
                    </div>
                    <div class="text-center">
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Rumah Terhubung</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $keluarga->rumah->count() }}</dd>
                    </div>
                    <div class="text-center">
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Riwayat Pendataan</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $keluarga->pendataan->count() }}</dd>
                    </div>
                </dl>
            </section>
        </div>

        @php
            $pendudukList = $keluarga->penduduk
                ->sortBy(function ($penduduk) {
                    $order = [
                        'Kepala Keluarga' => 1,
                        'Istri/Suami' => 2,
                        'Anak' => 3,
                        'Orang Tua' => 4,
                        'Saudara' => 5,
                        'Famili Lain' => 6,
                        'Lainnya' => 7,
                    ];

                    return $order[$penduduk->hubungan_keluarga] ?? 99;
                })
                ->values();
        @endphp

        <section class="detail-family-table-card bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="mb-4 flex items-center justify-between gap-3">
                <h2 class="detail-heading text-xl font-semibold text-slate-900">Daftar Penduduk di Kartu Keluarga</h2>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-slate-600">{{ $pendudukList->count() }} orang</span>
            </div>

            @if ($pendudukList->isEmpty())
                <p class="text-sm text-slate-500">Belum ada penduduk yang terhubung ke keluarga ini.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-3 py-3 text-center">No.</th>
                                <th class="px-4 py-3 text-center">NIK</th>
                                <th class="px-4 py-3 text-center">Nama</th>
                                <th class="px-4 py-3 text-center">Hubungan</th>
                                <th class="px-4 py-3 text-center">Jenis kelamin</th>
                                <th class="px-4 py-3 text-center">Status</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($pendudukList as $index => $penduduk)
                                <tr>
                                    <td class="whitespace-nowrap px-3 py-3 text-center font-semibold text-slate-600">{{ $index + 1 }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-center font-medium">{{ $penduduk->nik }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-center">{{ $penduduk->nama_lengkap }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-center">{{ $penduduk->hubungan_keluarga }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-center">{{ $penduduk->jenis_kelamin ?: '-' }}</td>
                                    <td class="whitespace-nowrap px-4 py-3 text-center"><span class="{{ $penduduk->status_aktif ? 'text-emerald-700' : 'text-slate-500' }}">{{ $penduduk->status_aktif ? 'Aktif' : 'Tidak aktif' }}</span></td>
                                    <td class="whitespace-nowrap px-4 py-3 text-center">
                                        <div class="flex items-center justify-center gap-3">
                                            <a href="{{ route('penduduk.show', $penduduk) }}" class="font-semibold text-teal-700 hover:text-teal-900">Lihat detail</a>
                                            @if (! $keluarga->status_aktif)
                                                <form action="{{ route('penduduk.destroy', $penduduk) }}" method="POST" data-confirm="Hapus data penduduk ini secara permanen? Data tidak dapat dikembalikan.">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="delete-toggle inline-flex h-8 w-8 items-center justify-center rounded-lg" title="Hapus permanen penduduk" aria-label="Hapus permanen penduduk">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2L19 7"/><path d="M9 7V4h6v3"/><path d="M10 11v6M14 11v6"/></svg>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        @include('keluarga.partials.desil-dtsn')

        <section class="detail-family-table-card space-y-5 bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="detail-section-label text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Master rumah</p>
                    <h2 class="detail-heading mt-2 text-xl font-semibold text-slate-900">Detail Rumah Keluarga</h2>
                </div>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-slate-600">{{ $keluarga->rumah->count() }} rumah</span>
            </div>

            @if ($keluarga->rumah->isEmpty())
                <p class="text-sm text-slate-500">Belum ada rumah yang terhubung ke keluarga ini.</p>
            @else
                <div class="grid grid-cols-1 gap-5">
                    @foreach ($keluarga->rumah as $rumah)
                        @php
                            $fotoRumah = [
                                'Tampak depan' => $rumah->foto_tampak_depan ? url('storage/'.ltrim($rumah->foto_tampak_depan, '/')) : null,
                                'Tampak samping' => $rumah->foto_tampak_samping ? url('storage/'.ltrim($rumah->foto_tampak_samping, '/')) : null,
                                'Tampak dalam' => $rumah->foto_tampak_dalam ? url('storage/'.ltrim($rumah->foto_tampak_dalam, '/')) : null,
                            ];
                        @endphp
                        <article class="master-house-card w-full rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <div>
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Rumah #{{ $rumah->id }}</p>
                                    <h3 class="mt-1 text-lg font-semibold text-slate-900">Detail Rumah</h3>
                                </div>
                            </div>

                            <dl class="mt-5 grid gap-4 text-sm sm:grid-cols-2">
                                <div>
                                    <dt class="text-slate-500">Status kepemilikan</dt>
                                    <dd class="font-semibold text-slate-800">{{ $rumah->status_kepemilikan ?: '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-slate-500">Kondisi umum</dt>
                                    <dd class="font-semibold text-slate-800">{{ $rumah->kondisi_umum ?: '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-slate-500">Lantai / Atap</dt>
                                    <dd class="font-semibold text-slate-800">{{ $rumah->jenis_lantai ?: '-' }} / {{ $rumah->jenis_atap ?: '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-slate-500">Sumber air</dt>
                                    <dd class="font-semibold text-slate-800">{{ $rumah->sumber_air ?: '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-slate-500">Daya listrik</dt>
                                    <dd class="font-semibold text-slate-800">{{ $rumah->daya_listrik ?: '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-slate-500">Toilet / Septic tank</dt>
                                    <dd class="font-semibold text-slate-800">{{ $rumah->memiliki_toilet ? 'Ya' : 'Tidak' }} / {{ $rumah->memiliki_septic_tank ? 'Ya' : 'Tidak' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-slate-500">Rawan banjir</dt>
                                    <dd class="font-semibold text-slate-800">{{ $rumah->rawan_banjir ? 'Ya' : 'Tidak' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-slate-500">Jenis dinding</dt>
                                    <dd class="font-semibold text-slate-800">{{ $rumah->jenis_dinding ?: '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-slate-500">Sumber penerangan</dt>
                                    <dd class="font-semibold text-slate-800">{{ $rumah->sumber_penerangan ?: '-' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-slate-500">Perlu perbaikan</dt>
                                    <dd class="font-semibold text-slate-800">{{ $rumah->membutuhkan_perbaikan ? 'Ya' : 'Tidak' }}</dd>
                                </div>
                                <div>
                                    <dt class="text-slate-500">Bagian perbaikan</dt>
                                    <dd class="font-semibold text-slate-800">{{ $rumah->bagian_perbaikan ?: '-' }}</dd>
                                </div>
                            </dl>

                            <div class="mt-5 border-t border-slate-200 pt-4">
                                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Lokasi rumah</p>
                                <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                                    <div>
                                        <dt class="text-slate-500">Latitude</dt>
                                        <dd class="font-semibold text-slate-800">{{ $rumah->latitude ?: '-' }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-slate-500">Longitude</dt>
                                        <dd class="font-semibold text-slate-800">{{ $rumah->longitude ?: '-' }}</dd>
                                    </div>
                                    <div class="sm:col-span-2">
                                        <dt class="text-slate-500">Link Maps</dt>
                                        <dd class="font-semibold">
                                            @if ($rumah->lokasi_maps)
                                                <a href="{{ $rumah->lokasi_maps }}" target="_blank" rel="noopener" class="text-blue-700 underline hover:text-blue-900">Buka lokasi di Google Maps</a>
                                            @else
                                                <span class="text-slate-800">-</span>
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
                                    <iframe src="{{ $mapEmbedUrl }}" title="Peta lokasi rumah #{{ $rumah->id }}" class="mt-4 h-56 w-full rounded-lg border border-slate-200" loading="lazy"></iframe>
                                @endif
                            </div>

                            <div class="mt-5 border-t border-slate-200 pt-4">
                                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Foto rumah</p>
                                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
                                    @foreach ($fotoRumah as $label => $foto)
                                        <div class="master-house-photo-card rounded-lg border border-slate-200 bg-white p-2">
                                            <p class="mb-2 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}</p>
                                            @if ($foto)
                                                <button type="button" class="family-house-photo-trigger block w-full cursor-zoom-in" data-photo-src="{{ $foto }}" data-photo-alt="{{ $label }}" aria-label="Perbesar foto {{ strtolower($label) }}">
                                                    <img src="{{ $foto }}" alt="{{ $label }}" class="h-32 w-full rounded object-cover transition hover:opacity-90">
                                                </button>
                                            @else
                                                <div class="flex h-32 items-center justify-center rounded border border-dashed border-slate-300 text-center text-xs text-slate-400">Belum ada foto</div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <div id="family-house-photo-lightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/85 p-4" role="dialog" aria-modal="true" aria-label="Pratinjau foto rumah">
            <button type="button" id="family-house-photo-close" class="absolute right-4 top-4 inline-flex h-10 w-10 items-center justify-center rounded-full bg-white text-2xl leading-none text-slate-800 shadow-lg hover:bg-slate-100" aria-label="Tutup foto">&times;</button>
            <img id="family-house-photo-lightbox-image" src="" alt="" class="max-h-[90vh] max-w-full rounded-lg object-contain shadow-2xl">
        </div>

        <script>
            const familyHousePhotoLightbox = document.getElementById('family-house-photo-lightbox');
            const familyHousePhotoImage = document.getElementById('family-house-photo-lightbox-image');
            const familyHousePhotoClose = document.getElementById('family-house-photo-close');

            const closeFamilyHousePhoto = () => {
                familyHousePhotoLightbox?.classList.add('hidden');
                familyHousePhotoLightbox?.classList.remove('flex');
                if (familyHousePhotoImage) {
                    familyHousePhotoImage.src = '';
                }
            };

            document.querySelectorAll('.family-house-photo-trigger').forEach((trigger) => {
                trigger.addEventListener('click', () => {
                    familyHousePhotoImage.src = trigger.dataset.photoSrc;
                    familyHousePhotoImage.alt = trigger.dataset.photoAlt;
                    familyHousePhotoLightbox.classList.remove('hidden');
                    familyHousePhotoLightbox.classList.add('flex');
                });
            });

            familyHousePhotoClose?.addEventListener('click', closeFamilyHousePhoto);
            familyHousePhotoLightbox?.addEventListener('click', (event) => {
                if (event.target === familyHousePhotoLightbox) {
                    closeFamilyHousePhoto();
                }
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeFamilyHousePhoto();
                }
            });
        </script>

        <div class="grid gap-6 xl:grid-cols-1">
            <section class="detail-family-card w-full space-y-5 bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <div>
                    <p class="detail-section-label text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Kondisi Keluarga</p>
                    <h2 class="detail-heading mt-2 text-xl font-semibold text-slate-900">Ekonomi</h2>
                </div>

                <dl class="space-y-3 text-sm">
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-2">
                        <dt class="text-slate-500">Penghasilan keluarga</dt>
                        <dd class="shrink-0 whitespace-nowrap text-right text-sm font-semibold text-slate-800">{{ $keluarga->ekonomiKeluarga?->penghasilanRangeLabel() ?: '-' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-2">
                        <dt class="text-slate-500">Penghasilan tetap</dt>
                        <dd class="font-semibold text-slate-800">{{ $keluarga->ekonomiKeluarga ? ($keluarga->ekonomiKeluarga->penghasilan_tetap ? 'Ya' : 'Tidak') : '-' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-2">
                        <dt class="text-slate-500">Anggota produktif tidak bekerja</dt>
                        <dd class="font-semibold text-slate-800">{{ $keluarga->ekonomiKeluarga ? ($keluarga->ekonomiKeluarga->anggota_produktif_tidak_bekerja ? 'Ya' : 'Tidak') : '-' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-2">
                        <dt class="text-slate-500">Memiliki usaha</dt>
                        <dd class="font-semibold text-slate-800">{{ $keluarga->ekonomiKeluarga ? ($keluarga->ekonomiKeluarga->memiliki_usaha ? 'Ya' : 'Tidak') : '-' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-2">
                        <dt class="text-slate-500">Jenis usaha</dt>
                        <dd class="font-semibold text-slate-800">{{ $keluarga->ekonomiKeluarga?->jenis_usaha ?: '-' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-2">
                        <dt class="text-slate-500">Usaha di Bongki</dt>
                        <dd class="font-semibold text-slate-800">{{ $keluarga->ekonomiKeluarga ? ($keluarga->ekonomiKeluarga->usaha_di_bongki ? 'Ya' : 'Tidak') : '-' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-2">
                        <dt class="text-slate-500">Memiliki aset</dt>
                        <dd class="font-semibold text-slate-800">{{ $keluarga->ekonomiKeluarga ? ($keluarga->ekonomiKeluarga->memiliki_aset ? 'Ya' : 'Tidak') : '-' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-2">
                        <dt class="text-slate-500">Aset produktif</dt>
                        <dd class="font-semibold text-slate-800">{{ $keluarga->ekonomiKeluarga?->aset_produktif ?: '-' }}</dd>
                    </div>
                </dl>
            </section>

            <section class="detail-family-card social-family-card space-y-5 bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <div>
                    <p class="detail-section-label text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Sosial</p>
                    <h2 class="detail-heading mt-2 text-xl font-semibold text-slate-900">Bantuan & Dukungan</h2>
                </div>

                @if ($keluarga->penerimaBantuan->isEmpty())
                    <p class="text-sm text-slate-500">Belum ada data bantuan yang terdaftar.</p>
                @else
                    <ul class="space-y-3 text-sm">
                        @foreach ($keluarga->penerimaBantuan->unique('jenis_bantuan_id') as $bantuan)
                            <li class="flex items-center justify-between gap-3 border-b border-slate-100 pb-2 last:border-b-0 last:pb-0">
                                <div>
                                    <div class="font-semibold text-slate-800">{{ $bantuan->jenisBantuan?->nama_bantuan ?: 'Bantuan' }}</div>
                                    <div class="text-xs text-slate-500">{{ $bantuan->status ?: 'Belum ada status' }}</div>
                                </div>
                                <span class="rounded-full bg-slate-100 px-2 py-1 text-[10px] font-semibold uppercase tracking-wide text-slate-600">
                                    {{ $bantuan->tanggal_mulai ? $bantuan->tanggal_mulai->format('d/m/Y') : '-' }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="detail-family-card space-y-5 bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <div>
                    <p class="detail-section-label text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Kesehatan</p>
                    <h2 class="detail-heading mt-2 text-xl font-semibold text-slate-900">Kesehatan Keluarga</h2>
                </div>

                @php $kesehatan = $keluarga->kesehatanKeluarga; @endphp

                <dl class="space-y-3 text-sm">
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-2">
                        <dt class="text-slate-500">Ada bayi / balita</dt>
                        <dd class="font-semibold text-slate-800">{{ $keluarga->bayiBalitaCount() }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-2">
                        <dt class="text-slate-500">Terdata posyandu</dt>
                        <dd class="font-semibold text-slate-800">{{ $kesehatan ? ($kesehatan->terdata_posyandu ? 'Ya' : 'Tidak') : '-' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-2">
                        <dt class="text-slate-500">Rutin posyandu</dt>
                        <dd class="font-semibold text-slate-800">{{ $kesehatan ? ($kesehatan->rutin_posyandu ? 'Ya' : 'Tidak') : '-' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-2">
                        <dt class="text-slate-500">Ada ibu hamil</dt>
                        <dd class="font-semibold text-slate-800">{{ $kesehatan ? ($kesehatan->ada_ibu_hamil ? 'Ya' : 'Tidak') : '-' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-slate-500">Ada lansia</dt>
                        <dd class="font-semibold text-slate-800">{{ $keluarga->lansiaCount() }}</dd>
                    </div>
                </dl>
            </section>
        </div>
    </div>

    <style>
        body.dark-mode .detail-family-card,
        body.dark-mode .detail-family-table-card {
            background: #0f172a !important;
            border-color: #334155 !important;
            color: #e2e8f0 !important;
            box-shadow: none !important;
        }

        body.dark-mode .detail-family-card .detail-section-label,
        body.dark-mode .detail-family-card .detail-label,
        body.dark-mode .detail-family-table-card .detail-label,
        body.dark-mode .detail-family-table-card .detail-section-label {
            color: #cbd5e1 !important;
        }

        body.dark-mode .detail-family-card .detail-heading,
        body.dark-mode .detail-family-card .detail-value,
        body.dark-mode .detail-family-card h2,
        body.dark-mode .detail-family-table-card h2,
        body.dark-mode .detail-family-card dd,
        body.dark-mode .detail-family-card dt,
        body.dark-mode .detail-family-card p,
        body.dark-mode .detail-family-table-card p {
            color: #f8fafc !important;
        }

        body.dark-mode .detail-family-card .detail-value.text-emerald-700,
        body.dark-mode .detail-family-card .text-emerald-700,
        body.dark-mode .detail-family-card span.text-emerald-700 {
            color: #34d399 !important;
        }

        body.dark-mode .detail-family-card .text-slate-500,
        body.dark-mode .detail-family-card .detail-value.text-slate-500,
        body.dark-mode .detail-family-table-card .text-slate-500,
        body.dark-mode .detail-family-card span.text-slate-500 {
            color: #cbd5e1 !important;
        }

        body.dark-mode .master-desil-card .master-desil-badge {
            background: #134e4a !important;
            border-color: #2dd4bf !important;
        }

        body.dark-mode .master-desil-card .master-desil-badge .text-teal-700,
        body.dark-mode .master-desil-card .master-desil-badge .text-teal-900 {
            color: #ccfbf1 !important;
        }

        body.dark-mode .master-desil-card .master-desil-form {
            background: #1e293b !important;
            border-color: #475569 !important;
        }

        body.dark-mode .master-desil-card .master-desil-form input,
        body.dark-mode .master-desil-card .master-desil-form select {
            background: #0f172a !important;
            border-color: #475569 !important;
            color: #f8fafc !important;
        }

        body.dark-mode .master-desil-card .master-desil-form input[readonly] {
            background: #334155 !important;
            color: #cbd5e1 !important;
        }

        body.dark-mode .master-desil-card .master-desil-chart {
            background: #111827 !important;
            border-color: #475569 !important;
        }

        body.dark-mode .master-desil-card .master-desil-chart svg text {
            fill: #cbd5e1 !important;
        }

        body.dark-mode .master-desil-card .master-desil-chart svg line {
            stroke: #334155 !important;
        }

        body.dark-mode .detail-family-table-card table thead {
            background: #1e293b !important;
            color: #e2e8f0 !important;
        }

        body.dark-mode .detail-family-table-card table thead th,
        body.dark-mode .detail-family-table-card table tbody td {
            border-color: #334155 !important;
            color: #e2e8f0 !important;
        }

        body.dark-mode .detail-family-table-card table tbody tr {
            background: transparent !important;
        }

        body.dark-mode .detail-family-table-card .rounded-full {
            background: #1e293b !important;
            color: #f8fafc !important;
        }

        body.dark-mode .detail-family-table-card .master-house-card {
            background: #111827 !important;
            border-color: #475569 !important;
            color: #f8fafc !important;
        }

        body.dark-mode .detail-family-table-card .master-house-card dt,
        body.dark-mode .detail-family-table-card .master-house-card p,
        body.dark-mode .detail-family-table-card .master-house-card .text-slate-500 {
            color: #cbd5e1 !important;
        }

        body.dark-mode .detail-family-table-card .master-house-card dd,
        body.dark-mode .detail-family-table-card .master-house-card h3,
        body.dark-mode .detail-family-table-card .master-house-card span.text-slate-800 {
            color: #f8fafc !important;
        }

        body.dark-mode .detail-family-table-card .master-house-card .border-slate-200,
        body.dark-mode .detail-family-table-card .master-house-card .border-slate-300 {
            border-color: #475569 !important;
        }

        body.dark-mode .detail-family-table-card .master-house-photo-card {
            background: #1e293b !important;
        }

        body.dark-mode .detail-family-table-card .master-house-card a {
            color: #93c5fd !important;
        }

        body.dark-mode .detail-family-table-card .master-house-card a:hover {
            color: #bfdbfe !important;
        }

        body.dark-mode .social-family-card {
            background: #0f172a !important;
            border-color: #334155 !important;
        }

        body.dark-mode .social-family-card li {
            border-color: #475569 !important;
        }

        body.dark-mode .social-family-card li > div > div:first-child {
            color: #f8fafc !important;
        }

        body.dark-mode .social-family-card .text-slate-800,
        body.dark-mode .social-family-card .font-semibold {
            color: #f8fafc !important;
        }

        body.dark-mode .social-family-card li > div > div:nth-child(2) {
            color: #f8fafc !important;
        }

        body.dark-mode .social-family-card .text-slate-600 {
            color: #cbd5e1 !important;
        }

        body.dark-mode .social-family-card .rounded-full {
            background: #1e293b !important;
            color: #f8fafc !important;
        }

        .family-detail-page {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            margin: -0.5rem;
            padding: clamp(1rem, 2.2vw, 2rem);
            border: 1px solid rgba(255, 255, 255, 0.62);
            border-radius: 1.5rem;
            background: rgba(235, 225, 210, 0.22);
        }

        .family-detail-page::before {
            position: absolute;
            z-index: -1;
            inset: 0;
            background:
                linear-gradient(115deg, rgba(247, 239, 226, 0.84), rgba(235, 226, 211, 0.68) 52%, rgba(245, 232, 214, 0.8)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
            content: '';
            filter: blur(2px);
            transform: scale(1.02);
        }

        .family-detail-header {
            padding: 1.1rem 1.25rem;
            border: 1px solid rgba(255, 255, 255, 0.74);
            border-radius: 1.1rem;
            background: rgba(255, 250, 243, 0.57);
            box-shadow: 0 10px 28px rgba(67, 48, 31, 0.08);
            backdrop-filter: blur(18px) saturate(125%);
        }

        .family-detail-eyebrow { color: #a45e37; }
        .family-detail-header h1 { color: #293d45; }
        .family-detail-header p:last-child { color: #59696d; }

        .family-detail-page .detail-family-card,
        .family-detail-page .detail-family-table-card {
            border: 1px solid rgba(255, 255, 255, 0.76) !important;
            border-radius: 1rem !important;
            background: rgba(255, 252, 247, 0.72) !important;
            box-shadow: 0 12px 30px rgba(67, 48, 31, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.72) !important;
            backdrop-filter: blur(18px) saturate(130%);
            -webkit-backdrop-filter: blur(18px) saturate(130%);
        }

        .family-detail-page .detail-heading,
        .family-detail-page .detail-family-card h2,
        .family-detail-page .detail-family-table-card h2 {
            color: #293d45 !important;
        }

        .family-detail-page .detail-section-label,
        .family-detail-page .detail-label,
        .family-detail-page .detail-family-table-card .text-slate-500 {
            color: #788487 !important;
        }

        .family-detail-page .detail-value,
        .family-detail-page .detail-family-card dd,
        .family-detail-page .detail-family-card dt,
        .family-detail-page .detail-family-card p,
        .family-detail-page .detail-family-table-card p {
            color: #34494d;
        }

        .family-detail-page .detail-family-table-card table thead th {
            background: rgba(239, 232, 220, 0.58);
            color: #697779;
        }

        .family-detail-page .detail-family-table-card table tbody td {
            background: transparent;
            color: #34494d;
        }

        .family-detail-page .detail-family-table-card table tbody tr {
            border-color: rgba(121, 104, 85, 0.14);
            transition: background-color 180ms ease;
        }

        .family-detail-page .detail-family-table-card table tbody tr:hover {
            background: rgba(255, 255, 255, 0.36);
        }

        .family-detail-back {
            border: 1px solid rgba(164, 94, 55, 0.24);
            background: rgba(255, 255, 255, 0.58);
            color: #8d563a;
            transition: background-color 180ms ease, color 180ms ease, transform 180ms ease;
        }

        .family-detail-back:hover {
            transform: translateY(-1px);
            background: rgba(255, 255, 255, 0.82);
            color: #704329;
        }

        body.dark-mode .family-detail-page {
            border-color: rgba(71, 85, 105, 0.45);
            background: rgba(2, 6, 23, 0.28);
        }

        body.dark-mode .family-detail-page::before {
            background:
                linear-gradient(115deg, rgba(2, 6, 23, 0.9), rgba(15, 23, 42, 0.84) 52%, rgba(17, 24, 39, 0.9)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
            filter: blur(2px) saturate(65%);
        }

        body.dark-mode .family-detail-header,
        body.dark-mode .family-detail-page .detail-family-card,
        body.dark-mode .family-detail-page .detail-family-table-card {
            border-color: rgba(71, 85, 105, 0.58) !important;
            background: rgba(17, 24, 39, 0.82) !important;
            color: #e2e8f0 !important;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.24), inset 0 1px 0 rgba(255, 255, 255, 0.04) !important;
        }

        body.dark-mode .family-detail-eyebrow,
        body.dark-mode .family-detail-header h1,
        body.dark-mode .family-detail-header p:last-child,
        body.dark-mode .family-detail-page .detail-heading,
        body.dark-mode .family-detail-page .detail-section-label,
        body.dark-mode .family-detail-page .detail-label,
        body.dark-mode .family-detail-page .detail-value,
        body.dark-mode .family-detail-page .detail-family-card h2,
        body.dark-mode .family-detail-page .detail-family-card dd,
        body.dark-mode .family-detail-page .detail-family-card dt,
        body.dark-mode .family-detail-page .detail-family-card p,
        body.dark-mode .family-detail-page .detail-family-table-card h2,
        body.dark-mode .family-detail-page .detail-family-table-card p,
        body.dark-mode .family-detail-page .detail-family-table-card table thead th,
        body.dark-mode .family-detail-page .detail-family-table-card table tbody td {
            color: #e2e8f0 !important;
        }

        body.dark-mode .family-detail-page .detail-family-table-card table thead {
            background: rgba(30, 41, 59, 0.9) !important;
        }

        body.dark-mode .family-detail-page .detail-family-table-card table tbody td {
            background: transparent !important;
            border-color: #334155 !important;
        }

        body.dark-mode .family-detail-page .detail-family-table-card table tbody tr:hover {
            background: rgba(51, 65, 85, 0.48) !important;
        }

        body.dark-mode .family-detail-back {
            border-color: rgba(240, 177, 139, 0.3);
            background: rgba(164, 94, 55, 0.16);
            color: #f0b18b;
        }

        body.dark-mode .family-detail-back:hover {
            background: rgba(164, 94, 55, 0.28) !important;
            color: #ffe4d2 !important;
        }

        @media (prefers-reduced-motion: reduce) {
            .family-detail-page .detail-family-table-card table tbody tr,
            .family-detail-back {
                transition: none;
            }
        }
    </style>
@endsection
