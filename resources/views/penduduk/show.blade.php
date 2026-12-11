@extends('layouts.admin')

@section('title', 'Detail Penduduk')
@section('page_heading', 'Detail Penduduk')
@section('content')
    <div class="penduduk-page detail-page-shell space-y-6">
        <header class="penduduk-page-header flex items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight">Detail Penduduk</h1>
                <p class="mt-1 text-sm text-slate-500">Lihat identitas, pendidikan, pekerjaan, dan kondisi penduduk.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('penduduk.edit', $penduduk) }}" class="penduduk-region-action inline-flex h-10 min-w-[8rem] items-center justify-center px-4 text-sm font-semibold">Edit</a>
                <a href="{{ route('penduduk.index') }}" class="penduduk-region-action inline-flex h-10 min-w-[8rem] items-center justify-center px-4 text-sm font-semibold">Kembali</a>
            </div>
        </header>

        <div class="grid gap-6 lg:grid-cols-2">
            @php
                $usiaPenduduk = $penduduk->usiaLabel();
                $kategoriUsiaPenduduk = $penduduk->kategoriUsia();
            @endphp
            <section class="penduduk-card detail-panel space-y-5 p-6">
                <div>
                    <p class="detail-section-label text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Profil</p>
                    <div class="mt-2 flex flex-wrap items-center justify-between gap-3">
                        <h2 class="detail-heading text-2xl font-semibold text-slate-900">{{ $penduduk->nama_lengkap }}</h2>
                        @if ($usiaPenduduk && $kategoriUsiaPenduduk)
                            <span class="inline-flex shrink-0 items-center rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800 ring-1 ring-amber-200">
                                {{ $usiaPenduduk }} · {{ $kategoriUsiaPenduduk }}
                            </span>
                        @else
                            <span class="text-xs font-medium text-slate-500">Usia belum tersedia</span>
                        @endif
                    </div>
                </div>

                <dl class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-1">
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">NIK</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $penduduk->nik ?: '-' }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Keluarga</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $penduduk->keluarga?->no_kk ?? '-' }} / {{ $penduduk->keluarga?->nama_kepala_keluarga ?? '-' }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Hubungan keluarga</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $penduduk->hubungan_keluarga ?: '-' }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Jenis kelamin</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $penduduk->jenis_kelamin ?: '-' }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Tempat lahir</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $penduduk->tempat_lahir ?: '-' }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal lahir</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $penduduk->tanggal_lahir ? $penduduk->tanggal_lahir->format('d-m-Y') : '-' }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Agama</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $penduduk->agama ?: '-' }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Lingkungan</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $penduduk->keluarga?->wilayah?->lingkungan ?: '-' }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">RW</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $penduduk->keluarga?->wilayah?->rw ?: '-' }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">RT</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $penduduk->keluarga?->wilayah?->rt ?: '-' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Alamat lengkap</dt>
                        <dd class="detail-value mt-1 max-w-xl text-sm font-medium leading-relaxed text-slate-800">{{ $penduduk->keluarga?->alamat_lengkap ?: '-' }}</dd>
                    </div>
                    <div class="sm:col-span-2 border-t border-slate-100 pt-4">
                        <p class="detail-section-label text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Identitas tambahan</p>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Kewarganegaraan</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $penduduk->kewarganegaraan ?: '-' }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Nama ayah</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $penduduk->nama_ayah ?: '-' }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Nama ibu</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $penduduk->nama_ibu ?: '-' }}</dd>
                    </div>
                </dl>
            </section>

            <section class="penduduk-card detail-panel space-y-5 p-6">
                <div>
                    <p class="detail-section-label text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Status</p>
                    <h2 class="detail-heading mt-2 text-xl font-semibold text-slate-900">Informasi tambahan</h2>
                </div>

                <dl class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Status perkawinan</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $penduduk->status_perkawinan ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Pendidikan terakhir</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $penduduk->pendidikan_terakhir ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Status pendidikan</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $penduduk->status_pendidikan ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Pekerjaan utama</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $penduduk->pekerjaan_utama ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Status pekerjaan</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $penduduk->status_pekerjaan ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Disabilitas</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $penduduk->disabilitas ? 'Ya' : 'Tidak' }}</dd>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Jenis disabilitas</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $penduduk->jenis_disabilitas ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Memiliki BPJS Kesehatan</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $penduduk->memiliki_bpjs ? 'Ya' : 'Tidak' }}</dd>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Tinggal bersama</dt>
                        <dd class="detail-value mt-1 text-sm font-medium text-slate-800">{{ $penduduk->tinggal_bersama ? 'Ya' : 'Tidak' }}</dd>
                    </div>
                    <div>
                        <dt class="detail-label text-xs font-semibold uppercase tracking-wide text-slate-500">Status aktif</dt>
                        <dd class="detail-value mt-1 text-sm font-medium {{ $penduduk->status_aktif ? 'text-emerald-700' : 'text-slate-500' }}">{{ $penduduk->status_aktif ? 'Aktif' : 'Tidak aktif' }}</dd>
                    </div>
                </dl>
            </section>
        </div>

        @php
            $rumahPenduduk = $penduduk->keluarga?->rumah?->first();
            $fotoRumahPenduduk = $rumahPenduduk?->foto_tampak_depan ? url('storage/'.ltrim($rumahPenduduk->foto_tampak_depan, '/')) : null;
        @endphp
        <section class="penduduk-card detail-panel p-6">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="detail-section-label text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Kondisi keluarga</p>
                    <h2 class="detail-heading mt-2 text-xl font-semibold text-slate-900">Foto rumah dan lokasi</h2>
                </div>
                @if ($rumahPenduduk)
                    <a href="{{ route('rumah.show', $rumahPenduduk) }}" class="text-sm font-semibold text-blue-700 hover:text-blue-900">Buka detail rumah &rarr;</a>
                @endif
            </div>
            <div class="mt-5 grid gap-5 lg:grid-cols-2">
                <div>
                    @if ($fotoRumahPenduduk)
                        <img src="{{ $fotoRumahPenduduk }}" alt="Foto rumah {{ $penduduk->nama_lengkap }}" class="h-64 w-full rounded-lg object-cover ring-1 ring-slate-200">
                    @else
                        <div class="flex h-64 items-center justify-center rounded-lg border border-dashed border-slate-300 bg-slate-50 text-sm text-slate-400">Belum ada foto rumah</div>
                    @endif
                </div>
                <div class="space-y-3 text-sm">
                    <p class="text-slate-500">Lokasi rumah mengikuti data rumah yang terhubung dengan keluarga penduduk ini.</p>
                    @if ($rumahPenduduk?->latitude !== null && $rumahPenduduk?->longitude !== null)
                        <iframe src="https://www.openstreetmap.org/export/embed.html?bbox={{ urlencode(((float) $rumahPenduduk->longitude - 0.005).','.((float) $rumahPenduduk->latitude - 0.005).','.((float) $rumahPenduduk->longitude + 0.005).','.((float) $rumahPenduduk->latitude + 0.005)) }}&layer=mapnik&marker={{ $rumahPenduduk->latitude }}%2C{{ $rumahPenduduk->longitude }}" title="Lokasi rumah penduduk" class="h-64 w-full rounded-lg border border-slate-200" loading="lazy"></iframe>
                    @else
                        <div class="flex h-64 items-center justify-center rounded-lg border border-dashed border-slate-300 bg-slate-50 px-5 text-center text-sm text-slate-400">Koordinat rumah belum tersedia</div>
                    @endif
                </div>
            </div>
        </section>

        <div class="grid gap-6 lg:grid-cols-3">
            <section class="penduduk-card detail-panel space-y-5 p-6">
                <div>
                    <p class="detail-section-label text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Kondisi Keluarga</p>
                    <h2 class="detail-heading mt-2 text-xl font-semibold text-slate-900">Ekonomi & Rumah</h2>
                </div>

                <dl class="space-y-3 text-sm">
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-2">
                        <dt class="text-slate-500">Penghasilan keluarga</dt>
                        <dd class="shrink-0 whitespace-nowrap text-right text-sm font-semibold text-slate-800">{{ $penduduk->keluarga?->ekonomiKeluarga?->penghasilanRangeLabel() ?: '-' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-2">
                        <dt class="text-slate-500">Memiliki usaha</dt>
                        <dd class="font-semibold text-slate-800">{{ $penduduk->keluarga?->ekonomiKeluarga ? ($penduduk->keluarga->ekonomiKeluarga->memiliki_usaha ? 'Ya' : 'Tidak') : '-' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-2">
                        <dt class="text-slate-500">Jenis usaha</dt>
                        <dd class="font-semibold text-slate-800">{{ $penduduk->keluarga?->ekonomiKeluarga?->jenis_usaha ?: '-' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-2">
                        <dt class="text-slate-500">Memiliki aset</dt>
                        <dd class="font-semibold text-slate-800">{{ $penduduk->keluarga?->ekonomiKeluarga ? ($penduduk->keluarga->ekonomiKeluarga->memiliki_aset ? 'Ya' : 'Tidak') : '-' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-slate-500">Rumah terhubung</dt>
                        <dd class="font-semibold text-slate-800">{{ $penduduk->keluarga?->rumah->count() ?? 0 }}</dd>
                    </div>
                </dl>
            </section>

            <section class="penduduk-card detail-panel space-y-5 p-6">
                <div>
                    <p class="detail-section-label text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Sosial</p>
                    <h2 class="detail-heading mt-2 text-xl font-semibold text-slate-900">Bantuan & Dukungan</h2>
                </div>

                @if ($penduduk->keluarga?->penerimaBantuan->isEmpty() ?? true)
                    <p class="text-sm text-slate-500">Belum ada data bantuan yang terdaftar.</p>
                @else
                    <ul class="space-y-3 text-sm">
                        @foreach ($penduduk->keluarga->penerimaBantuan as $bantuan)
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

            <section class="penduduk-card detail-panel space-y-5 p-6">
                <div>
                    <p class="detail-section-label text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Kesehatan</p>
                    <h2 class="detail-heading mt-2 text-xl font-semibold text-slate-900">Kesehatan Keluarga</h2>
                </div>

                @php $kesehatan = $penduduk->keluarga?->kesehatanKeluarga; @endphp

                <dl class="space-y-3 text-sm">
                    <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-2">
                        <dt class="text-slate-500">Ada bayi / balita</dt>
                        <dd class="font-semibold text-slate-800">{{ $penduduk->keluarga ? $penduduk->keluarga->bayiBalitaCount() : 0 }}</dd>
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
                        <dd class="font-semibold text-slate-800">{{ $penduduk->keluarga ? $penduduk->keluarga->lansiaCount() : 0 }}</dd>
                    </div>
                </dl>
            </section>
        </div>
    </div>
    <style>
        .detail-page-shell .penduduk-region-action {
            height: 2.5rem;
            border: 1px solid #a45e37;
            border-radius: 0.75rem;
            background: #a45e37;
            color: #fff;
            padding: 0 1rem;
            box-shadow: 0 6px 18px rgba(67, 48, 31, 0.14);
            transition: background-color 180ms ease, border-color 180ms ease, box-shadow 180ms ease, transform 180ms ease;
        }

        .detail-page-shell .penduduk-region-action:hover,
        .detail-page-shell .penduduk-region-action:focus-visible {
            border-color: #874b2d;
            background: #874b2d;
            color: #fff;
        }

        body.dark-mode .detail-page-shell .penduduk-region-action {
            border-color: #875438;
            background: #875438;
            color: #fff;
        }

        body.dark-mode .detail-page-shell .penduduk-region-action:hover,
        body.dark-mode .detail-page-shell .penduduk-region-action:focus-visible {
            border-color: #a45e37;
            background: #a45e37;
            color: #fff;
        }
    </style>
@endsection
