@extends('layouts.admin')
@section('title', 'Edit Riwayat Kesehatan')
@section('page_heading', 'Edit Riwayat Kesehatan')
@section('content')
@php
    $editResidentAge = $kesehatan->penduduk->tanggal_lahir?->age;
    $editResidentGender = strtolower(trim((string) $kesehatan->penduduk->jenis_kelamin));
    $eligibleEditCategories = collect(config('health.kategori_khusus'))
        ->keys()
        ->filter(fn ($category) => match ($category) {
            'BAYI_BALITA' => $editResidentAge === null || $editResidentAge <= 5,
            'LANSIA' => $editResidentAge === null || $editResidentAge >= 60,
            'IBU_HAMIL' => ($editResidentAge === null || ($editResidentAge > 5 && $editResidentAge < 60)) && in_array($editResidentGender, ['perempuan', 'wanita'], true),
            default => false,
        })
        ->all();
    $healthEditOptions = config('health');
    $healthEditOptions['usia_kehamilan'] = collect(config('health.usia_kehamilan'))
        ->mapWithKeys(fn ($weeks) => [(string) $weeks => $weeks.' minggu'])
        ->all();

    foreach ($healthEditOptions as $field => &$options) {
        $currentValue = $kesehatan->{$field};

        if ($currentValue !== null && ! array_key_exists((string) $currentValue, $options)) {
            $options = [(string) $currentValue => $currentValue.' (nilai tersimpan)'] + $options;
        }
    }
    unset($options);
@endphp
<div class="health-page">
    <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">BSS Bongki</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight leading-tight">Edit riwayat kesehatan</h1>
            <p class="mt-1 text-sm text-slate-500">Perbarui catatan tanpa mengubah identitas penduduk.</p>
        </div>
        <a href="{{ route('kesehatan-penduduk.show', array_filter(['kesehatanPenduduk' => $kesehatan, 'search' => $search ?: null])) }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Kembali ke detail</a>
    </header>

    <section class="resident-health-edit-card space-y-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="border-b border-slate-200 pb-4">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Penduduk</p>
            <h2 class="mt-2 text-xl font-semibold text-slate-900">{{ $kesehatan->penduduk->nama_lengkap }}</h2>
            <p class="mt-1 text-sm text-slate-500">NIK {{ $kesehatan->penduduk->nik ?: '-' }}</p>
        </div>

        <form action="{{ route('kesehatan-penduduk.update', array_filter(['kesehatanPenduduk' => $kesehatan, 'search' => $search ?: null])) }}" method="POST" class="space-y-5" data-health-category-form data-resident-age="{{ $kesehatan->penduduk->tanggal_lahir?->age ?? '' }}" data-resident-gender="{{ $kesehatan->penduduk->jenis_kelamin }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="search" value="{{ $search }}">
            <label class="block text-sm font-medium"><span data-health-status-label data-default-label="Status kesehatan" data-baby-label="Status kesehatan bayi dan balita" data-elderly-label="Kondisi kesehatan lansia">Status kesehatan</span>
                <select name="status_kesehatan" class="mt-1 block w-full border-slate-300 px-3 py-2">
                    <option value="">Pilih status kesehatan</option>
                    @foreach ($healthEditOptions['status_kesehatan'] as $value => $label)
                        <option value="{{ $value }}" @selected((string) old('status_kesehatan', $kesehatan->status_kesehatan) === (string) $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block text-sm font-medium">Kategori khusus
                <select name="kategori_khusus" data-health-category class="mt-1 block w-full border-slate-300 px-3 py-2">
                    <option value="" @selected(old('kategori_khusus', $kesehatan->kategori_khusus) === null)>Tidak ada kategori khusus</option>
                    @foreach ($healthEditOptions['kategori_khusus'] as $value => $label)
                        <option value="{{ $value }}" data-health-category-option="{{ ! in_array($value, $eligibleEditCategories, true) && $value === $kesehatan->kategori_khusus ? 'legacy' : (in_array($value, array_keys(config('health.kategori_khusus')), true) ? $value : 'legacy') }}" @selected((string) old('kategori_khusus', $kesehatan->kategori_khusus) === (string) $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label data-health-section="baby" class="block text-sm font-medium">Indikasi stunting
                <select name="indikasi_stunting" required class="mt-1 block w-full border-slate-300 px-3 py-2">
                    <option value="1" @selected((bool) old('indikasi_stunting', $kesehatan->indikasi_stunting))>Ya</option>
                    <option value="0" @selected(! (bool) old('indikasi_stunting', $kesehatan->indikasi_stunting))>Tidak</option>
                </select>
            </label>
            <div data-health-section="pregnancy" class="grid gap-3 sm:grid-cols-2">
                <label class="block text-sm font-medium">Status kehamilan
                    <select name="status_kehamilan" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih status kehamilan</option>
                        @foreach ($healthEditOptions['status_kehamilan'] as $value => $label)
                            <option value="{{ $value }}" @selected((string) old('status_kehamilan', $kesehatan->status_kehamilan) === (string) $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">Usia kehamilan
                    <select name="usia_kehamilan" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih usia kehamilan</option>
                        @foreach ($healthEditOptions['usia_kehamilan'] as $value => $label)
                            <option value="{{ $value }}" @selected((string) old('usia_kehamilan', $kesehatan->usia_kehamilan) === (string) $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
            <div data-health-section="pregnancy" class="grid gap-3 sm:grid-cols-2">
                <label class="block text-sm font-medium">Pemeriksaan kehamilan
                    <select name="pemeriksaan_kehamilan" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih pemeriksaan</option>
                        @foreach ($healthEditOptions['pemeriksaan_kehamilan'] as $value => $label)
                            <option value="{{ $value }}" @selected((string) old('pemeriksaan_kehamilan', $kesehatan->pemeriksaan_kehamilan) === (string) $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">Tempat pemeriksaan
                    <select name="tempat_pemeriksaan" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih tempat pemeriksaan</option>
                        @foreach ($healthEditOptions['tempat_pemeriksaan'] as $value => $label)
                            <option value="{{ $value }}" @selected((string) old('tempat_pemeriksaan', $kesehatan->tempat_pemeriksaan) === (string) $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
            <label class="block text-sm font-medium"><span data-health-support-label data-default-label="Kebutuhan pendampingan" data-elderly-label="Kebutuhan pendampingan lansia">Kebutuhan pendampingan</span>
                <select name="kebutuhan_pendampingan" class="mt-1 block w-full border-slate-300 px-3 py-2">
                    <option value="">Pilih kebutuhan pendampingan</option>
                    @foreach ($healthEditOptions['kebutuhan_pendampingan'] as $value => $label)
                        <option value="{{ $value }}" @selected((string) old('kebutuhan_pendampingan', $kesehatan->kebutuhan_pendampingan) === (string) $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block text-sm font-medium">Keterangan
                <textarea name="keterangan" rows="3" class="mt-1 block w-full border-slate-300 px-3 py-2">{{ old('keterangan', $kesehatan->keterangan) }}</textarea>
            </label>
            <button type="submit" class="w-full rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700">Simpan perubahan</button>
        </form>
    </section>
</div>
@include('kesehatan-penduduk.partials.category-behavior')
<style>
    body.dark-mode .resident-health-edit-card {
        border-color: #334155 !important;
        background: #111827 !important;
        color: #e2e8f0 !important;
        box-shadow: none !important;
    }

    body.dark-mode .resident-health-edit-card h2,
    body.dark-mode .resident-health-edit-card label {
        color: #f8fafc !important;
    }

    body.dark-mode .resident-health-edit-card .text-slate-500 {
        color: #cbd5e1 !important;
    }

    body.dark-mode .resident-health-edit-card .border-slate-200 {
        border-color: #475569 !important;
    }
</style>
@endsection
