<style>
    #struktur-organisasi .organization-section-heading {
        display: grid;
        height: 2.5rem;
        place-items: center;
    }

    #struktur-organisasi .organization-staff-heading {
        display: grid;
        height: 2.5rem;
        place-items: center;
        text-align: center;
    }

    #struktur-organisasi .organization-section-head {
        display: flex;
        min-height: 14rem;
        align-items: flex-start;
        justify-content: center;
        margin-top: 0.75rem;
    }

    #struktur-organisasi .organization-person-card {
        border: 1px solid #e2e8f0;
        border-radius: 0.9rem;
        padding: 0.75rem;
        background: #fff;
        box-shadow: 0 2px 8px rgb(23 54 93 / 0.05);
        transition: translate 220ms ease, background-color 220ms ease, border-color 220ms ease, box-shadow 220ms ease;
    }

    .public-dark #struktur-organisasi .organization-person-card {
        border-color: #334155;
        background: #1e293b;
    }

    .public-dark #struktur-organisasi .organization-person-card h3,
    .public-dark #struktur-organisasi .organization-person-card h4 {
        color: #f8fafc;
    }

    .public-dark #struktur-organisasi .organization-person-card p {
        color: #cbd5e1;
    }

    @media (hover: hover) and (prefers-reduced-motion: no-preference) {
        #struktur-organisasi .organization-person-card:hover {
            translate: 0 -3px;
            border-color: #86cdb7;
            background: #f0fbf6;
            box-shadow: 0 12px 24px rgb(23 93 71 / 0.14);
        }

        .public-dark #struktur-organisasi .organization-person-card:hover {
            border-color: #328f73;
            background: #142b30;
            box-shadow: 0 12px 24px rgb(0 0 0 / 0.28);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        #struktur-organisasi .organization-person-card {
            transition: none;
        }
    }
</style>

<div id="profil" class="scroll-mt-20">
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-5 py-10 sm:px-8 sm:py-14">
            <header class="public-section-heading text-center">
                <span class="public-title-eyebrow inline-flex rounded-full bg-emerald-50 px-3 py-1 text-[10px] font-extrabold uppercase tracking-[0.14em] text-emerald-700">Profil Kelurahan Bongki</span>
                <h1 class="public-title mt-3 text-2xl font-black tracking-tight text-[#17365d] sm:text-3xl">Mengenal Kelurahan Bongki</h1>
            </header>

            <div class="mt-8 grid items-center gap-8 lg:grid-cols-2 lg:gap-10">
                <div>
                    <p class="public-title-eyebrow inline-flex items-center gap-2">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M3 17V5.5L10 2l7 3.5V17h-5v-4H8v4H3Zm2-2h1v-2h2v2h1V6.7L5 4.2V15Zm8 0h2V6.7l-2-1v9.3Z"/></svg>
                        Pemerintah Kelurahan Bongki
                    </p>
                    <h2 class="mt-3 max-w-xl text-2xl font-extrabold leading-tight tracking-tight text-[#17365d] sm:text-3xl">
                        Mewujudkan pelayanan publik yang mudah, cepat, transparan, dan profesional bagi seluruh warga.
                    </h2>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-600">
                        Kelurahan Bongki berada di Kecamatan Sinjai Utara, Kabupaten Sinjai, Provinsi Sulawesi Selatan. Pemerintah kelurahan berkomitmen memberikan pelayanan yang responsif serta mendukung pembangunan dan pemberdayaan masyarakat.
                    </p>
                    <dl class="mt-5 grid grid-cols-2 gap-2.5 text-xs">
                        <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/80 px-3 py-2.5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700" aria-hidden="true">
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M3 4.5A1.5 1.5 0 0 1 4.5 3h11A1.5 1.5 0 0 1 17 4.5v11a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 3 15.5v-11ZM5 5v10h10V5H5Zm1 1h3v3H6V6Zm5 0h3v1h-3V6Zm0 2h3v1h-3V8Zm-5 4h8v1H6v-1Zm0 2h8v1H6v-1Z"/></svg>
                            </span>
                            <span><dt class="text-[9px] font-bold uppercase tracking-wide text-slate-500">Luas wilayah</dt><dd class="mt-0.5 font-bold text-[#17365d]">4,81 Km²</dd></span>
                        </div>
                        <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/80 px-3 py-2.5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700" aria-hidden="true">
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M3 3h5v5H3V3Zm9 0h5v5h-5V3ZM3 12h5v5H3v-5Zm9 0h5v5h-5v-5Z"/></svg>
                            </span>
                            <span><dt class="text-[9px] font-bold uppercase tracking-wide text-slate-500">Lingkungan</dt><dd class="mt-0.5 font-bold text-[#17365d]">4 Lingkungan</dd></span>
                        </div>
                        <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/80 px-3 py-2.5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700" aria-hidden="true">
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.8 3.5 4.5v4.2c0 4.1 2.7 7.5 6.5 9.5 3.8-2 6.5-5.4 6.5-9.5V4.5L10 1.8Zm0 3.1 3.5 1.4v2.4c0 2.8-1.3 5.2-3.5 6.8-2.2-1.6-3.5-4-3.5-6.8V6.3L10 4.9Z"/></svg>
                            </span>
                            <span><dt class="text-[9px] font-bold uppercase tracking-wide text-slate-500">Kecamatan</dt><dd class="mt-0.5 font-bold text-[#17365d]">Sinjai Utara</dd></span>
                        </div>
                        <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/80 px-3 py-2.5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700" aria-hidden="true">
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5 12.2 7l5.8.4-4.5 3.7 1.5 5.7L10 13.7l-5 3.1 1.5-5.7L2 7.4 7.8 7 10 1.5Z"/></svg>
                            </span>
                            <span><dt class="text-[9px] font-bold uppercase tracking-wide text-slate-500">Kabupaten</dt><dd class="mt-0.5 font-bold text-[#17365d]">Sinjai</dd></span>
                        </div>
                    </dl>
                </div>
                <figure class="relative">
                    <div class="absolute -inset-2 rounded-2xl bg-emerald-100/70 blur-lg" aria-hidden="true"></div>
                    <img src="{{ asset('images/kantor-kelurahan-bongki.png') }}" alt="Kantor Kelurahan Bongki" class="relative aspect-[4/3] w-full rounded-2xl border border-slate-200 object-cover shadow-lg">
                </figure>
            </div>

            <div class="mt-8 grid items-stretch gap-4 lg:grid-cols-2">
                <article class="rounded-2xl border border-slate-200 bg-slate-50/80 p-5 shadow-sm">
                    <p class="inline-flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-wide text-emerald-700">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 2a8 8 0 1 0 0 16 8 8 0 0 0 0-16Zm0 3a1 1 0 1 1 0 2 1 1 0 0 1 0-2Zm1.2 9H8.8v-1.5h.5V10h-.5V8.5h2v4h.4V14Z"/></svg>
                        Informasi Umum
                    </p>
                    <h2 class="mt-2 text-lg font-extrabold tracking-tight text-[#17365d]">Profil Kelurahan Bongki</h2>
                    <div class="mt-2 h-0.5 w-8 rounded-full bg-emerald-500"></div>
                    <div class="mt-3 space-y-2.5 text-xs leading-5 text-slate-600">
                        <p>Kelurahan Bongki merupakan salah satu kelurahan di Kecamatan Sinjai Utara, Kabupaten Sinjai, Provinsi Sulawesi Selatan yang berperan dalam pelayanan pemerintahan, pembangunan, dan pemberdayaan masyarakat.</p>
                        <p>Dengan luas wilayah sekitar <strong class="text-[#17365d]">4,81 Km²</strong>, Kelurahan Bongki terdiri atas empat lingkungan, yaitu Paruntu, Popanda, Benteng, dan Samaenre.</p>
                        <p>BSS mendukung pengelolaan informasi kelurahan melalui data yang terstruktur dan proses yang terkontrol.</p>
                    </div>
                </article>

                <div class="flex h-full flex-col gap-2.5" aria-label="Informasi Kelurahan Bongki">
                    <details class="group flex flex-1 flex-col overflow-hidden open:flex-none open:overflow-visible rounded-xl border border-emerald-500 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <summary class="flex flex-1 cursor-pointer list-none items-center justify-between gap-3 px-3 py-2.5 marker:hidden open:flex-none [&::-webkit-details-marker]:hidden">
                            <span class="flex items-center gap-2 text-xs font-extrabold text-emerald-700">
                                <span class="flex h-5 w-5 items-center justify-center rounded-md bg-blue-600 text-white" aria-hidden="true">
                                    <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path d="M10 2a8 8 0 1 0 0 16 8 8 0 0 0 0-16Zm0 3a1 1 0 1 1 0 2 1 1 0 0 1 0-2Zm1.2 9H8.8v-1.5h.5V10h-.5V8.5h2v4h.4V14Z"/></svg>
                                </span>
                                Sejarah Kelurahan
                            </span>
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-700 transition-transform group-open:rotate-180" aria-hidden="true">⌄</span>
                        </summary>
                        <div class="space-y-1.5 border-t border-slate-100 px-3.5 py-2.5 text-[10px] leading-[1.5] text-[#17365d]">
                            <p>Kelurahan Bongki merupakan salah satu kelurahan yang berada di wilayah Kecamatan Sinjai Utara, Kabupaten Sinjai, Provinsi Sulawesi Selatan.</p>
                            <p>Seiring perkembangan wilayah, pada awalnya Kelurahan Bongki terdiri atas dua lingkungan: Lingkungan Paruntu dan Lingkungan Benteng.</p>
                            <article class="mt-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2.5">
                                <h3 class="text-[10px] font-bold text-[#17365d]">Pemekaran Wilayah Tahun 2002</h3>
                                <p class="mt-1.5 text-[9px] leading-[1.4] text-slate-600">Berdasarkan SK Camat Sinjai Utara No. 01/I/2002/SUT tanggal 7 Januari 2002, terbentuk empat lingkungan:</p>
                                <ul class="mt-1.5 space-y-1 text-[10px]">
                                    @foreach (['Paruntu', 'Popanda', 'Benteng', 'Samaenre'] as $lingkungan)
                                        <li class="flex items-center gap-1.5">
                                            <svg class="h-3 w-3 shrink-0 text-emerald-600" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true"><path d="M8 1.5a6.5 6.5 0 1 0 0 13 6.5 6.5 0 0 0 0-13ZM6.9 10.8 4.5 8.4l1.1-1.1 1.3 1.3 3.5-3.5 1.1 1.1-4.6 4.6Z"/></svg>
                                            <span>Lingkungan {{ $lingkungan }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </article>
                        </div>
                    </details>
                    <details class="group flex flex-1 flex-col overflow-hidden open:flex-none open:overflow-visible rounded-xl border border-emerald-500 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <summary class="flex flex-1 cursor-pointer list-none items-center justify-between gap-3 px-3 py-3 marker:hidden open:flex-none [&::-webkit-details-marker]:hidden">
                            <span class="flex items-center gap-2 text-xs font-extrabold text-emerald-700">
                                <span class="flex h-5 w-5 items-center justify-center rounded-md bg-amber-500 text-white" aria-hidden="true">
                                    <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5 12.2 7l5.8.4-4.5 3.7 1.5 5.7L10 13.7l-5 3.1 1.5-5.7L2 7.4 7.8 7 10 1.5Z"/></svg>
                                </span>
                                Visi &amp; Misi
                            </span>
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-slate-50 text-slate-500 transition-transform group-open:rotate-180" aria-hidden="true">⌄</span>
                        </summary>
                        <div class="space-y-2 border-t border-slate-100 px-2.5 py-2.5 text-[9px] leading-[1.4] text-slate-700">
                            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-2 py-1.5">
                                <h3 class="text-[8px] font-extrabold uppercase text-emerald-700">Visi</h3>
                                <p class="mt-0.5 italic">“Terwujudnya Kelurahan Bongki yang maju, mandiri, sejahtera, religius, berdaya saing, dan berbasis pelayanan publik digital yang inklusif.”</p>
                            </div>
                            <div>
                                <h3 class="text-[9px] font-bold uppercase tracking-wide text-slate-500">Misi</h3>
                                <ol class="mt-1.5 space-y-1.5 text-[10px] leading-[1.4] text-[#17365d] sm:text-[11px]">
                                    @foreach ([
                                        'Meningkatkan kualitas pelayanan publik yang cepat, mudah, dan transparan.',
                                        'Mewujudkan tata kelola pemerintahan yang profesional dan akuntabel.',
                                        'Mendorong partisipasi aktif masyarakat dalam pembangunan berkelanjutan.',
                                        'Mengembangkan ekonomi lokal dengan potensi sumber daya daerah.',
                                        'Meningkatkan kualitas lingkungan hidup yang bersih, sehat, dan nyaman.',
                                        'Memperkuat penggunaan teknologi digital untuk pelayanan publik.',
                                    ] as $mission)
                                        <li class="flex items-start gap-1.5">
                                            <span class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-[8px] font-bold text-white">{{ $loop->iteration }}</span>
                                            <span class="pt-0.5">{{ $mission }}</span>
                                        </li>
                                    @endforeach
                                </ol>
                            </div>
                        </div>
                    </details>
                    <details class="group flex flex-1 flex-col overflow-hidden open:flex-none open:overflow-visible rounded-xl border border-emerald-500 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <summary class="flex flex-1 cursor-pointer list-none items-center justify-between gap-3 px-3 py-3 marker:hidden open:flex-none [&::-webkit-details-marker]:hidden">
                            <span class="flex items-center gap-2 text-xs font-extrabold text-emerald-700">
                                <span class="flex h-5 w-5 items-center justify-center rounded-md text-white" style="background-color: #0891b2" aria-hidden="true">
                                    <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path d="M3 3h14v3H3V3Zm0 5h14v9H3V8Zm2 2v1h3v-1H5Zm0 3v1h7v-1H5Zm9-3v4h1v-4h-1Z"/></svg>
                                </span>
                                Monografi Kelurahan
                            </span>
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-slate-50 text-slate-500 transition-transform group-open:rotate-180" aria-hidden="true">⌄</span>
                        </summary>
                        <div class="space-y-1.5 border-t border-slate-100 px-2.5 py-2.5 text-[9px] leading-[1.4] text-slate-600">
                            <article class="rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5">
                                <h3 class="text-[8px] font-semibold text-slate-500">Gambaran Umum</h3>
                                <p class="mt-0.5">Kelurahan di Kecamatan Sinjai Utara yang berkomitmen memberikan pelayanan publik profesional dan berorientasi pada kepuasan masyarakat.</p>
                            </article>
                            <article class="rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5">
                                <h3 class="text-[8px] font-semibold text-slate-500">Kondisi Geografis</h3>
                                <p class="mt-0.5">Lokasi strategis yang mudah dijangkau dari pusat pemerintahan, pendidikan, kesehatan, dan perdagangan.</p>
                            </article>
                            <article class="rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5">
                                <h3 class="text-[8px] font-semibold text-slate-500">Potensi Wilayah</h3>
                                <p class="mt-0.5">Memiliki potensi pada sektor perdagangan, jasa, UMKM, dan sumber daya manusia yang aktif dalam pembangunan.</p>
                            </article>
                        </div>
                    </details>
                    <details class="group flex flex-1 flex-col overflow-hidden open:flex-none open:overflow-visible rounded-xl border border-emerald-500 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <summary class="flex flex-1 cursor-pointer list-none items-center justify-between gap-3 px-3 py-3 marker:hidden open:flex-none [&::-webkit-details-marker]:hidden">
                            <span class="flex items-center gap-2 text-xs font-extrabold text-emerald-700">
                                <span class="flex h-5 w-5 items-center justify-center rounded-md text-white" style="background-color: #7c3aed" aria-hidden="true">
                                    <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path d="M3 3h6v6H3V3Zm8 0h6v6h-6V3ZM3 11h6v6H3v-6Zm8 0h2v2h-2v-2Zm4 0h2v6h-6v-2h4v-4Z"/></svg>
                                </span>
                                Batas Wilayah
                            </span>
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-slate-50 text-slate-500 transition-transform group-open:rotate-180" aria-hidden="true">⌄</span>
                        </summary>
                        <dl class="grid grid-cols-2 gap-1.5 border-t border-slate-100 px-2.5 py-2.5 text-center">
                            @foreach ([
                                ['direction' => 'Utara', 'neighbor' => 'Kabupaten Bone', 'arrow' => '↑'],
                                ['direction' => 'Selatan', 'neighbor' => 'Kel. Biringere', 'arrow' => '↓'],
                                ['direction' => 'Timur', 'neighbor' => 'Kel. Balangnipa', 'arrow' => '→'],
                                ['direction' => 'Barat', 'neighbor' => 'Kel. Lamatti Rilau', 'arrow' => '←'],
                            ] as $boundary)
                                <div class="flex min-h-12 flex-col items-center justify-center rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5">
                                    <span class="text-[11px] leading-none text-slate-400" aria-hidden="true">{{ $boundary['arrow'] }}</span>
                                    <dt class="mt-0.5 text-[8px] font-medium uppercase tracking-wide text-slate-400">{{ $boundary['direction'] }}</dt>
                                    <dd class="mt-0.5 text-[9px] font-bold leading-tight text-[#17365d]">{{ $boundary['neighbor'] }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </details>
                </div>
            </div>
        </div>
    </section>

    <section id="struktur-organisasi" class="scroll-mt-20 border-y border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-5 py-14 sm:px-8 sm:py-20">
            <div class="mx-auto max-w-2xl text-center">
                <p class="public-title-eyebrow">Pemerintah Kelurahan Bongki</p>
                <h2 class="public-title mt-3 text-3xl font-extrabold tracking-tight text-[#17365d]">Struktur Organisasi</h2>
            </div>
            <div class="mt-8 space-y-4">
                @forelse ($structureGroups as $group)
                    <details @if ($group['open']) open @endif class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 marker:hidden [&::-webkit-details-marker]:hidden">
                            <span class="flex min-w-0 items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $group['theme'] === 'orange' ? 'bg-orange-500 text-white' : ($group['theme'] === 'violet' ? 'bg-violet-50 text-violet-600' : 'bg-emerald-50 text-emerald-700') }}">
                                    @if ($group['icon'] === 'users')
                                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M7.5 9a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Zm5-1a2 2 0 1 0 0-4 2 2 0 0 0 0 4ZM2.8 15.6c.2-2.4 1.7-3.7 4.7-3.7s4.5 1.3 4.7 3.7v.4H2.8v-.4Zm9.8-3.4c2.8 0 4.3 1.1 4.6 3.4v.4h-3.6c-.1-1.6-.7-2.8-1.8-3.5.3-.2.5-.3.8-.3Z"/></svg>
                                    @else
                                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="m10 2 7.5 6.2v8.3c0 .8-.7 1.5-1.5 1.5h-4.2v-5.5H8.2V18H4c-.8 0-1.5-.7-1.5-1.5V8.2L10 2Z"/></svg>
                                    @endif
                                </span>
                                <span class="truncate font-bold {{ $group['theme'] === 'orange' ? 'text-orange-700' : 'text-slate-800' }}">{{ $group['title'] }}</span>
                            </span>
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $group['theme'] === 'orange' ? 'bg-orange-50 text-orange-600' : 'bg-slate-50 text-slate-500' }} transition-transform group-open:rotate-180" aria-hidden="true">
                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m5 7.5 5 5 5-5"/></svg>
                            </span>
                        </summary>
                        @if (! empty($group['sections'] ?? []))
                            <div class="grid grid-cols-1 gap-3 border-t border-slate-100 px-4 py-4 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($group['sections'] as $section)
                                    <article class="min-w-0 rounded-xl border border-slate-200 bg-slate-50/70 p-3">
                                        <h3 class="organization-section-heading text-center text-xs font-extrabold leading-5 text-[#17365d]">{{ $section['head']['jabatan']->nama }}</h3>
                                        <div class="organization-section-head flex-wrap gap-3">
                                            @forelse ($section['head']['jabatan']->aparaturAktif as $pejabat)
                                                @include('public.partials.organization-person', ['pejabat' => $pejabat, 'compact' => false])
                                            @empty
                                                <p class="text-center text-[10px] text-slate-500">Belum ada kepala seksi aktif.</p>
                                            @endforelse
                                        </div>
                                        @if ($section['staff']->isNotEmpty())
                                            <div class="mt-3 space-y-2 border-t border-slate-200 pt-3">
                                                @foreach ($section['staff'] as $staffPosition)
                                                    @forelse ($staffPosition['jabatan']->aparaturAktif as $pejabat)
                                                        <article class="mb-2 rounded-lg border border-slate-200 bg-white p-2">
                                                            <h4 class="organization-staff-heading text-[10px] font-semibold leading-4 text-slate-600">{{ $staffPosition['jabatan']->nama }}</h4>
                                                            <div class="mt-4 flex justify-center">
                                                                @include('public.partials.organization-person', ['pejabat' => $pejabat, 'compact' => true])
                                                            </div>
                                                        </article>
                                                    @empty
                                                        <article class="mb-2 rounded-lg border border-slate-200 bg-white p-2">
                                                            <h4 class="organization-staff-heading text-[10px] font-semibold leading-4 text-slate-600">{{ $staffPosition['jabatan']->nama }}</h4>
                                                            <p class="mt-2 text-center text-[9px] text-slate-500">Belum ada staf aktif.</p>
                                                        </article>
                                                    @endforelse
                                                @endforeach
                                            </div>
                                        @endif
                                    </article>
                                @endforeach
                            </div>
                        @endif
                        @if ($group['positions']->isNotEmpty())
                            <div class="{{ $group['theme'] === 'violet' ? 'grid grid-cols-1 gap-3 border-t border-slate-100 px-5 py-5 sm:grid-cols-2 lg:grid-cols-3' : ($group['theme'] === 'orange' ? 'grid grid-cols-1 gap-3 border-t border-slate-100 px-5 py-5 sm:grid-cols-2 lg:grid-cols-4' : ($group['theme'] === 'emerald' ? 'grid grid-cols-1 gap-3 border-t border-slate-100 px-5 py-5' : 'space-y-3 border-t border-slate-100 px-5 py-5')) }}">
                                @foreach ($group['positions'] as $position)
                                    @if (in_array($group['theme'], ['orange', 'emerald'], true))
                                        @if ($group['theme'] === 'orange')
                                            @include('public.partials.organization-position', ['jabatan' => $position['jabatan'], 'depth' => $position['depth'], 'compactPhoto' => true])
                                        @else
                                            <article class="min-w-0 overflow-hidden rounded-xl border border-slate-200 bg-white">
                                                <h3 class="border-b border-slate-200 bg-slate-50 px-3 py-3 text-center text-xs font-semibold leading-5 text-[#17365d]">{{ $position['jabatan']->nama }}</h3>
                                                <div class="flex flex-wrap justify-center gap-3 px-3 py-4">
                                                    @forelse ($position['jabatan']->aparaturAktif as $pejabat)
                                                        @include('public.partials.organization-person', ['pejabat' => $pejabat, 'compact' => false])
                                                    @empty
                                                        <p class="text-center text-[10px] text-slate-500">Belum ada aparatur aktif pada jabatan ini.</p>
                                                    @endforelse
                                                </div>
                                            </article>
                                        @endif
                                    @else
                                        @include('public.partials.organization-position', ['jabatan' => $position['jabatan'], 'depth' => $position['depth']])
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </details>
                @empty
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 text-sm text-slate-500">
                        Informasi struktur organisasi belum tersedia.
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</div>
