<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Bongki Smart Service, sistem pengelolaan data Kelurahan Bongki, Kecamatan Sinjai Utara, Kabupaten Sinjai.">
    <meta name="theme-color" content="#ffffff">
    <title>@yield('title', 'BSS Bongki') | Bongki Smart Service</title>
    <script>
        if (localStorage.getItem('bss-public-theme') === 'dark') {
            document.documentElement.classList.add('public-dark');
        }
    </script>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        html { scroll-behavior: smooth; scroll-padding-top: 5.5rem; }
        #public-preloader {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            opacity: 1;
            visibility: visible;
            transition: opacity .5s ease, visibility .5s ease;
        }
        #public-preloader.is-hidden { opacity: 0; visibility: hidden; }
        .public-dark #public-preloader { background: #0b1220; }
        .public-dark .public-loader-spinner { border-color: #164e3b; border-top-color: #34d399; }
        .public-dark .public-loader-label { color: #e2e8f0; }
        .public-loader-content { display: flex; flex-direction: column; align-items: center; gap: .75rem; }
        .public-loader-spinner {
            width: 2.5rem;
            height: 2.5rem;
            border: 3px solid #d1fae5;
            border-top-color: #009f72;
            border-radius: 50%;
            animation: public-loader-spin .8s linear infinite;
        }
        .public-loader-label { color: #17365d; font-size: .75rem; font-weight: 500; }
        @keyframes public-loader-spin { to { transform: rotate(360deg); } }
        @media (prefers-reduced-motion: reduce) {
            #public-preloader { transition-duration: .01ms; }
            .public-loader-spinner { animation-duration: 1.8s; }
        }
        .public-site {
            --public-page: #fff;
            --public-surface: #fff;
            --public-card: #fff;
            --public-soft: #f8faf9;
            --public-text: #17365d;
            --public-muted: #64748b;
            --public-border: #e2e8f0;
            background-color: var(--public-page);
            color: var(--public-text);
        }
        .public-dark .public-site {
            --public-page: #0b1220;
            --public-surface: #0f1b2d;
            --public-card: #111c2e;
            --public-soft: #152238;
            --public-text: #e2e8f0;
            --public-muted: #a6b4c7;
            --public-border: #29384e;
        }
        .public-site > header,
        .public-site > footer { border-color: var(--public-border); background-color: var(--public-surface); }
        .public-site header { box-shadow: 0 4px 18px rgb(15 23 42 / 0.04); }
        .public-site #public-mobile-menu { background-color: var(--public-surface); }
        .public-site .public-nav-link { color: var(--public-muted); }
        .public-site .public-nav-link:hover,
        .public-site .public-nav-link:focus-visible { color: #059669; }
        .public-site footer p:first-child { color: var(--public-text); }
        .public-site .public-title-eyebrow {
            display: inline-flex !important;
            align-items: center !important;
            border: 0 !important;
            border-radius: 9999px !important;
            background: #f3f8f6 !important;
            padding: .25rem .75rem !important;
            color: #047857 !important;
            font-size: .625rem !important;
            font-weight: 800 !important;
            letter-spacing: .14em !important;
            line-height: 1.25rem !important;
            text-transform: uppercase !important;
        }
        .public-site .public-title {
            margin-top: .75rem !important;
            color: #17365d;
            font-size: 1.875rem;
            font-weight: 900;
            letter-spacing: -.025em;
            line-height: 1.2;
        }
        .public-site .public-title-description {
            margin-top: .75rem !important;
            color: #475569;
            font-size: 1rem;
            line-height: 1.625;
        }
        .public-site .public-section-heading { margin-bottom: 2rem; }
        .public-dark .public-site { color-scheme: dark; }
        .public-dark .public-site main .public-title-eyebrow {
            background: #142a27 !important;
            color: #a7f3d0 !important;
        }
        .public-dark .public-site .public-title { color: #e2e8f0; }
        .public-dark .public-site .public-title-description { color: #a6b4c7; }
        .public-dark .public-site .public-nav-link:hover,
        .public-dark .public-site .public-nav-link:focus-visible { color: #6ee7b7; }
        .public-dark .public-site .public-nav-link[aria-current="page"],
        .public-dark .public-site .public-nav-link[aria-current="page"]:hover,
        .public-dark .public-site .public-nav-link[aria-current="page"]:focus-visible {
            background-color: #123c35;
            color: #a7f3d0;
        }
        .public-dark .public-site #public-mobile-menu { border-color: var(--public-border); }
        .public-dark .public-site #public-menu-toggle,
        .public-dark .public-site #public-theme-toggle { border-color: var(--public-border); color: #cbd5e1; }
        .public-dark .public-site #public-menu-toggle:hover,
        .public-dark .public-site #public-theme-toggle:hover { background-color: #1e293b; color: #a7f3d0; }
        .public-dark .public-site header [class~="text-[#17365d]"] { color: #e2e8f0; }
        .public-dark .public-site header [class~="text-slate-500"],
        .public-dark .public-site footer [class~="text-slate-500"] { color: #a6b4c7; }
        .public-dark .public-site header .bg-slate-200 { background-color: #334155; }
        .public-dark .public-site main .bg-white,
        .public-dark .public-site main .bg-white\/90,
        .public-dark .public-site main .bg-white\/80,
        .public-dark .public-site main .bg-slate-50\/80,
        .public-dark .public-site main .bg-\[\#f8faf9\] {
            border-color: var(--public-border);
            background-color: var(--public-card);
        }
        .public-dark .public-site main [class~="bg-slate-50"],
        .public-dark .public-site main [class~="bg-slate-50/70"],
        .public-dark .public-site main [class~="bg-slate-100"],
        .public-dark .public-site main [class~="bg-blue-50"],
        .public-dark .public-site main [class~="bg-emerald-50"],
        .public-dark .public-site main [class~="bg-violet-50"],
        .public-dark .public-site main [class~="bg-orange-50"],
        .public-dark .public-site main [class~="bg-amber-50"],
        .public-dark .public-site main [class~="bg-[#edf2f7]"],
        .public-dark .public-site main [class~="bg-[#f1eaff]"],
        .public-dark .public-site main [class~="bg-[#e5f2ff]"],
        .public-dark .public-site main [class~="bg-[#dff8f0]"],
        .public-dark .public-site main [class~="bg-[#fff0d9]"],
        .public-dark .public-site main [class~="bg-[#fce7f3]"],
        .public-dark .public-site main [class~="bg-[#f3e8ff]"] {
            border-color: var(--public-border);
            background-color: var(--public-soft);
        }
        .public-dark .public-site main .border-slate-100,
        .public-dark .public-site main .border-slate-200,
        .public-dark .public-site main .border-emerald-950\/10,
        .public-dark .public-site main [class~="border-[#dfe7ef]"],
        .public-dark .public-site main [class~="border-emerald-200"],
        .public-dark .public-site main [class~="border-emerald-500"],
        .public-dark .public-site main [class~="border-amber-200"] {
            border-color: var(--public-border);
        }
        .public-dark .public-site main .text-\[\#17365d\],
        .public-dark .public-site main [class~="text-[#526d89]"],
        .public-dark .public-site main [class~="text-[#7a8fa7]"],
        .public-dark .public-site main [class~="text-[#607891]"],
        .public-dark .public-site main .text-slate-800,
        .public-dark .public-site main .text-slate-700 {
            color: #e2e8f0;
        }
        .public-dark .public-site main .text-slate-600,
        .public-dark .public-site main .text-slate-500,
        .public-dark .public-site main [class~="text-slate-400"] {
            color: #a6b4c7;
        }
        .public-dark .public-site main .bg-emerald-50 {
            background-color: #10372f;
        }
        .public-dark .public-site main [class~="text-emerald-700"],
        .public-dark .public-site main [class~="text-emerald-600"],
        .public-dark .public-site main [class~="text-emerald-800"] { color: #6ee7b7; }
        .public-dark .public-site main [class~="text-blue-700"] { color: #93c5fd; }
        .public-dark .public-site main [class~="text-violet-600"] { color: #c4b5fd; }
        .public-dark .public-site main [class~="text-orange-700"],
        .public-dark .public-site main [class~="text-orange-600"] { color: #fdba74; }
        .public-dark .public-site main #struktur-organisasi [class~="text-orange-700"] { color: #f8fafc; }
        .public-dark .public-site main [class~="text-amber-800"] { color: #fcd34d; }
        .public-dark .public-site main [class~="text-[#00a36c]"],
        .public-dark .public-site main [class~="text-[#078f83]"] { color: #6ee7b7; }
        .public-dark .public-site main [class~="text-[#2563eb]"] { color: #93c5fd; }
        .public-dark .public-site main [class~="text-[#7c3aed]"],
        .public-dark .public-site main [class~="text-[#8b5bd1]"] { color: #c4b5fd; }
        .public-dark .public-site main [class~="text-[#d97706]"] { color: #fdba74; }
        .public-dark .public-site main [class~="text-[#db2777]"] { color: #f9a8d4; }
        .public-dark .public-site main .text-emerald-900,
        .public-dark .public-site main .text-emerald-800 {
            color: #a7f3d0;
        }
        .public-dark .public-site main [class~="bg-[#17365d]"] { background-color: #152238; }
        .public-dark .public-site main .public-stat-tooltip { color: #fff; }
        .public-dark .public-site main .public-stat-bar:is(:hover, :focus-visible, [aria-pressed="true"]),
        .public-dark .public-site main .public-stat-legend:is(:hover, :focus-visible, [aria-pressed="true"]),
        .public-dark .public-site main [data-territory-row]:is(:hover, :focus-visible, [aria-pressed="true"]),
        .public-dark .public-site main [data-territory-kind]:is(:hover, :focus-visible, [aria-pressed="true"]) {
            background-color: #1e293b !important;
        }
        .public-dark .public-site main .news-latest-link:is(:hover, :focus-visible) {
            background-color: #1e293b;
        }
        .public-dark .public-site main .news-latest-link:is(:hover, :focus-visible) .news-latest-title {
            color: #6ee7b7;
        }
        .public-dark .public-site main .public-stat-bar:is(:hover, :focus-visible, [aria-pressed="true"]) [class~="text-[#526d89]"],
        .public-dark .public-site main .public-stat-legend:is(:hover, :focus-visible, [aria-pressed="true"]) [class~="text-[#526d89]"],
        .public-dark .public-site main [data-territory-row]:is(:hover, :focus-visible, [aria-pressed="true"]),
        .public-dark .public-site main [data-territory-kind]:is(:hover, :focus-visible, [aria-pressed="true"]) {
            color: #e2e8f0 !important;
        }
        .public-dark .public-site main section.border-y,
        .public-dark .public-site main section.border-b {
            border-color: var(--public-border);
        }
        .public-stat-tooltip {
            position: absolute;
            z-index: 10;
            min-width: max-content;
            border-radius: 0.5rem;
            background: #008dca;
            padding: 0.5rem 0.7rem;
            color: #fff;
            font-size: 0.7rem;
            font-weight: 700;
            line-height: 1.25;
            pointer-events: none;
            box-shadow: 0 8px 18px rgb(15 23 42 / 0.18);
            transform: translate(-50%, -100%);
        }
        .public-stat-donut {
            position: relative;
            display: grid;
            width: 8rem;
            min-width: 8rem;
            height: 8rem;
            flex: 0 0 8rem;
            aspect-ratio: 1 / 1;
            place-items: center;
            border-radius: 50%;
            transition: transform 180ms ease, filter 180ms ease;
        }
        .public-stat-donut:hover,
        .public-stat-donut:focus-visible {
            transform: scale(1.03);
            filter: brightness(1.04) drop-shadow(0 3px 4px rgb(15 23 42 / 0.24));
            outline: 2px solid #00a36c;
            outline-offset: 4px;
        }
        .public-stat-donut__chart {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            overflow: visible;
            pointer-events: none;
        }
        .public-stat-donut__slice {
            transition: transform 180ms ease, opacity 180ms ease;
            transform-box: view-box;
            transform-origin: 64px 64px;
        }
        .public-stat-donut__slice.is-selected {
            filter: drop-shadow(0 2px 3px rgb(15 23 42 / 0.25));
        }
        .public-stat-donut__center {
            position: relative;
            z-index: 1;
            display: flex;
            width: 5.75rem;
            min-width: 5.75rem;
            height: 5.75rem;
            flex: 0 0 5.75rem;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }
        .public-stat-bar .public-stat-tooltip {
            right: 0.25rem;
            bottom: calc(100% - 0.1rem);
            left: auto;
            transform: none;
        }
        .public-dark .public-stat-tooltip { background: #0284c7; }

        .public-site main button:not(.public-stat-bar):not(.public-stat-legend):not([data-territory-row]):not([data-territory-kind]),
        .public-site main a[class*="inline-flex"][class*="rounded"],
        .public-site main a[class*="inline-block"][class*="rounded"][class*="px-"],
        .public-site main a[class*="w-full"][class*="rounded"][class*="px-"],
        .public-site main a[class*="primary-action"],
        .public-site main a[class*="secondary-action"] {
            border-color: #a85b32 !important;
            background-color: #a85b32 !important;
            color: #ffffff !important;
            box-shadow: 0 5px 13px rgba(112, 59, 31, 0.18) !important;
        }

        .public-site main button:not(.public-stat-bar):not(.public-stat-legend):not([data-territory-row]):not([data-territory-kind]):hover,
        .public-site main button:not(.public-stat-bar):not(.public-stat-legend):not([data-territory-row]):not([data-territory-kind]):focus-visible,
        .public-site main a[class*="inline-flex"][class*="rounded"]:hover,
        .public-site main a[class*="inline-flex"][class*="rounded"]:focus-visible,
        .public-site main a[class*="inline-block"][class*="rounded"][class*="px-"]:hover,
        .public-site main a[class*="inline-block"][class*="rounded"][class*="px-"]:focus-visible,
        .public-site main a[class*="w-full"][class*="rounded"][class*="px-"]:hover,
        .public-site main a[class*="w-full"][class*="rounded"][class*="px-"]:focus-visible,
        .public-site main a[class*="primary-action"]:hover,
        .public-site main a[class*="secondary-action"]:hover {
            border-color: #914a29 !important;
            background-color: #914a29 !important;
            color: #ffffff !important;
        }

        .public-dark .public-site main button,
        .public-dark .public-site main a[class*="inline-flex"][class*="rounded"],
        .public-dark .public-site main a[class*="inline-block"][class*="rounded"][class*="px-"],
        .public-dark .public-site main a[class*="w-full"][class*="rounded"][class*="px-"],
        .public-dark .public-site main a[class*="primary-action"],
        .public-dark .public-site main a[class*="secondary-action"] {
            border-color: #2f7d5f !important;
            background-color: #123c35 !important;
            color: #a7f3d0 !important;
            box-shadow: 0 5px 13px rgba(16, 185, 129, 0.12) !important;
        }

        .public-dark .public-site main button:hover,
        .public-dark .public-site main button:focus-visible,
        .public-dark .public-site main a[class*="inline-flex"][class*="rounded"]:hover,
        .public-dark .public-site main a[class*="inline-flex"][class*="rounded"]:focus-visible,
        .public-dark .public-site main a[class*="inline-block"][class*="rounded"][class*="px-"]:hover,
        .public-dark .public-site main a[class*="inline-block"][class*="rounded"][class*="px-"]:focus-visible,
        .public-dark .public-site main a[class*="w-full"][class*="rounded"][class*="px-"]:hover,
        .public-dark .public-site main a[class*="w-full"][class*="rounded"][class*="px-"]:focus-visible,
        .public-dark .public-site main a[class*="primary-action"]:hover,
        .public-dark .public-site main a[class*="secondary-action"]:hover {
            border-color: #3b9b74 !important;
            background-color: #1d5b4b !important;
            color: #d1fae5 !important;
        }

        .public-site main a.news-share-whatsapp[class*="inline-flex"][class*="rounded"],
        .public-dark .public-site main a.news-share-whatsapp[class*="inline-flex"][class*="rounded"] {
            border-color: #25d366 !important;
            background: #25d366 !important;
            color: #ffffff !important;
        }

        .public-site main button.news-share-instagram:not(.public-stat-bar):not(.public-stat-legend):not([data-territory-row]):not([data-territory-kind]),
        .public-dark .public-site main button.news-share-instagram:not(.public-stat-bar):not(.public-stat-legend):not([data-territory-row]):not([data-territory-kind]) {
            border-color: #d62976 !important;
            background: linear-gradient(135deg, #feda75, #fa7e1e 35%, #d62976 65%, #962fbf 85%, #4f5bd5) !important;
            color: #ffffff !important;
        }

        .public-site main a.news-share-facebook[class*="inline-flex"][class*="rounded"],
        .public-dark .public-site main a.news-share-facebook[class*="inline-flex"][class*="rounded"] {
            border-color: #1877f2 !important;
            background: #1877f2 !important;
            color: #ffffff !important;
        }

        .public-site main button.news-share-link:not(.public-stat-bar):not(.public-stat-legend):not([data-territory-row]):not([data-territory-kind]),
        .public-dark .public-site main button.news-share-link:not(.public-stat-bar):not(.public-stat-legend):not([data-territory-row]):not([data-territory-kind]) {
            border-color: #64748b !important;
            background: #64748b !important;
            color: #ffffff !important;
        }

        .public-site main a.news-share-whatsapp[class*="inline-flex"][class*="rounded"]:hover,
        .public-site main a.news-share-whatsapp[class*="inline-flex"][class*="rounded"]:focus-visible,
        .public-dark .public-site main a.news-share-whatsapp[class*="inline-flex"][class*="rounded"]:hover,
        .public-dark .public-site main a.news-share-whatsapp[class*="inline-flex"][class*="rounded"]:focus-visible {
            border-color: #1da851 !important;
            background: #1da851 !important;
        }

        .public-site main button.news-share-instagram:not(.public-stat-bar):not(.public-stat-legend):not([data-territory-row]):not([data-territory-kind]):hover,
        .public-site main button.news-share-instagram:not(.public-stat-bar):not(.public-stat-legend):not([data-territory-row]):not([data-territory-kind]):focus-visible,
        .public-dark .public-site main button.news-share-instagram:not(.public-stat-bar):not(.public-stat-legend):not([data-territory-row]):not([data-territory-kind]):hover,
        .public-dark .public-site main button.news-share-instagram:not(.public-stat-bar):not(.public-stat-legend):not([data-territory-row]):not([data-territory-kind]):focus-visible {
            border-color: #c13584 !important;
            background: linear-gradient(135deg, #feda75, #fa7e1e 35%, #d62976 65%, #962fbf 85%, #4f5bd5) !important;
        }

        .public-site main a.news-share-facebook[class*="inline-flex"][class*="rounded"]:hover,
        .public-site main a.news-share-facebook[class*="inline-flex"][class*="rounded"]:focus-visible,
        .public-dark .public-site main a.news-share-facebook[class*="inline-flex"][class*="rounded"]:hover,
        .public-dark .public-site main a.news-share-facebook[class*="inline-flex"][class*="rounded"]:focus-visible {
            border-color: #1264d8 !important;
            background: #1264d8 !important;
        }

        .public-site main button.news-share-link:not(.public-stat-bar):not(.public-stat-legend):not([data-territory-row]):not([data-territory-kind]):hover,
        .public-site main button.news-share-link:not(.public-stat-bar):not(.public-stat-legend):not([data-territory-row]):not([data-territory-kind]):focus-visible,
        .public-dark .public-site main button.news-share-link:not(.public-stat-bar):not(.public-stat-legend):not([data-territory-row]):not([data-territory-kind]):hover,
        .public-dark .public-site main button.news-share-link:not(.public-stat-bar):not(.public-stat-legend):not([data-territory-row]):not([data-territory-kind]):focus-visible {
            border-color: #475569 !important;
            background: #475569 !important;
        }

        .public-site main button:focus-visible,
        .public-site main a[class*="inline-flex"][class*="rounded"]:focus-visible,
        .public-site main a[class*="inline-block"][class*="rounded"][class*="px-"]:focus-visible,
        .public-site main a[class*="w-full"][class*="rounded"][class*="px-"]:focus-visible {
            outline: 3px solid rgba(168, 91, 50, 0.3);
            outline-offset: 2px;
        }

        .public-dark .public-site main button:focus-visible,
        .public-dark .public-site main a[class*="inline-flex"][class*="rounded"]:focus-visible,
        .public-dark .public-site main a[class*="inline-block"][class*="rounded"][class*="px-"]:focus-visible,
        .public-dark .public-site main a[class*="w-full"][class*="rounded"][class*="px-"]:focus-visible {
            outline-color: rgba(52, 211, 153, 0.38);
        }

        .public-site main button:disabled {
            cursor: not-allowed;
            opacity: 0.55;
        }

        .public-site main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        .public-site main select,
        .public-site main textarea {
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.78), inset 0 -2px 3px rgba(15, 23, 42, 0.06), 0 4px 8px rgba(15, 23, 42, 0.1) !important;
            transition: border-color 180ms ease, box-shadow 180ms ease, transform 180ms ease;
        }

        .public-site main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        .public-site main select:focus,
        .public-site main textarea:focus {
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.72), inset 0 -1px 2px rgba(15, 23, 42, 0.04), 0 0 0 3px rgba(5, 150, 105, 0.14), 0 7px 13px rgba(15, 23, 42, 0.14) !important;
            transform: translateY(-1px);
        }

        .public-dark .public-site main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        .public-dark .public-site main select,
        .public-dark .public-site main textarea {
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.07), inset 0 -2px 3px rgba(0, 0, 0, 0.22), 0 4px 9px rgba(0, 0, 0, 0.24) !important;
        }

        .public-dark .public-site main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        .public-dark .public-site main select:focus,
        .public-dark .public-site main textarea:focus {
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.06), 0 0 0 3px rgba(52, 211, 153, 0.2), 0 7px 14px rgba(0, 0, 0, 0.32) !important;
        }
    </style>
</head>
<body class="public-site min-h-screen bg-white font-sans text-[#17365d] antialiased">
    <div id="public-preloader" role="status" aria-live="polite" aria-label="Memuat BSS Bongki">
        <div class="public-loader-content">
            <span class="public-loader-spinner" aria-hidden="true"></span>
            <span class="public-loader-label">Memuat BSS Bongki...</span>
        </div>
    </div>
    <header class="sticky top-0 z-40 border-b border-emerald-950/10 bg-white/90 backdrop-blur">
        <nav class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-3 sm:px-8" aria-label="Navigasi utama">
            <a href="{{ route('public.home') }}" class="flex min-w-0 items-center gap-3" aria-label="BSS Bongki, beranda">
                <img src="{{ asset('images/logo-bss-bongki.png') }}" alt="" class="h-11 w-11 rounded-xl object-contain">
                <span class="min-w-0">
                    <span class="block truncate text-sm font-extrabold tracking-wide text-[#17365d]">BSS Bongki</span>
                    <span class="block truncate text-xs text-slate-500">Bongki Smart Service</span>
                </span>
            </a>
            <div class="hidden items-center gap-3 lg:flex xl:gap-5">
                <a href="{{ route('public.home') }}#beranda" class="public-nav-link whitespace-nowrap text-sm font-semibold transition">Beranda</a>
                <a href="{{ route('public.home') }}#profil" class="public-nav-link whitespace-nowrap text-sm font-semibold transition">Profil</a>
                <a href="{{ route('public.home') }}#struktur-organisasi" class="public-nav-link whitespace-nowrap text-sm font-semibold transition">Organisasi</a>
                <a href="{{ route('public.home') }}#statistik" class="public-nav-link whitespace-nowrap text-sm font-semibold transition">Statistik</a>
                <a href="{{ route('public.home') }}#peta-penduduk" class="public-nav-link whitespace-nowrap text-sm font-semibold transition">Peta Wilayah</a>
                <a href="{{ route('public.layanan.landing') }}" class="public-nav-link whitespace-nowrap text-sm font-semibold transition">Layanan</a>
                <a href="{{ route('public.berita.index') }}" @class(['public-nav-link whitespace-nowrap text-sm font-semibold transition', 'rounded-lg bg-emerald-50 px-2.5 py-2 text-emerald-800' => request()->routeIs('public.berita.*')]) @if (request()->routeIs('public.berita.*')) aria-current="page" @endif>Berita</a>
                <a href="{{ route('public.galeri') }}" @class(['public-nav-link whitespace-nowrap text-sm font-semibold transition', 'rounded-lg bg-emerald-50 px-2.5 py-2 text-emerald-800' => request()->routeIs('public.galeri')]) @if (request()->routeIs('public.galeri')) aria-current="page" @endif>Galeri</a>
                <a href="{{ route('public.lapor-bongki.index') }}" class="public-nav-link whitespace-nowrap text-sm font-semibold transition">Lapor Bongki</a>
                <a href="{{ route('public.home') }}#kontak" class="public-nav-link whitespace-nowrap text-sm font-semibold transition">Kontak</a>
            </div>
            <div class="flex shrink-0 items-center gap-2 sm:gap-4">
                <button type="button" id="public-theme-toggle" class="inline-flex h-9 w-9 items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100 hover:text-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-600" aria-label="Aktifkan mode gelap" title="Aktifkan mode gelap" aria-pressed="false">
                    <svg data-theme-icon="moon" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M16.8 12.3a6.8 6.8 0 0 1-9.1-9.1A6.9 6.9 0 1 0 16.8 12.3Z"/></svg>
                    <svg data-theme-icon="sun" class="hidden h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="10" cy="10" r="3.2" fill="currentColor"/><path d="M10 2v2M10 16v2M2 10h2M16 10h2M4.34 4.34l1.42 1.42M14.24 14.24l1.42 1.42M15.66 4.34l-1.42 1.42M5.76 14.24l-1.42 1.42" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                </button>
                <span class="hidden h-8 w-px bg-slate-200 sm:block" aria-hidden="true"></span>
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#009f72] px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#00855f] focus:outline-none focus:ring-4 focus:ring-emerald-700/20 sm:px-5">
                    <span aria-hidden="true">&rarr;</span> Masuk
                </a>
                <button type="button" id="public-menu-toggle" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-600 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-emerald-600 lg:hidden" aria-label="Buka navigasi" aria-expanded="false" aria-controls="public-mobile-menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </nav>
        <div id="public-mobile-menu" class="hidden border-t border-slate-200 bg-white px-5 py-3 lg:hidden">
            <nav class="mx-auto flex max-w-7xl flex-col" aria-label="Navigasi seluler">
                <a href="{{ route('public.home') }}#beranda" class="public-nav-link rounded-lg px-3 py-2.5 text-sm font-semibold">Beranda</a>
                <a href="{{ route('public.home') }}#profil" class="public-nav-link rounded-lg px-3 py-2.5 text-sm font-semibold">Profil</a>
                <a href="{{ route('public.home') }}#struktur-organisasi" class="public-nav-link rounded-lg px-3 py-2.5 text-sm font-semibold">Organisasi</a>
                <a href="{{ route('public.home') }}#statistik" class="public-nav-link rounded-lg px-3 py-2.5 text-sm font-semibold">Statistik</a>
                <a href="{{ route('public.home') }}#peta-penduduk" class="public-nav-link rounded-lg px-3 py-2.5 text-sm font-semibold">Peta Wilayah</a>
                <a href="{{ route('public.layanan.landing') }}" class="public-nav-link rounded-lg px-3 py-2.5 text-sm font-semibold">Layanan</a>
                <a href="{{ route('public.berita.index') }}" @class(['public-nav-link rounded-lg px-3 py-2.5 text-sm font-semibold', 'bg-emerald-50 text-emerald-800' => request()->routeIs('public.berita.*')]) @if (request()->routeIs('public.berita.*')) aria-current="page" @endif>Berita</a>
                <a href="{{ route('public.galeri') }}" @class(['public-nav-link rounded-lg px-3 py-2.5 text-sm font-semibold', 'bg-emerald-50 text-emerald-800' => request()->routeIs('public.galeri')]) @if (request()->routeIs('public.galeri')) aria-current="page" @endif>Galeri</a>
                <a href="{{ route('public.lapor-bongki.index') }}" class="public-nav-link rounded-lg px-3 py-2.5 text-sm font-semibold">Lapor Bongki</a>
                <a href="{{ route('public.home') }}#kontak" class="public-nav-link rounded-lg px-3 py-2.5 text-sm font-semibold">Kontak</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-6 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <p class="font-semibold text-slate-700">BSS Bongki <span class="font-normal text-slate-500">· Bongki Smart Service</span></p>
            <p>Kelurahan Bongki, Kecamatan Sinjai Utara, Kabupaten Sinjai</p>
        </div>
    </footer>
    <script>
        (() => {
            const preloader = document.getElementById('public-preloader');
            window.addEventListener('load', () => {
                window.setTimeout(() => preloader?.classList.add('is-hidden'), 500);
            }, { once: true });

            const themeButton = document.getElementById('public-theme-toggle');
            const mobileMenuButton = document.getElementById('public-menu-toggle');
            const mobileMenu = document.getElementById('public-mobile-menu');
            const themeKey = 'bss-public-theme';

            document.querySelectorAll('[data-public-donut]').forEach((donut) => {
                const wrapper = donut.parentElement;
                const center = donut.querySelector('[data-public-donut-center]');
                const chart = donut.querySelector('[data-public-donut-chart]');
                const value = donut.querySelector('[data-donut-value]');
                const label = donut.querySelector('[data-donut-label]');
                const tooltip = wrapper?.querySelector('[data-public-donut-tooltip]');
                const legendItems = Array.from(wrapper?.parentElement?.querySelectorAll('[data-public-donut-item]') ?? []);
                const items = legendItems.map((element) => ({
                    label: element.dataset.label ?? '',
                    total: Number(element.dataset.total ?? 0),
                    color: element.dataset.color ?? '#94a3b8',
                    start: Number(element.dataset.start ?? 0),
                }));
                const total = items.reduce((sum, item) => sum + item.total, 0);
                const totalLabel = donut.dataset.totalLabel ?? '';
                let selectedIndex = -1;
                let pinnedIndex = -1;

                if (!center || !chart || !value || !label || !tooltip || items.length === 0 || total === 0) {
                    donut.setAttribute('aria-disabled', 'true');
                    return;
                }

                const pointOnCircle = (radius, angle) => {
                    const radians = angle * Math.PI / 180;
                    return {
                        x: 64 + Math.sin(radians) * radius,
                        y: 64 - Math.cos(radians) * radius,
                    };
                };
                const sectorPath = (start, end) => {
                    if (end - start >= 359.99) {
                        return 'M64 0 A64 64 0 1 1 64 128 A64 64 0 1 1 64 0 Z M64 22 A42 42 0 1 0 64 106 A42 42 0 1 0 64 22 Z';
                    }
                    const outerStart = pointOnCircle(64, start);
                    const outerEnd = pointOnCircle(64, end);
                    const innerEnd = pointOnCircle(42, end);
                    const innerStart = pointOnCircle(42, start);
                    const largeArc = end - start > 180 ? 1 : 0;

                    return `M${outerStart.x} ${outerStart.y} A64 64 0 ${largeArc} 1 ${outerEnd.x} ${outerEnd.y} L${innerEnd.x} ${innerEnd.y} A42 42 0 ${largeArc} 0 ${innerStart.x} ${innerStart.y} Z`;
                };

                items.forEach((item, index) => {
                    if (item.total <= 0) return;
                    const slice = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                    const start = item.start / total * 360;
                    const end = (item.start + item.total) / total * 360;
                    const middle = (start + end) / 2;
                    const offset = end - start >= 359.99 ? 0 : 6;

                    slice.setAttribute('d', sectorPath(start, end));
                    slice.setAttribute('fill', item.color);
                    slice.setAttribute('fill-rule', 'evenodd');
                    slice.setAttribute('class', 'public-stat-donut__slice');
                    slice.dataset.itemIndex = String(index);
                    slice.dataset.transform = `translate(${Math.sin(middle * Math.PI / 180) * offset}px, ${-Math.cos(middle * Math.PI / 180) * offset}px)`;
                    chart.appendChild(slice);
                });

                const resetSelection = () => {
                    selectedIndex = -1;
                    pinnedIndex = -1;
                    chart.querySelectorAll('.public-stat-donut__slice').forEach((slice) => {
                        slice.classList.remove('is-selected');
                        slice.style.transform = '';
                    });
                    value.textContent = total.toLocaleString('id-ID');
                    label.textContent = totalLabel;
                    tooltip.classList.add('hidden');
                    legendItems.forEach((item) => item.setAttribute('aria-pressed', 'false'));
                };

                const selectItem = (index, point, pin = false) => {
                    const item = items[index];
                    if (!item) return;

                    selectedIndex = index;
                    if (pin) pinnedIndex = index;
                    chart.querySelectorAll('.public-stat-donut__slice').forEach((slice) => {
                        const isSelected = Number(slice.dataset.itemIndex) === index;
                        slice.classList.toggle('is-selected', isSelected);
                        slice.style.transform = isSelected ? slice.dataset.transform : '';
                    });
                    value.textContent = item.total.toLocaleString('id-ID');
                    label.textContent = item.label === 'Wajib pilih (>=17 tahun)'
                        ? '(>=17 Tahun)'
                        : item.label === 'Belum wajib pilih (<17 tahun)'
                            ? '(<17 Tahun)'
                            : item.label.toLowerCase().includes('tidak diketahui')
                                ? 'Tidak Diketahui'
                                : item.label;
                    tooltip.textContent = `${item.label}: ${item.total.toLocaleString('id-ID')} ${totalLabel}`;
                    tooltip.classList.remove('hidden');
                    legendItems.forEach((element, itemIndex) => element.setAttribute('aria-pressed', String(itemIndex === index)));

                    const donutBounds = donut.getBoundingClientRect();
                    const x = point?.x ?? donutBounds.width / 2;
                    const y = point?.y ?? donutBounds.height * 0.2;
                    tooltip.style.left = `${Math.min(Math.max(x, 20), donutBounds.width - 20)}px`;
                    tooltip.style.top = `${Math.max(y - 8, 12)}px`;
                };

                const itemAtPoint = (event) => {
                    const bounds = donut.getBoundingClientRect();
                    const x = event.clientX - bounds.left - bounds.width / 2;
                    const y = event.clientY - bounds.top - bounds.height / 2;
                    const distance = Math.hypot(x, y);
                    if (distance < bounds.width * 0.34) return -1;

                    let angle = Math.atan2(x, -y) * (180 / Math.PI);
                    if (angle < 0) angle += 360;
                    const target = angle / 360 * total;
                    let offset = 0;

                    for (let index = 0; index < items.length; index++) {
                        offset += items[index].total;
                        if (target < offset) return index;
                    }

                    return items.length - 1;
                };

                donut.addEventListener('pointermove', (event) => {
                    if (event.pointerType !== 'mouse') return;
                    if (pinnedIndex >= 0) return;
                    const index = itemAtPoint(event);
                    if (index >= 0) {
                        selectItem(index, {
                            x: event.clientX - donut.getBoundingClientRect().left,
                            y: event.clientY - donut.getBoundingClientRect().top,
                        });
                    } else if (selectedIndex < 0) {
                        tooltip.classList.add('hidden');
                    }
                });

                donut.addEventListener('pointerleave', () => tooltip.classList.add('hidden'));
                donut.addEventListener('click', (event) => {
                    const index = itemAtPoint(event);
                    if (index < 0) {
                        resetSelection();
                        return;
                    }
                    selectItem(index, {
                        x: event.clientX - donut.getBoundingClientRect().left,
                        y: event.clientY - donut.getBoundingClientRect().top,
                    }, true);
                });
                donut.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') {
                        resetSelection();
                        return;
                    }
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        selectItem((selectedIndex + 1) % items.length);
                    } else if (event.key === 'ArrowRight' || event.key === 'ArrowDown') {
                        event.preventDefault();
                        selectItem((selectedIndex + 1) % items.length);
                    } else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') {
                        event.preventDefault();
                        selectItem((selectedIndex - 1 + items.length) % items.length);
                    }
                });
                center.addEventListener('click', (event) => {
                    event.stopPropagation();
                    resetSelection();
                });
                legendItems.forEach((item, index) => {
                    item.setAttribute('aria-pressed', 'false');
                    item.addEventListener('click', () => {
                        if (pinnedIndex === index) {
                            resetSelection();
                            return;
                        }
                        selectItem(index, undefined, true);
                    });
                });
            });

            document.querySelectorAll('[data-public-bar-chart]').forEach((chart) => {
                const bars = Array.from(chart.querySelectorAll('[data-public-bar-item]'));
                bars.forEach((bar) => {
                    const tooltip = bar.querySelector('[data-public-bar-tooltip]');
                    if (!tooltip) return;

                    bar.addEventListener('pointerenter', () => tooltip.classList.remove('hidden'));
                    bar.addEventListener('pointerleave', () => {
                        if (bar.getAttribute('aria-pressed') !== 'true') tooltip.classList.add('hidden');
                    });
                    bar.addEventListener('focus', () => tooltip.classList.remove('hidden'));
                    bar.addEventListener('blur', () => {
                        if (bar.getAttribute('aria-pressed') !== 'true') tooltip.classList.add('hidden');
                    });
                    bar.addEventListener('click', () => {
                        const isSelected = bar.getAttribute('aria-pressed') === 'true';
                        bars.forEach((item) => {
                            item.setAttribute('aria-pressed', 'false');
                            item.querySelector('[data-public-bar-tooltip]')?.classList.add('hidden');
                        });
                        if (!isSelected) {
                            bar.setAttribute('aria-pressed', 'true');
                            tooltip.classList.remove('hidden');
                        }
                    });
                });
            });

            document.querySelectorAll('[data-public-territory-chart]').forEach((chart) => {
                let selectedKind = null;
                const controls = Array.from(chart.querySelectorAll('[data-territory-kind]'));

                controls.forEach((control) => {
                    control.addEventListener('click', () => {
                        const kind = control.dataset.territoryKind;
                        selectedKind = selectedKind === kind ? null : kind;

                        chart.querySelectorAll('[data-territory-kind="rt"], [data-territory-kind="rw"]').forEach((item) => {
                            const isRow = item.closest('[data-territory-row]') !== null;
                            if (isRow) {
                                item.classList.toggle('hidden', selectedKind !== null && item.dataset.territoryKind !== selectedKind);
                            }
                            item.setAttribute('aria-pressed', String(item.dataset.territoryKind === selectedKind));
                        });
                    });
                });
            });

            const updateThemeButton = () => {
                const isDark = document.documentElement.classList.contains('public-dark');
                themeButton?.setAttribute('aria-pressed', String(isDark));
                themeButton?.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
                themeButton?.setAttribute('title', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
                document.querySelector('meta[name="theme-color"]')?.setAttribute('content', isDark ? '#0b1220' : '#ffffff');
                document.querySelector('[data-theme-icon="moon"]')?.classList.toggle('hidden', isDark);
                document.querySelector('[data-theme-icon="sun"]')?.classList.toggle('hidden', !isDark);
            };

            themeButton?.addEventListener('click', () => {
                const isDark = document.documentElement.classList.toggle('public-dark');
                localStorage.setItem(themeKey, isDark ? 'dark' : 'light');
                updateThemeButton();
            });

            mobileMenuButton?.addEventListener('click', () => {
                const isExpanded = mobileMenuButton.getAttribute('aria-expanded') === 'true';
                mobileMenuButton.setAttribute('aria-expanded', String(!isExpanded));
                mobileMenuButton.setAttribute('aria-label', isExpanded ? 'Buka navigasi' : 'Tutup navigasi');
                mobileMenu?.classList.toggle('hidden', isExpanded);
            });

            mobileMenu?.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => {
                    mobileMenu.classList.add('hidden');
                    mobileMenuButton?.setAttribute('aria-expanded', 'false');
                    mobileMenuButton?.setAttribute('aria-label', 'Buka navigasi');
                });
            });

            updateThemeButton();
        })();
    </script>
</body>
</html>
