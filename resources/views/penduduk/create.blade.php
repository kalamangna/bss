@extends('layouts.admin')

@section('title', 'Tambah Penduduk')
@section('page_heading', 'Tambah Penduduk')
@section('content')
    <div class="penduduk-page mx-auto max-w-5xl space-y-6">
        <header class="penduduk-page-header flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">BSS Bongki</p>
                <h1 class="text-3xl font-semibold tracking-tight">Tambah penduduk</h1>
                <p class="mt-1 text-sm text-slate-500">Catat identitas lengkap satu anggota keluarga.</p>
            </div>
            <a href="{{ route('penduduk.index') }}" class="penduduk-secondary-action inline-flex items-center rounded-lg px-4 py-2 text-sm font-semibold">
                Kembali ke daftar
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

        <form action="{{ route('penduduk.store') }}" method="POST" class="penduduk-card space-y-5 p-6">
            @csrf
            <div>
                <h2 class="text-lg font-semibold">Form penduduk</h2>
                <p class="mt-1 text-sm text-slate-500">Satu anggota keluarga dicatat sebagai satu record penduduk.</p>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <label class="block text-sm font-medium md:col-span-2">
                    Keluarga
                    <select name="keluarga_id" required class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                        <option value="">Pilih keluarga</option>
                        @foreach ($keluarga as $item)
                            <option value="{{ $item->id }}" @selected(old('keluarga_id') == $item->id)>{{ $item->no_kk }} - {{ $item->nama_kepala_keluarga }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    NIK
                    <input name="nik" value="{{ old('nik') }}" inputmode="numeric" maxlength="16" required class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                </label>
                <label class="block text-sm font-medium">
                    Nama lengkap
                    <input name="nama_lengkap" value="{{ old('nama_lengkap') }}" required class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                </label>
                <label class="block text-sm font-medium">Kewarganegaraan
                    <select name="kewarganegaraan" class="mt-1 block w-full border-slate-300 px-3 py-2"><option value="">Pilih kewarganegaraan</option>@foreach (config('citizenship.options') as $kewarganegaraan)<option value="{{ $kewarganegaraan }}" @selected(old('kewarganegaraan') === $kewarganegaraan)>{{ $kewarganegaraan }}</option>@endforeach</select>
                </label>
                <label class="block text-sm font-medium">Nama ayah
                    <input name="nama_ayah" value="{{ old('nama_ayah') }}" class="mt-1 block w-full border-slate-300 px-3 py-2">
                </label>
                <label class="block text-sm font-medium">Nama ibu
                    <input name="nama_ibu" value="{{ old('nama_ibu') }}" class="mt-1 block w-full border-slate-300 px-3 py-2">
                </label>
                <label class="block text-sm font-medium">
                    Hubungan keluarga
                    <select name="hubungan_keluarga" required class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih hubungan</option>
                        @foreach (['Kepala Keluarga', 'Istri/Suami', 'Anak', 'Orang Tua', 'Saudara', 'Famili Lain', 'Lainnya'] as $hubungan)
                            <option value="{{ $hubungan }}" @selected(old('hubungan_keluarga') === $hubungan)>{{ $hubungan }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    Jenis kelamin
                    <select name="jenis_kelamin" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih jenis kelamin</option>
                        <option value="Laki-laki" @selected(old('jenis_kelamin') === 'Laki-laki')>Laki-laki</option>
                        <option value="Perempuan" @selected(old('jenis_kelamin') === 'Perempuan')>Perempuan</option>
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    Tempat lahir
                    <input name="tempat_lahir" value="{{ old('tempat_lahir') }}" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                </label>
                <label class="block text-sm font-medium">
                    Tanggal lahir
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                </label>
                <label class="block text-sm font-medium">
                    Agama
                    <select name="agama" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih agama</option>
                        @foreach (['Islam', 'Kristen Protestan', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                            <option value="{{ $agama }}" @selected(old('agama') === $agama)>{{ $agama }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    Status perkawinan
                    <select name="status_perkawinan" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih status</option>
                        @foreach (['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'] as $status)
                            <option value="{{ $status }}" @selected(old('status_perkawinan') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    Pendidikan terakhir
                    <select name="pendidikan_terakhir" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih pendidikan</option>
                        @foreach (config('education.levels') as $pendidikan)
                            <option value="{{ $pendidikan }}" @selected(old('pendidikan_terakhir') === $pendidikan)>{{ $pendidikan }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    Status pendidikan
                    <select name="status_pendidikan" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih status</option>
                        @foreach (['Belum Sekolah', 'Masih Sekolah', 'Lulus', 'Putus Sekolah', 'Tidak Bersekolah'] as $statusPendidikan)
                            <option value="{{ $statusPendidikan }}" @selected(old('status_pendidikan') === $statusPendidikan)>{{ $statusPendidikan }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    Pekerjaan utama
                    <select name="pekerjaan_utama" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih pekerjaan</option>
                        @foreach (['Belum/tidak bekerja', 'Pelajar/Mahasiswa', 'Mengurus Rumah Tangga', 'PNS', 'PPPK', 'TNI', 'POLRI', 'Karyawan Swasta', 'Wiraswasta', 'Pedagang', 'Petani', 'Nelayan', 'Buruh', 'Guru/Dosen', 'Tenaga Kesehatan', 'Sopir/Ojek', 'Pensiunan', 'Lainnya'] as $pekerjaan)
                            <option value="{{ $pekerjaan }}" @selected(old('pekerjaan_utama') === $pekerjaan)>{{ $pekerjaan }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    Status pekerjaan
                    <select name="status_pekerjaan" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih status</option>
                        <option value="Tetap" @selected(old('status_pekerjaan') === 'Tetap')>Tetap</option>
                        <option value="Tidak Tetap" @selected(old('status_pekerjaan') === 'Tidak Tetap')>Tidak Tetap</option>
                    </select>
                </label>
                <label class="flex items-center gap-3 text-sm font-medium md:col-span-2">
                    <input id="create-disabilitas" type="checkbox" name="disabilitas" value="1" @checked(old('disabilitas'))>
                    Disabilitas
                </label>
                <label class="block text-sm font-medium md:col-span-2">
                    Jenis disabilitas
                    <select id="create-jenis-disabilitas" name="jenis_disabilitas" class="mt-1 block w-full border-slate-300 px-3 py-2" @disabled(! old('disabilitas'))>
                        <option value="">Pilih jenis disabilitas</option>
                        @foreach (config('disability.types') as $jenisDisabilitas)
                            <option value="{{ $jenisDisabilitas }}" @selected(old('jenis_disabilitas') === $jenisDisabilitas)>{{ $jenisDisabilitas }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="flex items-center gap-3 text-sm font-medium md:col-span-2">
                    <input type="checkbox" name="memiliki_bpjs" value="1" @checked(old('memiliki_bpjs'))>
                    Memiliki BPJS Kesehatan
                </label>
                <label class="flex items-center gap-3 text-sm font-medium md:col-span-2">
                    <input type="checkbox" name="tinggal_bersama" value="1" @checked(old('tinggal_bersama'))>
                    Tinggal bersama
                </label>
                <label class="flex items-center gap-3 text-sm font-medium md:col-span-2">
                    <input type="checkbox" name="status_aktif" value="1" checked class="border-slate-300 text-amber-600 focus:ring-amber-600">
                    Status aktif
                </label>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('penduduk.index') }}" class="penduduk-secondary-action inline-flex items-center rounded-lg px-4 py-2.5 text-sm font-semibold">Batal</a>
                <button type="submit" class="penduduk-primary-action rounded-lg px-4 py-2.5 text-sm font-semibold">Simpan penduduk</button>
            </div>
        </form>
    </div>
    <script>
        const createDisability = document.getElementById('create-disabilitas');
        const createDisabilityType = document.getElementById('create-jenis-disabilitas');
        createDisability?.addEventListener('change', () => {
            createDisabilityType.disabled = !createDisability.checked;
            if (!createDisability.checked) createDisabilityType.value = '';
        });
    </script>
@endsection
