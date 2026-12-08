@extends('layouts.public')

@section('title', $pengumuman->judul)

@section('content')
    @php($photos = $pengumuman->gambar ? collect([(object) ['path_file' => $pengumuman->gambar]]) : collect())
    <section class="border-b border-slate-200 bg-slate-50/80 px-5 py-5 sm:px-8">
        <div class="mx-auto max-w-7xl">
            <nav aria-label="Breadcrumb" class="text-sm">
                <ol class="flex flex-wrap items-center gap-2 text-slate-500">
                    <li><a href="{{ route('public.home') }}" class="hover:text-emerald-700">Beranda</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('public.home') }}#pengumuman" class="hover:text-emerald-700">Pengumuman</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="font-semibold text-slate-700" aria-current="page">Detail</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="bg-white px-5 py-8 sm:px-8 sm:py-12">
        <div class="mx-auto grid max-w-7xl gap-8 lg:grid-cols-[minmax(0,1fr)_20rem]">
            <article class="min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="p-5 sm:p-6">
                    <h1 class="text-2xl font-black leading-tight tracking-tight text-[#17365d] sm:text-3xl">{{ $pengumuman->judul }}</h1>
                    <div class="mt-4 flex flex-wrap items-center gap-2 border-b border-slate-200 pb-4 text-[11px] font-semibold text-slate-600">
                        <time datetime="{{ $pengumuman->tanggal_publish?->toDateString() ?? $pengumuman->created_at->toDateString() }}" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-2.5 py-1">
                            <span class="text-emerald-700" aria-hidden="true">▦</span>
                            {{ $pengumuman->tanggal_publish?->locale('id')->translatedFormat('d F Y') ?? $pengumuman->created_at->locale('id')->translatedFormat('d F Y') }}
                        </time>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-2.5 py-1">
                            <span class="text-emerald-700" aria-hidden="true">●</span>
                            Admin Bongki
                        </span>
                    </div>
                    @if ($photos->isNotEmpty())
                        <figure class="mt-4">
                            <div class="group relative aspect-video w-full overflow-hidden rounded-xl bg-slate-100">
                                <button
                                    type="button"
                                    class="news-photo-trigger absolute inset-0 block h-full w-full overflow-hidden focus:outline-none focus-visible:ring-4 focus-visible:ring-inset focus-visible:ring-emerald-400"
                                    data-photo-src="{{ asset('storage/'.ltrim($photos->first()->path_file, '/')) }}"
                                    data-photo-alt="Gambar pengumuman {{ $pengumuman->judul }}"
                                    data-photo-caption="{{ $pengumuman->judul }}"
                                    data-photo-index="0"
                                    aria-label="Perbesar gambar pengumuman {{ $pengumuman->judul }}"
                                >
                                    <img src="{{ asset('storage/'.ltrim($photos->first()->path_file, '/')) }}" alt="" fetchpriority="high" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.02]">
                                </button>
                            </div>
                        </figure>
                    @endif
                    <div class="whitespace-pre-line px-1 py-4 text-justify text-sm leading-6 text-slate-700">{{ $pengumuman->isi }}</div>
                </div>

                <section class="border-t border-slate-200 bg-slate-50/70 px-5 py-4 sm:px-6" aria-label="Bagikan pengumuman">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <h2 class="text-sm font-bold text-[#17365d]">Bagikan pengumuman ini:</h2>
                        <div class="flex items-center gap-2.5">
                            <a href="https://wa.me/?text={{ rawurlencode($pengumuman->judul.' '.url()->current()) }}" target="_blank" rel="noopener noreferrer" class="news-share-whatsapp inline-flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 text-emerald-700 shadow-sm transition hover:-translate-y-0.5 hover:bg-emerald-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600" aria-label="Bagikan pengumuman melalui WhatsApp" title="WhatsApp">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.04 2a9.9 9.9 0 0 0-8.52 14.94L2.2 22l5.2-1.36A9.93 9.93 0 1 0 12.04 2Zm0 18.05c-1.5 0-2.96-.4-4.24-1.17l-.3-.18-3.09.81.82-3.01-.2-.31A8.1 8.1 0 1 1 12.04 20.05Zm4.45-6.07c-.24-.12-1.43-.7-1.65-.78-.22-.08-.38-.12-.54.12-.16.24-.62.78-.76.94-.14.16-.28.18-.52.06-.24-.12-1.02-.38-1.94-1.2-.72-.64-1.2-1.43-1.34-1.67-.14-.24-.02-.37.1-.49.1-.1.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.54-1.3-.74-1.78-.2-.47-.4-.4-.54-.41l-.46-.01c-.16 0-.42.06-.64.3-.22.24-.84.82-.84 2s.86 2.31.98 2.47c.12.16 1.69 2.58 4.1 3.62.57.25 1.02.4 1.37.5.58.18 1.1.15 1.51.09.46-.07 1.43-.58 1.63-1.14.2-.56.2-1.04.14-1.14-.06-.1-.22-.16-.46-.28Z"/></svg>
                            </a>
                            <button type="button" data-share-instagram data-share-url="{{ url()->current() }}" data-share-title="{{ $pengumuman->judul }}" class="news-share-instagram inline-flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-amber-300 via-pink-500 to-purple-600 text-white shadow-sm transition hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-pink-500" aria-label="Bagikan pengumuman ke Instagram" title="Instagram">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.8" r="1" fill="currentColor" stroke="none"/></svg>
                            </button>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer" class="news-share-facebook inline-flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-blue-600 shadow-sm transition hover:-translate-y-0.5 hover:bg-blue-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600" aria-label="Bagikan pengumuman melalui Facebook" title="Facebook">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.4 21v-8h2.7l.4-3h-3.1V8.1c0-.9.3-1.5 1.6-1.5h1.7V3.9c-.3 0-1.4-.1-2.7-.1-2.7 0-4.5 1.6-4.5 4.6V10H7v3h2.5v8h3.9Z"/></svg>
                            </a>
                            <button type="button" data-copy-share-link data-share-url="{{ url()->current() }}" class="news-share-link inline-flex h-10 w-10 items-center justify-center rounded-full bg-slate-200 text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:bg-slate-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-600" aria-label="Salin tautan pengumuman" title="Salin tautan">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.07 0l3-3A5 5 0 0 0 13 2.93l-1.72 1.72"/><path d="M14 11a5 5 0 0 0-7.07 0l-3 3A5 5 0 0 0 11 21.07l1.72-1.72"/></svg>
                            </button>
                        </div>
                    </div>
                    <p data-share-feedback role="status" aria-live="polite" class="mt-2 min-h-4 text-right text-xs text-slate-500"></p>
                </section>
                <div class="px-5 pb-5 sm:px-6 sm:pb-6">
                    <a href="{{ route('public.home') }}#pengumuman" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-emerald-300 hover:text-emerald-700">
                        <span aria-hidden="true">←</span> Kembali ke Pengumuman
                    </a>
                </div>
            </article>

            <aside class="h-fit rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 lg:sticky lg:top-24 lg:self-start">
                <h2 class="flex items-center gap-2 border-b border-slate-100 pb-3 text-lg font-extrabold text-[#17365d]"><span class="text-emerald-600" aria-hidden="true">▤</span>Pengumuman Terbaru</h2>
                <div class="mt-3 space-y-1">
                    @forelse ($pengumumanTerbaru as $item)
                        <a href="{{ route('public.pengumuman.show', $item->slug) }}" class="news-latest-link group flex items-center gap-3 rounded-xl p-2 transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500">
                            <span class="h-16 w-20 shrink-0 overflow-hidden rounded-lg">
                                <img src="{{ $item->gambar ? asset('storage/'.ltrim($item->gambar, '/')) : asset('images/kantor-kelurahan-bongki.png') }}" alt="" loading="lazy" class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105 group-focus-visible:scale-105">
                            </span>
                            <span class="min-w-0">
                                <time class="text-[10px] font-semibold text-slate-500">{{ $item->tanggal_publish?->locale('id')->translatedFormat('d M Y') ?? $item->created_at->locale('id')->translatedFormat('d M Y') }}</time>
                                <span class="news-latest-title mt-1 line-clamp-2 text-xs font-bold leading-4 text-[#17365d] transition-colors group-hover:text-emerald-700 group-focus-visible:text-emerald-700">{{ $item->judul }}</span>
                            </span>
                        </a>
                    @empty
                        <p class="rounded-xl bg-slate-50 p-4 text-sm text-slate-500">Belum ada pengumuman lainnya.</p>
                    @endforelse
                </div>
            </aside>
        </div>
    </section>
    @include('berita.partials.photo-lightbox', ['photos' => $photos])
    <script>
        (() => {
            const feedback = document.querySelector('[data-share-feedback]');
            const copyLink = async (url) => {
                if (!navigator.clipboard?.writeText) throw new Error('Clipboard API tidak tersedia pada browser ini.');
                await navigator.clipboard.writeText(url);
            };

            document.querySelector('[data-copy-share-link]')?.addEventListener('click', async (event) => {
                try {
                    await copyLink(event.currentTarget.dataset.shareUrl ?? '');
                    if (feedback) feedback.textContent = 'Tautan pengumuman berhasil disalin.';
                } catch {
                    if (feedback) feedback.textContent = 'Tautan tidak dapat disalin. Silakan salin alamat halaman dari bilah alamat browser.';
                }
            });

            document.querySelector('[data-share-instagram]')?.addEventListener('click', async (event) => {
                const button = event.currentTarget;
                const url = button.dataset.shareUrl ?? '';
                try {
                    if (navigator.share) {
                        await navigator.share({ title: button.dataset.shareTitle ?? document.title, text: button.dataset.shareTitle ?? document.title, url });
                    } else {
                        await copyLink(url);
                        if (feedback) feedback.textContent = 'Tautan disalin. Buka Instagram lalu tempelkan tautan pada postingan Anda.';
                    }
                } catch (error) {
                    if (error instanceof DOMException && error.name === 'AbortError') return;
                    if (feedback) feedback.textContent = 'Menu berbagi Instagram tidak tersedia. Silakan salin tautan pengumuman.';
                }
            });
        })();
    </script>
@endsection