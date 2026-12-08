@extends('layouts.public')

@section('title', 'Permohonan Terkirim')

@section('content')
    <section class="mx-auto max-w-2xl px-5 py-10 sm:px-8 sm:py-16">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm sm:p-8">
            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-emerald-50 text-emerald-600" aria-hidden="true">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 4 4L19 6"/></svg>
            </span>
            <p class="public-title-eyebrow mt-3">Pengajuan layanan</p>
            <h1 class="public-title mt-3 text-xl font-black text-[#17365d]">Permohonan Berhasil Dikirim</h1>
            <p class="public-title-description mx-auto mt-1 max-w-md text-sm leading-5 text-slate-600">Berikut adalah rincian dan status terkini permohonan Anda.</p>

            <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4 sm:p-5">
                <dl class="grid gap-3 text-center text-xs sm:grid-cols-2">
                    <div class="rounded-lg border border-slate-200 bg-white p-3">
                        <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Nomor permohonan</dt>
                        <dd class="mt-1 break-all font-extrabold text-emerald-700">{{ $submission['nomor_permohonan'] }}</dd>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-white p-3">
                        <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Jenis layanan</dt>
                        <dd class="mt-1 font-extrabold text-emerald-700">{{ $submission['nama_layanan'] }}</dd>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-white p-3">
                        <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Nama pemohon</dt>
                        <dd class="mt-1 font-bold text-[#17365d]">{{ $submission['nama_pemohon'] }}</dd>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-white p-3">
                        <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">NIK pemohon</dt>
                        <dd class="mt-1 font-bold text-[#17365d]">{{ $submission['nik_pemohon'] }}</dd>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-white p-3">
                        <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Waktu permohonan</dt>
                        <dd class="mt-1 font-semibold text-[#17365d]">{{ $submission['waktu_permohonan'] }}</dd>
                    </div>
                    <div class="rounded-lg border border-slate-200 bg-white p-3">
                        <dt class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Status</dt>
                        <dd class="mt-1">
                            <span class="inline-flex rounded-full border border-amber-300 bg-amber-50 px-2.5 py-1 text-[10px] font-bold text-amber-700">{{ $submission['status'] }}</span>
                        </dd>
                    </div>
                </dl>
                <div class="mt-3 rounded-xl border border-amber-300 bg-amber-50/70 p-3 text-center">
                    <p class="text-xs font-extrabold text-amber-800">Menunggu Verifikasi</p>
                    <p class="mt-1 text-[11px] leading-4 text-amber-800">Permohonan Anda berhasil dikirim dan sedang menunggu verifikasi petugas. Simpan nomor permohonan untuk memantau status dan riwayat prosesnya.</p>
                </div>
            </div>
            <div class="mt-5 flex flex-col justify-center gap-2 sm:flex-row">
                <a href="{{ route('public.home', ['cek_status' => 1, 'nomor_permohonan' => $submission['nomor_permohonan']]) }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#009f72] px-4 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-[#00855f]">Cek Status Permohonan</a>
                <a href="{{ route('public.home') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 px-4 py-2.5 text-xs font-bold text-slate-700 shadow-sm hover:bg-slate-50"><span aria-hidden="true">⌂</span> Kembali ke Beranda</a>
                <a href="{{ route('public.home') }}#layanan" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#009f72] px-4 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-[#00855f]"><span aria-hidden="true">＋</span> Buat Permohonan Baru</a>
            </div>
        </div>
    </section>
@endsection
