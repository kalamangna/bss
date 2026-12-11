@extends('layouts.admin')

@section('title', 'Edit Keluarga')
@section('page_heading', 'Edit Keluarga')
@section('content')
    <div class="space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">BSS Bongki</p>
                <h1 class="text-3xl font-semibold tracking-tight">Edit keluarga</h1>
                <p class="mt-1 text-sm text-slate-500">Perbarui data keluarga dan identitas kepala keluarga.</p>
            </div>
            <a href="{{ route('keluarga.show', $keluarga) }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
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

        <form action="{{ route('keluarga.update', $keluarga) }}" method="POST" class="space-y-5 bg-white p-6 shadow-sm ring-1 ring-slate-200">
            @csrf
            @method('PUT')

            <div>
                <h2 class="text-lg font-semibold">Form edit keluarga</h2>
                <p class="mt-1 text-sm text-slate-500">Perbarui data keluarga sesuai kebutuhan verifikasi.</p>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <label class="block text-sm font-medium">
                    Nomor KK
                    <input name="no_kk" value="{{ old('no_kk', $keluarga->no_kk) }}" inputmode="numeric" maxlength="16" required class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                </label>
                <label class="block text-sm font-medium">
                    Nama kepala keluarga
                    <input name="nama_kepala_keluarga" value="{{ old('nama_kepala_keluarga', $keluarga->nama_kepala_keluarga) }}" required class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                </label>
                @php $head = $keluarga->penduduk()->where('hubungan_keluarga', 'Kepala Keluarga')->first(); @endphp
                <label class="block text-sm font-medium">Kewarganegaraan kepala
                    <select name="kewarganegaraan_kepala" class="mt-1 block w-full border-slate-300 px-3 py-2"><option value="">Pilih kewarganegaraan</option>@foreach (config('citizenship.options') as $kewarganegaraan)<option value="{{ $kewarganegaraan }}" @selected(old('kewarganegaraan_kepala', $head?->kewarganegaraan) === $kewarganegaraan)>{{ $kewarganegaraan }}</option>@endforeach</select>
                </label>
                <label class="block text-sm font-medium">Nama ayah kepala
                    <input name="nama_ayah_kepala" value="{{ old('nama_ayah_kepala', $head?->nama_ayah) }}" class="mt-1 block w-full border-slate-300 px-3 py-2">
                </label>
                <label class="block text-sm font-medium">Nama ibu kepala
                    <input name="nama_ibu_kepala" value="{{ old('nama_ibu_kepala', $head?->nama_ibu) }}" class="mt-1 block w-full border-slate-300 px-3 py-2">
                </label>
                <label class="block text-sm font-medium">NIK kepala keluarga
                    <input name="nik_kepala_keluarga" value="{{ old('nik_kepala_keluarga', $keluarga->nik_kepala_keluarga) }}" inputmode="numeric" maxlength="16" class="mt-1 block w-full border-slate-300 px-3 py-2">
                </label>
                <label class="block text-sm font-medium">
                    Wilayah
                    <select name="wilayah_id" required class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">
                        <option value="">Pilih wilayah</option>
                        @foreach ($wilayah as $item)
                            <option value="{{ $item->id }}" @selected(old('wilayah_id', $keluarga->wilayah_id) == $item->id)>{{ $item->lingkungan }} / RW {{ $item->rw }} / RT {{ $item->rt }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">Tanggal lahir kepala
                    <input type="date" name="tanggal_lahir_kepala" value="{{ old('tanggal_lahir_kepala', optional($keluarga->tanggal_lahir_kepala)->format('Y-m-d')) }}" class="mt-1 block w-full border-slate-300 px-3 py-2">
                </label>
                <label class="block text-sm font-medium">Tempat lahir kepala
                    <input name="tempat_lahir_kepala" value="{{ old('tempat_lahir_kepala', $keluarga->penduduk()->where('hubungan_keluarga', 'Kepala Keluarga')->value('tempat_lahir')) }}" class="mt-1 block w-full border-slate-300 px-3 py-2">
                </label>
                <label class="block text-sm font-medium">Jenis kelamin
                    <select name="jenis_kelamin_kepala" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih jenis kelamin</option>
                        <option value="Laki-laki" @selected(old('jenis_kelamin_kepala', $keluarga->jenis_kelamin_kepala) === 'Laki-laki')>Laki-laki</option>
                        <option value="Perempuan" @selected(old('jenis_kelamin_kepala', $keluarga->jenis_kelamin_kepala) === 'Perempuan')>Perempuan</option>
                    </select>
                </label>
                <label class="block text-sm font-medium">Agama
                    <select name="agama_kepala" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih agama</option>
                        @foreach (['Islam', 'Kristen Protestan', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                            <option value="{{ $agama }}" @selected(old('agama_kepala', $keluarga->agama_kepala) === $agama)>{{ $agama }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">Status perkawinan
                    <select name="status_perkawinan_kepala" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih status</option>
                        @foreach (['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'] as $status)
                            <option value="{{ $status }}" @selected(old('status_perkawinan_kepala', $keluarga->status_perkawinan_kepala) === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">Pekerjaan
                    <select name="pekerjaan_kepala" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih pekerjaan</option>
                        @foreach (['Belum/tidak bekerja', 'Pelajar/Mahasiswa', 'Mengurus Rumah Tangga', 'PNS', 'PPPK', 'TNI', 'POLRI', 'Karyawan Swasta', 'Wiraswasta', 'Pedagang', 'Petani', 'Nelayan', 'Buruh', 'Guru/Dosen', 'Tenaga Kesehatan', 'Sopir/Ojek', 'Pensiunan', 'Lainnya'] as $pekerjaan)
                            <option value="{{ $pekerjaan }}" @selected(old('pekerjaan_kepala', $keluarga->pekerjaan_kepala) === $pekerjaan)>{{ $pekerjaan }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium">Status pekerjaan
                    <select name="status_pekerjaan_kepala" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih status</option>
                        <option value="Tetap" @selected(old('status_pekerjaan_kepala', $keluarga->status_pekerjaan_kepala) === 'Tetap')>Tetap</option>
                        <option value="Tidak Tetap" @selected(old('status_pekerjaan_kepala', $keluarga->status_pekerjaan_kepala) === 'Tidak Tetap')>Tidak Tetap</option>
                    </select>
                </label>
                @php $head = $keluarga->penduduk()->where('hubungan_keluarga', 'Kepala Keluarga')->first(); @endphp
                <label class="block text-sm font-medium">Pendidikan terakhir
                    <select name="pendidikan_terakhir_kepala" class="mt-1 block w-full border-slate-300 px-3 py-2"><option value="">Pilih pendidikan</option>@foreach (config('education.levels') as $pendidikan)<option value="{{ $pendidikan }}" @selected(old('pendidikan_terakhir_kepala', $head?->pendidikan_terakhir) === $pendidikan)>{{ $pendidikan }}</option>@endforeach</select>
                </label>
                <label class="block text-sm font-medium">Status pendidikan
                    <select name="status_pendidikan_kepala" class="mt-1 block w-full border-slate-300 px-3 py-2"><option value="">Pilih status</option>@foreach (['Belum Sekolah', 'Masih Sekolah', 'Lulus', 'Putus Sekolah', 'Tidak Bersekolah'] as $statusPendidikan)<option value="{{ $statusPendidikan }}" @selected(old('status_pendidikan_kepala', $head?->status_pendidikan) === $statusPendidikan)>{{ $statusPendidikan }}</option>@endforeach</select>
                </label>
                <label class="flex items-center gap-3 text-sm font-medium"><input id="edit-keluarga-disabilitas-kepala" type="checkbox" name="disabilitas_kepala" value="1" @checked(old('disabilitas_kepala', $head?->disabilitas))> Disabilitas kepala</label>
                <label class="block text-sm font-medium">Jenis disabilitas
                    <select id="edit-keluarga-jenis-disabilitas-kepala" name="jenis_disabilitas_kepala" class="mt-1 block w-full border-slate-300 px-3 py-2" @disabled(! old('disabilitas_kepala', $head?->disabilitas))><option value="">Pilih jenis</option>@foreach (config('disability.types') as $jenisDisabilitas)<option value="{{ $jenisDisabilitas }}" @selected(old('jenis_disabilitas_kepala', $head?->jenis_disabilitas) === $jenisDisabilitas)>{{ $jenisDisabilitas }}</option>@endforeach</select>
                </label>
                <label class="flex items-center gap-3 text-sm font-medium"><input type="checkbox" name="memiliki_bpjs_kepala" value="1" @checked(old('memiliki_bpjs_kepala', $head?->memiliki_bpjs))> Memiliki BPJS Kesehatan</label>
                <label class="flex items-center gap-3 text-sm font-medium"><input type="checkbox" name="tinggal_bersama_kepala" value="1" @checked(old('tinggal_bersama_kepala', $head?->tinggal_bersama ?? true))> Tinggal bersama</label>
                <label class="block text-sm font-medium md:col-span-2">
                    Kisaran penghasilan kepala
                    <select name="penghasilan_kepala" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih kisaran penghasilan</option>
                        @foreach ([500000 => 'Rp 0 - Rp 500.000', 1000000 => 'Rp 500.000 - Rp 1.000.000', 2500000 => 'Rp 1.000.000 - Rp 2.500.000', 5000000 => 'Rp 2.500.000 - Rp 5.000.000', 10000000 => 'Rp 5.000.000 - Rp 10.000.000', 20000000 => 'Rp 10.000.000 - Rp 20.000.000', 20000001 => 'Di atas Rp 20.000.000'] as $incomeValue => $incomeLabel)
                            <option value="{{ $incomeValue }}" @selected((string) old('penghasilan_kepala', $keluarga->penghasilan_kepala) === (string) $incomeValue)>{{ $incomeLabel }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block text-sm font-medium md:col-span-2">
                    Alamat lengkap
                    <textarea name="alamat_lengkap" rows="3" class="mt-1 block w-full border-slate-300 px-3 py-2 shadow-sm focus:border-amber-600 focus:ring-amber-600">{{ old('alamat_lengkap', $keluarga->alamat_lengkap) }}</textarea>
                </label>
                <label class="flex items-center gap-3 text-sm font-medium md:col-span-2">
                    <input type="checkbox" name="status_aktif" value="1" @checked(old('status_aktif', $keluarga->status_aktif)) class="border-slate-300 text-amber-600 focus:ring-amber-600">
                    Status aktif
                </label>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('keluarga.show', $keluarga) }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700">Simpan perubahan</button>
            </div>
        </form>
    </div>
    <script>
        const familyEditDisability = document.getElementById('edit-keluarga-disabilitas-kepala');
        const familyEditDisabilityType = document.getElementById('edit-keluarga-jenis-disabilitas-kepala');
        familyEditDisability?.addEventListener('change', () => {
            familyEditDisabilityType.disabled = !familyEditDisability.checked;
            if (!familyEditDisability.checked) familyEditDisabilityType.value = '';
        });
    </script>
@endsection
