@extends('layouts.public')

@section('title', 'Cek Status Permohonan')

@section('content')
    @if (session('public_layanan_status'))
        @php($result = session('public_layanan_status'))
        <section class="mx-auto max-w-3xl px-5 py-10 sm:px-8 sm:py-14">
            @include('public.layanan.status-result', ['result' => $result])
        </section>
    @else
        <section class="mx-auto max-w-2xl px-5 py-12 sm:px-8 sm:py-16">
            <a href="{{ route('public.home') }}#layanan" class="text-sm font-semibold text-emerald-800 hover:underline">&larr; Kembali ke layanan</a>
            <div class="mt-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <p class="public-title-eyebrow text-xs font-extrabold uppercase tracking-[0.14em] text-emerald-700">Pelacakan</p>
                <h1 class="public-title mt-2 text-2xl font-black tracking-tight text-[#17365d]">Cek Status Permohonan</h1>
                <p class="public-title-description mt-2 text-sm leading-6 text-slate-600">Masukkan Nomor Permohonan yang diberikan setelah pengajuan untuk melihat status dan riwayat prosesnya.</p>

                <form method="POST" action="{{ route('public.layanan.status.check') }}" class="mt-6 space-y-4">
                    @csrf
                    <input type="hidden" name="from_home" value="0">
                    <div>
                        <label for="nomor_permohonan" class="mb-1.5 block text-sm font-bold text-slate-700">Nomor Permohonan</label>
                        <input id="nomor_permohonan" name="nomor_permohonan" value="{{ old('nomor_permohonan') }}" required maxlength="50" autocomplete="off" placeholder="Contoh: BSS-202610-AB12CD34" class="w-full rounded-xl border border-slate-300 px-3.5 py-3 font-mono text-sm text-slate-800 focus:border-emerald-600 focus:outline-none focus:ring-2 focus:ring-emerald-600/20">
                        @error('nomor_permohonan') <p role="alert" class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-[#009f72] px-5 py-3 text-sm font-extrabold text-white transition hover:bg-[#00855f]">Cek Status</button>
                </form>
            </div>
        </section>
    @endif
@endsection
