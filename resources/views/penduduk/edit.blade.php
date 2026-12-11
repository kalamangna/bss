@extends('layouts.admin')

@section('title', 'Edit Penduduk')
@section('page_heading', 'Edit Penduduk')
@section('content')
    <div class="penduduk-page space-y-6">
        <header class="penduduk-page-header flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">BSS Bongki</p>
                <h1 class="text-3xl font-semibold tracking-tight">Edit penduduk</h1>
                <p class="mt-1 text-sm text-slate-500">Perbarui identitas dan kondisi data penduduk.</p>
            </div>
            <a href="{{ route('penduduk.show', $penduduk) }}" class="penduduk-secondary-action inline-flex items-center rounded-lg px-4 py-2 text-sm font-semibold">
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

        <form action="{{ route('penduduk.update', $penduduk) }}" method="POST" class="penduduk-card space-y-5 p-6">
            @csrf
            @method('PUT')

            <div>
                <h2 class="text-lg font-semibold">Form edit penduduk</h2>
                <p class="mt-1 text-sm text-slate-500">Perbarui data penduduk sesuai kebutuhan verifikasi.</p>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <label class="block text-sm font-medium md:col-span-2">
                    Keluarga
                    <select name="keluarga_id" required class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                        <option value="">Pilih keluarga</option>
                        @foreach ($keluarga as $item)
                            <option value="{{ $item->id }}" @selected(old('keluarga_id', $penduduk->keluarga_id) == $item->id)>{{ $item->no_kk }} - {{ $item->nama_kepala_keluarga }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium md:col-span-2">
                    Alamat lengkap
                    <textarea name="alamat_lengkap" rows="3" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">{{ old('alamat_lengkap', $penduduk->keluarga?->alamat_lengkap) }}</textarea>
                </label>
                <label class="block text-sm font-medium">
                    Lingkungan
                    <select name="lingkungan" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                        <option value="">Pilih lingkungan</option>
                        @foreach ($lingkunganOptions as $option)
                            <option value="{{ $option }}" @selected(old('lingkungan', $selectedValues['lingkungan']) === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    RW
                    <select name="rw" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                        <option value="">Pilih RW</option>
                        @foreach ($rwOptions as $option)
                            <option value="{{ $option }}" @selected(old('rw', $selectedValues['rw']) === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    RT
                    <select name="rt" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                        <option value="">Pilih RT</option>
                        @foreach ($rtOptions as $option)
                            <option value="{{ $option }}" @selected(old('rt', $selectedValues['rt']) === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    NIK
                    <input name="nik" value="{{ old('nik', $penduduk->nik) }}" inputmode="numeric" maxlength="16" required class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                </label>
                <label class="block text-sm font-medium">
                    Nama lengkap
                    <input name="nama_lengkap" value="{{ old('nama_lengkap', $penduduk->nama_lengkap) }}" required class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                </label>
                <label class="block text-sm font-medium">Kewarganegaraan
                    <select name="kewarganegaraan" class="mt-1 block w-full border-slate-300 px-3 py-2"><option value="">Pilih kewarganegaraan</option>@foreach (config('citizenship.options') as $kewarganegaraan)<option value="{{ $kewarganegaraan }}" @selected(old('kewarganegaraan', $penduduk->kewarganegaraan) === $kewarganegaraan)>{{ $kewarganegaraan }}</option>@endforeach</select>
                </label>
                <label class="block text-sm font-medium">Nama ayah
                    <input name="nama_ayah" value="{{ old('nama_ayah', $penduduk->nama_ayah) }}" class="mt-1 block w-full border-slate-300 px-3 py-2">
                </label>
                <label class="block text-sm font-medium">Nama ibu
                    <input name="nama_ibu" value="{{ old('nama_ibu', $penduduk->nama_ibu) }}" class="mt-1 block w-full border-slate-300 px-3 py-2">
                </label>
                <label class="block text-sm font-medium">
                    Hubungan keluarga
                    <select name="hubungan_keluarga" required class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih hubungan</option>
                        @foreach (['Kepala Keluarga', 'Istri/Suami', 'Anak', 'Orang Tua', 'Saudara', 'Famili Lain', 'Lainnya'] as $hubungan)
                            <option value="{{ $hubungan }}" @selected(old('hubungan_keluarga', $selectedValues['hubungan_keluarga']) === $hubungan)>{{ $hubungan }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    Jenis kelamin
                    <select name="jenis_kelamin" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih jenis kelamin</option>
                        <option value="Laki-laki" @selected(old('jenis_kelamin', $selectedValues['jenis_kelamin']) === 'Laki-laki')>Laki-laki</option>
                        <option value="Perempuan" @selected(old('jenis_kelamin', $selectedValues['jenis_kelamin']) === 'Perempuan')>Perempuan</option>
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    Tempat lahir
                    <input name="tempat_lahir" value="{{ old('tempat_lahir', $penduduk->tempat_lahir) }}" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                </label>
                <label class="block text-sm font-medium">
                    Tanggal lahir
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($penduduk->tanggal_lahir)->format('Y-m-d')) }}" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                </label>
                <label class="block text-sm font-medium">
                    Agama
                    <select name="agama" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih agama</option>
                        @foreach (['Islam', 'Kristen Protestan', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                            <option value="{{ $agama }}" @selected(old('agama', $selectedValues['agama']) === $agama)>{{ $agama }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    Status perkawinan
                    <select name="status_perkawinan" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih status</option>
                        @foreach (['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'] as $status)
                            <option value="{{ $status }}" @selected(old('status_perkawinan', $selectedValues['status_perkawinan']) === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    Pendidikan terakhir
                    <select name="pendidikan_terakhir" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih pendidikan</option>
                        @foreach (config('education.levels') as $pendidikan)
                            <option value="{{ $pendidikan }}" @selected(old('pendidikan_terakhir', $selectedValues['pendidikan_terakhir']) === $pendidikan)>{{ $pendidikan }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    Status pendidikan
                    <select name="status_pendidikan" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih status</option>
                        @foreach (['Belum Sekolah', 'Masih Sekolah', 'Lulus', 'Putus Sekolah', 'Tidak Bersekolah'] as $statusPendidikan)
                            <option value="{{ $statusPendidikan }}" @selected(old('status_pendidikan', $selectedValues['status_pendidikan']) === $statusPendidikan)>{{ $statusPendidikan }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    Pekerjaan utama
                    <select name="pekerjaan_utama" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih pekerjaan</option>
                        @foreach (['Belum/tidak bekerja', 'Pelajar/Mahasiswa', 'Mengurus Rumah Tangga', 'PNS', 'PPPK', 'TNI', 'POLRI', 'Karyawan Swasta', 'Wiraswasta', 'Pedagang', 'Petani', 'Nelayan', 'Buruh', 'Guru/Dosen', 'Tenaga Kesehatan', 'Sopir/Ojek', 'Pensiunan', 'Lainnya'] as $pekerjaan)
                            <option value="{{ $pekerjaan }}" @selected(old('pekerjaan_utama', $penduduk->pekerjaan_utama) === $pekerjaan)>{{ $pekerjaan }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">
                    Status pekerjaan
                    <select name="status_pekerjaan" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih status</option>
                        <option value="Tetap" @selected(old('status_pekerjaan', $penduduk->status_pekerjaan) === 'Tetap')>Tetap</option>
                        <option value="Tidak Tetap" @selected(old('status_pekerjaan', $penduduk->status_pekerjaan) === 'Tidak Tetap')>Tidak Tetap</option>
                    </select>
                </label>
                <label class="flex items-center gap-3 text-sm font-medium md:col-span-2">
                    <input id="edit-disabilitas" type="checkbox" name="disabilitas" value="1" @checked(old('disabilitas', $penduduk->disabilitas))>
                    Disabilitas
                </label>
                <label class="block text-sm font-medium md:col-span-2">
                    Jenis disabilitas
                    <select id="edit-jenis-disabilitas" name="jenis_disabilitas" class="mt-1 block w-full border-slate-300 px-3 py-2" @disabled(! old('disabilitas', $penduduk->disabilitas))>
                        <option value="">Pilih jenis disabilitas</option>
                        @foreach (config('disability.types') as $jenisDisabilitas)
                            <option value="{{ $jenisDisabilitas }}" @selected(old('jenis_disabilitas', $penduduk->jenis_disabilitas) === $jenisDisabilitas)>{{ $jenisDisabilitas }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="flex items-center gap-3 text-sm font-medium md:col-span-2">
                    <input type="checkbox" name="memiliki_bpjs" value="1" @checked(old('memiliki_bpjs', $penduduk->memiliki_bpjs))>
                    Memiliki BPJS Kesehatan
                </label>
                <label class="flex items-center gap-3 text-sm font-medium md:col-span-2">
                    <input type="checkbox" name="tinggal_bersama" value="1" @checked(old('tinggal_bersama', $penduduk->tinggal_bersama))>
                    Tinggal bersama
                </label>
                <label class="flex items-center gap-3 text-sm font-medium md:col-span-2">
                    <input type="checkbox" name="status_aktif" value="1" @checked(old('status_aktif', $penduduk->status_aktif)) class="border-slate-300 text-amber-600 focus:ring-amber-600">
                    Status aktif
                </label>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('penduduk.show', $penduduk) }}" class="penduduk-secondary-action inline-flex items-center rounded-lg px-4 py-2.5 text-sm font-semibold">Batal</a>
                <button type="submit" class="penduduk-primary-action rounded-lg px-4 py-2.5 text-sm font-semibold">Simpan perubahan</button>
            </div>
        </form>

        <script>
            const editDisability = document.getElementById('edit-disabilitas');
            const editDisabilityType = document.getElementById('edit-jenis-disabilitas');
            editDisability?.addEventListener('change', () => {
                editDisabilityType.disabled = !editDisability.checked;
                if (!editDisability.checked) editDisabilityType.value = '';
            });
        </script>

        <div class="grid gap-6 lg:grid-cols-3">
            <section class="penduduk-card space-y-5 p-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Kondisi Keluarga</p>
                    <h2 class="mt-2 text-xl font-semibold text-slate-900">Ekonomi & Rumah</h2>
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

            <section class="penduduk-card space-y-5 p-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Sosial</p>
                    <h2 class="mt-2 text-xl font-semibold text-slate-900">Bantuan & Dukungan</h2>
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

            <section class="penduduk-card space-y-5 p-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Kesehatan</p>
                    <h2 class="mt-2 text-xl font-semibold text-slate-900">Kesehatan Keluarga</h2>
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

@endsection
