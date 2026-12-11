@extends('layouts.admin')

@section('title', 'Penduduk')
@section('page_heading', 'Data Penduduk')
@section('content')
    <div class="penduduk-page space-y-4">
        <header class="penduduk-page-header flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-0.5">
                <h1 class="text-3xl font-semibold tracking-tight leading-tight">Daftar penduduk</h1>
                <p class="-mt-0.5 text-sm text-slate-500">Kelola, cari, dan perbarui data seluruh penduduk.</p>
            </div>
            <a href="{{ route('penduduk.create') }}" class="penduduk-region-action inline-flex h-10 items-center justify-center px-4 text-sm font-semibold">
                + Tambah penduduk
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

        <form method="GET" action="{{ route('penduduk.index') }}" class="penduduk-card grid gap-4 p-5 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-end">
            <label class="block text-sm font-medium">
                Cari penduduk
                <input type="search" name="search" value="{{ $search }}" placeholder="Nama, NIK, atau No. KK" class="mt-1 block w-full border-slate-300 px-3 py-2">
            </label>
            <div class="flex gap-2">
                <button type="submit" class="bss-filter-control">Cari</button>
                <a href="{{ route('penduduk.index') }}" class="bss-filter-control">Reset</a>
            </div>
        </form>

        @if ($activeFilters)
            <div class="flex flex-wrap items-center justify-between gap-3 border-l-4 border-emerald-500 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                <p><span class="font-semibold">Filter ringkasan aktif:</span> {{ collect($activeFilters)->map(fn ($value, $key) => str_replace('_', ' ', $key).': '.$value)->implode(' | ') }}</p>
                <a href="{{ route('penduduk.index') }}" class="bss-filter-control">Hapus filter</a>
            </div>
        @endif

        <section class="penduduk-card overflow-visible">
            <div class="border-b border-slate-200 px-6 py-5">
                <h2 class="text-lg font-semibold">Daftar penduduk</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $penduduk->count() }} penduduk terdaftar.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-center align-middle">No.</th>
                            <th class="px-6 py-3 text-center align-middle">NIK</th>
                            <th class="px-6 py-3 text-center align-middle">Nama</th>
                            <th class="px-6 py-3 text-center align-middle">Hubungan</th>
                            <th class="px-6 py-3 text-center align-middle">No. KK</th>
                            <th class="px-6 py-3 text-center align-middle">Status</th>
                            <th class="px-6 py-3 text-center align-middle">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($penduduk as $index => $item)
                            <tr>
                                <td class="whitespace-nowrap px-4 py-4 text-center align-middle text-slate-600">{{ $index + 1 }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-center align-middle font-medium">{{ in_array(auth()->user()->role?->name, ['SUPER ADMIN', 'ADMIN'], true) ? $item->nik : substr($item->nik, 0, 4).'********'.substr($item->nik, -4) }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-center align-middle">{{ $item->nama_lengkap }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-center align-middle">{{ $item->hubungan_keluarga }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-center align-middle">{{ $item->keluarga->no_kk }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-center align-middle"><span class="{{ $item->status_aktif ? 'text-emerald-700' : 'text-slate-500' }}">{{ $item->status_aktif ? 'Aktif' : 'Tidak aktif' }}</span></td>
                                <td class="whitespace-nowrap px-6 py-4 text-center align-middle">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('penduduk.show', $item) }}" class="detail-toggle inline-flex h-9 w-9 items-center justify-center rounded-xl" title="Lihat detail penduduk" aria-label="Lihat detail penduduk">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 17.99 18.75 12 18.75 2.25 12 2.25 12Zm9.75 3.375A3.375 3.375 0 1 0 12 8.625a3.375 3.375 0 0 0 0 6.75Z"/>
                                            </svg>
                                        </a>
                                        <form action="{{ route('penduduk.update', $item) }}" method="POST" class="edit-form penduduk-edit-form fixed z-50 hidden max-h-[calc(100vh-2rem)] w-80 space-y-3 overflow-y-auto rounded-xl border border-slate-200 bg-white p-4 text-left shadow-xl ring-1 ring-slate-100">
                                                @csrf
                                                @method('PUT')
                                                <label class="block text-xs font-semibold text-slate-600">Keluarga
                                                    <select name="keluarga_id" required class="mt-1 block w-full border-slate-300 px-2 py-1.5 text-sm">
                                                        @foreach ($keluarga as $keluargaItem)
                                                            <option value="{{ $keluargaItem->id }}" @selected($item->keluarga_id === $keluargaItem->id)>{{ $keluargaItem->no_kk }} - {{ $keluargaItem->nama_kepala_keluarga }}</option>
                                                        @endforeach
                                                    </select>
                                                </label>
                                                <label class="block text-xs font-semibold text-slate-600">NIK
                                                    <input name="nik" value="{{ $item->nik }}" inputmode="numeric" maxlength="16" required class="mt-1 block w-full border-slate-300 px-2 py-1.5 text-sm">
                                                </label>
                                                <label class="block text-xs font-semibold text-slate-600">Nama lengkap
                                                    <input name="nama_lengkap" value="{{ $item->nama_lengkap }}" required class="mt-1 block w-full border-slate-300 px-2 py-1.5 text-sm">
                                                </label>
                                                <label class="block text-xs font-semibold text-slate-600">Kewarganegaraan
                                                    <select name="kewarganegaraan" class="mt-1 block w-full border-slate-300 px-2 py-1.5 text-sm"><option value="">Pilih kewarganegaraan</option>@foreach (config('citizenship.options') as $kewarganegaraan)<option value="{{ $kewarganegaraan }}" @selected($item->kewarganegaraan === $kewarganegaraan)>{{ $kewarganegaraan }}</option>@endforeach</select>
                                                </label>
                                                <label class="block text-xs font-semibold text-slate-600">Nama ayah
                                                    <input name="nama_ayah" value="{{ $item->nama_ayah }}" class="mt-1 block w-full border-slate-300 px-2 py-1.5 text-sm">
                                                </label>
                                                <label class="block text-xs font-semibold text-slate-600">Nama ibu
                                                    <input name="nama_ibu" value="{{ $item->nama_ibu }}" class="mt-1 block w-full border-slate-300 px-2 py-1.5 text-sm">
                                                </label>
                                                <label class="block text-xs font-semibold text-slate-600">Hubungan keluarga
                                                    <select name="hubungan_keluarga" required class="mt-1 block w-full border-slate-300 px-2 py-1.5 text-sm"><option value="">Pilih hubungan</option>@foreach (['Kepala Keluarga', 'Istri/Suami', 'Anak', 'Orang Tua', 'Saudara', 'Famili Lain', 'Lainnya'] as $hubungan)<option value="{{ $hubungan }}" @selected($item->hubungan_keluarga === $hubungan)>{{ $hubungan }}</option>@endforeach</select>
                                                </label>
                                                <label class="block text-xs font-semibold text-slate-600">Jenis kelamin
                                                    <select name="jenis_kelamin" class="mt-1 block w-full border-slate-300 px-2 py-1.5 text-sm"><option value="">Pilih jenis kelamin</option><option value="Laki-laki" @selected($item->jenis_kelamin === 'Laki-laki')>Laki-laki</option><option value="Perempuan" @selected($item->jenis_kelamin === 'Perempuan')>Perempuan</option></select>
                                                </label>
                                                <label class="block text-xs font-semibold text-slate-600">Agama
                                                    <select name="agama" class="mt-1 block w-full border-slate-300 px-2 py-1.5 text-sm"><option value="">Pilih agama</option>@foreach (['Islam', 'Kristen Protestan', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)<option value="{{ $agama }}" @selected($item->agama === $agama)>{{ $agama }}</option>@endforeach</select>
                                                </label>
                                                <label class="block text-xs font-semibold text-slate-600">Status perkawinan
                                                    <select name="status_perkawinan" class="mt-1 block w-full border-slate-300 px-2 py-1.5 text-sm"><option value="">Pilih status</option>@foreach (['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'] as $status)<option value="{{ $status }}" @selected($item->status_perkawinan === $status)>{{ $status }}</option>@endforeach</select>
                                                </label>
                                                <label class="block text-xs font-semibold text-slate-600">Pendidikan
                                                    <select name="pendidikan_terakhir" class="mt-1 block w-full border-slate-300 px-2 py-1.5 text-sm"><option value="">Pilih pendidikan</option>@foreach (config('education.levels') as $pendidikan)<option value="{{ $pendidikan }}" @selected($item->pendidikan_terakhir === $pendidikan)>{{ $pendidikan }}</option>@endforeach</select>
                                                </label>
                                                <label class="block text-xs font-semibold text-slate-600">Status pendidikan
                                                    <select name="status_pendidikan" class="mt-1 block w-full border-slate-300 px-2 py-1.5 text-sm"><option value="">Pilih status</option>@foreach (['Belum Sekolah', 'Masih Sekolah', 'Lulus', 'Putus Sekolah', 'Tidak Bersekolah'] as $statusPendidikan)<option value="{{ $statusPendidikan }}" @selected($item->status_pendidikan === $statusPendidikan)>{{ $statusPendidikan }}</option>@endforeach</select>
                                                </label>
                                                <label class="block text-xs font-semibold text-slate-600">Pekerjaan
                                                    <select name="pekerjaan_utama" class="mt-1 block w-full border-slate-300 px-2 py-1.5 text-sm"><option value="">Pilih pekerjaan</option>@foreach (['Belum/tidak bekerja', 'Pelajar/Mahasiswa', 'Mengurus Rumah Tangga', 'PNS', 'PPPK', 'TNI', 'POLRI', 'Karyawan Swasta', 'Wiraswasta', 'Pedagang', 'Petani', 'Nelayan', 'Buruh', 'Guru/Dosen', 'Tenaga Kesehatan', 'Sopir/Ojek', 'Pensiunan', 'Lainnya'] as $pekerjaan)<option value="{{ $pekerjaan }}" @selected($item->pekerjaan_utama === $pekerjaan)>{{ $pekerjaan }}</option>@endforeach</select>
                                                </label>
                                                <label class="block text-xs font-semibold text-slate-600">Status pekerjaan
                                                    <select name="status_pekerjaan" class="mt-1 block w-full border-slate-300 px-2 py-1.5 text-sm"><option value="">Pilih status</option><option value="Tetap" @selected($item->status_pekerjaan === 'Tetap')>Tetap</option><option value="Tidak Tetap" @selected($item->status_pekerjaan === 'Tidak Tetap')>Tidak Tetap</option></select>
                                                </label>
                                                <label class="block text-xs font-semibold text-slate-600">Tanggal lahir
                                                    <input type="date" name="tanggal_lahir" value="{{ optional($item->tanggal_lahir)->format('Y-m-d') }}" class="mt-1 block w-full border-slate-300 px-2 py-1.5 text-sm">
                                                </label>
                                                <label class="flex items-center gap-2 text-xs font-semibold text-slate-600">
                                                    <input type="checkbox" name="disabilitas" value="1" @checked($item->disabilitas) data-disability-toggle>
                                                    Disabilitas
                                                </label>
                                                <label class="block text-xs font-semibold text-slate-600">Jenis disabilitas
                                                    <select name="jenis_disabilitas" class="mt-1 block w-full border-slate-300 px-2 py-1.5 text-sm" data-disability-type @disabled(! $item->disabilitas)><option value="">Pilih jenis</option>@foreach (config('disability.types') as $jenisDisabilitas)<option value="{{ $jenisDisabilitas }}" @selected($item->jenis_disabilitas === $jenisDisabilitas)>{{ $jenisDisabilitas }}</option>@endforeach</select>
                                                </label>
                                                <label class="flex items-center gap-2 text-xs font-semibold text-slate-600">
                                                    <input type="checkbox" name="status_aktif" value="1" @checked($item->status_aktif)>
                                                    Status aktif
                                                </label>
                                                <button type="submit" class="penduduk-primary-action w-full rounded-lg px-3 py-2 text-xs font-semibold">Simpan perubahan</button>
                                            </form>
                                        @if (! $item->keluarga->status_aktif)
                                            <form action="{{ route('penduduk.destroy', $item) }}" method="POST" data-confirm="Hapus data penduduk ini secara permanen? Data tidak dapat dikembalikan.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="delete-toggle inline-flex h-9 w-9 items-center justify-center rounded-xl" title="Hapus permanen penduduk" aria-label="Hapus permanen penduduk">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M4 7h16"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2L19 7"/><path d="M9 7V4h6v3"/><path d="M10 11v6M14 11v6"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-10 text-center text-slate-500">Belum ada data penduduk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
    <style>
        .penduduk-page .penduduk-region-action {
            height: 2.5rem;
            border: 1px solid #a45e37;
            border-radius: 0.75rem;
            background: #a45e37;
            color: #fff;
            padding: 0 1rem;
            box-shadow: 0 6px 18px rgba(67, 48, 31, 0.14);
            transition: background-color 180ms ease, border-color 180ms ease, box-shadow 180ms ease, transform 180ms ease;
        }

        .penduduk-page .penduduk-region-action:hover,
        .penduduk-page .penduduk-region-action:focus-visible {
            border-color: #874b2d;
            background: #874b2d;
            color: #fff;
        }

        body.dark-mode .penduduk-page .penduduk-region-action {
            border-color: #875438;
            background: #875438;
            color: #fff;
        }

        body.dark-mode .penduduk-page .penduduk-region-action:hover,
        body.dark-mode .penduduk-page .penduduk-region-action:focus-visible {
            border-color: #a45e37;
            background: #a45e37;
            color: #fff;
        }

        body.penduduk-layout .penduduk-edit-form .penduduk-primary-action {
            border: 1px solid rgba(52, 94, 99, 0.22);
            background: linear-gradient(135deg, #527b79, #365f63);
            color: #fff;
            box-shadow: 0 7px 16px rgba(38, 76, 80, 0.2);
        }

        body.penduduk-layout .penduduk-edit-form .penduduk-primary-action:hover {
            background: linear-gradient(135deg, #426d6d, #294f54);
        }

        .penduduk-edit-form input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        .penduduk-edit-form select {
            border: 1px solid #cbd5e1;
            border-radius: 0.5rem;
            background-color: #fff;
            color: #334155;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .penduduk-edit-form input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        .penduduk-edit-form select:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.14);
            outline: none;
        }

        body.dark-mode.penduduk-layout .penduduk-edit-form label {
            color: #e2e8f0;
        }

        body.dark-mode.penduduk-layout .penduduk-edit-form input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        body.dark-mode.penduduk-layout .penduduk-edit-form select {
            border-color: #475569 !important;
            background: linear-gradient(145deg, #253247, #1a2638) !important;
            color: #f1f5f9 !important;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-disability-toggle]').forEach((toggle) => {
                toggle.addEventListener('change', () => {
                    const type = toggle.closest('form')?.querySelector('[data-disability-type]');
                    if (!type) return;
                    type.disabled = !toggle.checked;
                    if (!toggle.checked) type.value = '';
                });
            });
        });
    </script>
@endsection
