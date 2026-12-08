@extends('layouts.admin')

@section('title', 'Detail Berita')
@section('page_heading', 'Detail Berita')
@section('content')
    <div class="admin-glass-page">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-emerald-700">Website Publik</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-[#17365d]">Detail Berita</h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.berita.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-emerald-50">Kembali</a>
            </div>
        </header>

        <article class="overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-sm ring-1 ring-emerald-950/5">
            @php($photos = $berita->fotos)
            @if ($photos->isEmpty() && $berita->gambar)
                @php($photos = collect([(object) ['path_file' => $berita->gambar]]))
            @endif
            <div class="grid grid-cols-1 items-start gap-2 bg-slate-50 p-3 sm:grid-cols-2 sm:gap-4 sm:p-5 lg:grid-cols-3">
                @foreach ($photos as $photo)
                    <button
                        type="button"
                        class="news-photo-trigger group block aspect-video w-full overflow-hidden rounded-lg !border-slate-200 !bg-slate-50 !p-1 shadow-sm focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-400"
                        data-photo-src="{{ asset('storage/'.ltrim($photo->path_file, '/')) }}"
                        data-photo-alt="Foto berita {{ $berita->judul }} {{ $loop->iteration }}"
                        data-photo-caption="{{ $berita->judul }}"
                        data-photo-index="{{ $loop->index }}"
                        aria-label="Perbesar foto berita {{ $berita->judul }} {{ $loop->iteration }}"
                    >
                        <img src="{{ asset('storage/'.ltrim($photo->path_file, '/')) }}" alt="" loading="lazy" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]">
                    </button>
                @endforeach
                @if ($photos->isEmpty())
                    <p class="col-span-full py-8 text-center text-sm text-slate-400">Tidak ada foto berita.</p>
                @endif
            </div>
            <div class="space-y-4 p-5 sm:p-7">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <h2 class="text-xl font-bold text-[#17365d]">{{ $berita->judul }}</h2>
                    <span @class([
                        'rounded-full px-2.5 py-1 text-xs font-bold',
                        'bg-emerald-100 text-emerald-800' => $berita->status === 'publish',
                        'bg-slate-100 text-slate-600' => $berita->status === 'draft',
                    ])>{{ $berita->status === 'publish' ? 'Publish' : 'Draft' }}</span>
                </div>
                <p class="text-xs text-slate-500">Tanggal publikasi: {{ $berita->tanggal_publish?->locale('id')->translatedFormat('d F Y') ?? 'Belum ditentukan' }}</p>
                <div class="space-y-2 text-justify text-sm leading-7 text-slate-700">
                    @foreach (preg_split('/\R\s*\R/u', trim($berita->isi)) as $paragraf)
                        <p class="whitespace-pre-line">{{ $paragraf }}</p>
                    @endforeach
                </div>
                <p class="border-t border-slate-100 pt-3 text-xs text-slate-400">Dibuat {{ $berita->created_at->locale('id')->translatedFormat('d F Y H:i') }}</p>
            </div>
        </article>
    </div>

    @if ($photos->isNotEmpty())
        <div id="news-photo-lightbox" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-950/90 p-4 backdrop-blur-sm sm:p-8" role="dialog" aria-modal="true" aria-labelledby="news-photo-caption">
            <button type="button" id="news-photo-close" class="absolute right-4 top-4 inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/10 bg-white/10 text-white shadow-md backdrop-blur-sm transition-all duration-300 hover:border-red-300/30 hover:bg-red-500/15 hover:text-red-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-300" aria-label="Tutup foto">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
            <button type="button" id="news-photo-previous" class="absolute left-3 top-1/2 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-slate-700/80 text-white shadow-lg transition hover:bg-slate-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-white sm:left-6" aria-label="Foto sebelumnya">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
            </button>
            <figure class="flex max-h-full w-full max-w-5xl flex-col items-center gap-3 px-12 sm:px-16">
                <div id="news-photo-viewport" class="flex h-[68vh] w-full items-center justify-center overflow-hidden sm:h-[72vh]" aria-label="Area pratinjau foto">
                    <img id="news-photo-lightbox-image" src="" alt="" draggable="false" class="max-h-full max-w-full select-none rounded-lg object-contain shadow-2xl transition-transform duration-150 ease-out">
                </div>
                <figcaption id="news-photo-caption" class="max-w-4xl text-center text-base font-medium leading-6 text-white sm:text-lg"></figcaption>
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-1 rounded-full bg-slate-700/80 p-1 shadow-lg" aria-label="Kontrol zoom foto">
                        <button type="button" id="news-photo-zoom-out" class="inline-flex h-9 w-9 items-center justify-center rounded-full text-white transition hover:bg-white/15 focus:outline-none focus-visible:ring-2 focus-visible:ring-white" aria-label="Perkecil foto" title="Perkecil foto">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M8 11h6M16 16l5 5"/></svg>
                        </button>
                        <button type="button" id="news-photo-zoom-reset" class="min-w-12 rounded-full px-2 py-2 text-xs font-semibold text-white transition hover:bg-white/15 focus:outline-none focus-visible:ring-2 focus-visible:ring-white" aria-label="Atur ulang zoom" title="Atur ulang zoom">100%</button>
                        <button type="button" id="news-photo-zoom-in" class="inline-flex h-9 w-9 items-center justify-center rounded-full text-white transition hover:bg-white/15 focus:outline-none focus-visible:ring-2 focus-visible:ring-white" aria-label="Perbesar foto" title="Perbesar foto">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M11 8v6M8 11h6M16 16l5 5"/></svg>
                        </button>
                    </div>
                    <p id="news-photo-counter" class="text-sm font-medium text-slate-300" aria-live="polite"></p>
                </div>
            </figure>
            <button type="button" id="news-photo-next" class="absolute right-3 top-1/2 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-slate-700/80 text-white shadow-lg transition hover:bg-slate-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-white sm:right-6" aria-label="Foto berikutnya">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
            </button>
        </div>
        <script>
            (() => {
                const lightbox = document.getElementById('news-photo-lightbox');
                const lightboxImage = document.getElementById('news-photo-lightbox-image');
                const photoViewport = document.getElementById('news-photo-viewport');
                const caption = document.getElementById('news-photo-caption');
                const counter = document.getElementById('news-photo-counter');
                const closeButton = document.getElementById('news-photo-close');
                const previousButton = document.getElementById('news-photo-previous');
                const nextButton = document.getElementById('news-photo-next');
                const zoomOutButton = document.getElementById('news-photo-zoom-out');
                const zoomResetButton = document.getElementById('news-photo-zoom-reset');
                const zoomInButton = document.getElementById('news-photo-zoom-in');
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

                document.querySelectorAll('.news-photo-trigger').forEach((trigger) => {
                    trigger.addEventListener('click', () => {
                        lastFocusedElement = trigger;
                        previousBodyOverflow = document.body.style.overflow;
                        activePhotos = Array.from(document.querySelectorAll('.news-photo-trigger'));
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
    @endif
@endsection
