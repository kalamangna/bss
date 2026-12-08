@extends('layouts.public')

@section('title', 'Galeri Dokumentasi')

@section('content')
    <section class="relative isolate min-h-[calc(100vh-69px)] overflow-hidden bg-white px-5 py-10 sm:px-8 sm:py-14">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top_right,_rgba(16,185,129,0.12),_transparent_52%)]" aria-hidden="true"></div>
        <div class="mx-auto max-w-7xl">
            <header class="public-section-heading mb-8 text-center">
                <span class="public-title-eyebrow inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-white/80 px-3.5 py-1.5 text-[10px] font-extrabold uppercase tracking-[0.14em] text-emerald-800">
                    <span class="h-2 w-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
                    Galeri Kelurahan Bongki
                </span>
                <h1 class="public-title mt-4 text-3xl font-black tracking-tight text-[#17365d] sm:text-4xl">Dokumentasi Kegiatan</h1>
            </header>

            @if ($galeris->isNotEmpty())
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($galeris as $galeri)
                        <figure class="group relative aspect-[4/3] overflow-hidden rounded-2xl border border-white bg-slate-100 shadow-[0_16px_40px_rgba(23,54,93,0.12)] ring-1 ring-emerald-950/5">
                            <div class="relative h-full w-full" @if ($galeri->fotos->count() > 1) data-gallery-carousel @endif>
                                @foreach ($galeri->fotos as $foto)
                                    <button
                                        type="button"
                                        @class([
                                            'gallery-photo-trigger absolute inset-0 block h-full w-full overflow-hidden focus:outline-none focus-visible:z-10 focus-visible:ring-4 focus-visible:ring-inset focus-visible:ring-emerald-400',
                                            'hidden' => ! $loop->first,
                                        ])
                                        data-photo-src="{{ asset('storage/'.ltrim($foto->path_file, '/')) }}"
                                        data-photo-alt="Foto {{ $galeri->judul }} {{ $loop->iteration }}"
                                        data-photo-caption="{{ $galeri->judul }}"
                                        data-gallery-id="{{ $galeri->id }}"
                                        data-photo-index="{{ $loop->index }}"
                                        aria-label="Perbesar foto {{ $galeri->judul }} {{ $loop->iteration }}"
                                        @if (! $loop->first) aria-hidden="true" tabindex="-1" @endif
                                    >
                                        <img
                                            src="{{ asset('storage/'.ltrim($foto->path_file, '/')) }}"
                                            alt=""
                                            @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif
                                            class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.02]"
                                        >
                                    </button>
                                @endforeach
                            </div>
                            <figcaption class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#10233d]/95 via-[#10233d]/55 to-transparent px-5 pb-5 pt-16 text-white">
                                <span class="mb-2 inline-flex rounded-full bg-emerald-400/20 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.12em] text-emerald-100">Kegiatan Bongki</span>
                                <h2 class="text-base font-extrabold leading-6">{{ $galeri->judul }}</h2>
                                @if ($galeri->deskripsi)
                                    <p class="mt-1.5 line-clamp-2 text-xs leading-5 text-white/85">{{ $galeri->deskripsi }}</p>
                                @endif
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
                <div class="mt-6">{{ $galeris->links() }}</div>
                <div id="gallery-photo-lightbox" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-950/90 p-4 backdrop-blur-sm sm:p-8" role="dialog" aria-modal="true" aria-labelledby="gallery-photo-caption">
                    <button type="button" id="gallery-photo-close" class="absolute right-4 top-4 inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/10 bg-white/10 text-white shadow-md backdrop-blur-sm transition-all duration-300 hover:border-red-300/30 hover:bg-red-500/15 hover:text-red-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-300" aria-label="Tutup foto">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
                    </button>
                    <button type="button" id="gallery-photo-previous" class="absolute left-3 top-1/2 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-slate-700/80 text-white shadow-lg transition hover:bg-slate-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-white sm:left-6" aria-label="Foto sebelumnya">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                    </button>
                    <figure class="flex max-h-full w-full max-w-5xl flex-col items-center gap-3 px-12 sm:px-16">
                        <div id="gallery-photo-viewport" class="flex h-[68vh] w-full items-center justify-center overflow-hidden sm:h-[72vh]" aria-label="Area pratinjau foto">
                            <img id="gallery-photo-lightbox-image" src="" alt="" draggable="false" class="max-h-full max-w-full select-none rounded-lg object-contain shadow-2xl transition-transform duration-150 ease-out">
                        </div>
                        <figcaption id="gallery-photo-caption" class="max-w-4xl text-center text-base font-medium leading-6 text-white sm:text-lg"></figcaption>
                        <div class="flex items-center gap-3">
                            <div class="flex items-center gap-1 rounded-full bg-slate-700/80 p-1 shadow-lg" aria-label="Kontrol zoom foto">
                                <button type="button" id="gallery-photo-zoom-out" class="inline-flex h-9 w-9 items-center justify-center rounded-full text-white transition hover:bg-white/15 focus:outline-none focus-visible:ring-2 focus-visible:ring-white" aria-label="Perkecil foto" title="Perkecil foto">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M8 11h6M16 16l5 5"/></svg>
                                </button>
                                <button type="button" id="gallery-photo-zoom-reset" class="min-w-12 rounded-full px-2 py-2 text-xs font-semibold text-white transition hover:bg-white/15 focus:outline-none focus-visible:ring-2 focus-visible:ring-white" aria-label="Atur ulang zoom" title="Atur ulang zoom">100%</button>
                                <button type="button" id="gallery-photo-zoom-in" class="inline-flex h-9 w-9 items-center justify-center rounded-full text-white transition hover:bg-white/15 focus:outline-none focus-visible:ring-2 focus-visible:ring-white" aria-label="Perbesar foto" title="Perbesar foto">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M11 8v6M8 11h6M16 16l5 5"/></svg>
                                </button>
                            </div>
                            <p id="gallery-photo-counter" class="text-sm font-medium text-slate-300" aria-live="polite"></p>
                        </div>
                    </figure>
                    <button type="button" id="gallery-photo-next" class="absolute right-3 top-1/2 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-slate-700/80 text-white shadow-lg transition hover:bg-slate-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-white sm:right-6" aria-label="Foto berikutnya">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                    </button>
                </div>
                <script>
                    (() => {
                        const lightbox = document.getElementById('gallery-photo-lightbox');
                        const lightboxImage = document.getElementById('gallery-photo-lightbox-image');
                        const photoViewport = document.getElementById('gallery-photo-viewport');
                        const caption = document.getElementById('gallery-photo-caption');
                        const counter = document.getElementById('gallery-photo-counter');
                        const closeButton = document.getElementById('gallery-photo-close');
                        const previousButton = document.getElementById('gallery-photo-previous');
                        const nextButton = document.getElementById('gallery-photo-next');
                        const zoomOutButton = document.getElementById('gallery-photo-zoom-out');
                        const zoomResetButton = document.getElementById('gallery-photo-zoom-reset');
                        const zoomInButton = document.getElementById('gallery-photo-zoom-in');
                        let lastFocusedElement = null;
                        let previousBodyOverflow = '';
                        let activePhotos = [];
                        let activePhotoIndex = 0;
                        let zoom = 1;
                        let offsetX = 0;
                        let offsetY = 0;
                        let dragStart = null;

                        if (!lightbox || !lightboxImage || !photoViewport || !caption || !counter || !closeButton || !previousButton || !nextButton || !zoomOutButton || !zoomResetButton || !zoomInButton) return;

                        document.body.appendChild(lightbox);

                        const applyZoom = () => {
                            lightboxImage.style.transform = `translate(${offsetX}px, ${offsetY}px) scale(${zoom})`;
                            lightboxImage.style.cursor = zoom > 1 ? (dragStart ? 'grabbing' : 'grab') : 'default';
                            zoomResetButton.textContent = `${Math.round(zoom * 100)}%`;
                            zoomOutButton.disabled = zoom <= 1;
                            zoomInButton.disabled = zoom >= 3;
                            zoomOutButton.classList.toggle('opacity-40', zoom <= 1);
                            zoomInButton.classList.toggle('opacity-40', zoom >= 3);
                        };

                        const setZoom = (value) => {
                            zoom = Math.min(3, Math.max(1, value));
                            if (zoom === 1) {
                                offsetX = 0;
                                offsetY = 0;
                            }
                            applyZoom();
                        };

                        const resetZoom = () => {
                            zoom = 1;
                            offsetX = 0;
                            offsetY = 0;
                            dragStart = null;
                            applyZoom();
                        };

                        const showPhoto = (index) => {
                            if (activePhotos.length === 0) return;
                            activePhotoIndex = (index + activePhotos.length) % activePhotos.length;
                            resetZoom();
                            const photo = activePhotos[activePhotoIndex];
                            lightboxImage.src = photo.dataset.photoSrc ?? '';
                            lightboxImage.alt = photo.dataset.photoAlt ?? '';
                            caption.textContent = photo.dataset.photoCaption ?? '';
                            counter.textContent = `${activePhotoIndex + 1} / ${activePhotos.length}`;
                            const hasMultiplePhotos = activePhotos.length > 1;
                            previousButton.classList.toggle('hidden', !hasMultiplePhotos);
                            nextButton.classList.toggle('hidden', !hasMultiplePhotos);
                        };

                        const closeLightbox = () => {
                            lightbox.classList.add('hidden');
                            lightbox.classList.remove('flex');
                            lightboxImage.src = '';
                            lightboxImage.alt = '';
                            caption.textContent = '';
                            counter.textContent = '';
                            document.body.style.overflow = previousBodyOverflow;
                            lastFocusedElement?.focus();
                            lastFocusedElement = null;
                            activePhotos = [];
                            resetZoom();
                        };

                        document.querySelectorAll('.gallery-photo-trigger').forEach((trigger) => {
                            trigger.addEventListener('click', () => {
                                lastFocusedElement = trigger;
                                previousBodyOverflow = document.body.style.overflow;
                                const galleryId = trigger.dataset.galleryId;
                                activePhotos = Array.from(document.querySelectorAll('.gallery-photo-trigger'))
                                    .filter((photo) => photo.dataset.galleryId === galleryId);
                                showPhoto(Number(trigger.dataset.photoIndex ?? 0));
                                document.body.style.overflow = 'hidden';
                                lightbox.classList.remove('hidden');
                                lightbox.classList.add('flex');
                                closeButton.focus();
                            });
                        });

                        closeButton.addEventListener('click', closeLightbox);
                        previousButton.addEventListener('click', () => showPhoto(activePhotoIndex - 1));
                        nextButton.addEventListener('click', () => showPhoto(activePhotoIndex + 1));
                        zoomInButton.addEventListener('click', () => setZoom(zoom + 0.25));
                        zoomOutButton.addEventListener('click', () => setZoom(zoom - 0.25));
                        zoomResetButton.addEventListener('click', resetZoom);
                        photoViewport.addEventListener('wheel', (event) => {
                            event.preventDefault();
                            setZoom(zoom + (event.deltaY < 0 ? 0.2 : -0.2));
                        }, { passive: false });
                        photoViewport.addEventListener('pointerdown', (event) => {
                            if (zoom <= 1) return;
                            dragStart = { x: event.clientX - offsetX, y: event.clientY - offsetY };
                            photoViewport.setPointerCapture(event.pointerId);
                            applyZoom();
                        });
                        photoViewport.addEventListener('pointermove', (event) => {
                            if (!dragStart) return;
                            offsetX = event.clientX - dragStart.x;
                            offsetY = event.clientY - dragStart.y;
                            applyZoom();
                        });
                        const stopDragging = () => {
                            dragStart = null;
                            applyZoom();
                        };
                        photoViewport.addEventListener('pointerup', stopDragging);
                        photoViewport.addEventListener('pointercancel', stopDragging);
                        lightbox.addEventListener('click', (event) => {
                            if (event.target === lightbox) closeLightbox();
                        });
                        document.addEventListener('keydown', (event) => {
                            if (lightbox.classList.contains('hidden')) return;
                            if (event.key === 'Escape') closeLightbox();
                            if (event.key === 'ArrowLeft') showPhoto(activePhotoIndex - 1);
                            if (event.key === 'ArrowRight') showPhoto(activePhotoIndex + 1);
                            if (event.key === '+' || event.key === '=') setZoom(zoom + 0.25);
                            if (event.key === '-' || event.key === '_') setZoom(zoom - 0.25);
                            if (event.key === '0') resetZoom();
                        });
                        applyZoom();
                    })();
                </script>
                <script>
                    (() => {
                        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

                        document.querySelectorAll('[data-gallery-carousel]').forEach((carousel) => {
                            const photos = Array.from(carousel.querySelectorAll('.gallery-photo-trigger'));
                            if (photos.length < 2) return;
                            let activeIndex = 0;

                            window.setInterval(() => {
                                if (document.hidden || carousel.contains(document.activeElement)) return;
                                photos[activeIndex].classList.add('hidden');
                                photos[activeIndex].setAttribute('aria-hidden', 'true');
                                photos[activeIndex].tabIndex = -1;
                                activeIndex = (activeIndex + 1) % photos.length;
                                photos[activeIndex].classList.remove('hidden');
                                photos[activeIndex].removeAttribute('aria-hidden');
                                photos[activeIndex].removeAttribute('tabindex');
                            }, 5000);
                        });
                    })();
                </script>
            @else
                <div class="rounded-[2rem] border border-emerald-100 bg-white/80 px-6 py-16 text-center shadow-[0_24px_70px_rgba(23,54,93,0.08)]">
                    <svg class="mx-auto h-10 w-10 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9" r="1.5"/><path d="m21 15-5-5L5 20"/></svg>
                    <h2 class="mt-3 text-base font-bold text-[#17365d]">Galeri Belum Tersedia</h2>
                    <p class="mt-1 text-sm text-slate-500">Dokumentasi kegiatan akan ditampilkan setelah dipublikasikan.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
