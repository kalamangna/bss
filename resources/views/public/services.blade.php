<section id="layanan" class="scroll-mt-24 border-y border-slate-100 bg-[#f8faf9]">
    <div class="mx-auto max-w-7xl px-5 py-16 sm:px-8 sm:py-20">
        <div class="public-section-heading mx-auto mb-10 max-w-2xl text-center">
            <p class="public-title-eyebrow inline-flex rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-extrabold uppercase tracking-[0.14em] text-emerald-700">Pelayanan</p>
            <h2 class="public-title mt-3 text-3xl font-black tracking-tight text-[#17365d] sm:text-4xl">Layanan Administrasi</h2>
            <p class="public-title-description mt-3 text-sm leading-6 text-slate-600 sm:text-base">Ajukan layanan administrasi Kelurahan Bongki secara online dengan melengkapi data dan dokumen persyaratan.</p>
        </div>

        @php
            $themes = [
                'keterangan-usaha' => ['icon' => 'bg-emerald-50 text-emerald-600', 'badge' => 'border-emerald-200 bg-emerald-50 text-emerald-700'],
                'belum-menikah' => ['icon' => 'bg-rose-50 text-rose-600', 'badge' => 'border-rose-200 bg-rose-50 text-rose-700'],
                'domisili' => ['icon' => 'bg-sky-50 text-sky-600', 'badge' => 'border-sky-200 bg-sky-50 text-sky-700'],
                'keterangan-kematian' => ['icon' => 'bg-slate-100 text-slate-600', 'badge' => 'border-slate-200 bg-slate-100 text-slate-700'],
                'orang-yang-sama' => ['icon' => 'bg-violet-50 text-violet-600', 'badge' => 'border-violet-200 bg-violet-50 text-violet-700'],
                'tidak-mampu' => ['icon' => 'bg-amber-50 text-amber-600', 'badge' => 'border-amber-200 bg-amber-50 text-amber-700'],
            ];
            $defaultTheme = ['icon' => 'bg-emerald-50 text-emerald-600', 'badge' => 'border-emerald-200 bg-emerald-50 text-emerald-700'];
        @endphp

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($layananPublik as $index => $layanan)
                @php($theme = $themes[$layanan->slug] ?? $defaultTheme)
                <article class="flex h-full flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $theme['icon'] }}">
                            @if ($layanan->slug === 'domisili')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10Z"/></svg>
                            @elseif ($layanan->slug === 'orang-yang-sama')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 8a7 7 0 0 1 14 0H5Zm14.7-8.8 1.4 1.4-4.2 4.2-2.1-2.1 1.4-1.4.7.7 2.8-2.8Z"/></svg>
                            @else
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6 2h8l5 5v14a1 1 0 0 1-1 1H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Zm7 1.5V8h4.5L13 3.5ZM8 12h8v1.5H8V12Zm0 4h8v1.5H8V16Z"/></svg>
                            @endif
                        </span>
                        <span class="rounded-md border px-2 py-1 text-[10px] font-extrabold {{ $theme['badge'] }}">#{{ str_pad((string) $layanan->urutan, 2, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <h3 class="mt-4 text-sm font-extrabold leading-5 text-[#17365d]">{{ $layanan->nama_layanan }}</h3>
                    <p class="mt-1.5 min-h-10 text-xs leading-5 text-slate-500">{{ $layanan->persyaratan }}</p>
                    <div class="mt-4 border-t border-slate-100 pt-3">
                        <a href="{{ route('public.layanan.apply', $layanan) }}" class="service-apply-button inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#009f72] px-4 py-2.5 text-xs font-extrabold text-white shadow-sm transition hover:bg-[#00855f] focus:outline-none focus:ring-4 focus:ring-emerald-700/20">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M2.7 9.2 16.6 3c.8-.4 1.6.4 1.2 1.2l-6.2 13.9c-.4.9-1.7.8-1.9-.2l-1.2-5.1-5.1-1.2c-1-.2-1.1-1.5-.2-1.9Zm6.7 2.1 1.3 1.3 4.2-7.8-7.8 4.2 1.3 1.3 4.1-2.1-2.1 4.1Z"/></svg>
                            Ajukan Permohonan
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

    </div>
</section>
