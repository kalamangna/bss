@extends('layouts.admin')

@section('title', 'Ekonomi Keluarga')
@section('page_heading', 'Ekonomi Keluarga')
@section('content')
    <div class="economy-page space-y-4">
        <header class="economy-page-header space-y-0.5">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">BSS Bongki</p>
            <h1 class="text-3xl font-semibold tracking-tight leading-tight">Ekonomi Keluarga</h1>
            <p class="-mt-0.5 text-sm text-slate-500">Kelola informasi ekonomi dan usaha setiap keluarga.</p>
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

        <form method="GET" action="{{ route('ekonomi-keluarga.index') }}" class="economy-card grid gap-3 p-4 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-end">
            <label class="block text-sm font-medium">
                Cari profil ekonomi
                <input type="search" name="search" value="{{ $search }}" placeholder="NIK, No. KK, atau nama" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
            </label>
            <div class="flex gap-2">
                <button type="submit" class="bss-filter-control">Cari</button>
                <a href="{{ route('ekonomi-keluarga.index') }}" class="bss-filter-control">Reset</a>
            </div>
        </form>

        <section id="ekonomi-registered-card" class="economy-card overflow-hidden">
            <div class="flex items-center justify-between gap-4 border-b border-slate-200 px-6 py-5">
                <div>
                    <h2 class="text-lg font-semibold">Profil ekonomi terdaftar</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $ekonomi->count() }} profil keluarga.</p>
                </div>
                <button type="button" id="toggle-ekonomi-form" class="economy-primary-action add-family-btn inline-flex h-10 items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold shadow-sm transition focus:outline-none focus:ring-2 focus:ring-slate-200">
                    + Tambah profil
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-3 text-center">No.</th>
                            <th class="px-6 py-3 text-center">NIK</th>
                            <th class="px-6 py-3 text-center">No. KK</th>
                            <th class="px-6 py-3 text-center">KEPALA KELUARGA</th>
                            <th class="px-6 py-3 text-center">Penghasilan</th>
                            <th class="px-6 py-3 text-center">Usaha</th>
                            <th class="px-6 py-3 text-center">Aset</th>
                            <th class="px-6 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($ekonomi as $item)
                            <tr>
                                <td class="whitespace-nowrap px-6 py-4 text-center text-slate-600">{{ $loop->iteration }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-center font-medium">{{ $item->keluarga->nik_kepala_keluarga ?: '-' }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-center font-medium">{{ $item->keluarga->no_kk }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-center">{{ $item->keluarga->nama_kepala_keluarga ?: '-' }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-center">{{ $item->penghasilanRangeLabel() ?: '-' }}</td>
                                <td class="px-6 py-4 text-center">{{ $item->memiliki_usaha ? ($item->jenis_usaha ?: 'Ya') : 'Tidak' }}</td>
                                <td class="px-6 py-4 text-center">{{ $item->memiliki_aset ? 'Ya' : 'Tidak' }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-center">
                                    <a href="{{ route('ekonomi-keluarga.show', $item) }}" class="detail-toggle inline-flex h-9 w-9 items-center justify-center rounded-lg" title="Lihat detail profil ekonomi" aria-label="Lihat detail profil ekonomi">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 17.99 18.75 12 18.75 2.25 12 2.25 12Zm9.75 3.375A3.375 3.375 0 1 0 12 8.625a3.375 3.375 0 0 0 0 6.75Z"/>
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-6 py-10 text-center text-slate-500">Belum ada profil ekonomi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <form id="ekonomi-form" action="{{ route('ekonomi-keluarga.store') }}" method="POST" class="economy-card {{ $errors->any() ? '' : 'hidden ' }}space-y-5 p-6">
                @csrf
                <div class="flex items-start justify-between gap-4">
                    <div>
                    <h2 class="text-lg font-semibold">Tambah profil ekonomi</h2>
                    <p class="mt-1 text-sm text-slate-500">Data ini tidak digabungkan ke tabel keluarga atau penduduk.</p>
                    </div>
                    <button type="button" id="cancel-ekonomi-form" class="economy-secondary-action rounded-lg px-3 py-2 text-sm font-semibold">Kembali</button>
                </div>
                <label class="block text-sm font-medium">
                    Keluarga
                    <select name="keluarga_id" required class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                        <option value="">Pilih keluarga</option>
                        @foreach ($keluarga as $item)
                            <option value="{{ $item->id }}" @selected(old('keluarga_id') == $item->id)>{{ $item->no_kk }} - {{ $item->nama_kepala_keluarga }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    Kisaran penghasilan keluarga
                    <select name="penghasilan_keluarga" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600"><option value="">Pilih kisaran penghasilan</option>@foreach ([500000 => 'Rp 0 - Rp 500.000', 1000000 => 'Rp 500.000 - Rp 1.000.000', 2500000 => 'Rp 1.000.000 - Rp 2.500.000', 5000000 => 'Rp 2.500.000 - Rp 5.000.000', 10000000 => 'Rp 5.000.000 - Rp 10.000.000', 20000000 => 'Rp 10.000.000 - Rp 20.000.000', 20000001 => 'Di atas Rp 20.000.000'] as $incomeValue => $incomeLabel)<option value="{{ $incomeValue }}" @selected((string) old('penghasilan_keluarga') === (string) $incomeValue)>{{ $incomeLabel }}</option>@endforeach</select>
                </label>
                <div class="grid gap-3 text-sm">
                    <label class="flex items-center gap-2"><input type="checkbox" name="penghasilan_tetap" value="1" class="text-amber-600"> Penghasilan tetap</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="anggota_produktif_tidak_bekerja" value="1" class="text-amber-600"> Anggota produktif tidak bekerja</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="memiliki_usaha" value="1" class="text-amber-600"> Memiliki usaha</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="usaha_di_bongki" value="1" class="text-amber-600"> Usaha di Bongki</label>
                    <label class="flex items-center gap-2"><input type="checkbox" name="memiliki_aset" value="1" class="text-amber-600"> Memiliki aset</label>
                </div>
                <label class="block text-sm font-medium">
                    Jenis usaha
                    <select name="jenis_usaha" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                        <option value="">Pilih jenis usaha</option>
                        @foreach (['Perdagangan', 'Warung atau toko', 'Kuliner', 'Pertanian', 'Perkebunan', 'Peternakan', 'Perikanan', 'Jasa', 'Transportasi', 'Kerajinan', 'Produksi atau industri rumah tangga', 'Konstruksi', 'Online atau digital', 'Lainnya'] as $jenisUsaha)
                            <option value="{{ $jenisUsaha }}" @selected(old('jenis_usaha') === $jenisUsaha)>{{ $jenisUsaha }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    Aset produktif
                    <select name="aset_produktif" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                        <option value="">Pilih aset produktif</option>
                        @foreach (['Tidak ada', 'Tanah atau lahan', 'Rumah atau bangunan sewa', 'Kendaraan usaha', 'Ternak', 'Peralatan pertanian', 'Peralatan perikanan', 'Peralatan atau mesin usaha', 'Kios atau tempat usaha', 'Tabungan atau modal usaha', 'Lainnya'] as $asetProduktif)
                            <option value="{{ $asetProduktif }}" @selected(old('aset_produktif') === $asetProduktif)>{{ $asetProduktif }}</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="economy-primary-action w-full rounded-lg px-4 py-2.5 text-sm font-semibold">Simpan profil</button>
        </form>
    </div>

    <script>
        const toggleEkonomiForm = document.getElementById('toggle-ekonomi-form');
        const ekonomiForm = document.getElementById('ekonomi-form');
        const ekonomiRegisteredCard = document.getElementById('ekonomi-registered-card');
        const cancelEkonomiForm = document.getElementById('cancel-ekonomi-form');

        toggleEkonomiForm?.addEventListener('click', () => {
            ekonomiRegisteredCard?.classList.add('hidden');
            ekonomiForm?.classList.remove('hidden');
            ekonomiForm?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });

        cancelEkonomiForm?.addEventListener('click', () => {
            ekonomiRegisteredCard?.classList.remove('hidden');
            ekonomiForm?.classList.toggle('hidden');
            ekonomiRegisteredCard?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });

        @if ($errors->any())
            ekonomiRegisteredCard?.classList.add('hidden');
        @endif
    </script>
@endsection
