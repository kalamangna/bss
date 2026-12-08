@extends('layouts.admin')

@section('title', 'Detail Pengaduan')

@section('content')
    <style>
        body.complaint-layout main .lapor-admin-field {
            min-height: 2.75rem;
            padding: 0.65rem 0.75rem;
            border: 1px solid #dbe4ef !important;
            border-bottom: 3px solid #cbd5e1 !important;
            background: linear-gradient(145deg, #fff 0%, #f8fafc 100%) !important;
            box-shadow: inset 0 1px 2px rgb(15 23 42 / 4%), 0 2px 0 rgb(255 255 255 / 90%), 0 5px 9px rgb(15 23 42 / 10%) !important;
            transition: transform 180ms ease, border-color 180ms ease, box-shadow 180ms ease, background 180ms ease;
        }

        body.complaint-layout main .lapor-admin-field:hover {
            border-bottom-color: #b7c5d5 !important;
            box-shadow: inset 0 1px 2px rgb(15 23 42 / 4%), 0 2px 0 rgb(255 255 255 / 90%), 0 7px 12px rgb(15 23 42 / 12%) !important;
            transform: translateY(-1px);
        }

        body.complaint-layout main .lapor-admin-field:focus {
            border-color: #86b8a5 !important;
            border-bottom-color: #5b9b7c !important;
            background: linear-gradient(145deg, #fff 0%, #fcfcfb 100%) !important;
            box-shadow: inset 0 1px 2px rgb(15 23 42 / 3%), 0 2px 0 rgb(255 255 255 / 90%), 0 7px 12px rgb(15 23 42 / 12%), 0 0 0 3px rgb(16 185 129 / 12%) !important;
            outline: none;
            transform: translateY(-1px);
        }

        body.complaint-layout main .admin-glass-page section.lapor-handling-card {
            border-color: #e2e8f0 !important;
            background-color: rgba(255, 252, 247, 0.72) !important;
            box-shadow: 0 1px 3px rgb(15 23 42 / 8%) !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
        }

        body.complaint-layout main .lapor-handling-card form {
            border: 0 !important;
            border-radius: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
        }

        body.complaint-layout main .lapor-detail-page {
            overflow: visible !important;
        }

        body.complaint-layout main button.proof-photo-trigger,
        body.complaint-layout main button.proof-photo-trigger:hover,
        body.complaint-layout main button.proof-photo-trigger:focus-visible {
            border: 1px solid #e2e8f0 !important;
            background: #fff !important;
            padding: 0.25rem !important;
        }
    </style>
    @php
        $statusLabels = ['MENUNGGU' => 'Menunggu', 'DIPROSES' => 'Diproses', 'SELESAI' => 'Selesai', 'DITOLAK' => 'Ditolak'];
        $statusClasses = ['MENUNGGU' => 'bg-amber-100 text-amber-800', 'DIPROSES' => 'bg-blue-100 text-blue-800', 'SELESAI' => 'bg-emerald-100 text-emerald-800', 'DITOLAK' => 'bg-rose-100 text-rose-800'];
        $latestPublicNote = $report->histories->first(fn ($history) => $history->user_id !== null && filled($history->catatan_publik));
        $canManage = auth()->user()?->role?->hasPermission('complaints.manage') ?? false;
        $informationRows = [
            ['Kode Laporan', $report->kode_laporan ?? 'Tidak tersedia'],
            ['Nama Pelapor', $report->nama_pelapor],
            ['NIK Pelapor', $report->nik_pelapor],
            ['No. WhatsApp', $report->nomor_telepon],
            ['Alamat', $report->alamat_pelapor],
            ['Catatan Petugas', $latestPublicNote?->catatan_publik],
            ['Kategori', $report->kategori],
            ['Lokasi Kejadian', $report->lokasi],
            ['Tanggal Laporan', $report->created_at->locale('id')->translatedFormat('d F Y H:i').' WITA'],
        ];
    @endphp

    <div class="admin-glass-page lapor-detail-page">
        <header class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-xl font-black text-[#17365d]">Detail Pengaduan</h1>
                <p class="mt-1 text-xs text-slate-500">Informasi lengkap laporan masyarakat.</p>
            </div>
            <a href="{{ route('lapor-bongki-admin.index') }}" class="inline-flex w-fit items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">
                <span aria-hidden="true">←</span> Kembali
            </a>
        </header>

        <div class="grid items-stretch gap-4 lg:grid-cols-[minmax(0,2fr)_minmax(17rem,1fr)]">
            <div class="space-y-4">
                <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <h2 class="border-b border-slate-100 px-4 py-3 text-xs font-bold text-[#17365d]">Informasi Pengaduan</h2>
                    <dl class="divide-y divide-slate-100">
                        @foreach ($informationRows as [$label, $value])
                            <div class="grid grid-cols-[minmax(8rem,30%)_1fr] text-xs sm:grid-cols-[minmax(10rem,30%)_1fr]">
                                <dt class="bg-slate-50/70 px-3 py-2.5 font-semibold text-slate-600">{{ $label }}</dt>
                                <dd class="min-w-0 break-words px-3 py-2.5 text-slate-700">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>

                <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <h2 class="border-b border-slate-100 px-4 py-3 text-xs font-bold text-[#17365d]">Uraian Pengaduan</h2>
                    <p class="whitespace-pre-line px-4 py-4 text-xs leading-6 text-slate-700">{{ $report->uraian }}</p>
                </section>

                @if ($report->foto_path)
                    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                        <h2 class="border-b border-slate-100 px-4 py-3 text-xs font-bold text-[#17365d]">Foto Bukti</h2>
                        <div class="p-3">
                            <button
                                type="button"
                                class="proof-photo-trigger block w-full cursor-zoom-in rounded-lg border border-slate-200 bg-white p-1 focus:outline-none focus-visible:ring-4 focus-visible:ring-emerald-400"
                                data-photo-src="{{ route('lapor-bongki-admin.photo.preview', $report) }}"
                                data-photo-alt="Foto bukti pengaduan"
                                aria-label="Perbesar foto bukti pengaduan"
                            >
                                <img src="{{ route('lapor-bongki-admin.photo.preview', $report) }}" alt="" class="max-h-72 w-full rounded-lg border border-slate-200 object-cover">
                            </button>
                            <a href="{{ route('lapor-bongki-admin.photo', $report) }}" class="mt-2 inline-flex text-xs font-semibold text-sky-700 hover:underline">Unduh foto bukti</a>
                        </div>
                    </section>
                @endif

            </div>

            <aside class="space-y-4 lg:sticky lg:top-4 lg:self-start">
                <section class="lapor-handling-card overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <h2 class="border-b border-slate-100 px-4 py-3 text-xs font-bold text-[#17365d]">Penanganan</h2>
                    <div class="px-4 py-3">
                        <div class="flex items-center justify-between gap-3 text-xs">
                            <span class="font-semibold text-slate-600">Status Saat Ini</span>
                            <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold {{ $statusClasses[$report->status] ?? 'bg-slate-100 text-slate-700' }}">{{ $statusLabels[$report->status] ?? $report->status }}</span>
                        </div>

                        @if ($canManage)
                            <form action="{{ route('lapor-bongki-admin.update', $report) }}" method="POST" class="mt-4 space-y-3 border-t border-slate-100 pt-3">
                                @csrf
                                <label for="status" class="block text-[10px] font-bold uppercase tracking-wide text-slate-500">Perbarui status</label>
                                <select id="status" name="status" required class="lapor-admin-field w-full rounded-lg text-xs focus:ring-emerald-100">
                                    <option value="{{ $report->status }}" @selected(old('status', $report->status) === $report->status)>{{ $statusLabels[$report->status] ?? $report->status }} (saat ini)</option>
                                    @foreach ($nextStatuses as $status)
                                        <option value="{{ $status }}" @selected(old('status') === $status)>{{ $statusLabels[$status] ?? $status }}</option>
                                    @endforeach
                                </select>
                                @error('status')<p class="text-xs text-red-600">{{ $message }}</p>@enderror

                                <label for="catatan_publik" class="block text-[10px] font-bold uppercase tracking-wide text-slate-500">Perbarui Catatan Petugas</label>
                                <textarea id="catatan_publik" name="catatan_publik" rows="3" maxlength="2000" placeholder="Tambahkan catatan untuk pelapor..." class="lapor-admin-field w-full rounded-lg text-xs placeholder:text-slate-400 focus:ring-emerald-100">{{ old('catatan_publik') }}</textarea>
                                @error('catatan_publik')<p class="text-xs text-red-600">{{ $message }}</p>@enderror

                                <label for="catatan_internal" class="block text-[10px] font-bold uppercase tracking-wide text-slate-500">Catatan Internal <span class="normal-case font-normal">(hanya petugas)</span></label>
                                <textarea id="catatan_internal" name="catatan_internal" rows="3" maxlength="5000" placeholder="Catatan internal..." class="lapor-admin-field w-full rounded-lg text-xs placeholder:text-slate-400 focus:ring-emerald-100">{{ old('catatan_internal', $report->catatan_internal) }}</textarea>
                                @error('catatan_internal')<p class="text-xs text-red-600">{{ $message }}</p>@enderror

                                <button type="submit" class="inline-flex h-9 w-fit items-center justify-center gap-2 rounded-lg bg-emerald-600 px-6 text-xs font-bold text-white transition hover:bg-emerald-700">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M3 3.75A.75.75 0 0 1 3.75 3h8.69a.75.75 0 0 1 .53.22l3.81 3.81a.75.75 0 0 1 .22.53v8.69a.75.75 0 0 1-.75.75h-12a.75.75 0 0 1-.75-.75v-12.5ZM6 3.75v4h7v-4H6Zm0 12.5h8v-5H6v5Z"/></svg>
                                    Simpan
                                </button>
                                @if (in_array($report->status, ['SELESAI', 'DITOLAK'], true))
                                    <p class="text-[10px] leading-4 text-slate-500">Status final tidak dapat diubah kembali.</p>
                                @endif
                            </form>
                        @endif
                    </div>
                </section>

            </aside>
        </div>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <h2 class="border-b border-slate-100 px-4 py-3 text-xs font-bold text-[#17365d]">Riwayat Penanganan</h2>
            <ol class="divide-y divide-slate-100">
                @forelse ($report->histories as $history)
                    <li class="flex flex-col gap-1.5 px-4 py-3 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="text-xs font-bold text-slate-800">{{ $statusLabels[$history->status] ?? $history->status }}</p>
                            @if ($history->catatan_publik)
                                <p class="mt-1 whitespace-pre-line text-xs leading-5 text-slate-600">{{ $history->catatan_publik }}</p>
                            @endif
                            @if ($history->user)
                                <p class="mt-1 text-[10px] text-slate-400">Oleh {{ $history->user->name }}</p>
                            @endif
                        </div>
                        <time class="shrink-0 text-[10px] text-slate-400">{{ $history->created_at->locale('id')->translatedFormat('d M Y H:i') }} WITA</time>
                    </li>
                @empty
                    <li class="px-4 py-5 text-xs text-slate-500">Belum ada riwayat penanganan.</li>
                @endforelse
            </ol>
        </section>
    </div>

    @if ($report->foto_path)
        <div id="proof-photo-lightbox" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-950/90 p-4 backdrop-blur-sm sm:p-8" role="dialog" aria-modal="true" aria-label="Pratinjau foto bukti" tabindex="-1">
            <button type="button" id="proof-photo-close" class="absolute right-4 top-4 inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/20 bg-white/10 text-white shadow-md backdrop-blur-sm transition hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-white" aria-label="Tutup foto">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
            <img id="proof-photo-lightbox-image" src="" alt="" class="max-h-full max-w-full rounded-lg object-contain shadow-2xl">
        </div>
        <script>
            (() => {
                const lightbox = document.getElementById('proof-photo-lightbox');
                const lightboxImage = document.getElementById('proof-photo-lightbox-image');
                const closeButton = document.getElementById('proof-photo-close');
                const trigger = document.querySelector('.proof-photo-trigger');

                if (!lightbox || !lightboxImage || !closeButton || !trigger) return;

                document.body.appendChild(lightbox);

                let lastFocusedElement = null;
                let previousBodyOverflow = '';

                const closeLightbox = () => {
                    lightbox.classList.add('hidden');
                    lightbox.classList.remove('flex');
                    lightboxImage.src = '';
                    document.body.style.overflow = previousBodyOverflow;
                    lastFocusedElement?.focus();
                };

                trigger.addEventListener('click', () => {
                    lastFocusedElement = trigger;
                    previousBodyOverflow = document.body.style.overflow;
                    lightboxImage.src = trigger.dataset.photoSrc ?? '';
                    lightboxImage.alt = trigger.dataset.photoAlt ?? '';
                    lightbox.classList.remove('hidden');
                    lightbox.classList.add('flex');
                    document.body.style.overflow = 'hidden';
                    closeButton.focus();
                });

                closeButton.addEventListener('click', closeLightbox);
                lightbox.addEventListener('click', (event) => {
                    if (event.target === lightbox) closeLightbox();
                });
                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape' && !lightbox.classList.contains('hidden')) closeLightbox();
                });
            })();
        </script>
    @endif
@endsection
