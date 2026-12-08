@extends('layouts.admin')

@section('title', 'Edit Jenis Bantuan')
@section('page_heading', 'Edit Jenis Bantuan')
@section('content')
    <div class="assistance-page space-y-6">
        <header class="assistance-page-header flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">BSS Bongki</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight">Edit Jenis Bantuan</h1>
                <p class="mt-1 text-sm text-slate-500">Perbarui master program bantuan yang tersedia.</p>
            </div>
            <a href="{{ route('jenis-bantuan.index') }}" class="assistance-secondary-action rounded-lg px-4 py-2 text-sm font-semibold">Kembali</a>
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

        <form action="{{ route('jenis-bantuan.update', $jenisBantuan) }}" method="POST" class="assistance-card space-y-5 p-6">
            @csrf
            @method('PUT')

            <label class="block text-sm font-medium">
                Nama bantuan
                <select name="nama_bantuan" required class="mt-1 block w-full border-slate-300 px-3 py-2">
                    <option value="">Pilih nama bantuan</option>
                    @foreach (['PKH', 'BPNT atau Program Sembako', 'BLT Dana Desa', 'Bantuan Tunai Sosial', 'PBI JKN atau KIS', 'KIP atau PIP', 'Kartu Keluarga Sejahtera', 'Rastra atau Beras Sejahtera', 'Bantuan Pangan Beras', 'Bantuan lansia', 'Bantuan penyandang disabilitas', 'Bantuan ibu hamil', 'Bantuan balita', 'Bantuan anak yatim', 'Bedah rumah', 'Bantuan rumah tidak layak huni', 'Bantuan listrik', 'Bantuan air bersih', 'Bantuan UMKM', 'Bantuan alat usaha', 'Bantuan bibit atau pupuk', 'Bantuan ternak', 'Bantuan perikanan', 'Beasiswa pendidikan', 'Bantuan kesehatan', 'Lainnya'] as $namaBantuan)
                        <option value="{{ $namaBantuan === 'Lainnya' ? '__lainnya__' : $namaBantuan }}" @selected(old('nama_bantuan', $jenisBantuan->nama_bantuan) === ($namaBantuan === 'Lainnya' ? '__lainnya__' : $namaBantuan))>{{ $namaBantuan }}</option>
                    @endforeach
                </select>
                <input name="nama_bantuan_lainnya" value="{{ old('nama_bantuan_lainnya') }}" placeholder="Tulis nama bantuan lainnya" class="mt-2 hidden w-full border-slate-300 px-3 py-2">
            </label>

            <label class="block text-sm font-medium">
                Sumber bantuan
                <select name="sumber_bantuan" class="mt-1 block w-full border-slate-300 px-3 py-2">
                    <option value="">Pilih sumber bantuan</option>
                    @foreach (['Kementerian Sosial', 'Kementerian Desa', 'Pemerintah Provinsi', 'Pemerintah Kabupaten', 'Pemerintah Kecamatan', 'Pemerintah Kelurahan', 'Dinas Sosial', 'Dinas Kesehatan', 'Dinas Pendidikan', 'BPJS Kesehatan', 'BAZNAS', 'Lembaga zakat', 'Organisasi sosial', 'Lembaga swadaya masyarakat', 'Perusahaan atau CSR', 'Organisasi masyarakat', 'Swadaya masyarakat', 'Lainnya'] as $sumberBantuan)
                        <option value="{{ $sumberBantuan === 'Lainnya' ? '__lainnya__' : $sumberBantuan }}" @selected(old('sumber_bantuan', $jenisBantuan->sumber_bantuan) === ($sumberBantuan === 'Lainnya' ? '__lainnya__' : $sumberBantuan))>{{ $sumberBantuan }}</option>
                    @endforeach
                </select>
                <input name="sumber_bantuan_lainnya" value="{{ old('sumber_bantuan_lainnya') }}" placeholder="Tulis sumber bantuan lainnya" class="mt-2 hidden w-full border-slate-300 px-3 py-2">
            </label>

            <label class="block text-sm font-medium">
                Keterangan
                <textarea name="keterangan" rows="4" class="mt-1 block w-full border-slate-300 px-3 py-2">{{ old('keterangan', $jenisBantuan->keterangan) }}</textarea>
            </label>

            <label class="flex items-center gap-3 text-sm font-medium">
                <input type="hidden" name="status_aktif" value="0">
                <input type="checkbox" name="status_aktif" value="1" @checked(old('status_aktif', $jenisBantuan->status_aktif))>
                Status aktif
            </label>

            <div class="flex justify-end gap-3">
                <a href="{{ route('jenis-bantuan.index') }}" class="assistance-secondary-action rounded-lg px-4 py-2.5 text-sm font-semibold">Batal</a>
                <button type="submit" class="assistance-primary-action rounded-lg px-4 py-2.5 text-sm font-semibold">Simpan perubahan</button>
            </div>
        </form>
    </div>

    <script>
        const editBantuanForm = document.querySelector('form[action="{{ route('jenis-bantuan.update', $jenisBantuan) }}"]');
        const editBantuanSelects = editBantuanForm?.querySelectorAll('select[name="nama_bantuan"], select[name="sumber_bantuan"]') ?? [];

        editBantuanSelects.forEach((select) => {
            const customInput = select.parentElement.querySelector(`input[name="${select.name}_lainnya"]`);
            const syncCustomInput = () => customInput?.classList.toggle('hidden', select.value !== '__lainnya__');
            select.addEventListener('change', syncCustomInput);
            syncCustomInput();
        });
    </script>
@endsection
