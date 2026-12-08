@extends('layouts.admin')

@section('title', 'Edit Profil Aparatur')
@section('page_heading', 'Edit Profil Aparatur')
@section('content')
    <div class="aparatur-page space-y-5">
        <header class="aparatur-page-header flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.14em]">Pemerintahan</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight">Edit Profil Aparatur</h1>
                <p class="mt-1 text-sm">Perbarui foto dan identitas kepegawaian aparatur</p>
            </div>
            <a href="{{ route('aparatur.show', $aparatur) }}" class="aparatur-secondary-action inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold">
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M16 10H4m0 0 5-5m-5 5 5 5"/></svg>
                Kembali ke Detail
            </a>
        </header>

        <form action="{{ route('aparatur.update', $aparatur) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid gap-5 lg:grid-cols-[minmax(280px,0.8fr)_minmax(0,1.6fr)]">
                <section class="aparatur-card flex flex-col items-center px-6 py-8 text-center">
                    <div class="relative">
                        @if ($aparatur->foto_path)
                            <img src="{{ asset('storage/'.ltrim($aparatur->foto_path, '/')) }}" alt="Foto {{ $aparatur->nama_lengkap }}" class="h-40 w-40 rounded-full border-4 border-emerald-50 object-cover shadow-md">
                        @else
                            <span class="flex h-40 w-40 items-center justify-center rounded-full border-4 border-emerald-50 bg-emerald-100 text-5xl font-bold text-emerald-800">{{ strtoupper(substr($aparatur->nama_lengkap, 0, 1)) }}</span>
                        @endif
                        <span class="absolute bottom-2 right-1 h-6 w-6 rounded-full border-4 border-white {{ $aparatur->status_aktif ? 'bg-emerald-500' : 'bg-slate-400' }}" aria-hidden="true"></span>
                    </div>
                    <h2 class="mt-5 text-xl font-bold text-slate-900">{{ $aparatur->nama_lengkap }}</h2>
                    <p class="mt-1 text-base font-medium text-emerald-700">{{ $aparatur->jabatan->nama }}</p>

                    <div class="mt-7 w-full text-left">
                        <label for="foto" class="block text-sm font-semibold text-slate-700">Ganti Foto</label>
                        <input id="foto" type="file" name="foto" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="mt-2 block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <p class="mt-1 text-xs text-slate-500">JPG, PNG, atau WEBP; maksimal 2 MB.</p>
                        @error('foto')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    <label class="mt-6 flex w-full items-center gap-3 rounded-xl border border-slate-200/70 bg-white/20 p-4 text-left text-sm font-medium">
                        <input type="hidden" name="status_aktif" value="0">
                        <input type="checkbox" name="status_aktif" value="1" @checked(old('status_aktif', $aparatur->status_aktif)) class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <span>
                            <span class="block font-semibold">Aparatur aktif</span>
                            <span class="mt-0.5 block text-xs text-slate-500">Ditampilkan pada struktur organisasi publik</span>
                        </span>
                    </label>
                    @error('status_aktif')<p class="mt-1 w-full text-left text-sm text-rose-600">{{ $message }}</p>@enderror
                </section>

                <section class="aparatur-card overflow-hidden">
                    <div class="border-b border-slate-200/50 bg-white/20 px-6 py-5">
                        <h2 class="font-bold">Identitas Kepegawaian</h2>
                        <p class="mt-1 text-sm">Ubah informasi yang tersedia pada data aparatur.</p>
                    </div>
                    <div class="grid gap-5 p-6 sm:grid-cols-2 sm:p-8">
                        <label for="nama_lengkap" class="block text-sm font-semibold text-slate-700">Nama Lengkap
                            <input id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $aparatur->nama_lengkap) }}" maxlength="255" required class="mt-2 block w-full rounded-lg border-slate-300 px-3 py-2.5 font-normal">
                            @error('nama_lengkap')<span class="mt-1 block text-sm font-normal text-rose-600">{{ $message }}</span>@enderror
                        </label>

                        <label for="nip" class="block text-sm font-semibold text-slate-700">Nomor Induk Pegawai (NIP) <span class="font-normal text-slate-500">opsional</span>
                            <input id="nip" name="nip" value="{{ old('nip', $aparatur->nip ?? '') }}" maxlength="30" class="mt-2 block w-full rounded-lg border-slate-300 px-3 py-2.5 font-normal">
                            @error('nip')<span class="mt-1 block text-sm font-normal text-rose-600">{{ $message }}</span>@enderror
                        </label>

                        <label for="tempat_lahir" class="block text-sm font-semibold text-slate-700">Tempat Lahir
                            <input id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $aparatur->tempat_lahir) }}" maxlength="100" class="mt-2 block w-full rounded-lg border-slate-300 px-3 py-2.5 font-normal">
                            @error('tempat_lahir')<span class="mt-1 block text-sm font-normal text-rose-600">{{ $message }}</span>@enderror
                        </label>

                        <label for="tanggal_lahir" class="block text-sm font-semibold text-slate-700">Tanggal Lahir
                            <input id="tanggal_lahir" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $aparatur->tanggal_lahir?->format('Y-m-d')) }}" class="mt-2 block w-full rounded-lg border-slate-300 px-3 py-2.5 font-normal">
                            @error('tanggal_lahir')<span class="mt-1 block text-sm font-normal text-rose-600">{{ $message }}</span>@enderror
                        </label>

                        <label for="agama" class="block text-sm font-semibold text-slate-700">Agama
                            <input id="agama" name="agama" value="{{ old('agama', $aparatur->agama) }}" maxlength="50" class="mt-2 block w-full rounded-lg border-slate-300 px-3 py-2.5 font-normal">
                            @error('agama')<span class="mt-1 block text-sm font-normal text-rose-600">{{ $message }}</span>@enderror
                        </label>

                        <label for="pendidikan_terakhir" class="block text-sm font-semibold text-slate-700">Pendidikan Terakhir
                            <input id="pendidikan_terakhir" name="pendidikan_terakhir" value="{{ old('pendidikan_terakhir', $aparatur->pendidikan_terakhir) }}" maxlength="100" class="mt-2 block w-full rounded-lg border-slate-300 px-3 py-2.5 font-normal">
                            @error('pendidikan_terakhir')<span class="mt-1 block text-sm font-normal text-rose-600">{{ $message }}</span>@enderror
                        </label>

                        <label for="pangkat_golongan" class="block text-sm font-semibold text-slate-700">Pangkat / Golongan
                            <input id="pangkat_golongan" name="pangkat_golongan" value="{{ old('pangkat_golongan', $aparatur->pangkat_golongan) }}" maxlength="100" class="mt-2 block w-full rounded-lg border-slate-300 px-3 py-2.5 font-normal">
                            @error('pangkat_golongan')<span class="mt-1 block text-sm font-normal text-rose-600">{{ $message }}</span>@enderror
                        </label>

                        <label for="nomor_sk_pengangkatan" class="block text-sm font-semibold text-slate-700">Nomor Keputusan Pengangkatan
                            <input id="nomor_sk_pengangkatan" name="nomor_sk_pengangkatan" value="{{ old('nomor_sk_pengangkatan', $aparatur->nomor_sk_pengangkatan) }}" maxlength="255" class="mt-2 block w-full rounded-lg border-slate-300 px-3 py-2.5 font-normal">
                            @error('nomor_sk_pengangkatan')<span class="mt-1 block text-sm font-normal text-rose-600">{{ $message }}</span>@enderror
                        </label>

                        <label for="nomor_sk_pemberhentian" class="block text-sm font-semibold text-slate-700">Nomor Keputusan Pemberhentian
                            <input id="nomor_sk_pemberhentian" name="nomor_sk_pemberhentian" value="{{ old('nomor_sk_pemberhentian', $aparatur->nomor_sk_pemberhentian) }}" maxlength="255" class="mt-2 block w-full rounded-lg border-slate-300 px-3 py-2.5 font-normal">
                            @error('nomor_sk_pemberhentian')<span class="mt-1 block text-sm font-normal text-rose-600">{{ $message }}</span>@enderror
                        </label>

                        <label for="jabatan_id" class="block text-sm font-semibold text-slate-700">Jabatan
                            <select id="jabatan_id" name="jabatan_id" required class="mt-2 block w-full rounded-lg border-slate-300 px-3 py-2.5 font-normal">
                                <option value="">Pilih jabatan</option>
                                @foreach ($jabatans as $jabatan)
                                    <option value="{{ $jabatan->id }}" @selected((string) old('jabatan_id', $aparatur->jabatan_id) === (string) $jabatan->id)>{{ $jabatan->nama }}</option>
                                @endforeach
                            </select>
                            @error('jabatan_id')<span class="mt-1 block text-sm font-normal text-rose-600">{{ $message }}</span>@enderror
                        </label>

                        <label for="urutan" class="block text-sm font-semibold text-slate-700">Urutan dalam Jabatan
                            <input id="urutan" type="number" name="urutan" min="0" max="65535" value="{{ old('urutan', $aparatur->urutan) }}" required class="mt-2 block w-full rounded-lg border-slate-300 px-3 py-2.5 font-normal">
                            @error('urutan')<span class="mt-1 block text-sm font-normal text-rose-600">{{ $message }}</span>@enderror
                        </label>
                    </div>
                </section>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('aparatur.show', $aparatur) }}" class="aparatur-secondary-action rounded-xl px-4 py-2.5 text-sm font-semibold">Batal</a>
                <button type="submit" class="aparatur-primary-action rounded-xl px-5 py-2.5 text-sm font-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
