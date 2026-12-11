@extends('layouts.admin')
@section('title', 'Detail Kesehatan Keluarga')
@section('page_heading', 'Detail Kesehatan Keluarga')
@section('content')
<div class="health-page">
    <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">BSS Bongki</p>
            <h1 class="text-3xl font-semibold tracking-tight leading-tight">Detail kesehatan keluarga</h1>
            <p class="mt-1 text-sm text-slate-500">Rincian kondisi kesehatan keluarga yang tersimpan.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('kesehatan-keluarga.edit', $kesehatan) }}" class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Edit</a>
            <a href="{{ route('kesehatan-keluarga.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
        </div>
    </header>

    <section class="grid gap-6 lg:grid-cols-2">
        <div class="health-detail-card space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="border-b border-slate-200 pb-4">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Keluarga</p>
                <h2 class="mt-2 text-2xl font-semibold text-slate-900">{{ $kesehatan->keluarga->nama_kepala_keluarga ?: '-' }}</h2>
            </div>
            <dl class="grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Nomor KK</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->keluarga->no_kk ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Wilayah</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->keluarga->wilayah?->lingkungan ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">RW / RT</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->keluarga->wilayah ? 'RW '.$kesehatan->keluarga->wilayah->rw.' / RT '.$kesehatan->keluarga->wilayah->rt : '-' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Alamat</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->keluarga->alamat_lengkap ?: '-' }}</dd>
                </div>
            </dl>
        </div>

        <div class="health-detail-card space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="border-b border-slate-200 pb-4">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Profil kesehatan</p>
                <h2 class="mt-2 text-xl font-semibold text-slate-900">Kondisi keluarga</h2>
            </div>
            <dl class="grid gap-4 sm:grid-cols-2">
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Jumlah bayi dan balita</dt><dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->bayi_balita_count }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Terdata Posyandu</dt><dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->terdata_posyandu ? 'Ya' : 'Tidak' }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Rutin Posyandu</dt><dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->rutin_posyandu ? 'Ya' : 'Tidak' }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Jumlah ibu hamil</dt><dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->ibu_hamil_count }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Butuh pendampingan</dt><dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->butuh_pendampingan ? 'Ya' : 'Tidak' }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Jumlah lansia</dt><dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->lansia_count }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kondisi lansia</dt><dd class="mt-1 font-medium text-slate-800">{{ $kesehatan->kondisi_lansia ?: '-' }}</dd></div>
            </dl>
        </div>
    </section>

    @php
        $followups = $kesehatan->keluarga->penduduk
            ->flatMap(fn ($penduduk) => $penduduk->kesehatan->map(fn ($record) => ['penduduk' => $penduduk, 'record' => $record]))
            ->filter(fn ($followup) => in_array($followup['record']->kategori_khusus, ['BAYI_BALITA', 'IBU_HAMIL', 'LANSIA'], true))
            ->groupBy(fn ($followup) => in_array($followup['record']->kategori_khusus, ['BAYI_BALITA', 'LANSIA'], true)
                ? $followup['penduduk']->id.'-'.$followup['record']->kategori_khusus
                : 'history-'.$followup['record']->id)
            ->map(fn ($group) => $group->sort(function (array $left, array $right): int {
                $leftIsAutomatic = $left['record']->keterangan === 'Tindak lanjut dari profil kesehatan keluarga.';
                $rightIsAutomatic = $right['record']->keterangan === 'Tindak lanjut dari profil kesehatan keluarga.';

                if ($leftIsAutomatic !== $rightIsAutomatic) {
                    return $leftIsAutomatic <=> $rightIsAutomatic;
                }

                return $right['record']->id <=> $left['record']->id;
            })->first())
            ->values();
    @endphp

    <section class="health-followup-card overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-5">
            <h2 class="text-xl font-semibold text-slate-900">Tindak lanjut anggota keluarga</h2>
            <p class="mt-1 text-sm text-slate-500">Riwayat kesehatan individu yang dibuat dari profil keluarga.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-center text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-6 py-3 text-center">NO.</th>
                        <th class="px-6 py-3 text-center">PENDUDUK</th>
                        <th class="px-6 py-3 text-center">KATEGORI</th>
                        <th class="px-6 py-3 text-center">RINCIAN TINDAK LANJUT</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($followups as $followup)
                        <tr>
                            <td class="px-6 py-4 text-center">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 text-center font-medium">{{ $followup['penduduk']->nama_lengkap }}<span class="block text-center text-xs font-normal text-slate-500">{{ $followup['penduduk']->nik }}</span></td>
                            <td class="px-6 py-4 text-center">{{ config('health.kategori_khusus.'.$followup['record']->kategori_khusus, str_replace('_', ' ', $followup['record']->kategori_khusus)) }}</td>
                            <td class="px-6 py-4 text-left">
                                <dl class="grid gap-x-5 gap-y-2 sm:grid-cols-2">
                                    @if ($followup['record']->kategori_khusus === 'BAYI_BALITA')
                                        <div><dt class="text-xs text-slate-500">Status kesehatan bayi dan balita</dt><dd class="font-medium">{{ config('health.status_kesehatan.'.$followup['record']->status_kesehatan, $followup['record']->status_kesehatan ?: 'Belum dicatat') }}</dd></div>
                                        <div><dt class="text-xs text-slate-500">Indikasi stunting</dt><dd class="font-medium">{{ $followup['record']->indikasi_stunting ? 'Ya' : 'Tidak' }}</dd></div>
                                    @elseif ($followup['record']->kategori_khusus === 'IBU_HAMIL')
                                        <div><dt class="text-xs text-slate-500">Status kehamilan</dt><dd class="font-medium">{{ config('health.status_kehamilan.'.$followup['record']->status_kehamilan, $followup['record']->status_kehamilan ?: '-') }}</dd></div>
                                        <div><dt class="text-xs text-slate-500">Usia kehamilan</dt><dd class="font-medium">{{ $followup['record']->usia_kehamilan !== null ? $followup['record']->usia_kehamilan.' minggu' : '-' }}</dd></div>
                                        <div><dt class="text-xs text-slate-500">Pemeriksaan kehamilan</dt><dd class="font-medium">{{ $followup['record']->pemeriksaan_kehamilan ?: '-' }}</dd></div>
                                        <div><dt class="text-xs text-slate-500">Tempat pemeriksaan</dt><dd class="font-medium">{{ $followup['record']->tempat_pemeriksaan ?: '-' }}</dd></div>
                                    @else
                                        <div><dt class="text-xs text-slate-500">Kondisi kesehatan lansia</dt><dd class="font-medium">{{ config('health.status_kesehatan.'.$followup['record']->status_kesehatan, $followup['record']->status_kesehatan ?: 'Belum dicatat') }}</dd></div>
                                        <div><dt class="text-xs text-slate-500">Kebutuhan pendampingan lansia</dt><dd class="font-medium">{{ config('health.kebutuhan_pendampingan.'.$followup['record']->kebutuhan_pendampingan, $followup['record']->kebutuhan_pendampingan ?: '-') }}</dd></div>
                                    @endif
                                </dl>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-10 text-center text-slate-500">Belum ada tindak lanjut individu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
<style>
    body.dark-mode .health-detail-card,
    body.dark-mode .health-followup-card {
        background: #111827 !important;
        border-color: #334155 !important;
        color: #e2e8f0 !important;
        box-shadow: none !important;
    }

    body.dark-mode .health-followup-card thead {
        background: #1e293b !important;
    }

    body.dark-mode .health-followup-card td,
    body.dark-mode .health-followup-card th {
        border-color: #334155 !important;
    }

    body.dark-mode .health-detail-card dt,
    body.dark-mode .health-detail-card dd,
    body.dark-mode .health-detail-card h2,
    body.dark-mode .health-detail-card p {
        color: #e2e8f0 !important;
    }

    body.dark-mode .health-detail-card .border-slate-200 {
        border-color: #334155 !important;
    }
</style>
@endsection
