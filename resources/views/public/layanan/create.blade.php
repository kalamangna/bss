@extends('layouts.public')

@section('title', 'Ajukan '.$layanan->nama_layanan)

@section('content')
    <section class="mx-auto max-w-4xl px-5 py-12 sm:px-8 sm:py-16">
        <a href="{{ route('public.home') }}#layanan" class="text-sm font-semibold text-emerald-800 hover:underline">&larr; Kembali ke layanan</a>
        @if ($layanan->slug === 'keterangan-usaha')
            @include('public.layanan.business-form')
        @else
        <div class="mt-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <p class="public-title-eyebrow text-xs font-extrabold uppercase tracking-[0.14em] text-emerald-700">Pengajuan layanan</p>
            <h1 class="public-title mt-2 text-2xl font-black tracking-tight text-[#17365d] sm:text-3xl">{{ $layanan->nama_layanan }}</h1>
            <p class="public-title-description mt-2 text-sm leading-6 text-slate-600">{{ $layanan->deskripsi }}</p>

            <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm leading-6 text-amber-900">
                <p class="font-bold">Dokumen persyaratan</p>
                <p class="mt-1">{{ $layanan->persyaratan }}</p>
                <p class="mt-2 text-xs">Siapkan berkas dalam format PDF, JPG, atau PNG. Ukuran maksimal setiap berkas 2 MB.</p>
            </div>

            <form method="POST" action="{{ route('public.layanan.store', $layanan) }}" enctype="multipart/form-data" class="mt-7 space-y-5">
                @csrf
                <div>
                    <label for="nama_pemohon" class="mb-1.5 block text-sm font-bold text-slate-700">Nama lengkap pemohon</label>
                    <input id="nama_pemohon" name="nama_pemohon" value="{{ old('nama_pemohon') }}" required maxlength="150" autocomplete="name" class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm text-slate-800 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                    @error('nama_pemohon') <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="nik_pemohon" class="mb-1.5 block text-sm font-bold text-slate-700">NIK (16 digit)</label>
                        <input id="nik_pemohon" name="nik_pemohon" value="{{ old('nik_pemohon') }}" required inputmode="numeric" pattern="[0-9]{16}" minlength="16" maxlength="16" autocomplete="off" class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm text-slate-800 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                        @error('nik_pemohon') <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="nomor_telepon" class="mb-1.5 block text-sm font-bold text-slate-700">Nomor telepon aktif</label>
                        <input id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon') }}" required maxlength="30" autocomplete="tel" class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm text-slate-800 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                        @error('nomor_telepon') <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="alamat_pemohon" class="mb-1.5 block text-sm font-bold text-slate-700">Alamat lengkap</label>
                    <textarea id="alamat_pemohon" name="alamat_pemohon" rows="2" required maxlength="1000" autocomplete="street-address" class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm text-slate-800 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">{{ old('alamat_pemohon') }}</textarea>
                    @error('alamat_pemohon') <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="uraian_permohonan" class="mb-1.5 block text-sm font-bold text-slate-700">Keperluan dan rincian permohonan</label>
                    <textarea id="uraian_permohonan" name="uraian_permohonan" rows="4" required maxlength="3000" placeholder="Jelaskan tujuan pengajuan dan informasi yang diperlukan untuk layanan ini." class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm text-slate-800 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">{{ old('uraian_permohonan') }}</textarea>
                    @error('uraian_permohonan') <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                </div>

                @if ($serviceFields !== [])
                    <div class="space-y-4 rounded-xl border border-slate-200 p-4">
                        <h2 class="text-sm font-extrabold text-[#17365d]">Rincian khusus layanan</h2>
                        @foreach ($serviceFields as $field)
                            <div>
                                <label for="{{ $field['name'] }}" class="mb-1.5 block text-sm font-bold text-slate-700">
                                    {{ $field['label'] }}@if ($field['required']) <span class="text-rose-700">*</span> @endif
                                </label>
                                @if ($field['type'] === 'textarea')
                                    <textarea id="{{ $field['name'] }}" name="{{ $field['name'] }}" rows="3" maxlength="{{ $field['max'] }}" @if ($field['required']) required @endif class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm text-slate-800 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">{{ old($field['name']) }}</textarea>
                                @elseif ($field['type'] === 'select')
                                    <select id="{{ $field['name'] }}" name="{{ $field['name'] }}" @if ($field['required']) required @endif class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-3 text-sm text-slate-800 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                                        <option value="">Pilih {{ strtolower($field['label']) }}</option>
                                        @foreach ($field['options'] as $option)
                                            <option value="{{ $option }}" @selected(old($field['name']) === $option)>{{ $option }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    <input id="{{ $field['name'] }}" name="{{ $field['name'] }}" type="{{ $field['type'] }}" value="{{ old($field['name']) }}" @if (isset($field['max'])) maxlength="{{ $field['max'] }}" @endif @if ($field['required']) required @endif class="w-full rounded-xl border border-slate-300 px-3.5 py-3 text-sm text-slate-800 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                                @endif
                                @error($field['name']) <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="space-y-4">
                    <h2 class="text-sm font-extrabold text-[#17365d]">Unggah dokumen wajib</h2>
                    @foreach ($documentLabels as $key => $label)
                        <div>
                            <label for="dokumen-{{ $key }}" class="mb-1.5 block text-sm font-bold text-slate-700">{{ $label }}</label>
                            <input id="dokumen-{{ $key }}" name="dokumen[{{ $key }}]" type="file" accept=".pdf,.jpg,.jpeg,.png" required class="block w-full rounded-xl border border-slate-300 bg-white text-sm text-slate-700 file:mr-4 file:border-0 file:bg-emerald-50 file:px-4 file:py-3 file:text-sm file:font-bold file:text-emerald-800">
                            @error('dokumen.'.$key) <p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                        </div>
                    @endforeach
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <label class="flex items-start gap-3 text-sm leading-6 text-slate-700">
                        <input type="checkbox" name="persetujuan_data" value="1" required @checked(old('persetujuan_data')) class="mt-1 h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-600">
                        <span>Saya menyatakan data dan dokumen yang dikirim benar serta menyetujui penggunaannya untuk memproses permohonan layanan ini.</span>
                    </label>
                    @error('persetujuan_data') <p class="mt-2 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                </div>

                @if ($errors->any())
                    <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                        Periksa kembali data dan dokumen yang wajib dilengkapi.
                    </div>
                @endif

                <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-[#009f72] px-5 py-3 text-sm font-extrabold text-white transition hover:bg-[#00855f] focus:outline-none focus:ring-4 focus:ring-emerald-700/20">
                    Kirim Permohonan
                </button>
            </form>
        </div>
        @endif
    </section>
@endsection
