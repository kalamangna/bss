<section id="pengumuman" class="relative isolate scroll-mt-24 overflow-hidden bg-white px-5 py-14 sm:px-8 sm:py-18">
    <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top_right,_rgba(16,185,129,0.12),_transparent_52%)]" aria-hidden="true"></div>
    <div class="mx-auto max-w-7xl">
        <header class="public-section-heading mb-8 text-center">
            <span class="public-title-eyebrow inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-white/80 px-3.5 py-1.5 text-[10px] font-extrabold uppercase tracking-[0.14em] text-emerald-800">
                <span class="h-2 w-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
                Pengumuman
            </span>
            <h2 class="public-title mt-4 text-2xl font-black tracking-tight text-[#17365d] sm:text-3xl">Informasi Terbaru</h2>
        </header>

        @if ($pengumumen->isNotEmpty())
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($pengumumen as $pengumuman)
                    <article class="group overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">
                        <a href="{{ route('public.pengumuman.show', $pengumuman->slug) }}" class="block" aria-label="Baca pengumuman: {{ $pengumuman->judul }}">
                            <div class="relative aspect-[16/9] overflow-hidden bg-slate-100">
                                <img
                                    src="{{ $pengumuman->gambar ? asset('storage/'.ltrim($pengumuman->gambar, '/')) : asset('images/kantor-kelurahan-bongki.png') }}"
                                    alt="{{ $pengumuman->judul }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]"
                                >
                                <time datetime="{{ $pengumuman->tanggal_publish?->toDateString() ?? $pengumuman->created_at->toDateString() }}" class="absolute left-3 top-3 flex h-10 w-10 flex-col items-center justify-center rounded-lg bg-emerald-600 text-center text-white shadow">
                                    <span class="text-sm font-extrabold leading-none">{{ $pengumuman->tanggal_publish?->format('d') ?? $pengumuman->created_at->format('d') }}</span>
                                    <span class="mt-0.5 text-[8px] font-bold uppercase">{{ $pengumuman->tanggal_publish?->locale('id')->translatedFormat('M') ?? $pengumuman->created_at->locale('id')->translatedFormat('M') }}</span>
                                </time>
                            </div>
                            <div class="p-4">
                                <h3 class="news-card-title h-10 text-sm font-extrabold leading-5 text-[#17365d]">{{ $pengumuman->judul }}</h3>
                                <p class="mt-2 line-clamp-3 min-h-[3.75rem] text-justify text-xs leading-5 text-slate-600">{{ \Illuminate\Support\Str::limit(strip_tags($pengumuman->isi), 180) }}</p>
                                <span class="mt-3 inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700">Baca Selengkapnya <span aria-hidden="true">&rarr;</span></span>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-slate-200 bg-white px-6 py-12 text-center shadow-sm">
                <span class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-emerald-50 text-emerald-700" aria-hidden="true">
                    <svg class="h-6 w-6" viewBox="0 0 20 20" fill="none"><path d="M4 3.5h12v13H4zM7 7h6M7 10h6M7 13h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <h3 class="mt-4 text-lg font-bold text-[#17365d]">Belum Ada Pengumuman</h3>
                <p class="mt-1 text-sm text-slate-500">Pengumuman akan tampil setelah dipublikasikan.</p>
            </div>
        @endif
    </div>
</section>