@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    <section id="beranda" class="relative isolate scroll-mt-20 overflow-hidden">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top_right,_rgba(16,185,129,0.14),_transparent_52%)]"></div>
        <div class="mx-auto grid max-w-7xl gap-12 px-5 py-16 sm:px-8 sm:py-24 lg:grid-cols-[1.15fr_0.85fr] lg:items-center lg:py-28">
            <div>
                <p class="public-title-eyebrow inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-white/80 px-3.5 py-1.5 text-xs font-bold uppercase tracking-[0.14em] text-emerald-800">
                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                    Kelurahan Bongki · Sinjai Utara
                </p>
                <h1 class="public-title mt-6 max-w-3xl text-4xl font-black leading-tight tracking-tight text-[#17365d] sm:text-5xl lg:text-6xl">
                    Data tertata, pelayanan warga lebih terarah.
                </h1>
                <p class="public-title-description mt-6 max-w-2xl text-base leading-8 text-slate-600 sm:text-lg">
                    Bongki Smart Service membantu pengelolaan data Kelurahan Bongki secara terstruktur, terintegrasi, dan terkontrol untuk mendukung pelayanan serta perencanaan yang lebih baik.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl bg-[#078f83] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-900/10 transition hover:-translate-y-0.5 hover:bg-[#06776e]">
                        Masuk ke BSS
                        <span class="ml-2" aria-hidden="true">&rarr;</span>
                    </a>
                    <a href="#profil" class="inline-flex items-center justify-center rounded-xl px-4 py-3 text-sm font-bold text-emerald-800 transition hover:bg-emerald-50">
                        Profil Kelurahan <span class="ml-2" aria-hidden="true">&rarr;</span>
                    </a>
                </div>
                <p class="mt-5 text-xs leading-5 text-slate-500">Akses ke data dan fitur internal hanya tersedia bagi pengguna yang berwenang.</p>
            </div>

            <figure class="relative mx-auto w-full max-w-2xl">
                <div class="absolute -inset-5 rounded-[2rem] bg-emerald-100/70 blur-2xl"></div>
                <div class="relative overflow-hidden rounded-[2rem] border border-white bg-white p-6 shadow-[0_24px_70px_rgba(23,54,93,0.12)] sm:p-8">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-5">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-50">
                                <img src="{{ asset('images/logo-bss-bongki.png') }}" alt="" class="h-8 w-8 object-contain">
                            </div>
                            <div>
                                <p class="text-sm font-extrabold text-[#17365d]">Satu sistem terintegrasi</p>
                                <p class="mt-0.5 text-xs text-slate-500">Untuk pengelolaan data kelurahan</p>
                            </div>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-emerald-800">BSS</span>
                    </div>

                    <div class="mt-6 space-y-3">
                        @foreach ([
                            ['01', 'Kependudukan', 'Keluarga dan penduduk dalam struktur relasional'],
                            ['02', 'Wilayah', 'Master wilayah sebagai dasar pengelolaan data'],
                            ['03', 'Data terkontrol', 'Pendataan, validasi, verifikasi, dan histori'],
                        ] as [$number, $title, $description])
                            <div class="flex gap-4 rounded-2xl border border-slate-100 bg-slate-50/80 p-4">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white text-xs font-extrabold text-emerald-700 shadow-sm">{{ $number }}</span>
                                <div>
                                    <h2 class="text-sm font-bold text-[#17365d]">{{ $title }}</h2>
                                    <p class="mt-1 text-xs leading-5 text-slate-500">{{ $description }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-5 flex items-center gap-2 rounded-xl bg-emerald-50 px-4 py-3 text-xs font-medium leading-5 text-emerald-900">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 2.5 16 5v4.4c0 3.6-2.5 6.1-6 8.1-3.5-2-6-4.5-6-8.1V5l6-2.5Z" stroke="currentColor" stroke-width="1.5"/><path d="m7.5 9.8 1.7 1.7 3.6-3.6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Data dikelola dengan memperhatikan keamanan dan kewenangan akses.
                    </div>
                </div>
            </figure>
        </div>
    </section>

    @include('public.profile')
    @include('public.statistics')
    @include('public.resident-map')
    @include('public.sections.pengumuman')
    @include('public.contact')
    @include('public.layanan.status-modal')
@endsection
