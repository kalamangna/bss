@extends('layouts.admin')

@section('title', 'Edit Permohonan')
@section('page_heading', 'Edit Permohonan')

@section('content')
    @php
        $serviceLabels = [
            'nama_usaha' => 'Nama Usaha',
            'jenis_usaha' => 'Jenis Usaha',
            'alamat_usaha' => 'Alamat Usaha',
            'lama_usaha' => 'Lama Usaha',
            'warga_kelurahan' => 'Penduduk Bongki',
            'tempat_lahir' => 'Tempat Lahir',
            'tanggal_lahir' => 'Tanggal Lahir',
            'jenis_kelamin' => 'Jenis Kelamin',
            'pekerjaan' => 'Pekerjaan',
            'email' => 'Email',
        ];
    @endphp

    <div class="admin-glass-page">
    <header>
        <a href="{{ route('permohonan-layanan.show', $permohonan) }}" class="text-sm font-semibold text-teal-700 hover:underline">&larr; Kembali ke detail</a>
        <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">Edit Permohonan</h1>
        <p class="mt-1 text-sm text-slate-500">{{ $permohonan->nomor_permohonan }} · {{ $permohonan->jenisLayanan->nama_layanan }}</p>
    </header>

    <form action="{{ route('permohonan-layanan.update', $permohonan) }}" method="POST" class="max-w-4xl space-y-5">
        @csrf
        @method('PUT')

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <h2 class="text-base font-bold text-slate-900">Data Pemohon</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <label class="block text-sm font-semibold text-slate-700">Nama Pemohon
                    <input name="nama_pemohon" value="{{ old('nama_pemohon', $permohonan->nama_pemohon) }}" required maxlength="150" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                </label>
                <label class="block text-sm font-semibold text-slate-700">NIK
                    <input name="nik_pemohon" value="{{ old('nik_pemohon', $permohonan->nik_pemohon) }}" required inputmode="numeric" pattern="[0-9]{16}" maxlength="16" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2.5 font-mono text-sm">
                </label>
                <label class="block text-sm font-semibold text-slate-700">Nomor Telepon
                    <input name="nomor_telepon" value="{{ old('nomor_telepon', $permohonan->nomor_telepon) }}" required maxlength="30" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                </label>
                <label class="block text-sm font-semibold text-slate-700 sm:col-span-2">Alamat Pemohon
                    <textarea name="alamat_pemohon" rows="2" required maxlength="1000" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">{{ old('alamat_pemohon', $permohonan->alamat_pemohon) }}</textarea>
                </label>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <h2 class="text-base font-bold text-slate-900">Keperluan dan Rincian Layanan</h2>
            <label class="mt-4 block text-sm font-semibold text-slate-700">Keperluan
                <textarea name="uraian_permohonan" rows="3" required maxlength="3000" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">{{ old('uraian_permohonan', $permohonan->uraian_permohonan) }}</textarea>
            </label>
            @if (! empty($permohonan->data_layanan))
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    @foreach ($permohonan->data_layanan as $key => $value)
                        @if (is_bool($value))
                            <label class="block text-sm font-semibold text-slate-700">{{ $serviceLabels[$key] ?? \Illuminate\Support\Str::headline($key) }}
                                <select name="data_layanan[{{ $key }}]" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                                    <option value="1" @selected((string) old('data_layanan.'.$key, $value ? '1' : '0') === '1')>Ya</option>
                                    <option value="0" @selected((string) old('data_layanan.'.$key, $value ? '1' : '0') === '0')>Tidak</option>
                                </select>
                            </label>
                        @else
                            <label class="block text-sm font-semibold text-slate-700">{{ $serviceLabels[$key] ?? \Illuminate\Support\Str::headline($key) }}
                                <input name="data_layanan[{{ $key }}]" value="{{ old('data_layanan.'.$key, $value) }}" maxlength="1000" class="mt-1 block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                            </label>
                        @endif
                    @endforeach
                </div>
            @endif
            <p class="mt-4 rounded-lg bg-amber-50 px-3 py-2 text-xs leading-5 text-amber-800">Perubahan data dicatat pada audit log. Lampiran yang telah diunggah tidak berubah pada formulir ini.</p>
        </section>

        <div class="flex flex-wrap justify-end gap-3">
            <a href="{{ route('permohonan-layanan.show', $permohonan) }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" class="rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-emerald-700">Simpan Perubahan</button>
        </div>
    </form>
    </div>
@endsection
