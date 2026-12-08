@extends('layouts.admin')

@section('title', 'Edit Penerima Bantuan')
@section('page_heading', 'Edit Penerima Bantuan')
@section('content')
    <div class="assistance-page space-y-6">
        <header class="assistance-page-header flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-amber-700">BSS Bongki</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-tight">Edit Penerima Bantuan</h1>
                <p class="mt-1 text-sm text-slate-500">Perbarui hubungan keluarga dengan program bantuan.</p>
            </div>
            <a href="{{ route('penerima-bantuan.index') }}" class="assistance-secondary-action rounded-lg px-4 py-2 text-sm font-semibold">Kembali</a>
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

        <form action="{{ route('penerima-bantuan.update', $penerima) }}" method="POST" class="assistance-card space-y-5 p-6">
            @csrf
            @method('PUT')

            <label class="block text-sm font-medium">
                Keluarga
                <select name="keluarga_id" required class="mt-1 block w-full border-slate-300 px-3 py-2">
                    @foreach ($keluarga as $item)
                        <option value="{{ $item->id }}" @selected((int) old('keluarga_id', $penerima->keluarga_id) === $item->id)>{{ $item->no_kk }} - {{ $item->nama_kepala_keluarga }}</option>
                    @endforeach
                </select>
            </label>

            <fieldset class="block text-sm font-medium">
                <legend>Jenis bantuan aktif</legend>
                <div class="mt-2 grid gap-2 sm:grid-cols-2">
                    @foreach ($jenisBantuan as $item)
                        <label class="assistance-option flex items-center gap-2 border px-3 py-2 font-normal">
                            <input type="checkbox" name="bantuan_ids[]" value="{{ $item->id }}" @checked(in_array($item->id, old('bantuan_ids', $activeBenefitIds), true)) class="border-slate-300 text-amber-600 focus:ring-amber-600">
                            {{ $item->nama_bantuan }}
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <label class="block text-sm font-medium">
                Status
                <input name="status" value="{{ old('status', $penerima->status) }}" required class="mt-1 block w-full border-slate-300 px-3 py-2">
            </label>

            <div class="grid gap-3 sm:grid-cols-2">
                <label class="block text-sm font-medium">
                    Mulai
                    <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', optional($penerima->tanggal_mulai)->format('Y-m-d')) }}" class="mt-1 block w-full border-slate-300 px-3 py-2">
                </label>
                <label class="block text-sm font-medium">
                    Selesai
                    <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', optional($penerima->tanggal_selesai)->format('Y-m-d')) }}" class="mt-1 block w-full border-slate-300 px-3 py-2">
                </label>
            </div>

            <label class="block text-sm font-medium">
                Keterangan
                <textarea name="keterangan" rows="4" class="mt-1 block w-full border-slate-300 px-3 py-2">{{ old('keterangan', $penerima->keterangan) }}</textarea>
            </label>

            <div class="flex justify-end gap-3">
                <a href="{{ route('penerima-bantuan.index') }}" class="assistance-secondary-action rounded-lg px-4 py-2.5 text-sm font-semibold">Batal</a>
                <button type="submit" class="assistance-primary-action rounded-lg px-4 py-2.5 text-sm font-semibold">Simpan perubahan</button>
            </div>
        </form>
    </div>
@endsection
