@extends('layouts.public')

@section('title', 'Layanan Kelurahan Bongki')

@section('content')
    <section class="bg-slate-50">
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-5 py-12 sm:px-8 sm:py-16 lg:grid-cols-2 lg:gap-16 lg:py-20">
            <div>
                <p class="public-title-eyebrow inline-flex items-center rounded-full border border-slate-200 bg-white px-3.5 py-1.5 text-[10px] font-extrabold uppercase tracking-[0.12em] text-emerald-700 shadow-sm">
                    SISTEM PELAYANAN
                </p>
                <h1 class="public-title mt-6 text-4xl font-black leading-tight tracking-tight text-[#17365d] sm:text-5xl lg:text-6xl">
                    Kelurahan <span class="text-emerald-600">Bongki</span>
                </h1>
                <p class="public-title-description mt-5 max-w-xl text-base leading-7 text-slate-600 sm:text-lg sm:leading-8">
                    Selamat datang di Portal Layanan Administrasi Persuratan Bongki Smart Service Kelurahan Bongki. Kami berkomitmen menghadirkan pelayanan publik berbasis digital yang memudahkan masyarakat dalam memperoleh informasi, mengakses layanan administrasi persuratan, serta memantau setiap proses permohonan secara real-time.
                </p>
                <div class="service-actions mt-7 grid max-w-xl grid-cols-2 gap-3">
                    <a href="#layanan" data-show-service-list aria-controls="layanan" aria-expanded="false" class="service-action-button service-action-button-primary inline-flex min-h-13 items-center justify-center gap-2 rounded-xl border px-6 py-3 text-sm font-extrabold shadow-md transition hover:-translate-y-0.5">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="m2.7 9.2 13.9-6.3c.8-.3 1.6.5 1.2 1.3l-6.2 13.9c-.4.9-1.7.8-1.9-.2l-1.2-5.1-5.1-1.2c-1-.2-1.1-1.5-.2-1.9Zm6.7 2.1 1.3 1.3 4.2-7.8-7.8 4.2 1.3 1.3 4.1-2.1-2.1 4.1Z"/></svg>
                        Ajukan Permohonan
                    </a>
                    <a href="{{ route('public.layanan.status') }}" data-open-status-modal class="service-action-button inline-flex min-h-13 items-center justify-center gap-2 rounded-xl border px-6 py-3 text-sm font-extrabold shadow-md transition hover:-translate-y-0.5">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="8.5" cy="8.5" r="5.5"/><path d="m12.5 12.5 4 4"/></svg>
                        Cek Status Permohonan
                    </a>
                </div>
                <div class="mt-7 flex flex-wrap items-center justify-center gap-2.5 text-[11px] font-medium text-[#526d89]">
                    <span class="service-info-card service-info-link inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-2.5 text-[11px] font-medium text-slate-700 transition hover:-translate-y-0.5 hover:shadow-md">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-slate-100 text-slate-500" aria-hidden="true">
                            <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path d="M10 2a8 8 0 1 0 0 16 8 8 0 0 0 0-16Zm1 3v4.4l2.8 1.7-.8 1.3L9.5 10V5H11Z"/></svg>
                        </span>
                        <strong>08.00–16.00 WITA</strong>
                    </span>
                    <a href="https://wa.me/6281343543235" target="_blank" rel="noopener noreferrer" class="service-info-card service-skm-link inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-2.5 text-[11px] font-medium text-slate-700 transition hover:-translate-y-0.5 hover:shadow-md">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-50 text-emerald-600" aria-hidden="true">
                            <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path d="M10 2a7.8 7.8 0 0 0-6.7 11.8L2 18l4.3-1.1A8 8 0 1 0 10 2Zm0 1.5a6.3 6.3 0 0 1 0 12.6 6.2 6.2 0 0 1-3.2-.9l-.4-.2-2.5.7.7-2.4-.3-.5A6.3 6.3 0 0 1 10 3.5Zm-2.2 3c-.2 0-.4.1-.6.3-.2.2-.7.7-.7 1.6s.7 1.9.8 2c.1.2 1.4 2.2 3.4 3 .4.2.8.3 1 .3.4.1.8.1 1.1 0 .4-.1 1.2-.5 1.4-1 .2-.5.2-.9.1-1-.1-.1-.2-.2-.5-.3l-1.3-.6c-.2-.1-.4-.1-.5.1l-.6.7c-.1.2-.3.2-.5.1a5 5 0 0 1-2.5-2.2c-.2-.3.2-.4.5-.9.1-.1 0-.3 0-.4l-.6-1.3c-.1-.3-.3-.4-.5-.4Z"/></svg>
                        </span>
                        <strong>081 343 543 235</strong>
                    </a>
                    <a href="{{ route('public.skm') }}" class="service-info-card service-skm-link inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-2.5 text-[11px] font-medium text-slate-700 transition hover:-translate-y-0.5 hover:shadow-md">
                        <span class="service-skm-star-icon flex h-5 w-5 items-center justify-center rounded-full bg-slate-100 text-slate-500" aria-hidden="true">
                            <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.8 12.3 7l5.7.5-4.3 3.8 1.3 5.6L10 14l-5 2.9 1.3-5.6L2 7.5 7.7 7 10 1.8Z"/></svg>
                        </span>
                        <strong>Survei Kepuasan Masyarakat</strong>
                    </a>
                </div>
            </div>
            <figure class="relative mx-auto w-full max-w-2xl">
                <div class="absolute -inset-2 rounded-2xl bg-emerald-100/70 blur-xl" aria-hidden="true"></div>
                <img src="{{ asset('images/kantor-kelurahan-bongki.png') }}" alt="Kantor Kelurahan Bongki" class="relative aspect-[4/3] w-full rounded-2xl border border-white object-cover shadow-lg">
            </figure>
        </div>
    </section>

    <div id="service-list-container" hidden>
        @include('public.services')
    </div>
    @include('public.layanan.status-modal')

    <style>
        .public-site main a.service-apply-button[class*="inline-flex"][class*="rounded"],
        .public-dark .public-site main a.service-apply-button[class*="inline-flex"][class*="rounded"] {
            border-color: #009f72 !important;
            background-color: #009f72 !important;
            color: #fff !important;
        }

        .public-site main a.service-apply-button[class*="inline-flex"][class*="rounded"]:hover,
        .public-site main a.service-apply-button[class*="inline-flex"][class*="rounded"]:focus-visible,
        .public-dark .public-site main a.service-apply-button[class*="inline-flex"][class*="rounded"]:hover,
        .public-dark .public-site main a.service-apply-button[class*="inline-flex"][class*="rounded"]:focus-visible {
            border-color: #00855f !important;
            background-color: #00855f !important;
            color: #fff !important;
        }

        .public-site main a.service-skm-link[class*="inline-flex"][class*="rounded"],
        .public-dark .public-site main a.service-skm-link[class*="inline-flex"][class*="rounded"] {
            border-color: #d1fae5 !important;
            background-color: #fff !important;
            color: #047857 !important;
            box-shadow: 0 1px 2px rgb(15 23 42 / .08) !important;
        }

        .public-site main a.service-skm-link[class*="inline-flex"][class*="rounded"]:hover,
        .public-site main a.service-skm-link[class*="inline-flex"][class*="rounded"]:focus-visible,
        .public-dark .public-site main a.service-skm-link[class*="inline-flex"][class*="rounded"]:hover,
        .public-dark .public-site main a.service-skm-link[class*="inline-flex"][class*="rounded"]:focus-visible {
            border-color: #009f72 !important;
            background-color: #009f72 !important;
            color: #fff !important;
            box-shadow: 0 5px 13px rgba(0, 159, 114, .2) !important;
        }

        .public-site main a.service-skm-link:hover span,
        .public-site main a.service-skm-link:focus-visible span,
        .public-dark .public-site main a.service-skm-link:hover span,
        .public-dark .public-site main a.service-skm-link:focus-visible span {
            background-color: rgb(255 255 255 / .2) !important;
            color: #fff !important;
        }

        .public-site main .service-info-card {
            border-color: #e2e8f0 !important;
            background-color: #fff !important;
            color: #334155 !important;
            transition: background-color .18s ease, border-color .18s ease, color .18s ease, box-shadow .18s ease, transform .18s ease;
        }

        .public-site main .service-info-card:hover,
        .public-site main .service-info-card:focus-visible {
            transform: translateY(-2px);
            border-color: #cbd5e1 !important;
            background-color: #f8fafc !important;
            color: #334155 !important;
            box-shadow: 0 4px 10px rgba(15, 23, 42, .08);
        }

        .public-site main a.service-action-button[class*="inline-flex"][class*="rounded"],
        .public-dark .public-site main a.service-action-button[class*="inline-flex"][class*="rounded"] {
            border-color: #d1fae5 !important;
            background-color: #fff !important;
            color: #047857 !important;
            border-radius: .75rem !important;
            box-shadow: 0 1px 2px rgb(15 23 42 / .12) !important;
        }

        .public-site main a.service-action-button-primary[class*="inline-flex"][class*="rounded"],
        .public-dark .public-site main a.service-action-button-primary[class*="inline-flex"][class*="rounded"] {
            border-color: #009f72 !important;
            background-color: #009f72 !important;
            color: #fff !important;
        }

        .public-site main a.service-action-button[class*="inline-flex"][class*="rounded"]:hover,
        .public-site main a.service-action-button[class*="inline-flex"][class*="rounded"]:focus-visible,
        .public-dark .public-site main a.service-action-button[class*="inline-flex"][class*="rounded"]:hover,
        .public-dark .public-site main a.service-action-button[class*="inline-flex"][class*="rounded"]:focus-visible {
            border-color: #00855f !important;
            background-color: #009f72 !important;
            color: #fff !important;
        }

        .public-site main a.service-action-button-primary[class*="inline-flex"][class*="rounded"]:hover,
        .public-site main a.service-action-button-primary[class*="inline-flex"][class*="rounded"]:focus-visible,
        .public-dark .public-site main a.service-action-button-primary[class*="inline-flex"][class*="rounded"]:hover,
        .public-dark .public-site main a.service-action-button-primary[class*="inline-flex"][class*="rounded"]:focus-visible {
            border-color: #00855f !important;
            background-color: #00855f !important;
            color: #fff !important;
        }

        .public-site main .service-actions:has(.service-action-button:not(.service-action-button-primary):hover) .service-action-button-primary,
        .public-site main .service-actions:has(.service-action-button:not(.service-action-button-primary):focus-visible) .service-action-button-primary,
        .public-dark .public-site main .service-actions:has(.service-action-button:not(.service-action-button-primary):hover) .service-action-button-primary,
        .public-dark .public-site main .service-actions:has(.service-action-button:not(.service-action-button-primary):focus-visible) .service-action-button-primary {
            border-color: #d1fae5 !important;
            background-color: #fff !important;
            color: #047857 !important;
        }

        .public-dark .public-site main a.service-apply-button[class*="inline-flex"][class*="rounded"],
        .public-dark .public-site main a.service-action-button[class*="inline-flex"][class*="rounded"],
        .public-dark .public-site main a.service-skm-link[class*="inline-flex"][class*="rounded"],
        .public-dark .public-site main .service-info-card {
            border-color: #2f7d5f !important;
            background-color: #123c35 !important;
            color: #a7f3d0 !important;
            box-shadow: 0 8px 18px rgba(16, 185, 129, .12) !important;
        }

        .public-dark .public-site main a.service-apply-button[class*="inline-flex"][class*="rounded"]:hover,
        .public-dark .public-site main a.service-apply-button[class*="inline-flex"][class*="rounded"]:focus-visible,
        .public-dark .public-site main a.service-action-button[class*="inline-flex"][class*="rounded"]:hover,
        .public-dark .public-site main a.service-action-button[class*="inline-flex"][class*="rounded"]:focus-visible,
        .public-dark .public-site main a.service-skm-link[class*="inline-flex"][class*="rounded"]:hover,
        .public-dark .public-site main a.service-skm-link[class*="inline-flex"][class*="rounded"]:focus-visible,
        .public-dark .public-site main .service-info-card:hover,
        .public-dark .public-site main .service-info-card:focus-visible {
            border-color: #3b9b74 !important;
            background-color: rgb(0 159 114 / .28) !important;
            color: #d1fae5 !important;
        }

        .public-dark .public-site main a.service-skm-link:hover span,
        .public-dark .public-site main a.service-skm-link:focus-visible span,
        .public-dark .public-site main .service-info-card:hover [aria-hidden="true"],
        .public-dark .public-site main .service-info-card:focus-visible [aria-hidden="true"] {
            background-color: rgb(167 243 208 / .16) !important;
            color: #d1fae5 !important;
        }

        .public-dark .public-site main .service-actions:has(.service-action-button:not(.service-action-button-primary):hover) .service-action-button-primary,
        .public-dark .public-site main .service-actions:has(.service-action-button:not(.service-action-button-primary):focus-visible) .service-action-button-primary {
            border-color: #2f7d5f !important;
            background-color: #123c35 !important;
            color: #a7f3d0 !important;
        }

        .public-dark .public-site main a.service-apply-button[class*="inline-flex"][class*="rounded"]:hover,
        .public-dark .public-site main a.service-apply-button[class*="inline-flex"][class*="rounded"]:focus-visible,
        .public-dark .public-site main a.service-action-button[class*="inline-flex"][class*="rounded"]:hover,
        .public-dark .public-site main a.service-action-button[class*="inline-flex"][class*="rounded"]:focus-visible,
        .public-dark .public-site main a.service-skm-link[class*="inline-flex"][class*="rounded"]:hover,
        .public-dark .public-site main a.service-skm-link[class*="inline-flex"][class*="rounded"]:focus-visible,
        .public-dark .public-site main .service-info-card:hover,
        .public-dark .public-site main .service-info-card:focus-visible {
            background-color: rgb(0 159 114 / .28) !important;
        }

        .public-site main .service-info-card {
            border-color: #dbe3ec !important;
            background-color: #fff !important;
            color: #475569 !important;
            box-shadow: 0 3px 0 #dbe3ec, 0 6px 12px rgb(15 23 42 / .08) !important;
            font-weight: 600 !important;
            transition: transform .18s ease, box-shadow .18s ease, background-color .18s ease, border-color .18s ease, color .18s ease;
        }

        .public-site main .service-info-card:hover,
        .public-site main .service-info-card:focus-visible {
            transform: translateY(-3px);
            border-color: #cbd5e1 !important;
            background-color: #f8fafc !important;
            color: #475569 !important;
            box-shadow: 0 4px 0 #cbd5e1, 0 12px 18px rgb(15 23 42 / .12) !important;
        }

        .public-site main .service-info-card:active {
            transform: translateY(1px);
            box-shadow: 0 1px 0 #cbd5e1, 0 3px 6px rgb(15 23 42 / .1) !important;
        }

        .public-site main a.service-info-card.service-skm-link[class*="inline-flex"][class*="rounded"],
        .public-site main a.service-info-card.service-skm-link[class*="inline-flex"][class*="rounded"]:hover,
        .public-site main a.service-info-card.service-skm-link[class*="inline-flex"][class*="rounded"]:focus-visible {
            border-color: #dbe3ec !important;
            background-color: #fff !important;
            color: #475569 !important;
            box-shadow: 0 3px 0 #dbe3ec, 0 6px 12px rgb(15 23 42 / .08) !important;
        }

        .public-site main a.service-info-card.service-skm-link[class*="inline-flex"][class*="rounded"]:hover,
        .public-site main a.service-info-card.service-skm-link[class*="inline-flex"][class*="rounded"]:focus-visible {
            border-color: #cbd5e1 !important;
            background-color: #f8fafc !important;
            box-shadow: 0 4px 0 #cbd5e1, 0 12px 18px rgb(15 23 42 / .12) !important;
        }

        .public-dark .public-site main .service-info-card {
            border-color: #334155 !important;
            background-color: #162235 !important;
            color: #e2e8f0 !important;
            box-shadow: 0 3px 0 #0b1220, 0 7px 14px rgb(0 0 0 / .24) !important;
        }

        .public-dark .public-site main .service-info-card:hover,
        .public-dark .public-site main .service-info-card:focus-visible {
            border-color: #475569 !important;
            background-color: #1e293b !important;
            color: #f8fafc !important;
            box-shadow: 0 4px 0 #0b1220, 0 12px 18px rgb(0 0 0 / .3) !important;
        }

        .public-dark .public-site main a.service-info-card.service-skm-link[class*="inline-flex"][class*="rounded"],
        .public-dark .public-site main a.service-info-card.service-skm-link[class*="inline-flex"][class*="rounded"]:hover,
        .public-dark .public-site main a.service-info-card.service-skm-link[class*="inline-flex"][class*="rounded"]:focus-visible {
            border-color: #334155 !important;
            background-color: #162235 !important;
            color: #e2e8f0 !important;
            box-shadow: 0 3px 0 #0b1220, 0 7px 14px rgb(0 0 0 / .24) !important;
        }

        .public-dark .public-site main a.service-info-card.service-skm-link[class*="inline-flex"][class*="rounded"]:hover,
        .public-dark .public-site main a.service-info-card.service-skm-link[class*="inline-flex"][class*="rounded"]:focus-visible {
            border-color: #475569 !important;
            background-color: #1e293b !important;
            color: #f8fafc !important;
            box-shadow: 0 4px 0 #0b1220, 0 12px 18px rgb(0 0 0 / .3) !important;
        }

        .public-site main .service-info-card:hover [aria-hidden="true"],
        .public-site main .service-info-card:focus-visible [aria-hidden="true"] {
            background-color: #e2e8f0 !important;
            color: #475569 !important;
        }

        .public-dark .public-site main .service-info-card:hover [aria-hidden="true"],
        .public-dark .public-site main .service-info-card:focus-visible [aria-hidden="true"] {
            background-color: #334155 !important;
            color: #e2e8f0 !important;
        }

        .public-site main .service-info-card .service-skm-star-icon,
        .public-site main .service-info-card:hover .service-skm-star-icon,
        .public-site main .service-info-card:focus-visible .service-skm-star-icon {
            background-color: #fff3c4 !important;
            color: #f0ad00 !important;
        }

        .public-dark .public-site main .service-info-card .service-skm-star-icon,
        .public-dark .public-site main .service-info-card:hover .service-skm-star-icon,
        .public-dark .public-site main .service-info-card:focus-visible .service-skm-star-icon {
            background-color: rgb(245 179 1 / .18) !important;
            color: #ffd43b !important;
        }
    </style>

    <script>
        (() => {
            const trigger = document.querySelector('[data-show-service-list]');
            const serviceList = document.getElementById('service-list-container');

            if (!trigger || !serviceList) return;

            trigger.addEventListener('click', (event) => {
                event.preventDefault();
                serviceList.hidden = false;
                trigger.setAttribute('aria-expanded', 'true');
                document.getElementById('layanan')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        })();
    </script>
@endsection
