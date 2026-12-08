@extends('layouts.admin')

@section('title', 'Edit Profil Ekonomi')
@section('page_heading', 'Edit Profil Ekonomi')
@section('content')
    <div class="economy-page space-y-6">
        <header class="economy-page-header flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">BSS Bongki</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight">Edit Profil Ekonomi</h1>
                <p class="mt-1 text-sm text-slate-500">Perbarui kondisi ekonomi keluarga yang terhubung.</p>
            </div>
            <a href="{{ route('ekonomi-keluarga.show', $ekonomi) }}" class="economy-secondary-action rounded-lg px-4 py-2 text-sm font-semibold">Kembali</a>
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

        <form action="{{ route('ekonomi-keluarga.update', $ekonomi) }}" method="POST" class="economy-card space-y-5 p-6">
            @csrf
            @method('PUT')

            <div class="border-b border-slate-200 pb-4">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Keluarga</p>
                <h2 class="mt-2 text-xl font-semibold text-slate-900">{{ $ekonomi->keluarga->nama_kepala_keluarga ?: '-' }}</h2>
                <p class="mt-1 text-sm text-slate-500">No. KK {{ $ekonomi->keluarga->no_kk ?: '-' }}</p>
            </div>

            <label class="block text-sm font-medium">
                Keluarga
                <select disabled class="mt-1 block w-full border-slate-300 bg-slate-100 px-3 py-2 text-slate-700 shadow-sm">
                    <option selected>{{ $ekonomi->keluarga->no_kk }} - {{ $ekonomi->keluarga->nama_kepala_keluarga }}</option>
                </select>
                <span class="mt-1 block text-xs font-normal text-slate-500">Keluarga terhubung tidak diubah dari form edit profil ekonomi.</span>
            </label>

            <label class="block text-sm font-medium">
                Kisaran penghasilan keluarga
                <select name="penghasilan_keluarga" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                    <option value="">Pilih kisaran penghasilan</option>
                    @foreach ([500000 => 'Rp 0 - Rp 500.000', 1000000 => 'Rp 500.000 - Rp 1.000.000', 2500000 => 'Rp 1.000.000 - Rp 2.500.000', 5000000 => 'Rp 2.500.000 - Rp 5.000.000', 10000000 => 'Rp 5.000.000 - Rp 10.000.000', 20000000 => 'Rp 10.000.000 - Rp 20.000.000', 20000001 => 'Di atas Rp 20.000.000'] as $incomeValue => $incomeLabel)
                        <option value="{{ $incomeValue }}" @selected((string) old('penghasilan_keluarga', $ekonomi->penghasilan_keluarga) === (string) $incomeValue)>{{ $incomeLabel }}</option>
                    @endforeach
                </select>
            </label>

            <div class="grid gap-3 text-sm sm:grid-cols-2">
                @foreach ([
                    'penghasilan_tetap' => 'Penghasilan tetap',
                    'anggota_produktif_tidak_bekerja' => 'Anggota produktif tidak bekerja',
                    'memiliki_usaha' => 'Memiliki usaha',
                    'usaha_di_bongki' => 'Usaha di Bongki',
                    'memiliki_aset' => 'Memiliki aset',
                ] as $field => $label)
                    <label class="flex items-center gap-2">
                        <input type="hidden" name="{{ $field }}" value="0">
                        <input type="checkbox" name="{{ $field }}" value="1" @checked((bool) old($field, $ekonomi->{$field})) class="text-amber-600">
                        {{ $label }}
                    </label>
                @endforeach
            </div>

            <label class="block text-sm font-medium">
                Jenis usaha
                <select name="jenis_usaha" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                    <option value="">Pilih jenis usaha</option>
                    @foreach (['Perdagangan', 'Warung atau toko', 'Kuliner', 'Pertanian', 'Perkebunan', 'Peternakan', 'Perikanan', 'Jasa', 'Transportasi', 'Kerajinan', 'Produksi atau industri rumah tangga', 'Konstruksi', 'Online atau digital', 'Lainnya'] as $jenisUsaha)
                        <option value="{{ $jenisUsaha }}" @selected(old('jenis_usaha', $ekonomi->jenis_usaha) === $jenisUsaha)>{{ $jenisUsaha }}</option>
                    @endforeach
                </select>
            </label>

            <label class="block text-sm font-medium">
                Aset produktif
                <select name="aset_produktif" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                    <option value="">Pilih aset produktif</option>
                    @foreach (['Tidak ada', 'Tanah atau lahan', 'Rumah atau bangunan sewa', 'Kendaraan usaha', 'Ternak', 'Peralatan pertanian', 'Peralatan perikanan', 'Peralatan atau mesin usaha', 'Kios atau tempat usaha', 'Tabungan atau modal usaha', 'Lainnya'] as $asetProduktif)
                        <option value="{{ $asetProduktif }}" @selected(old('aset_produktif', $ekonomi->aset_produktif) === $asetProduktif)>{{ $asetProduktif }}</option>
                    @endforeach
                </select>
            </label>

            <div class="flex justify-end gap-3">
                <a href="{{ route('ekonomi-keluarga.show', $ekonomi) }}" class="economy-secondary-action rounded-lg px-4 py-2.5 text-sm font-semibold">Batal</a>
                <button type="submit" class="economy-primary-action rounded-lg px-4 py-2.5 text-sm font-semibold">Simpan perubahan</button>
            </div>
        </form>
    </div>
@endsection
