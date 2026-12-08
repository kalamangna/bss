@extends('layouts.admin')

@section('title', 'Jenis Bantuan')
@section('page_heading', 'Jenis Bantuan')
@section('content')
    <div class="assistance-page space-y-4">
        <header class="assistance-page-header space-y-0.5">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">BSS Bongki</p>
            <h1 class="text-3xl font-semibold tracking-tight leading-tight">Jenis Bantuan</h1>
            <p class="-mt-0.5 text-sm text-slate-500">Kelola daftar program bantuan dan sumber bantuannya.</p>
        </header>
        @if ($errors->any())<div class="border-l-4 border-red-600 bg-red-50 px-4 py-3 text-red-800"><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="GET" action="{{ route('jenis-bantuan.index') }}" class="assistance-card grid gap-4 p-5 md:grid-cols-[minmax(0,1fr)_220px_auto] md:items-end">
            <label class="block text-sm font-medium">
                Cari bantuan
                <input type="search" name="search" value="{{ $filters['search'] }}" placeholder="Nama atau sumber bantuan" class="mt-1 block w-full border-slate-300 px-3 py-2">
            </label>
            <label class="block text-sm font-medium">
                Status
                <select name="status" class="mt-1 block w-full border-slate-300 px-3 py-2">
                    <option value="">Semua status</option>
                    <option value="aktif" @selected($filters['status'] === 'aktif')>Aktif</option>
                    <option value="tidak_aktif" @selected($filters['status'] === 'tidak_aktif')>Tidak aktif</option>
                </select>
            </label>
            <div class="flex gap-2">
                <button type="submit" class="bss-filter-control">Cari</button>
                <a href="{{ route('jenis-bantuan.index') }}" class="bss-filter-control">Reset</a>
            </div>
        </form>
        <section class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.5fr)]">
            <form action="{{ route('jenis-bantuan.store') }}" method="POST" class="assistance-card space-y-5 p-6">
                @csrf
                <h2 class="text-lg font-semibold">Tambah jenis bantuan</h2>
                <label class="block text-sm font-medium">
                    Nama bantuan
                    <select name="nama_bantuan" required class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih nama bantuan</option>
                        @foreach (['PKH', 'BPNT atau Program Sembako', 'BLT Dana Desa', 'Bantuan Tunai Sosial', 'PBI JKN atau KIS', 'KIP atau PIP', 'Kartu Keluarga Sejahtera', 'Rastra atau Beras Sejahtera', 'Bantuan Pangan Beras', 'Bantuan lansia', 'Bantuan penyandang disabilitas', 'Bantuan ibu hamil', 'Bantuan balita', 'Bantuan anak yatim', 'Bedah rumah', 'Bantuan rumah tidak layak huni', 'Bantuan listrik', 'Bantuan air bersih', 'Bantuan UMKM', 'Bantuan alat usaha', 'Bantuan bibit atau pupuk', 'Bantuan ternak', 'Bantuan perikanan', 'Beasiswa pendidikan', 'Bantuan kesehatan', 'Lainnya'] as $namaBantuan)
                            <option value="{{ $namaBantuan === 'Lainnya' ? '__lainnya__' : $namaBantuan }}" @selected(old('nama_bantuan') === ($namaBantuan === 'Lainnya' ? '__lainnya__' : $namaBantuan))>{{ $namaBantuan }}</option>
                        @endforeach
                    </select>
                    <input name="nama_bantuan_lainnya" value="{{ old('nama_bantuan_lainnya') }}" placeholder="Tulis nama bantuan lainnya" class="mt-2 hidden w-full border-slate-300 px-3 py-2">
                </label>
                <label class="block text-sm font-medium">
                    Sumber bantuan
                    <select name="sumber_bantuan" class="mt-1 block w-full border-slate-300 px-3 py-2">
                        <option value="">Pilih sumber bantuan</option>
                        @foreach (['Kementerian Sosial', 'Kementerian Desa', 'Pemerintah Provinsi', 'Pemerintah Kabupaten', 'Pemerintah Kecamatan', 'Pemerintah Kelurahan', 'Dinas Sosial', 'Dinas Kesehatan', 'Dinas Pendidikan', 'BPJS Kesehatan', 'BAZNAS', 'Lembaga zakat', 'Organisasi sosial', 'Lembaga swadaya masyarakat', 'Perusahaan atau CSR', 'Organisasi masyarakat', 'Swadaya masyarakat', 'Lainnya'] as $sumberBantuan)
                            <option value="{{ $sumberBantuan === 'Lainnya' ? '__lainnya__' : $sumberBantuan }}" @selected(old('sumber_bantuan') === ($sumberBantuan === 'Lainnya' ? '__lainnya__' : $sumberBantuan))>{{ $sumberBantuan }}</option>
                        @endforeach
                    </select>
                    <input name="sumber_bantuan_lainnya" value="{{ old('sumber_bantuan_lainnya') }}" placeholder="Tulis sumber bantuan lainnya" class="mt-2 hidden w-full border-slate-300 px-3 py-2">
                </label>
                <label class="block text-sm font-medium">Keterangan<textarea name="keterangan" rows="3" class="mt-1 block w-full border-slate-300 px-3 py-2">{{ old('keterangan') }}</textarea></label>
                <label class="flex items-center gap-3 text-sm font-medium"><input type="checkbox" name="status_aktif" value="1" checked> Status aktif</label>
                <button type="submit" class="assistance-primary-action w-full rounded-lg px-4 py-2.5 text-sm font-semibold">Simpan jenis bantuan</button>
            </form>
            <section class="assistance-card overflow-hidden">
                <div class="border-b border-slate-200 px-6 py-5"><h2 class="text-lg font-semibold">Daftar jenis bantuan</h2><p class="mt-1 text-sm text-slate-500">{{ $jenisBantuan->count() }} program terdaftar.</p></div>
                <div class="overflow-x-auto"><table class="min-w-full text-left text-sm"><thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-6 py-3 text-center">No.</th><th class="px-6 py-3">Nama</th><th class="px-6 py-3">Sumber</th><th class="px-6 py-3">Status</th><th class="px-6 py-3 text-center">Aksi</th></tr></thead><tbody class="divide-y divide-slate-100">@forelse ($jenisBantuan as $item)<tr><td class="px-6 py-4 text-center font-semibold text-slate-600">{{ $loop->iteration }}</td><td class="px-6 py-4 font-medium">{{ $item->nama_bantuan }}</td><td class="px-6 py-4">{{ $item->sumber_bantuan ?: '-' }}</td><td class="px-6 py-4"><span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $item->status_aktif ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $item->status_aktif ? 'Aktif' : 'Tidak aktif' }}</span></td><td class="px-6 py-4"><div class="flex items-center justify-center gap-2"><a href="{{ route('jenis-bantuan.edit', $item) }}" class="edit-toggle inline-flex h-9 w-9 items-center justify-center rounded-lg" title="Edit jenis bantuan" aria-label="Edit jenis bantuan"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4 16.5-.7 3.2 3.2-.7L18 7.5 15.5 5 4 16.5Z"/><path d="m14.5 6 3.5 3.5"/></svg></a><form action="{{ route('jenis-bantuan.toggle-status', $item) }}" method="POST" onsubmit="return confirm('{{ $item->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }} jenis bantuan ini?')">@csrf @method('PATCH')<button type="submit" class="assistance-status-toggle inline-flex h-9 w-9 items-center justify-center rounded-lg" title="{{ $item->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }} jenis bantuan" aria-label="{{ $item->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }} jenis bantuan"><span class="assistance-status-icon" aria-hidden="true">&#x23FB;</span></button></form></div></td></tr>@empty<tr><td colspan="5" class="px-6 py-10 text-center text-slate-500">Belum ada jenis bantuan.</td></tr>@endforelse</tbody></table></div>
            </section>
        </section>
    </div>

    <style>
        .assistance-page button.assistance-status-toggle {
            display: inline-flex;
            flex: 0 0 2.25rem;
            width: 2.25rem !important;
            min-width: 2.25rem;
            height: 2.25rem !important;
            padding: 0 !important;
            align-items: center;
            justify-content: center;
            border: 1px solid #a45e37;
            border-radius: 0.6rem;
            background: #a45e37;
            color: #fff;
            box-shadow: 0 6px 18px rgba(67, 48, 31, 0.14);
            transition: background-color 180ms ease, border-color 180ms ease, box-shadow 180ms ease, transform 180ms ease;
        }

        .assistance-page .assistance-status-icon {
            display: block;
            flex: 0 0 1.25rem;
            width: 1.25rem;
            height: 1.25rem;
            color: #fff;
            font-family: Arial, sans-serif;
            font-size: 1.4rem;
            font-weight: 400;
            line-height: 1.25rem;
            pointer-events: none;
        }

        .assistance-page button.assistance-status-toggle:hover,
        .assistance-page button.assistance-status-toggle:focus-visible {
            border-color: #874b2d;
            background: #874b2d;
            color: #fff;
            box-shadow: 0 8px 18px rgba(67, 48, 31, 0.2);
            transform: translateY(-2px);
        }

        body.dark-mode .assistance-page button.assistance-status-toggle {
            border-color: #875438;
            background: #875438;
            color: #fff;
        }

        body.dark-mode .assistance-page button.assistance-status-toggle:hover,
        body.dark-mode .assistance-page button.assistance-status-toggle:focus-visible {
            border-color: #a45e37;
            background: #a45e37;
            color: #fff;
        }
    </style>

    <script>
        const bantuanForm = document.querySelector('form[action="{{ route('jenis-bantuan.store') }}"]');
        const bantuanSelects = bantuanForm?.querySelectorAll('select[name="nama_bantuan"], select[name="sumber_bantuan"]') ?? [];

        bantuanSelects.forEach((select) => {
            const customInput = select.parentElement.querySelector(`input[name="${select.name}_lainnya"]`);
            const syncCustomInput = () => customInput?.classList.toggle('hidden', select.value !== '__lainnya__');
            select.addEventListener('change', syncCustomInput);
            syncCustomInput();
        });
    </script>
@endsection
