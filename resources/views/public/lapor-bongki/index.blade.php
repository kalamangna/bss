@extends('layouts.public')

@section('title', 'Lapor Bongki')

@section('content')
    <style>
        .lapor-bongki-field {
            min-height: 2.75rem;
            padding: 0.65rem 0.75rem;
            border: 1px solid #dbe4ef;
            background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
            box-shadow: inset 0 1px 2px rgb(15 23 42 / 8%), 0 2px 3px rgb(15 23 42 / 10%);
            transition: border-color 180ms ease, box-shadow 180ms ease, background 180ms ease;
        }

        .lapor-bongki-field:focus {
            border-color: #86b8a5;
            background: linear-gradient(180deg, #fff 0%, #f8fafc 100%);
            box-shadow: inset 0 1px 2px rgb(15 23 42 / 6%), 0 2px 4px rgb(15 23 42 / 10%), 0 0 0 3px rgb(16 185 129 / 12%);
            outline: none;
        }

        .public-dark .lapor-bongki-field {
            border-color: #475569;
            background: linear-gradient(180deg, #1e293b 0%, #172235 100%);
            box-shadow: inset 0 1px 2px rgb(0 0 0 / 25%), 0 2px 3px rgb(0 0 0 / 20%);
            color: #e2e8f0;
        }

        .lapor-bongki-hero-image {
            border: 1px solid #fff;
            box-shadow: 0 3px 6px rgb(15 23 42 / 10%), 0 12px 22px rgb(15 23 42 / 14%), 0 28px 42px rgb(15 23 42 / 12%);
        }

        .public-dark .lapor-bongki-hero-image {
            border-color: #29384e;
            box-shadow: 0 4px 8px rgb(0 0 0 / 24%), 0 14px 26px rgb(0 0 0 / 30%), 0 30px 46px rgb(0 0 0 / 24%);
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

    .public-dark .public-site main a.service-action-button[class*="inline-flex"][class*="rounded"] {
        border-color: #2f7d5f !important;
        background-color: #123c35 !important;
        color: #a7f3d0 !important;
        box-shadow: 0 8px 18px rgba(16, 185, 129, .12) !important;
    }

    .public-dark .public-site main a.service-action-button[class*="inline-flex"][class*="rounded"]:hover,
    .public-dark .public-site main a.service-action-button[class*="inline-flex"][class*="rounded"]:focus-visible {
        border-color: #3b9b74 !important;
        background-color: rgb(0 159 114 / .28) !important;
        color: #d1fae5 !important;
    }

    .public-dark .public-site main .service-actions:has(.service-action-button:not(.service-action-button-primary):hover) .service-action-button-primary,
    .public-dark .public-site main .service-actions:has(.service-action-button:not(.service-action-button-primary):focus-visible) .service-action-button-primary {
        border-color: #2f7d5f !important;
        background-color: #123c35 !important;
        color: #a7f3d0 !important;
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

    .public-dark .public-site main a.service-info-card.service-skm-link[class*="inline-flex"][class*="rounded"],
    .public-dark .public-site main a.service-info-card.service-skm-link[class*="inline-flex"][class*="rounded"]:hover,
    .public-dark .public-site main a.service-info-card.service-skm-link[class*="inline-flex"][class*="rounded"]:focus-visible {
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
    <section class="bg-slate-50">
        <div class="mx-auto grid min-h-[30rem] max-w-7xl items-center gap-8 px-5 py-12 sm:px-8 sm:py-16 lg:grid-cols-2 lg:gap-12">
            <div class="text-center lg:text-left">
                <span class="public-title-eyebrow inline-flex rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-emerald-600 shadow-sm">Layanan Pengaduan</span>
                <h1 class="public-title mt-6 text-3xl font-black leading-tight text-[#17365d] sm:text-4xl lg:text-[2rem] xl:text-[2.5rem]">
                    <span class="block">Sampaikan Pengaduan,</span>
                    <span class="block">Keluhan, dan Aspirasi Anda</span>
                </h1>
                <p class="public-title-description mt-5 max-w-xl text-base leading-7 text-slate-600 sm:text-lg">
                    Pemerintah Kelurahan Bongki berkomitmen memberikan pelayanan yang cepat, transparan, dan responsif terhadap setiap pengaduan masyarakat.
                </p>
                <div class="service-actions mt-7 grid max-w-xl grid-cols-2 gap-3">
                    <a href="#kirim-pengaduan" class="service-action-button service-action-button-primary inline-flex min-h-13 items-center justify-center gap-2 rounded-xl border px-6 py-3 text-sm font-extrabold shadow-md transition hover:-translate-y-0.5">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"/></svg>
                        Formulir Pengaduan
                    </a>
                    <a href="{{ route('public.lapor-bongki.status') }}" class="service-action-button inline-flex min-h-13 items-center justify-center gap-2 rounded-xl border px-6 py-3 text-sm font-extrabold shadow-md transition hover:-translate-y-0.5">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                        Cek Status Pengaduan
                    </a>
                </div>
                <div class="mt-7 flex flex-wrap items-center justify-center gap-2.5 text-[11px] font-medium text-[#526d89] lg:justify-start">
                    <span class="service-info-card inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-2.5 text-[11px] font-medium text-slate-700 transition hover:-translate-y-0.5 hover:shadow-md">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-slate-100 text-slate-500" aria-hidden="true">
                            <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path d="M10 2a8 8 0 1 0 0 16 8 8 0 0 0 0-16Zm1 3v4.4l2.8 1.7-.8 1.3L9.5 10V5H11Z"/></svg>
                        </span>
                        <strong>08.00–16.00 WITA</strong>
                    </span>
                    <a href="https://wa.me/6285215585535" target="_blank" rel="noopener noreferrer" class="service-info-card service-skm-link inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-2.5 text-[11px] font-medium text-slate-700 transition hover:-translate-y-0.5 hover:shadow-md">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-50 text-emerald-600" aria-hidden="true">
                            <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path d="M10 2a7.8 7.8 0 0 0-6.7 11.8L2 18l4.3-1.1A8 8 0 1 0 10 2Zm0 1.5a6.3 6.3 0 0 1 0 12.6 6.2 6.2 0 0 1-3.2-.9l-.4-.2-2.5.7.7-2.4-.3-.5A6.3 6.3 0 0 1 10 3.5Zm-2.2 3c-.2 0-.4.1-.6.3-.2.2-.7.7-.7 1.6s.7 1.9.8 2c.1.2 1.4 2.2 3.4 3 .4.2.8.3 1 .3.4.1.8.1 1.1 0 .4-.1 1.2-.5 1.4-1 .2-.5.2-.9.1-1-.1-.1-.2-.2-.5-.3l-1.3-.6c-.2-.1-.4-.1-.5.1l-.6.7c-.1.2-.3.2-.5.1a5 5 0 0 1-2.5-2.2c-.2-.3.2-.4.5-.9.1-.1 0-.3 0-.4l-.6-1.3c-.1-.3-.3-.4-.5-.4Z"/></svg>
                        </span>
                        <strong>085 215 585 535</strong>
                    </a>
                    <a href="{{ route('public.skm') }}" class="service-info-card service-skm-link inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3.5 py-2.5 text-[11px] font-medium text-slate-700 transition hover:-translate-y-0.5 hover:shadow-md">
                        <span class="service-skm-star-icon flex h-5 w-5 items-center justify-center rounded-full bg-slate-100 text-slate-500" aria-hidden="true">
                            <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.8 12.3 7l5.7.5-4.3 3.8 1.3 5.6L10 14l-5 2.9 1.3-5.6L2 7.5 7.7 7 10 1.8Z"/></svg>
                        </span>
                        <strong>Survei Kepuasan Masyarakat</strong>
                    </a>
                </div>
            </div>
            <div class="flex items-center justify-center">
                <img
                    src="{{ asset('images/kirim-pengaduan-kelurahan-bongki.png') }}?v={{ filemtime(public_path('images/kirim-pengaduan-kelurahan-bongki.png')) }}"
                    alt="Ilustrasi warga menyampaikan pengaduan kepada petugas Kelurahan Bongki"
                    class="lapor-bongki-hero-image h-auto w-full max-w-[30rem] rounded-2xl object-contain"
                    width="1523"
                    height="1032"
                    fetchpriority="high"
                >
            </div>
        </div>
    </section>

    <section id="kategori-pengaduan" class="bg-white px-5 py-12 sm:px-8 sm:py-16">
        <div class="mx-auto max-w-7xl">
            <div class="public-section-heading mx-auto mb-9 max-w-2xl text-center">
                <span class="public-title-eyebrow inline-flex rounded-full bg-emerald-50 px-4 py-2 text-xs font-bold uppercase tracking-wider text-emerald-600">Kategori Laporan</span>
                <h2 class="public-title mt-3 text-3xl font-black text-[#17365d]">Jenis Pengaduan</h2>
            </div>
            @php
                $categoryCards = [
                    ['name' => 'Jalan Rusak', 'tone' => 'emerald', 'icon' => '<path d="M8 3 5 17M16 3l3 14M12 5v2m0 3v2m0 3v2"/><path d="M9 3h6"/>'],
                    ['name' => 'Lampu Jalan Mati', 'tone' => 'amber', 'icon' => '<path d="M9 17h6m-5 3h4m-2-17a6 6 0 0 0-3.5 10.9c.7.5 1.1 1.2 1.2 2.1h4.6c.1-.9.5-1.6 1.2-2.1A6 6 0 0 0 12 3Z"/>'],
                    ['name' => 'Sampah', 'tone' => 'rose', 'icon' => '<path d="M4 7h16M10 11v6m4-6v6M6 7l1 13h10l1-13M9 7V4h6v3"/>'],
                    ['name' => 'Drainase', 'tone' => 'sky', 'icon' => '<path d="M3 7c2 0 2-2 4-2s2 2 4 2 2-2 4-2 2 2 4 2 2-2 3-2M3 12c2 0 2-2 4-2s2 2 4 2 2-2 4-2 2 2 4 2 2-2 3-2M3 17c2 0 2-2 4-2s2 2 4 2 2-2 4-2 2 2 4 2 2-2 3-2"/>'],
                    ['name' => 'Fasilitas Umum', 'tone' => 'indigo', 'icon' => '<path d="M4 20V9l4-3v14m0-10h5v10m0-13 3-2 4 3v12h-7"/><path d="M10 13h1m-1 3h1m6-4h1m-1 3h1"/>'],
                    ['name' => 'Pelayanan', 'tone' => 'teal', 'icon' => '<path d="M4 13v-2a8 8 0 0 1 16 0v2"/><path d="M4 13h3v6H6a2 2 0 0 1-2-2v-4Zm16 0h-3v6h1a2 2 0 0 0 2-2v-4ZM10 20h4"/>'],
                    ['name' => 'Saran & Masukan', 'tone' => 'violet', 'icon' => '<path d="M4 5h16v11H9l-5 4V5Z"/><path d="M8 9h8m-8 4h5"/>'],
                    ['name' => 'Lainnya', 'tone' => 'slate', 'icon' => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 1 1 4.3 1.7c-1.1 1.1-1.8 1.5-1.8 3.3M12 17.5h.01"/>'],
                ];
                $categoryTones = [
                    'emerald' => 'bg-emerald-50 text-emerald-600',
                    'amber' => 'bg-amber-50 text-amber-600',
                    'rose' => 'bg-rose-50 text-rose-600',
                    'sky' => 'bg-sky-50 text-sky-600',
                    'indigo' => 'bg-indigo-50 text-indigo-600',
                    'teal' => 'bg-teal-50 text-teal-600',
                    'violet' => 'bg-violet-50 text-violet-600',
                    'slate' => 'bg-slate-100 text-slate-600',
                ];
            @endphp
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($categoryCards as $category)
                    <a href="#kirim-pengaduan" data-complaint-category="{{ $category['name'] }}" class="group flex min-h-40 flex-col items-center justify-center rounded-2xl border border-slate-200 bg-white px-5 py-6 text-center transition hover:-translate-y-1 hover:border-emerald-200 hover:shadow-md focus:outline-none focus:ring-4 focus:ring-emerald-600/15">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl {{ $categoryTones[$category['tone']] }}" aria-hidden="true">
                            <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $category['icon'] !!}</svg>
                        </span>
                        <span class="mt-3 text-sm font-bold text-[#17365d]">{{ $category['name'] }}</span>
                        <span class="mt-1 text-xs text-slate-500">Pilih kategori</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-slate-50 px-5 py-12 sm:px-8 sm:py-16">
        <div class="mx-auto max-w-7xl">
            <div class="public-section-heading mx-auto mb-9 max-w-2xl text-center">
                <span class="public-title-eyebrow inline-flex rounded-full bg-emerald-50 px-4 py-2 text-xs font-bold uppercase tracking-wider text-emerald-600">Tata Cara</span>
                <h2 class="public-title mt-3 text-3xl font-black text-[#17365d]">Cara Menyampaikan Pengaduan</h2>
            </div>
            @php
                $steps = [
                    ['Persiapan Data', 'Siapkan identitas diri, rincian keluhan, dan detail lokasi kejadian.', '<path d="M8 4h8v2h3v14H5V6h3V4Z"/><path d="M9 4h6v4H9zM8 12h8m-8 4h8"/>', 'sky'],
                    ['Uraikan Kronologi', 'Tuliskan kronologi kejadian secara singkat, padat, jelas, dan faktual.', '<path d="M14 4h6v6M20 4l-9 9"/><path d="M17 13v6H4V6h6"/>', 'amber'],
                    ['Sertakan Bukti', 'Lampirkan foto pendukung untuk memperkuat laporan kejadian.', '<path d="M4 7h3l2-2h6l2 2h3v12H4V7Z"/><circle cx="12" cy="13" r="3"/>', 'indigo'],
                    ['Kirim & Pantau', 'Kirim laporan dan simpan kode pengaduan untuk memantau status.', '<path d="m22 2-7 20-4-9-9-4 20-7ZM22 2 11 13"/>', 'emerald'],
                ];
                $stepTones = [
                    'sky' => ['badge' => 'bg-sky-100 text-sky-700', 'icon' => 'bg-sky-50 text-sky-600'],
                    'amber' => ['badge' => 'bg-amber-100 text-amber-700', 'icon' => 'bg-amber-50 text-amber-600'],
                    'indigo' => ['badge' => 'bg-indigo-100 text-indigo-700', 'icon' => 'bg-indigo-50 text-indigo-600'],
                    'emerald' => ['badge' => 'bg-emerald-100 text-emerald-700', 'icon' => 'bg-emerald-50 text-emerald-600'],
                ];
            @endphp
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($steps as $index => [$title, $description, $icon, $tone])
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <span class="inline-flex h-7 min-w-7 items-center justify-center rounded-lg px-2 text-xs font-black {{ $stepTones[$tone]['badge'] }}">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Langkah {{ $index + 1 }}</span>
                        </div>
                        <span class="mx-auto mt-4 flex h-12 w-12 items-center justify-center rounded-2xl {{ $stepTones[$tone]['icon'] }}" aria-hidden="true">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">{!! $icon !!}</svg>
                        </span>
                        <h3 class="mt-4 text-center text-base font-bold text-[#17365d]">{{ $title }}</h3>
                        <p class="mt-2 text-center text-sm leading-6 text-slate-500">{{ $description }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="kirim-pengaduan" class="scroll-mt-24 bg-white px-5 py-12 sm:px-8 sm:py-16">
        <div class="mx-auto max-w-4xl">
            <div class="public-section-heading mx-auto mb-8 max-w-2xl text-center">
                <span class="public-title-eyebrow inline-flex rounded-full bg-emerald-50 px-4 py-2 text-xs font-bold uppercase tracking-wider text-emerald-600">Formulir Online</span>
                <h2 class="public-title mt-3 text-3xl font-black text-[#17365d]">Formulir Pengaduan</h2>
                <p class="public-title-description mt-2 text-sm text-slate-500">Lengkapi informasi berikut agar laporan dapat ditindaklanjuti.</p>
            </div>
            <form action="{{ route('public.lapor-bongki.store') }}" method="POST" enctype="multipart/form-data" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-md sm:p-8">
                @csrf
                <div class="grid gap-x-5 gap-y-4 md:grid-cols-6">
                    <div class="md:col-span-2">
                        <label for="nama_pelapor" class="mb-1.5 block text-xs font-semibold text-[#17365d]">Nama Lengkap <span class="text-rose-600">*</span></label>
                        <input id="nama_pelapor" name="nama_pelapor" value="{{ old('nama_pelapor') }}" maxlength="150" required autocomplete="name" placeholder="Contoh: Andi Baso" class="lapor-bongki-field w-full rounded-lg text-sm" />
                        @error('nama_pelapor')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="nik_pelapor" class="mb-1.5 block text-xs font-semibold text-[#17365d]">NIK Pelapor <span class="text-rose-600">*</span></label>
                        <input id="nik_pelapor" name="nik_pelapor" value="{{ old('nik_pelapor') }}" inputmode="numeric" pattern="[0-9]{16}" maxlength="16" minlength="16" required autocomplete="off" placeholder="Contoh: 730601xxxxxxxxxx" class="lapor-bongki-field w-full rounded-lg text-sm" aria-describedby="nik-help" />
                        <p id="nik-help" class="sr-only">Masukkan NIK yang terdiri dari 16 digit angka.</p>
                        @error('nik_pelapor')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="nomor_telepon" class="mb-1.5 block text-xs font-semibold text-[#17365d]">Nomor Telepon <span class="text-rose-600">*</span></label>
                        <input id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon') }}" maxlength="30" required autocomplete="tel" placeholder="Contoh: 081234567890" class="lapor-bongki-field w-full rounded-lg text-sm" />
                        @error('nomor_telepon')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-6">
                        <label for="alamat_pelapor" class="mb-1.5 block text-xs font-semibold text-[#17365d]">Alamat Lengkap <span class="text-rose-600">*</span></label>
                        <textarea id="alamat_pelapor" name="alamat_pelapor" rows="2" maxlength="1000" required autocomplete="street-address" placeholder="Contoh: Jl. Bhayangkara No. 12, Lingkungan Paruntu, Kel. Bongki" class="lapor-bongki-field w-full rounded-lg text-sm">{{ old('alamat_pelapor') }}</textarea>
                        @error('alamat_pelapor')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-3">
                        <label for="kategori" class="mb-1.5 block text-xs font-semibold text-[#17365d]">Kategori Pengaduan <span class="text-rose-600">*</span></label>
                        <select id="kategori" name="kategori" required class="lapor-bongki-field w-full rounded-lg text-sm">
                            <option value="">Pilih kategori...</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" @selected(old('kategori') === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                        @error('kategori')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-3">
                        <label for="lokasi" class="mb-1.5 block text-xs font-semibold text-[#17365d]">Lokasi Kejadian <span class="text-rose-600">*</span></label>
                        <input id="lokasi" name="lokasi" value="{{ old('lokasi') }}" maxlength="255" required placeholder="Contoh: Jl. Jenderal Sudirman, dekat sekolah" class="lapor-bongki-field w-full rounded-lg text-sm" />
                        @error('lokasi')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-6">
                        <label for="uraian" class="mb-1.5 block text-xs font-semibold text-[#17365d]">Uraian Pengaduan <span class="text-rose-600">*</span></label>
                        <textarea id="uraian" name="uraian" rows="4" maxlength="5000" required placeholder="Contoh: Saluran drainase di depan sekolah tersumbat sampah sehingga meluap ke jalan saat hujan..." class="lapor-bongki-field w-full rounded-lg text-sm">{{ old('uraian') }}</textarea>
                        @error('uraian')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="md:col-span-6">
                        <label for="foto" class="mb-1.5 block text-xs font-semibold text-[#17365d]">Foto Bukti <span class="font-normal text-slate-500">(Opsional)</span></label>
                        <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" class="lapor-bongki-field w-full rounded-lg text-sm file:mr-3 file:rounded-md file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:text-xs file:font-bold file:text-emerald-700" />
                        <p class="mt-1 text-xs text-slate-500">JPG, PNG, atau WEBP, maksimal 2 MB. Foto disimpan secara privat.</p>
                        @error('foto')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="mt-5 border-t border-slate-100 pt-5 text-center">
                    <button type="submit" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-3 text-sm font-bold text-white shadow-md transition hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-600/20">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4 20-7ZM22 2 11 13"/></svg>
                        Kirim Pengaduan Sekarang
                    </button>
                </div>
            </form>
        </div>
    </section>
    <script>
        document.querySelectorAll('[data-complaint-category]').forEach((categoryLink) => {
            categoryLink.addEventListener('click', () => {
                const categorySelect = document.getElementById('kategori');
                if (categorySelect) categorySelect.value = categoryLink.dataset.complaintCategory;
            });
        });
    </script>
@endsection
