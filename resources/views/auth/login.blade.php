<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f0e7">
    <title>Masuk | BSS Bongki</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-width: 320px;
            min-height: 100vh;
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
        }

        .login-page {
            --page-text: #f1f7fc;
            --page-muted: #a4b6c8;
            --glass-bg: rgb(7 20 34 / 82%);
            --glass-border: rgb(148 163 184 / 28%);
            --field-bg: rgb(12 27 43 / 78%);
            --field-border: rgb(148 163 184 / 30%);
            --field-text: #eef6fc;
            --field-highlight: rgb(255 255 255 / 9%);
            --field-inset-shadow: rgb(0 0 0 / 28%);
            --field-elevation: rgb(0 0 0 / 22%);
            --accent: #78a99d;
            --accent-hover: #a3d4c7;
            --accent-ring: rgb(79 129 120 / 25%);
            position: relative;
            isolation: isolate;
            display: grid;
            min-height: 100vh;
            min-height: 100svh;
            grid-template-rows: auto 1fr auto;
            overflow: hidden;
            padding: 1.25rem clamp(1.1rem, 5vw, 4.5rem) 1rem;
            color: var(--page-text);
            background:
                radial-gradient(ellipse at 83% 48%, rgb(79 129 120 / 18%), transparent 36rem),
                radial-gradient(ellipse at 16% 74%, rgb(67 48 31 / 34%), transparent 34rem),
                linear-gradient(135deg, #0b1220 0%, #17212b 52%, #0b1220 100%);
            transition: color .2s ease, background .2s ease;
        }

        .login-page::before,
        .login-page::after {
            position: absolute;
            z-index: -1;
            pointer-events: none;
            content: "";
        }

        .login-page::before {
            inset: -24%;
            background:
                radial-gradient(ellipse 74% 27% at 82% 49%, transparent 57%, rgb(79 129 120 / 58%) 57.4%, rgb(47 95 83 / 72%) 58.2%, transparent 61%),
                radial-gradient(ellipse 75% 28% at 81% 48%, transparent 65%, rgb(164 94 55 / 24%) 65.5%, transparent 68%),
                radial-gradient(ellipse 91% 33% at 25% 63%, transparent 69%, rgb(148 163 184 / 22%) 69.5%, transparent 72%),
                linear-gradient(34deg, transparent 43%, rgb(79 129 120 / 18%) 43.2%, transparent 44%),
                linear-gradient(34deg, transparent 67%, rgb(148 163 184 / 15%) 67.2%, transparent 68%);
            transform: rotate(-8deg) scale(1.12);
            animation: login-ribbon-drift 20s ease-in-out infinite alternate;
        }

        .login-page::after {
            top: 13%;
            left: 50%;
            width: min(40rem, 100vw);
            height: min(40rem, 100vw);
            border: 1px solid rgb(79 129 120 / 15%);
            border-radius: 50%;
            box-shadow: 0 0 0 3rem rgb(79 129 120 / 4%), 0 0 0 7rem rgb(164 94 55 / 3%);
            transform: translateX(-50%);
            animation: login-orbit-drift 26s ease-in-out infinite alternate;
        }

        .login-page.is-submitting::before,
        .login-page.is-submitting::after,
        .login-page.is-submitting .login-card-frame,
        .login-page.is-submitting .login-brand,
        .login-page.is-submitting .login-form,
        .login-page.is-submitting .login-corner-accents path {
            animation-play-state: paused;
        }

        .login-page.light-mode {
            --page-text: #293d45;
            --page-muted: #59696d;
            --glass-bg: rgb(255 252 247 / 78%);
            --glass-border: rgb(255 255 255 / 78%);
            --field-bg: rgb(255 252 247 / 88%);
            --field-border: #d7d4cb;
            --field-text: #293d45;
            --field-highlight: rgb(255 255 255 / 96%);
            --field-inset-shadow: rgb(67 48 31 / 8%);
            --field-elevation: rgb(67 48 31 / 10%);
            --accent: #4f8178;
            --accent-hover: #3f6e65;
            --accent-ring: rgb(79 129 120 / 20%);
            background:
                radial-gradient(ellipse at 83% 48%, rgb(79 129 120 / 15%), transparent 36rem),
                radial-gradient(ellipse at 16% 74%, rgb(164 94 55 / 12%), transparent 34rem),
                linear-gradient(135deg, #f7f2e9 0%, #eee6d9 52%, #f5efe5 100%);
        }

        .login-page.light-mode::before {
            background:
                radial-gradient(ellipse 74% 27% at 82% 49%, transparent 57%, rgb(79 129 120 / 42%) 57.4%, rgb(79 129 120 / 24%) 58.2%, transparent 61%),
                radial-gradient(ellipse 75% 28% at 81% 48%, transparent 65%, rgb(164 94 55 / 22%) 65.5%, transparent 68%),
                radial-gradient(ellipse 91% 33% at 25% 63%, transparent 69%, rgb(121 104 85 / 22%) 69.5%, transparent 72%),
                linear-gradient(34deg, transparent 43%, rgb(79 129 120 / 14%) 43.2%, transparent 44%),
                linear-gradient(34deg, transparent 67%, rgb(121 104 85 / 13%) 67.2%, transparent 68%);
        }

        .login-page.light-mode::after {
            border-color: rgb(79 129 120 / 14%);
            box-shadow: 0 0 0 3rem rgb(79 129 120 / 4%), 0 0 0 7rem rgb(164 94 55 / 3%);
        }

        .login-page.light-mode .login-card {
            box-shadow: 0 28px 80px rgb(67 48 31 / 15%), inset 0 1px 0 rgb(255 255 255 / 78%);
        }

        .login-page.light-mode .login-card-surface path {
            stroke: rgb(79 129 120 / 48%);
        }

        .login-page.light-mode .login-field-icon {
            color: #789087;
        }

        .login-page.light-mode .login-field input::placeholder {
            color: #82918a;
        }

        .login-page.light-mode .login-brand-mark {
            border-color: rgb(79 129 120 / 18%);
            background: rgb(255 252 247 / 94%);
            box-shadow: 0 8px 20px rgb(67 48 31 / 12%);
        }

        .login-header,
        .login-footer {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .login-header { min-height: 3rem; }

        .login-header-link,
        .login-theme-toggle {
            display: inline-flex;
            min-height: 2.75rem;
            align-items: center;
            justify-content: center;
            gap: .55rem;
            border: 1px solid var(--glass-border);
            border-radius: 999px;
            background: var(--glass-bg);
            color: var(--page-text);
            box-shadow: 0 8px 24px rgb(0 0 0 / 22%);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            transition: border-color .2s ease, background .2s ease, transform .2s ease;
        }

        .login-page.light-mode .login-header-link,
        .login-page.light-mode .login-theme-toggle {
            box-shadow: 0 8px 24px rgb(67 48 31 / 10%);
        }

        .login-header-link {
            padding: 0 1rem;
            font-size: .875rem;
            font-weight: 650;
            text-decoration: none;
        }

        .login-theme-toggle { width: 2.75rem; cursor: pointer; }

        .login-header-link:hover,
        .login-theme-toggle:hover { transform: translateY(-1px); }

        .login-header-link:focus-visible,
        .login-theme-toggle:focus-visible,
        .login-form input:focus-visible,
        .login-password-toggle:focus-visible,
        .login-submit:focus-visible {
            outline: 3px solid var(--accent-ring);
            outline-offset: 3px;
        }

        .login-content {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem 0;
        }

        .login-card-frame {
            position: relative;
            isolation: isolate;
            width: min(100%, 28rem);
            filter: drop-shadow(0 24px 36px rgb(0 0 0 / 38%));
            animation: login-card-enter .8s cubic-bezier(.2, .75, .25, 1) both, login-card-float 7s ease-in-out 1s infinite;
        }

        .login-clip-defs {
            position: absolute;
            width: 0;
            height: 0;
            overflow: hidden;
        }

        .login-corner-accents {
            position: absolute;
            z-index: 2;
            inset: 0;
            width: 100%;
            height: 100%;
            overflow: visible;
            pointer-events: none;
        }

        .login-corner-accents path {
            stroke: rgb(120 169 157 / 55%);
            stroke-width: 1.4;
            vector-effect: non-scaling-stroke;
            animation: login-corner-glide 6s ease-in-out infinite;
        }

        .login-card {
            position: relative;
            z-index: 1;
            width: 100%;
            clip-path: url(#login-card-clip);
            padding: clamp(1.6rem, 6vw, 2.65rem);
            background: transparent;
        }

        .login-card-surface {
            position: absolute;
            z-index: 0;
            inset: 0;
            width: 100%;
            height: 100%;
            overflow: visible;
            pointer-events: none;
        }

        .login-card-surface path {
            fill: url(#login-card-fill);
            stroke: rgb(151 199 224 / 66%);
            stroke-width: 1.5;
            vector-effect: non-scaling-stroke;
        }

        .login-page.light-mode .login-card-surface path {
            fill: url(#login-card-fill-light);
            stroke: rgb(112 157 183 / 60%);
        }

        .login-card-content {
            position: relative;
            z-index: 1;
        }

        .login-card::before {
            position: absolute;
            top: 0;
            left: 12%;
            width: 76%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgb(79 129 120 / 75%), transparent);
            content: "";
        }

        .login-page.light-mode .login-card::before {
            background: linear-gradient(90deg, transparent, rgb(79 129 120 / 65%), transparent);
        }

        .login-brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: .85rem;
            text-align: center;
            animation: login-content-enter .65s .12s both;
        }

        .login-brand-mark {
            display: flex;
            width: 4.5rem;
            height: 4.5rem;
            align-items: center;
            justify-content: center;
            border: 1px solid rgb(145 201 226 / 28%);
            border-radius: 1rem;
            background: rgb(255 252 247 / 94%);
            box-shadow: 0 8px 20px rgb(0 0 0 / 24%);
        }

        .login-brand-mark img { width: 3rem; height: 3.7rem; object-fit: contain; }

        .login-eyebrow {
            margin: 0;
            color: var(--accent);
            font-size: .62rem;
            font-weight: 750;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .login-alert {
            margin-top: 1.55rem;
            border: 1px solid rgb(251 113 133 / 35%);
            border-radius: .85rem;
            padding: .8rem 1rem;
            background: rgb(76 5 25 / 48%);
            color: #fecdd3;
            font-size: .875rem;
            line-height: 1.5;
        }

        .login-alert p { margin: 0; }
        .login-alert p + p { margin-top: .35rem; }

        .login-form { display: grid; gap: 1.15rem; margin-top: 2rem; animation: login-content-enter .65s .25s both; }
        .login-field label { display: block; margin-bottom: .48rem; color: var(--page-text); font-size: .8rem; font-weight: 600; }

        .login-input-wrap { position: relative; }

        .login-field input {
            display: block;
            width: 100%;
            height: 3rem;
            border: 1px solid var(--field-border);
            border-radius: .72rem;
            padding: 0 1rem;
            background: linear-gradient(180deg, var(--field-highlight), transparent 42%), var(--field-bg);
            color: var(--field-text);
            font: inherit;
            font-size: .9rem;
            box-shadow:
                inset 0 1px 0 var(--field-highlight),
                inset 0 -2px 4px var(--field-inset-shadow),
                0 4px 9px var(--field-elevation);
            transition: border-color .2s ease, box-shadow .2s ease, background .2s ease, transform .2s ease;
        }

        .login-field input:hover {
            border-color: var(--accent);
            box-shadow:
                inset 0 1px 0 var(--field-highlight),
                inset 0 -2px 4px var(--field-inset-shadow),
                0 6px 12px var(--field-elevation);
            transform: translateY(-1px);
        }

        .login-page:not(.light-mode) .login-field input {
            color-scheme: dark;
        }

        .login-page:not(.light-mode) .login-field input:-webkit-autofill,
        .login-page:not(.light-mode) .login-field input:-webkit-autofill:hover,
        .login-page:not(.light-mode) .login-field input:-webkit-autofill:focus,
        .login-page:not(.light-mode) .login-field input:autofill {
            border-color: rgb(114 153 180 / 45%);
            -webkit-box-shadow: 0 0 0 1000px #0c1b2b inset;
            box-shadow: 0 0 0 1000px #0c1b2b inset, inset 0 1px 0 var(--field-highlight), 0 4px 9px var(--field-elevation);
            -webkit-text-fill-color: #eef6fc;
            caret-color: #eef6fc;
        }

        .login-field input::placeholder { color: #8ca0b3; opacity: 1; }
        .login-page:not(.light-mode) .login-field input::placeholder { color: #91a8bc; }

        .login-field input:focus {
            border-color: var(--accent);
            outline: none;
            box-shadow:
                0 0 0 4px var(--accent-ring),
                inset 0 1px 0 var(--field-highlight),
                inset 0 -2px 4px var(--field-inset-shadow),
                0 7px 14px var(--field-elevation);
            transform: translateY(-1px);
        }

        .login-field input[aria-invalid="true"] { border-color: #e11d48; }

        .login-password input { padding-right: 3.25rem; padding-left: 2.75rem; }
        .login-email input { padding-left: 2.75rem; }

        .login-field-icon {
            position: absolute;
            top: 50%;
            left: .85rem;
            width: 1rem;
            height: 1rem;
            color: #90a8ba;
            pointer-events: none;
            transform: translateY(-50%);
        }

        .login-password-toggle {
            position: absolute;
            top: 0;
            right: 0;
            display: grid;
            width: 3rem;
            height: 3rem;
            place-items: center;
            border: 0;
            border-radius: 0 .85rem .85rem 0;
            background: linear-gradient(180deg, rgba(255,255,255,.22), rgba(168,177,187,.08));
            box-shadow: inset 0 1px 0 rgba(255,255,255,.4), inset 0 -2px 4px rgba(10,24,35,.08);
            color: var(--page-muted);
            cursor: pointer;
            transition: color .2s ease, transform .2s ease, box-shadow .2s ease;
        }

        .login-password-toggle:hover {
            color: var(--accent);
            transform: translateY(-1px);
            box-shadow: inset 0 1px 0 rgba(255,255,255,.42), inset 0 -2px 4px rgba(12,20,27,.09), 0 7px 12px rgba(13,30,38,.12);
        }

        .login-password-toggle:active {
            transform: translateY(0);
            box-shadow: inset 0 1px 0 rgba(255,255,255,.33), inset 0 -2px 3px rgba(12,20,27,.08), 0 2px 7px rgba(13,30,38,.08);
        }

        .login-password-toggle svg {
            width: 1.15rem;
            height: 1.15rem;
            filter: drop-shadow(0 1px 0 rgba(15, 22, 30, .34)) drop-shadow(0 2px 4px rgba(15, 22, 30, .18));
            transition: transform .2s ease, filter .2s ease;
        }

        .login-password-toggle:hover svg {
            transform: translateY(-.5px);
            filter: drop-shadow(0 1px 0 rgba(15, 22, 30, .4)) drop-shadow(0 4px 6px rgba(15, 22, 30, .2));
        }

        .login-password-toggle path,
        .login-password-toggle circle {
            stroke-linecap: round;
            stroke-linejoin: round;
            vector-effect: non-scaling-stroke;
        }

        .login-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            margin-top: .1rem;
        }

        .login-remember {
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            color: var(--page-muted);
            font-size: .85rem;
            cursor: pointer;
        }

        .login-remember input {
            width: 1rem;
            height: 1rem;
            margin: 0;
            accent-color: var(--accent);
        }

        .login-access-note {
            color: var(--page-muted);
            font-size: .76rem;
            text-align: right;
        }

        .login-submit {
            display: flex;
            min-height: 3.15rem;
            align-items: center;
            justify-content: center;
            gap: .6rem;
            border: 0;
            border-radius: .9rem;
            background: linear-gradient(105deg, #4f8178, #78a99d);
            color: #fff;
            box-shadow: 0 0 22px rgb(79 129 120 / 28%), 0 8px 20px rgb(0 0 0 / 22%);
            font: inherit;
            font-size: .94rem;
            font-weight: 750;
            cursor: pointer;
            transition: transform .2s ease, box-shadow .2s ease, filter .2s ease;
        }

        .login-submit:hover { transform: translateY(-1px); box-shadow: 0 0 28px rgb(79 129 120 / 38%), 0 12px 27px rgb(0 0 0 / 25%); filter: brightness(1.04); }
        .login-page.light-mode .login-submit { background: linear-gradient(105deg, #4f8178, #78a99d); }
        .login-submit:disabled { cursor: wait; opacity: .8; }

        @keyframes login-ribbon-drift {
            from { transform: rotate(-8deg) scale(1.12) translate3d(-1.5%, -1%, 0); }
            to { transform: rotate(-5deg) scale(1.17) translate3d(1.5%, 1%, 0); }
        }

        @keyframes login-orbit-drift {
            from { transform: translateX(-50%) rotate(-7deg) scale(.98); }
            to { transform: translateX(-50%) rotate(7deg) scale(1.04); }
        }

        @keyframes login-card-enter {
            from { opacity: 0; transform: translateY(22px) scale(.975); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        @keyframes login-content-enter {
            from { opacity: 0; transform: translateY(9px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes login-card-float {
            0%, 100% { translate: 0 0; }
            50% { translate: 0 -5px; }
        }

        @keyframes login-corner-glide {
            0%, 100% {
                opacity: .86;
                transform: translate3d(-1px, 1px, 0);
            }
            50% {
                opacity: 1;
                transform: translate3d(1px, -1px, 0);
            }
        }

        .login-footer {
            min-height: 2rem;
            justify-content: center;
            color: var(--page-muted);
            font-size: .78rem;
            text-align: center;
        }

        @media (max-width: 480px) {
            .login-page { padding: .9rem 1rem .75rem; }
            .login-content { padding: 1.5rem 0; }
            .login-access-note { max-width: 9rem; line-height: 1.35; }
            .login-footer { font-size: .72rem; }
        }

        @media (max-height: 800px) and (min-width: 481px) {
            .login-page { padding-top: .75rem; padding-bottom: .5rem; }
            .login-content { padding: .25rem 0; }
            .login-card { padding-top: 2rem; padding-bottom: 2rem; }
            .login-form { gap: .9rem; margin-top: 1.5rem; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>
<body>
    <div class="login-page" id="login-page">
        <svg class="login-clip-defs" aria-hidden="true" focusable="false">
            <defs>
                <clipPath id="login-card-clip" clipPathUnits="objectBoundingBox">
                    <path d="M 0 .15 C 0 .132 .006 .12 .018 .108 L .108 .018 C .12 .006 .132 0 .15 0 H .96 Q 1 0 1 .04 V .85 C 1 .868 .994 .88 .982 .892 L .892 .982 C .88 .994 .868 1 .85 1 H .04 Q 0 1 0 .96 Z"/>
                </clipPath>
                <linearGradient id="login-card-fill" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0" stop-color="#122b41" stop-opacity=".97"/>
                    <stop offset=".52" stop-color="#0b2032" stop-opacity=".96"/>
                    <stop offset="1" stop-color="#071522" stop-opacity=".98"/>
                </linearGradient>
                <linearGradient id="login-card-fill-light" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0" stop-color="#fffdf9" stop-opacity=".98"/>
                    <stop offset="1" stop-color="#f2eadc" stop-opacity=".98"/>
                </linearGradient>
                <linearGradient id="login-corner-fill" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0" stop-color="#78a99d" stop-opacity=".82"/>
                    <stop offset=".64" stop-color="#4f8178" stop-opacity=".58"/>
                    <stop offset="1" stop-color="#293d45" stop-opacity=".28"/>
                </linearGradient>
            </defs>
        </svg>
        <header class="login-header">
            <a href="{{ url('/') }}" class="login-header-link">
                <svg width="17" height="17" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M15.5 10H4.5M4.5 10 9 5.5M4.5 10 9 14.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Beranda
            </a>
            <button type="button" id="theme-toggle" class="login-theme-toggle" aria-label="Gunakan tema terang" aria-pressed="true">
                <svg id="theme-moon" width="17" height="17" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" hidden>
                    <path d="M16.8 12.3a6.8 6.8 0 0 1-9.1-9.1A6.9 6.9 0 1 0 16.8 12.3Z"/>
                </svg>
                <svg id="theme-sun" width="17" height="17" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <circle cx="10" cy="10" r="3.2" fill="currentColor"/>
                    <path d="M10 2v2M10 16v2M2 10h2M16 10h2M4.34 4.34l1.42 1.42M14.24 14.24l1.42 1.42M15.66 4.34l-1.42 1.42M5.76 14.24l-1.42 1.42" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
            </button>
        </header>

        <main class="login-content">
            <div class="login-card-frame">
                <svg class="login-card-surface" viewBox="0 0 1000 1000" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                    <path d="M 0 150 C 0 132 6 120 18 108 L 108 18 C 120 6 132 0 150 0 H 960 Q 1000 0 1000 40 V 850 C 1000 868 994 880 982 892 L 892 982 C 880 994 868 1000 850 1000 H 40 Q 0 1000 0 960 Z"/>
                </svg>
                <section class="login-card" aria-label="Masuk ke BSS Bongki">
                    <div class="login-card-content">
                        <div class="login-brand">
                            <div class="login-brand-mark">
                                <img src="{{ asset('images/logo-bss-bongki.png') }}" alt="Lambang Kabupaten Sinjai">
                            </div>
                            <p class="login-eyebrow">Kelurahan Bongki · Sinjai Utara</p>
                        </div>

                        @if ($errors->any())
                            <div role="alert" class="login-alert">
                                @foreach ($errors->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach
                            </div>
                        @endif

                        <form action="{{ route('login.store') }}" method="POST" class="login-form">
                            @csrf
                            <div class="login-field login-email">
                                <label for="email">Email</label>
                                <div class="login-input-wrap">
                                    <svg class="login-field-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.7"/>
                                        <path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <input
                                        id="email"
                                        type="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        required
                                        autofocus
                                        autocomplete="username"
                                        placeholder="xxxxxx@gmail.com"
                                        aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                                    >
                                </div>
                            </div>
                            <div class="login-field">
                                <label for="password">Password</label>
                                <div class="login-input-wrap login-password">
                                    <svg class="login-field-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <rect x="4" y="10" width="16" height="11" rx="2" stroke="currentColor" stroke-width="1.7"/>
                                        <path d="M8 10V7a4 4 0 1 1 8 0v3m-4 5v2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                                    </svg>
                                    <input
                                        id="password"
                                        type="password"
                                        name="password"
                                        required
                                        autocomplete="current-password"
                                        placeholder="Masukkan password"
                                    >
                                    <button type="button" id="password-toggle" class="login-password-toggle" aria-label="Tampilkan password" aria-pressed="false">
                                        <svg id="password-eye-open" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="M2.5 12s3.3-4.5 9.5-4.5 9.5 4.5 9.5 4.5-3.3 4.5-9.5 4.5-9.5-4.5-9.5-4.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                            <circle cx="12" cy="12" r="2.6" stroke="currentColor" stroke-width="1.8"/>
                                        </svg>
                                        <svg id="password-eye-off" viewBox="0 0 24 24" fill="none" aria-hidden="true" hidden>
                                            <path d="M3 3 21 21M10.6 6.8A10.8 10.8 0 0 1 12 6.5c6.2 0 9.5 5.5 9.5 5.5a17.6 17.6 0 0 1-3.1 3.5M6.1 6.9C3.7 8.4 2.5 12 2.5 12S5.8 17.5 12 17.5c1.3 0 2.5-.3 3.5-.7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="login-options">
                                <label class="login-remember">
                                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                                    Ingat saya
                                </label>
                                <span class="login-access-note">Akses khusus petugas berwenang</span>
                            </div>
                            <button type="submit" class="login-submit">
                                <span class="login-submit-label">Masuk ke BSS</span>
                                <svg width="17" height="17" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                    <path d="M4.5 10h11m0 0-4-4m4 4-4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </section>
                <svg class="login-corner-accents" viewBox="-20 -20 1040 1040" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                    <path fill="url(#login-corner-fill)" d="M -12 -12 H 150 C 135 -12 127 -6 115 6 L 6 115 C -6 127 -12 135 -12 150 Z"/>
                    <path fill="url(#login-corner-fill)" d="M 1012 1012 H 850 C 865 1012 873 1006 885 994 L 994 885 C 1006 873 1012 865 1012 850 Z"/>
                </svg>
            </div>
        </main>

        <footer class="login-footer">&copy; {{ date('Y') }} Kelurahan Bongki · Bongki Smart Service</footer>
    </div>

    <script>
        const loginPage = document.getElementById('login-page');
        const passwordInput = document.getElementById('password');
        const passwordToggle = document.getElementById('password-toggle');
        const passwordEyeOpen = document.getElementById('password-eye-open');
        const passwordEyeOff = document.getElementById('password-eye-off');
        const themeToggle = document.getElementById('theme-toggle');
        const themeMoon = document.getElementById('theme-moon');
        const themeSun = document.getElementById('theme-sun');
        const loginForm = document.querySelector('.login-form');
        const loginSubmit = loginForm.querySelector('button[type="submit"]');
        const loginSubmitLabel = loginSubmit.querySelector('.login-submit-label');

        loginForm.addEventListener('submit', () => {
            loginPage.classList.add('is-submitting');
            loginSubmit.disabled = true;
            loginSubmit.setAttribute('aria-busy', 'true');
            loginSubmitLabel.textContent = 'Sedang masuk...';
        });

        const setTheme = (isDark) => {
            loginPage.classList.toggle('light-mode', !isDark);
            themeMoon.hidden = isDark;
            themeSun.hidden = !isDark;
            themeToggle.setAttribute('aria-label', isDark ? 'Gunakan tema terang' : 'Gunakan tema gelap');
            themeToggle.setAttribute('aria-pressed', String(isDark));
        };

        setTheme(localStorage.getItem('bss-theme') === 'dark');

        passwordToggle.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            passwordEyeOpen.hidden = isPassword;
            passwordEyeOff.hidden = !isPassword;
            passwordToggle.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
            passwordToggle.setAttribute('aria-pressed', String(isPassword));
        });

        themeToggle.addEventListener('click', () => {
            const isDark = loginPage.classList.contains('light-mode');
            setTheme(isDark);
            localStorage.setItem('bss-theme', isDark ? 'dark' : 'light');
        });
    </script>
</body>
</html>
