<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | BSS Bongki</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        :root {
            --bss-motion-duration: 220ms;
            --bss-motion-ease: cubic-bezier(0.22, 1, 0.36, 1);
        }

        @view-transition {
            navigation: auto;
        }

        ::view-transition-old(page-content) {
            animation: page-content-exit var(--bss-motion-duration) var(--bss-motion-ease) both;
        }

        ::view-transition-new(page-content) {
            animation: page-content-enter var(--bss-motion-duration) var(--bss-motion-ease) both;
        }

        :root.is-logging-out::view-transition-old(root),
        :root.is-logging-out::view-transition-new(root),
        :root.is-logging-out::view-transition-old(page-content),
        :root.is-logging-out::view-transition-new(page-content) {
            animation: none !important;
        }

        @keyframes page-content-enter {
            from {
                opacity: 0;
                transform: translateY(5px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes page-content-exit {
            from {
                opacity: 1;
            }
            to {
                opacity: 0;
            }
        }

        main {
            view-transition-name: page-content;
            animation: page-content-enter var(--bss-motion-duration) var(--bss-motion-ease) both;
        }

        main:has(#kesehatan-edit-page) {
            view-transition-name: none;
            animation: none;
        }

        #sidebar {
            view-transition-name: sidebar;
            transition-duration: var(--bss-motion-duration);
            transition-timing-function: var(--bss-motion-ease);
        }

        ::view-transition-old(sidebar),
        ::view-transition-new(sidebar) {
            animation: none;
            mix-blend-mode: normal;
        }

        @media (min-width: 1024px) {
            body.sidebar-collapsed #sidebar {
                width: 4.5rem;
            }

            body.sidebar-collapsed #app-shell {
                padding-left: 4.5rem;
            }

            body.sidebar-collapsed #sidebar .sidebar-brand {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
            }

            body.sidebar-collapsed #sidebar .sidebar-brand-copy {
                display: none;
            }

            body.sidebar-collapsed #sidebar .sidebar-user-copy {
                display: none;
            }

            body.sidebar-collapsed #sidebar .sidebar-brand-logo {
                display: flex;
                flex: 0 0 2.5rem;
            }

            body.sidebar-collapsed #sidebar .sidebar-user-card {
                justify-content: center;
                margin-left: 0.5rem;
                margin-right: 0.5rem;
                padding-left: 0.25rem;
                padding-right: 0.25rem;
            }

            body.sidebar-collapsed #sidebar .sidebar-section-label,
            body.sidebar-collapsed #sidebar .sidebar-search,
            body.sidebar-collapsed #sidebar .sidebar-link span,
            body.sidebar-collapsed #sidebar .sidebar-footer button span {
                display: none;
            }

            body.sidebar-collapsed #sidebar nav {
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }

            body.sidebar-collapsed #sidebar .sidebar-link {
                justify-content: center;
                gap: 0;
                padding-left: 0;
                padding-right: 0;
            }

            body.sidebar-collapsed #sidebar .sidebar-footer {
                padding: 0.5rem;
            }

            body.sidebar-collapsed #sidebar .sidebar-footer button {
                width: 100%;
            }

        }

        #sidebar a.sidebar-active {
            background-color: #078f83;
            color: #ffffff;
        }

        #sidebar a.sidebar-active:hover {
            background-color: #06796f;
            color: #ffffff;
        }

        .sidebar-link,
        main a,
        main button,
        main input,
        main select,
        main textarea,
        header.sticky button,
        header.sticky a {
            transition-duration: var(--bss-motion-duration);
            transition-timing-function: var(--bss-motion-ease);
        }

        @media (prefers-reduced-motion: reduce) {
            ::view-transition-old(page-content),
            ::view-transition-new(page-content),
            main {
                animation: none;
            }
        }

        main form,
        main section.bg-white,
        main .card-surface {
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            background: #ffffff;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }

        main header:not(.sticky) {
            padding-bottom: 0.5rem;
        }

        main table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            overflow: hidden;
        }

        main thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 0.875rem 1.25rem;
            border-bottom: 1px solid #e2e8f0;
        }

        main tbody td {
            padding: 0.9rem 1.25rem;
            border-bottom: 1px solid #e2e8f0;
            color: #1f2937;
            background: #fff;
        }

        main tbody tr:last-child td {
            border-bottom: 0;
        }

        main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        main select,
        main textarea {
            border: 1px solid #cbd5e1;
            border-radius: 0.5rem;
            background-color: #ffffff;
            color: #334155;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        main input:not([type="checkbox"]):not([type="radio"]):not([type="file"])::placeholder,
        main textarea::placeholder {
            color: #94a3b8;
        }

        main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        main select:focus,
        main textarea:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.14);
            outline: none;
        }

        main button[type="submit"],
        main button[type="button"],
        main .btn-primary,
        main .btn-secondary,
        main .btn-danger,
        .edit-submit {
            border-radius: 0.75rem;
            border: 1px solid transparent;
            font-weight: 600;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        main button[type="submit"],
        main .btn-primary {
            background: #0f172a;
            color: #fff;
            border-color: #0f172a;
            padding: 0.7rem 1rem;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.12);
        }

        .edit-submit {
            display: block;
            margin-left: auto;
            background: #0f172a;
            color: #fff;
            border: 1px solid #0f172a;
            padding: 0.5rem 0.9rem;
            font-size: 0.875rem;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.12);
        }

        main button[type="submit"]:hover,
        main .btn-primary:hover,
        .edit-submit:hover {
            background: #1e293b;
        }

        main button[type="button"],
        main .btn-secondary {
            background: #fff7ed;
            color: #b45309;
            border-color: #fed7aa;
            padding: 0.45rem 0.8rem;
        }

        main .btn-danger {
            background: #fff1f2;
            color: #dc2626;
            border-color: #fecdd3;
            padding: 0.45rem 0.8rem;
        }

        main .detail-toggle {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            border-radius: 0.6rem;
            width: 2.25rem;
            height: 2.25rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease, color 0.2s ease;
        }

        main .bss-filter-control {
            display: inline-flex !important;
            min-height: 2.5rem !important;
            align-items: center !important;
            justify-content: center !important;
            border: 1px solid rgba(164, 94, 55, 0.36) !important;
            border-radius: 0.75rem !important;
            background: rgba(255, 250, 243, 0.76) !important;
            color: #874b2d !important;
            padding: 0 1rem !important;
            font-size: 0.875rem !important;
            font-weight: 600 !important;
            line-height: 1.25rem !important;
            box-shadow: none !important;
            transition: background-color 180ms ease, border-color 180ms ease, color 180ms ease !important;
        }

        main .bss-filter-control:hover,
        main .bss-filter-control:focus-visible {
            border-color: #874b2d !important;
            background: #874b2d !important;
            color: #fff !important;
        }

        main .bss-filter-control:focus-visible {
            outline: 3px solid rgba(164, 94, 55, 0.24) !important;
            outline-offset: 2px !important;
        }

        body.dark-mode main .bss-filter-control {
            border-color: rgba(212, 154, 115, 0.5) !important;
            background: rgba(164, 94, 55, 0.16) !important;
            color: #f0b18b !important;
        }

        body.dark-mode main .bss-filter-control:hover,
        body.dark-mode main .bss-filter-control:focus-visible {
            border-color: #a45e37 !important;
            background: #a45e37 !important;
            color: #fff !important;
        }

        main .add-family-btn,
        main .filter-search-btn {
            border: 1px solid transparent;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease, color 0.2s ease;
        }

        main .edit-toggle {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            border-radius: 0.6rem;
            width: 2.25rem;
            height: 2.25rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease, color 0.2s ease;
        }

        main button.delete-toggle {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            border-radius: 0.6rem;
            width: 2.25rem;
            height: 2.25rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease, color 0.2s ease;
        }

        main .delete-toggle svg {
            width: 1.25rem;
            height: 1.25rem;
            display: block;
            stroke-width: 1.9;
        }

        main .detail-toggle:hover,
        main .detail-toggle:focus-visible {
            background: #bbf7d0;
            color: #14532d;
            box-shadow: 0 8px 18px rgba(34, 197, 94, 0.18);
            transform: translateY(-2px) rotate(-3deg);
        }

        main .edit-toggle:hover,
        main .edit-toggle:focus-visible {
            background: #bbf7d0;
            color: #14532d;
            box-shadow: 0 8px 18px rgba(34, 197, 94, 0.18);
            transform: translateY(-2px) rotate(-3deg);
        }

        main button.delete-toggle:hover,
        main button.delete-toggle:focus-visible {
            background: #bbf7d0;
            color: #14532d;
            box-shadow: 0 8px 18px rgba(34, 197, 94, 0.18);
            transform: translateY(-2px) rotate(3deg);
        }

        main .detail-toggle:active,
        main .edit-toggle:active,
        main button.delete-toggle:active {
            box-shadow: none;
            transform: translateY(0) scale(0.94);
        }

        main .detail-toggle:focus-visible,
        main .edit-toggle:focus-visible,
        main button.delete-toggle:focus-visible {
            outline: 3px solid rgba(245, 158, 11, 0.28);
            outline-offset: 2px;
        }

        body.dark-mode {
            background: #020617 !important;
            color: #e2e8f0 !important;
        }

        body.dark-mode #sidebar,
        body.dark-mode header.sticky,
        body.dark-mode main form,
        body.dark-mode main section.bg-white,
        body.dark-mode main .card-surface,
        body.dark-mode .edit-form {
            border-color: #24334d !important;
            background: #111827 !important;
            color: #e2e8f0 !important;
        }

        body.dark-mode header.sticky {
            border-color: #1e293b !important;
        }

        body.dark-mode #sidebar {
            border-color: #24334d !important;
            background: #111827 !important;
        }

        body.dark-mode main h1,
        body.dark-mode main h2,
        body.dark-mode main h3,
        body.dark-mode main label,
        body.dark-mode main p,
        body.dark-mode main td,
        body.dark-mode main th,
        body.dark-mode header.sticky h1,
        body.dark-mode #sidebar p,
        body.dark-mode #sidebar a {
            color: #e2e8f0 !important;
        }

        body.dark-mode header .flex.flex-col.gap-0\.5 p:first-child,
        body.dark-mode header .flex.flex-col.gap-0\.5 p:last-child,
        body.dark-mode header.sticky .hidden.text-left p:first-child,
        body.dark-mode header.sticky .hidden.text-left p:last-child {
            color: #ffffff !important;
        }

        header.sticky > div:first-child p.hidden.text-xs {
            color: #17365d !important;
        }

        body.dark-mode header.sticky > div:first-child p.hidden.text-xs {
            color: #e2e8f0 !important;
        }

        header.sticky h1.navbar-location-title {
            color: #7a8fa7 !important;
            font-size: 0.625rem !important;
            font-weight: 600 !important;
            letter-spacing: 0.08em !important;
        }

        body.dark-mode header.sticky h1.navbar-location-title {
            color: #94a3b8 !important;
        }

        body.dark-mode main .text-slate-500,
        body.dark-mode main .text-slate-600,
        body.dark-mode main .text-slate-700 {
            color: #94a3b8 !important;
        }

        body.dark-mode main thead th {
            background: #1e293b !important;
            border-color: #334155 !important;
            color: #cbd5e1 !important;
        }

        body.dark-mode main tbody td {
            background: #111827 !important;
            border-color: #24334d !important;
        }

        body.dark-mode main .import-review-page .import-review-summary {
            border-color: #334155 !important;
            background: #111827 !important;
        }

        body.dark-mode main .import-review-page .import-review-summary p {
            color: #e2e8f0 !important;
        }

        body.dark-mode main .import-review-page .import-review-table {
            border-color: #24334d !important;
            background: #111827 !important;
        }

        body.dark-mode main .import-review-page .import-review-table > div:first-child {
            border-color: #24334d !important;
        }

        body.dark-mode main .import-review-page .import-review-table thead {
            background: #1e293b !important;
        }

        body.dark-mode main .import-review-page .import-review-table th,
        body.dark-mode main .import-review-page .import-review-table td {
            border-color: #24334d !important;
            color: #cbd5e1 !important;
        }

        body.dark-mode main .import-review-page .import-review-field {
            border-color: #334155 !important;
            background: #1e293b !important;
        }

        body.dark-mode main .import-review-page .import-review-family-summary {
            border-color: #334155 !important;
        }

        body.dark-mode main .import-review-page .import-review-family-summary p {
            color: #e2e8f0 !important;
        }

        body.dark-mode main .import-review-page .import-review-family-card {
            border-color: #334155 !important;
            background: #1e293b !important;
        }

        body.dark-mode main .import-review-page .import-review-resident {
            border-color: #334155 !important;
        }

        body.dark-mode main .import-review-page .import-review-field dt {
            color: #94a3b8 !important;
        }

        body.dark-mode main .import-review-page .import-review-field dd {
            color: #e2e8f0 !important;
        }

        body.dark-mode main input,
        body.dark-mode main select,
        body.dark-mode main textarea {
            border-color: #334155 !important;
            background: #1e293b !important;
            color: #f8fafc !important;
        }

        body.dark-mode main input::placeholder,
        body.dark-mode main textarea::placeholder {
            color: #8fa5c0 !important;
        }

        body.dark-mode #sidebar a:hover,
        body.dark-mode header.sticky button:hover,
        body.dark-mode header.sticky a:hover {
            background: #1e293b !important;
            color: #f8fafc !important;
        }

        body.dark-mode #sidebar a.sidebar-active {
            background: #078f83 !important;
            color: #ffffff !important;
        }

        body.dark-mode #sidebar a.sidebar-link:not(.sidebar-active) {
            color: #c1cfde !important;
        }

        body.dark-mode #sidebar a.sidebar-link:not(.sidebar-active):hover {
            background: #1e293b !important;
            color: #ffffff !important;
        }

        body.dark-mode #sidebar .sidebar-brand,
        body.dark-mode #sidebar .sidebar-footer {
            border-color: #24334d !important;
        }

        body.dark-mode #sidebar button[type="submit"] {
            border-color: #334155 !important;
            background: #1e293b !important;
            color: #e2e8f0 !important;
        }

        body.dark-mode #sidebar button[type="submit"]:hover {
            border-color: #64748b !important;
            background: #334155 !important;
            color: #ffffff !important;
        }

        #sidebar {
            overflow: hidden;
            border-color: rgba(255, 255, 255, 0.08);
            background:
                radial-gradient(ellipse at 12% 0%, rgba(108, 117, 132, 0.22), transparent 38%),
                linear-gradient(160deg, #24262d 0%, #171a20 48%, #101217 100%);
            box-shadow: 12px 0 36px rgba(13, 16, 22, 0.22);
        }

        #sidebar [hidden] {
            display: none !important;
        }

        #sidebar .sidebar-brand {
            height: 4.5rem;
            gap: 0.7rem;
            border-color: rgba(255, 255, 255, 0.08);
            padding-left: 1rem;
            padding-right: 0.75rem;
        }

        #sidebar .sidebar-brand-logo {
            border-color: rgba(255, 255, 255, 0.14);
            background: rgba(255, 255, 255, 0.08);
        }

        #sidebar .sidebar-brand-copy p:first-child {
            letter-spacing: 0.08em;
        }

        #sidebar .sidebar-notification-badge {
            position: absolute;
            top: 0.05rem;
            right: 0.02rem;
            display: grid;
            min-width: 0.95rem;
            height: 0.95rem;
            place-items: center;
            border: 1px solid #202229;
            border-radius: 9999px;
            background: #ef233c;
            padding: 0 0.2rem;
            color: #fff;
            font-size: 0.55rem;
            font-weight: 800;
            line-height: 1;
        }

        #sidebar .sidebar-search {
            display: flex;
            height: 2.25rem;
            align-items: center;
            gap: 0.55rem;
            margin: 0.35rem 0.85rem 0.7rem;
            padding: 0 0.7rem;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.065);
            color: #aeb3bd;
        }

        #sidebar .sidebar-user-card {
            display: flex;
            min-width: 0;
            align-items: center;
            gap: 0.7rem;
            margin: 0.75rem 0.85rem 0.45rem;
            padding: 0.6rem 0.65rem;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 0.75rem;
            background: rgba(255, 255, 255, 0.055);
            color: #f3f4f6;
            transition: background-color 180ms ease, border-color 180ms ease;
        }

        #sidebar .sidebar-user-card:hover {
            border-color: rgba(255, 255, 255, 0.16);
            background: rgba(255, 255, 255, 0.09);
        }

        #sidebar .sidebar-user-photo {
            width: 2.5rem;
            height: 2.5rem;
            flex: 0 0 2.5rem;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 9999px;
            object-fit: cover;
        }

        #sidebar .sidebar-user-fallback {
            display: grid;
            width: 2.5rem;
            height: 2.5rem;
            flex: 0 0 2.5rem;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 9999px;
            background: linear-gradient(145deg, #1d7f79, #315c75);
            color: #fff;
            font-size: 0.75rem;
            font-weight: 800;
        }

        #sidebar .sidebar-user-copy {
            min-width: 0;
        }

        #sidebar .sidebar-search:focus-within {
            border-color: rgba(248, 64, 77, 0.65);
            box-shadow: 0 0 0 3px rgba(239, 31, 48, 0.12);
        }

        #sidebar .sidebar-search svg {
            width: 0.95rem;
            height: 0.95rem;
            flex: 0 0 auto;
        }

        #sidebar .sidebar-search input {
            width: 100%;
            min-width: 0;
            border: 0 !important;
            outline: 0;
            background: transparent !important;
            box-shadow: none !important;
            color: #f3f4f6 !important;
            font-size: 0.7rem;
        }

        #sidebar .sidebar-search input::placeholder {
            color: #9da3ad;
        }

        #sidebar-nav {
            padding: 0.45rem 0.7rem 0.9rem;
            scrollbar-color: rgba(255, 255, 255, 0.18) transparent;
            scrollbar-width: thin;
        }

        #sidebar .sidebar-section-label {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            margin: 0.95rem 0.25rem 0.4rem;
            padding: 0.55rem 0.35rem 0.25rem;
            border-top: 1px solid rgba(255, 255, 255, 0.085);
            color: #858b96;
            font-size: 0.58rem;
            font-weight: 800;
            letter-spacing: 0.16em;
        }

        #sidebar .sidebar-section-label:first-child {
            margin-top: 0.15rem;
            border-top: 0;
        }

        #sidebar .sidebar-link {
            min-height: 2.35rem;
            gap: 0.65rem;
            margin-bottom: 0.18rem;
            padding: 0.45rem 0.65rem;
            border-radius: 0.55rem;
            color: #c6c8ce;
            font-size: 0.77rem;
            font-weight: 500;
        }

        #sidebar .sidebar-link svg {
            box-sizing: content-box;
            width: 0.88rem;
            height: 0.88rem;
            padding: 0.34rem;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.09);
            color: #d7d9de;
            transition: background-color 180ms ease, color 180ms ease, transform 180ms ease;
        }

        #sidebar .sidebar-link:not(.sidebar-active):hover {
            background: rgba(255, 255, 255, 0.075);
            color: #fff;
        }

        #sidebar .sidebar-link:not(.sidebar-active):hover svg {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            transform: scale(1.05);
        }

        #sidebar a.sidebar-active,
        #sidebar a.sidebar-active:hover {
            background: linear-gradient(100deg, #ef233c, #d9102a);
            color: #fff;
            box-shadow: 0 5px 14px rgba(226, 23, 47, 0.25);
        }

        #sidebar a.sidebar-active svg {
            background: rgba(255, 255, 255, 0.18);
            color: #fff;
        }

        #sidebar .sidebar-footer {
            border-color: rgba(255, 255, 255, 0.09);
            padding: 0.75rem;
        }

        #sidebar .sidebar-footer button[type="submit"] {
            width: 100%;
            justify-content: flex-start;
            border-color: rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.055);
            color: #c6c8ce;
            font-size: 0.77rem;
        }

        #sidebar .sidebar-footer button[type="submit"]:hover {
            border-color: rgba(239, 35, 60, 0.45);
            background: rgba(239, 35, 60, 0.14);
            color: #ffc1c8;
        }

        body.sidebar-collapsed #sidebar .sidebar-link svg {
            width: 1rem;
            height: 1rem;
            padding: 0.38rem;
        }

        body.sidebar-collapsed #sidebar .sidebar-footer button[type="submit"] {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
        }

        body.dark-mode #sidebar {
            border-color: rgba(255, 255, 255, 0.08);
            background:
                radial-gradient(ellipse at 12% 0%, rgba(108, 117, 132, 0.22), transparent 38%),
                linear-gradient(160deg, #24262d 0%, #171a20 48%, #101217 100%);
        }

        body.dark-mode #sidebar .sidebar-link:not(.sidebar-active):hover {
            background: rgba(255, 255, 255, 0.075) !important;
        }

        body.dark-mode #sidebar a.sidebar-active,
        body.dark-mode #sidebar a.sidebar-active:hover {
            background: linear-gradient(100deg, #ef233c, #d9102a) !important;
            color: #fff !important;
        }

        @media (max-width: 1023px) {
            #sidebar .sidebar-brand-copy {
                display: block;
            }
        }

        body.bss-glass-layout #app-shell > header.sticky {
            display: none;
        }

        #bss-topbar {
            position: sticky;
            z-index: 20;
            top: 0;
            margin-left: 0;
            padding: 0.65rem 1.25rem;
            background: transparent;
        }

        body:not(.bss-glass-layout) #bss-topbar {
            display: none;
        }

        body.family-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        body.family-layout main select,
        body.family-layout main textarea {
            border-color: #d7c8b3 !important;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.96), rgba(245, 238, 227, 0.92)) !important;
            box-shadow: inset 0 2px 4px rgba(67, 48, 31, 0.08), 0 4px 9px rgba(67, 48, 31, 0.1) !important;
            transition: border-color 180ms ease, box-shadow 180ms ease, transform 180ms ease;
        }

        body.family-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        body.family-layout main select:focus,
        body.family-layout main textarea:focus {
            border-color: #a45e37 !important;
            box-shadow: inset 0 1px 3px rgba(67, 48, 31, 0.06), 0 0 0 3px rgba(164, 94, 55, 0.13), 0 7px 14px rgba(67, 48, 31, 0.12) !important;
            transform: translateY(-1px);
        }

        body.dark-mode.family-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        body.dark-mode.family-layout main select,
        body.dark-mode.family-layout main textarea {
            border-color: #475569 !important;
            background: linear-gradient(145deg, #253247, #1a2638) !important;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.3), 0 4px 10px rgba(0, 0, 0, 0.22) !important;
        }

        body.dark-mode.family-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        body.dark-mode.family-layout main select:focus,
        body.dark-mode.family-layout main textarea:focus {
            border-color: #d49a73 !important;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.24), 0 0 0 3px rgba(212, 154, 115, 0.18), 0 7px 14px rgba(0, 0, 0, 0.28) !important;
        }

        body.aparatur-layout main .aparatur-page {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            margin: -0.5rem;
            padding: clamp(1rem, 2.2vw, 2rem);
            border: 1px solid rgba(255, 255, 255, 0.62);
            border-radius: 1.5rem;
            background: rgba(235, 225, 210, 0.22);
        }

        body.aparatur-layout main .aparatur-page::before {
            position: absolute;
            z-index: -1;
            inset: 0;
            background:
                linear-gradient(115deg, rgba(247, 239, 226, 0.84), rgba(235, 226, 211, 0.68) 52%, rgba(245, 232, 214, 0.8)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
            content: '';
            filter: blur(2px);
            transform: scale(1.02);
        }

        body.aparatur-layout main .aparatur-page-header {
            padding: 1.1rem 1.25rem;
            border: 1px solid rgba(255, 255, 255, 0.74);
            border-radius: 1.1rem;
            background: rgba(255, 250, 243, 0.57);
            box-shadow: 0 10px 28px rgba(67, 48, 31, 0.08);
            backdrop-filter: blur(18px) saturate(125%);
        }

        body.aparatur-layout main .aparatur-card {
            border: 1px solid rgba(255, 255, 255, 0.76);
            border-radius: 1rem;
            background: rgba(255, 252, 247, 0.72);
            box-shadow: 0 12px 30px rgba(67, 48, 31, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(18px) saturate(130%);
            -webkit-backdrop-filter: blur(18px) saturate(130%);
        }

        body.aparatur-layout main .aparatur-page h1,
        body.aparatur-layout main .aparatur-page h2,
        body.aparatur-layout main .aparatur-page h3,
        body.aparatur-layout main .aparatur-page label {
            color: #293d45;
        }

        body.aparatur-layout main .aparatur-page p,
        body.aparatur-layout main .aparatur-page dt,
        body.aparatur-layout main .aparatur-page .text-slate-500,
        body.aparatur-layout main .aparatur-page .text-slate-600,
        body.aparatur-layout main .aparatur-page .text-slate-700 {
            color: #59696d;
        }

        body.aparatur-layout main .aparatur-page .text-emerald-700,
        body.aparatur-layout main .aparatur-page .text-emerald-800 {
            color: #4f8178;
        }

        body.aparatur-layout main .aparatur-page thead th {
            background: rgba(239, 232, 220, 0.58);
            color: #697779;
        }

        body.aparatur-layout main .aparatur-page tbody td {
            background: transparent;
            color: #34494d;
        }

        body.aparatur-layout main .aparatur-page tbody tr {
            border-color: rgba(121, 104, 85, 0.14);
        }

        body.aparatur-layout main .aparatur-page tbody tr:hover {
            background: rgba(255, 255, 255, 0.36);
        }

        body.aparatur-layout main .aparatur-status {
            display: inline-flex;
            align-items: center;
            border-radius: 9999px;
            padding: 0.3rem 0.65rem;
            font-size: 0.7rem;
            font-weight: 700;
        }

        body.aparatur-layout main .aparatur-status--active {
            background: rgba(79, 129, 120, 0.14);
            color: #367366;
        }

        body.aparatur-layout main .aparatur-status--inactive {
            background: rgba(121, 104, 85, 0.12);
            color: #6b7474;
        }

        body.aparatur-layout main .aparatur-detail-link {
            border: 1px solid rgba(82, 123, 145, 0.2);
            background: rgba(82, 123, 145, 0.1);
            color: #527b91;
            transition: background-color 180ms ease, color 180ms ease;
        }

        body.aparatur-layout main .aparatur-detail-link:hover {
            background: rgba(82, 123, 145, 0.2);
            color: #314c5b;
        }

        body.aparatur-layout main .aparatur-pagination {
            border-color: rgba(121, 104, 85, 0.16);
        }

        body.aparatur-layout main .aparatur-page .aparatur-primary-action {
            border: 1px solid #a45e37;
            background: #a45e37;
            color: #fff;
            box-shadow: 0 6px 18px rgba(67, 48, 31, 0.14);
        }

        body.aparatur-layout main .aparatur-page .aparatur-primary-action:hover {
            border-color: #874b2d;
            background: #874b2d;
        }

        body.aparatur-layout main .aparatur-page .aparatur-secondary-action {
            border: 1px solid rgba(164, 94, 55, 0.24);
            background: rgba(255, 255, 255, 0.58);
            color: #8d563a;
        }

        body.aparatur-layout main .aparatur-page .aparatur-secondary-action:hover {
            background: rgba(255, 255, 255, 0.82);
            color: #704329;
        }

        body.aparatur-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        body.aparatur-layout main select,
        body.aparatur-layout main textarea,
        body.aparatur-layout main input[type="file"] {
            border-color: #d7c8b3 !important;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.96), rgba(245, 238, 227, 0.92)) !important;
            box-shadow: inset 0 2px 4px rgba(67, 48, 31, 0.08), 0 4px 9px rgba(67, 48, 31, 0.1) !important;
            transition: border-color 180ms ease, box-shadow 180ms ease, transform 180ms ease;
        }

        body.aparatur-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        body.aparatur-layout main select:focus,
        body.aparatur-layout main textarea:focus,
        body.aparatur-layout main input[type="file"]:focus {
            border-color: #a45e37 !important;
            box-shadow: inset 0 1px 3px rgba(67, 48, 31, 0.06), 0 0 0 3px rgba(164, 94, 55, 0.13), 0 7px 14px rgba(67, 48, 31, 0.12) !important;
            transform: translateY(-1px);
        }

        body.dark-mode.aparatur-layout main .aparatur-page {
            border-color: rgba(71, 85, 105, 0.45);
            background: rgba(2, 6, 23, 0.28);
        }

        body.dark-mode.aparatur-layout main .aparatur-page::before {
            background:
                linear-gradient(115deg, rgba(2, 6, 23, 0.9), rgba(15, 23, 42, 0.84) 52%, rgba(17, 24, 39, 0.9)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
        }

        body.dark-mode.aparatur-layout main .aparatur-page-header,
        body.dark-mode.aparatur-layout main .aparatur-card {
            border-color: rgba(71, 85, 105, 0.58) !important;
            background: rgba(17, 24, 39, 0.82) !important;
            color: #e2e8f0 !important;
        }

        body.dark-mode.aparatur-layout main .aparatur-page h1,
        body.dark-mode.aparatur-layout main .aparatur-page h2,
        body.dark-mode.aparatur-layout main .aparatur-page h3,
        body.dark-mode.aparatur-layout main .aparatur-page label,
        body.dark-mode.aparatur-layout main .aparatur-page p,
        body.dark-mode.aparatur-layout main .aparatur-page dt,
        body.dark-mode.aparatur-layout main .aparatur-page dd,
        body.dark-mode.aparatur-layout main .aparatur-page tbody td {
            color: #e2e8f0 !important;
        }

        body.dark-mode.aparatur-layout main .aparatur-page thead th {
            background: rgba(30, 41, 59, 0.9) !important;
            color: #cbd5e1 !important;
        }

        body.dark-mode.aparatur-layout main .aparatur-page tbody td {
            background: transparent !important;
            border-color: #334155 !important;
        }

        body.dark-mode.aparatur-layout main .aparatur-page .aparatur-secondary-action {
            border-color: rgba(240, 177, 139, 0.3);
            background: rgba(164, 94, 55, 0.16);
            color: #f0b18b;
        }

        body.dark-mode.aparatur-layout main .aparatur-page .aparatur-secondary-action:hover {
            background: rgba(164, 94, 55, 0.28);
            color: #ffe4d2;
        }

        body.dark-mode.aparatur-layout main .aparatur-page tbody tr:hover {
            background: rgba(51, 65, 85, 0.48);
        }

        body.dark-mode.aparatur-layout main .aparatur-status--active {
            background: rgba(16, 185, 129, 0.16);
            color: #6ee7b7;
        }

        body.dark-mode.aparatur-layout main .aparatur-status--inactive {
            background: rgba(148, 163, 184, 0.14);
            color: #cbd5e1;
        }

        body.dark-mode.aparatur-layout main .aparatur-detail-link {
            border-color: rgba(125, 211, 252, 0.2);
            background: rgba(125, 211, 252, 0.1);
            color: #7dd3fc;
        }

        body.dark-mode.aparatur-layout main .aparatur-detail-link:hover {
            background: rgba(125, 211, 252, 0.2);
            color: #e0f2fe;
        }

        body.dark-mode.aparatur-layout main .aparatur-pagination {
            border-color: #334155 !important;
        }

        body.dark-mode.aparatur-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        body.dark-mode.aparatur-layout main select,
        body.dark-mode.aparatur-layout main textarea,
        body.dark-mode.aparatur-layout main input[type="file"] {
            border-color: #475569 !important;
            background: linear-gradient(145deg, #253247, #1a2638) !important;
            color: #f1f5f9 !important;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.3), 0 4px 10px rgba(0, 0, 0, 0.22) !important;
        }

        body.dark-mode.aparatur-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        body.dark-mode.aparatur-layout main select:focus,
        body.dark-mode.aparatur-layout main textarea:focus,
        body.dark-mode.aparatur-layout main input[type="file"]:focus {
            border-color: #d49a73 !important;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.24), 0 0 0 3px rgba(212, 154, 115, 0.18), 0 7px 14px rgba(0, 0, 0, 0.28) !important;
        }

        body.desil-layout main .desil-page {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            margin: -0.5rem;
            padding: clamp(1rem, 2.2vw, 2rem);
            border: 1px solid rgba(255, 255, 255, 0.62);
            border-radius: 1.5rem;
            background: rgba(235, 225, 210, 0.22);
        }

        body.desil-layout main .desil-page::before {
            position: absolute;
            z-index: -1;
            inset: 0;
            background:
                linear-gradient(115deg, rgba(247, 239, 226, 0.84), rgba(235, 226, 211, 0.68) 52%, rgba(245, 232, 214, 0.8)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
            content: '';
            filter: blur(2px);
            transform: scale(1.02);
        }

        body.desil-layout main .desil-page-header {
            padding: 1.1rem 1.25rem;
            border: 1px solid rgba(255, 255, 255, 0.74);
            border-radius: 1.1rem;
            background: rgba(255, 250, 243, 0.57);
            box-shadow: 0 10px 28px rgba(67, 48, 31, 0.08);
            backdrop-filter: blur(18px) saturate(125%);
        }

        body.desil-layout main .desil-page-header h1,
        body.desil-layout main .desil-page .desil-heading {
            color: #293d45;
        }

        body.desil-layout main .desil-page-header p,
        body.desil-layout main .desil-page .desil-muted {
            color: #59696d;
        }

        body.desil-layout main .desil-page-header .desil-eyebrow,
        body.desil-layout main .desil-page .desil-eyebrow {
            color: #a45e37;
        }

        body.desil-layout main .desil-page .desil-index-card,
        body.desil-layout main .desil-page .desil-summary-card,
        body.desil-layout main .desil-page .desil-chart-card,
        body.desil-layout main .desil-page .desil-detail-card {
            border: 1px solid rgba(255, 255, 255, 0.76);
            border-radius: 1rem;
            background: rgba(255, 252, 247, 0.72);
            box-shadow: 0 12px 30px rgba(67, 48, 31, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(18px) saturate(130%);
            -webkit-backdrop-filter: blur(18px) saturate(130%);
        }

        body.desil-layout main .desil-page-header {
            border: 1px solid rgba(255, 255, 255, 0.74);
            border-radius: 1.1rem;
            background: rgba(255, 250, 243, 0.57);
            box-shadow: 0 10px 28px rgba(67, 48, 31, 0.08);
            backdrop-filter: blur(18px) saturate(125%);
        }

        body.desil-layout main .desil-page .desil-index-card h2,
        body.desil-layout main .desil-page .desil-summary-card h2,
        body.desil-layout main .desil-page .desil-chart-card h2,
        body.desil-layout main .desil-page .desil-detail-card h2 {
            color: #293d45;
        }

        body.desil-layout main .desil-page .desil-index-card p,
        body.desil-layout main .desil-page .desil-summary-card p,
        body.desil-layout main .desil-page .desil-chart-card p,
        body.desil-layout main .desil-page .desil-detail-card p {
            color: #59696d;
        }

        body.desil-layout main .desil-page .desil-period-badge,
        body.desil-layout main .desil-page .desil-summary-badge {
            border-color: rgba(79, 129, 120, 0.24);
            background: rgba(222, 238, 229, 0.68);
            color: #4f8178;
        }

        body.desil-layout main .desil-page .desil-period-badge p,
        body.desil-layout main .desil-page .desil-summary-badge p {
            color: #4f8178;
        }

        body.desil-layout main .desil-page .desil-chart-track,
        body.desil-layout main .desil-page .desil-form-panel {
            border-color: rgba(121, 104, 85, 0.17);
            background: rgba(239, 232, 220, 0.48);
        }

        body.desil-layout main .desil-page table thead th {
            background: rgba(239, 232, 220, 0.58);
            color: #697779;
        }

        body.desil-layout main .desil-page table tbody td {
            background: transparent;
            color: #34494d;
        }

        body.desil-layout main .desil-page table tbody tr {
            border-color: rgba(121, 104, 85, 0.14);
        }

        body.desil-layout main .desil-page table tbody tr:hover {
            background: rgba(255, 255, 255, 0.36);
        }

        body.desil-layout main .desil-page a.desil-link {
            color: #a45e37;
        }

        body.desil-layout main .desil-page a.desil-secondary-action {
            border: 1px solid rgba(164, 94, 55, 0.24);
            background: rgba(255, 255, 255, 0.58);
            color: #8d563a;
        }

        body.desil-layout main .desil-page a.desil-secondary-action:hover {
            background: rgba(255, 255, 255, 0.82);
            color: #704329;
        }

        body.desil-layout main .desil-page button.desil-primary-action {
            border: 1px solid #a45e37;
            border-radius: 0.75rem;
            background: #a45e37;
            color: #fff;
            box-shadow: 0 6px 18px rgba(67, 48, 31, 0.14);
        }

        body.desil-layout main .desil-page button.desil-primary-action:hover {
            border-color: #874b2d;
            background: #874b2d;
        }

        body.desil-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        body.desil-layout main select,
        body.desil-layout main textarea {
            border-color: #d7c8b3 !important;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.96), rgba(245, 238, 227, 0.92)) !important;
            box-shadow: inset 0 2px 4px rgba(67, 48, 31, 0.08), 0 4px 9px rgba(67, 48, 31, 0.1) !important;
            transition: border-color 180ms ease, box-shadow 180ms ease, transform 180ms ease;
        }

        body.desil-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        body.desil-layout main select:focus,
        body.desil-layout main textarea:focus {
            border-color: #a45e37 !important;
            box-shadow: inset 0 1px 3px rgba(67, 48, 31, 0.06), 0 0 0 3px rgba(164, 94, 55, 0.13), 0 7px 14px rgba(67, 48, 31, 0.12) !important;
            transform: translateY(-1px);
        }

        body.dark-mode.desil-layout main .desil-page {
            border-color: rgba(71, 85, 105, 0.45);
            background: rgba(2, 6, 23, 0.28);
        }

        body.dark-mode.desil-layout main .desil-page::before {
            background:
                linear-gradient(115deg, rgba(2, 6, 23, 0.9), rgba(15, 23, 42, 0.84) 52%, rgba(17, 24, 39, 0.9)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
        }

        body.dark-mode.desil-layout main .desil-page-header,
        body.dark-mode.desil-layout main .desil-page .desil-index-card,
        body.dark-mode.desil-layout main .desil-page .desil-summary-card,
        body.dark-mode.desil-layout main .desil-page .desil-chart-card,
        body.dark-mode.desil-layout main .desil-page .desil-detail-card {
            border-color: rgba(71, 85, 105, 0.58) !important;
            background: rgba(17, 24, 39, 0.82) !important;
            color: #e2e8f0 !important;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.24), inset 0 1px 0 rgba(255, 255, 255, 0.04) !important;
        }

        body.dark-mode.desil-layout main .desil-page-header h1,
        body.dark-mode.desil-layout main .desil-page-header p,
        body.dark-mode.desil-layout main .desil-page .desil-index-card h2,
        body.dark-mode.desil-layout main .desil-page .desil-index-card p,
        body.dark-mode.desil-layout main .desil-page .desil-summary-card h2,
        body.dark-mode.desil-layout main .desil-page .desil-summary-card p,
        body.dark-mode.desil-layout main .desil-page .desil-chart-card h2,
        body.dark-mode.desil-layout main .desil-page .desil-chart-card p,
        body.dark-mode.desil-layout main .desil-page .desil-detail-card h2,
        body.dark-mode.desil-layout main .desil-page .desil-detail-card p,
        body.dark-mode.desil-layout main .desil-page label,
        body.dark-mode.desil-layout main .desil-page table tbody td {
            color: #e2e8f0 !important;
        }

        body.dark-mode.desil-layout main .desil-page .desil-eyebrow,
        body.dark-mode.desil-layout main .desil-page-header .desil-eyebrow {
            color: #f0b18b !important;
        }

        body.dark-mode.desil-layout main .desil-page .desil-period-badge,
        body.dark-mode.desil-layout main .desil-page .desil-summary-badge {
            border-color: rgba(79, 129, 120, 0.35) !important;
            background: rgba(19, 78, 74, 0.5) !important;
        }

        body.dark-mode.desil-layout main .desil-page .desil-period-badge p,
        body.dark-mode.desil-layout main .desil-page .desil-summary-badge p {
            color: #ccfbf1 !important;
        }

        body.dark-mode.desil-layout main .desil-page .desil-chart-track,
        body.dark-mode.desil-layout main .desil-page .desil-form-panel {
            border-color: #475569 !important;
            background: rgba(30, 41, 59, 0.74) !important;
        }

        body.dark-mode.desil-layout main .desil-page table thead th {
            background: rgba(30, 41, 59, 0.9) !important;
            color: #cbd5e1 !important;
        }

        body.dark-mode.desil-layout main .desil-page table tbody td {
            background: transparent !important;
            border-color: #334155 !important;
        }

        body.dark-mode.desil-layout main .desil-page table tbody tr:hover {
            background: rgba(51, 65, 85, 0.48);
        }

        body.dark-mode.desil-layout main .desil-page a.desil-link {
            color: #f0b18b !important;
        }

        body.dark-mode.desil-layout main .desil-page a.desil-secondary-action {
            border-color: rgba(240, 177, 139, 0.3);
            background: rgba(164, 94, 55, 0.16);
            color: #f0b18b;
        }

        body.dark-mode.desil-layout main .desil-page a.desil-secondary-action:hover {
            background: rgba(164, 94, 55, 0.28);
            color: #ffe4d2;
        }

        body.dark-mode.desil-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        body.dark-mode.desil-layout main select,
        body.dark-mode.desil-layout main textarea {
            border-color: #475569 !important;
            background: linear-gradient(145deg, #253247, #1a2638) !important;
            color: #f1f5f9 !important;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.3), 0 4px 10px rgba(0, 0, 0, 0.22) !important;
        }

        body.dark-mode.desil-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        body.dark-mode.desil-layout main select:focus,
        body.dark-mode.desil-layout main textarea:focus {
            border-color: #d49a73 !important;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.24), 0 0 0 3px rgba(212, 154, 115, 0.18), 0 7px 14px rgba(0, 0, 0, 0.28) !important;
        }

        body.penduduk-layout main .penduduk-page {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            margin: -0.5rem;
            padding: clamp(1rem, 2.2vw, 2rem);
            border: 1px solid rgba(255, 255, 255, 0.62);
            border-radius: 1.5rem;
            background: rgba(235, 225, 210, 0.22);
        }

        body.penduduk-layout main .penduduk-page::before {
            position: absolute;
            z-index: -1;
            inset: 0;
            background:
                linear-gradient(115deg, rgba(247, 239, 226, 0.84), rgba(235, 226, 211, 0.68) 52%, rgba(245, 232, 214, 0.8)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
            content: '';
            filter: blur(2px);
            transform: scale(1.02);
        }

        body.penduduk-layout main .penduduk-page-header {
            padding: 1.1rem 1.25rem;
            border: 1px solid rgba(255, 255, 255, 0.74);
            border-radius: 1.1rem;
            background: rgba(255, 250, 243, 0.57);
            box-shadow: 0 10px 28px rgba(67, 48, 31, 0.08);
            backdrop-filter: blur(18px) saturate(125%);
            -webkit-backdrop-filter: blur(18px) saturate(125%);
        }

        body.penduduk-layout main .penduduk-card {
            border: 1px solid rgba(255, 255, 255, 0.76);
            border-radius: 1rem;
            background: rgba(255, 252, 247, 0.72);
            box-shadow: 0 12px 30px rgba(67, 48, 31, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(18px) saturate(130%);
            -webkit-backdrop-filter: blur(18px) saturate(130%);
        }

        body.penduduk-layout main .penduduk-page h1,
        body.penduduk-layout main .penduduk-page h2,
        body.penduduk-layout main .penduduk-page h3,
        body.penduduk-layout main .penduduk-page label {
            color: #293d45;
        }

        body.penduduk-layout main .penduduk-page .text-amber-700 {
            color: #a45e37;
        }

        body.penduduk-layout main .penduduk-page p,
        body.penduduk-layout main .penduduk-page dt,
        body.penduduk-layout main .penduduk-page .text-slate-500,
        body.penduduk-layout main .penduduk-page .text-slate-600,
        body.penduduk-layout main .penduduk-page .text-slate-700 {
            color: #66736f;
        }

        body.penduduk-layout main .penduduk-page thead th {
            background: rgba(236, 229, 217, 0.78);
            color: #65736f;
        }

        body.penduduk-layout main .penduduk-page tbody td {
            color: #344b4c;
        }

        body.penduduk-layout main .penduduk-page tbody tr {
            border-color: rgba(126, 112, 91, 0.14);
        }

        body.penduduk-layout main .penduduk-page tbody tr:hover {
            background: rgba(255, 255, 255, 0.42);
        }

        body.penduduk-layout main .penduduk-page .penduduk-primary-action {
            border: 1px solid rgba(52, 94, 99, 0.22);
            background: linear-gradient(135deg, #527b79, #365f63);
            color: #fff;
            box-shadow: 0 7px 16px rgba(38, 76, 80, 0.2);
        }

        body.penduduk-layout main .penduduk-page .penduduk-primary-action:hover {
            background: linear-gradient(135deg, #426d6d, #294f54);
        }

        body.penduduk-layout main .penduduk-page .penduduk-secondary-action {
            border: 1px solid rgba(82, 123, 145, 0.24);
            background: rgba(255, 255, 255, 0.58);
            color: #446a72;
        }

        body.penduduk-layout main .penduduk-page .penduduk-secondary-action:hover {
            background: rgba(255, 255, 255, 0.86);
            color: #314c5b;
        }

        body.penduduk-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        body.penduduk-layout main select,
        body.penduduk-layout main textarea {
            border-color: #d7c8b3 !important;
            border-radius: 0.65rem;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.96), rgba(245, 238, 227, 0.92)) !important;
            box-shadow: inset 0 2px 4px rgba(67, 48, 31, 0.08), 0 4px 9px rgba(67, 48, 31, 0.1) !important;
            transition: border-color 180ms ease, box-shadow 180ms ease, transform 180ms ease;
        }

        body.penduduk-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        body.penduduk-layout main select:focus,
        body.penduduk-layout main textarea:focus {
            border-color: #a45e37 !important;
            box-shadow: inset 0 1px 3px rgba(67, 48, 31, 0.06), 0 0 0 3px rgba(164, 94, 55, 0.13), 0 7px 14px rgba(67, 48, 31, 0.12) !important;
            transform: translateY(-1px);
        }

        body.dark-mode.penduduk-layout main .penduduk-page {
            border-color: rgba(71, 85, 105, 0.45);
            background: rgba(2, 6, 23, 0.28);
        }

        body.dark-mode.penduduk-layout main .penduduk-page::before {
            background:
                linear-gradient(115deg, rgba(2, 6, 23, 0.9), rgba(15, 23, 42, 0.84) 52%, rgba(17, 24, 39, 0.9)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
        }

        body.dark-mode.penduduk-layout main .penduduk-page-header,
        body.dark-mode.penduduk-layout main .penduduk-card {
            border-color: rgba(71, 85, 105, 0.58) !important;
            background: rgba(17, 24, 39, 0.82) !important;
            color: #e2e8f0 !important;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.24), inset 0 1px 0 rgba(255, 255, 255, 0.04) !important;
        }

        body.dark-mode.penduduk-layout main .penduduk-page h1,
        body.dark-mode.penduduk-layout main .penduduk-page h2,
        body.dark-mode.penduduk-layout main .penduduk-page h3,
        body.dark-mode.penduduk-layout main .penduduk-page label,
        body.dark-mode.penduduk-layout main .penduduk-page p,
        body.dark-mode.penduduk-layout main .penduduk-page dt,
        body.dark-mode.penduduk-layout main .penduduk-page dd,
        body.dark-mode.penduduk-layout main .penduduk-page tbody td,
        body.dark-mode.penduduk-layout main .penduduk-page .text-slate-500,
        body.dark-mode.penduduk-layout main .penduduk-page .text-slate-600,
        body.dark-mode.penduduk-layout main .penduduk-page .text-slate-700,
        body.dark-mode.penduduk-layout main .penduduk-page .text-slate-800,
        body.dark-mode.penduduk-layout main .penduduk-page .text-slate-900 {
            color: #e2e8f0 !important;
        }

        body.dark-mode.penduduk-layout main .penduduk-page thead th {
            background: rgba(30, 41, 59, 0.9) !important;
            color: #cbd5e1 !important;
        }

        body.dark-mode.penduduk-layout main .penduduk-page tbody td {
            background: transparent !important;
            border-color: #334155 !important;
        }

        body.dark-mode.penduduk-layout main .penduduk-page tbody tr:hover {
            background: rgba(51, 65, 85, 0.48);
        }

        body.dark-mode.penduduk-layout main .penduduk-page .penduduk-secondary-action {
            border-color: rgba(240, 177, 139, 0.3);
            background: rgba(164, 94, 55, 0.16);
            color: #f0b18b;
        }

        body.dark-mode.penduduk-layout main .penduduk-page .penduduk-secondary-action:hover {
            background: rgba(164, 94, 55, 0.28);
            color: #ffe4d2;
        }

        body.dark-mode.penduduk-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        body.dark-mode.penduduk-layout main select,
        body.dark-mode.penduduk-layout main textarea {
            border-color: #475569 !important;
            background: linear-gradient(145deg, #253247, #1a2638) !important;
            color: #f1f5f9 !important;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.3), 0 4px 10px rgba(0, 0, 0, 0.22) !important;
        }

        body.dark-mode.penduduk-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        body.dark-mode.penduduk-layout main select:focus,
        body.dark-mode.penduduk-layout main textarea:focus {
            border-color: #d49a73 !important;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.24), 0 0 0 3px rgba(212, 154, 115, 0.18), 0 7px 14px rgba(0, 0, 0, 0.28) !important;
        }

        body.rumah-detail-layout main .house-detail-page {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            margin: -0.5rem;
            padding: clamp(1rem, 2.2vw, 2rem);
            border: 1px solid rgba(255, 255, 255, 0.62);
            border-radius: 1.5rem;
            background: rgba(235, 225, 210, 0.22);
        }

        body.rumah-detail-layout main .house-detail-page::before {
            position: absolute;
            z-index: -1;
            inset: 0;
            background:
                linear-gradient(115deg, rgba(247, 239, 226, 0.84), rgba(235, 226, 211, 0.68) 52%, rgba(245, 232, 214, 0.8)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
            content: '';
            filter: blur(2px);
            transform: scale(1.02);
        }

        body.rumah-detail-layout main .house-detail-page-header {
            padding: 1.1rem 1.25rem;
            border: 1px solid rgba(255, 255, 255, 0.74);
            border-radius: 1.1rem;
            background: rgba(255, 250, 243, 0.57);
            box-shadow: 0 10px 28px rgba(67, 48, 31, 0.08);
            backdrop-filter: blur(18px) saturate(125%);
            -webkit-backdrop-filter: blur(18px) saturate(125%);
        }

        body.rumah-detail-layout main .house-detail-card {
            border: 1px solid rgba(255, 255, 255, 0.76);
            border-radius: 1rem;
            background: rgba(255, 252, 247, 0.72);
            box-shadow: 0 12px 30px rgba(67, 48, 31, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(18px) saturate(130%);
            -webkit-backdrop-filter: blur(18px) saturate(130%);
        }

        body.rumah-detail-layout main .house-detail-page h1,
        body.rumah-detail-layout main .house-detail-page h2,
        body.rumah-detail-layout main .house-detail-page h3 {
            color: #293d45;
        }

        body.rumah-detail-layout main .house-detail-page p,
        body.rumah-detail-layout main .house-detail-page dt,
        body.rumah-detail-layout main .house-detail-page .text-slate-500,
        body.rumah-detail-layout main .house-detail-page .text-slate-600,
        body.rumah-detail-layout main .house-detail-page .text-slate-700 {
            color: #66736f;
        }

        body.rumah-detail-layout main .house-detail-page .text-amber-700 {
            color: #a45e37;
        }

        body.rumah-detail-layout main .house-detail-page .house-detail-primary-action {
            border: 1px solid rgba(52, 94, 99, 0.22);
            background: linear-gradient(135deg, #527b79, #365f63);
            color: #fff;
            box-shadow: 0 7px 16px rgba(38, 76, 80, 0.2);
        }

        body.rumah-detail-layout main .house-detail-page .house-detail-primary-action:hover {
            background: linear-gradient(135deg, #426d6d, #294f54);
        }

        body.rumah-detail-layout main .house-detail-page .house-detail-secondary-action {
            border: 1px solid rgba(82, 123, 145, 0.24);
            background: rgba(255, 255, 255, 0.58);
            color: #446a72;
        }

        body.rumah-detail-layout main .house-detail-page .house-detail-secondary-action:hover {
            background: rgba(255, 255, 255, 0.86);
            color: #314c5b;
        }

        body.rumah-detail-layout main .house-detail-page .house-photo-card {
            border-color: rgba(126, 112, 91, 0.2);
            background: rgba(245, 238, 227, 0.58);
        }

        body.rumah-detail-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        body.rumah-detail-layout main select,
        body.rumah-detail-layout main textarea,
        body.rumah-detail-layout main input[type="file"] {
            border-color: #d7c8b3 !important;
            border-radius: 0.65rem;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.96), rgba(245, 238, 227, 0.92)) !important;
            box-shadow: inset 0 2px 4px rgba(67, 48, 31, 0.08), 0 4px 9px rgba(67, 48, 31, 0.1) !important;
            transition: border-color 180ms ease, box-shadow 180ms ease, transform 180ms ease;
        }

        body.rumah-detail-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        body.rumah-detail-layout main select:focus,
        body.rumah-detail-layout main textarea:focus,
        body.rumah-detail-layout main input[type="file"]:focus {
            border-color: #a45e37 !important;
            box-shadow: inset 0 1px 3px rgba(67, 48, 31, 0.06), 0 0 0 3px rgba(164, 94, 55, 0.13), 0 7px 14px rgba(67, 48, 31, 0.12) !important;
            transform: translateY(-1px);
        }

        body.dark-mode.rumah-detail-layout main .house-detail-page {
            border-color: rgba(71, 85, 105, 0.45);
            background: rgba(2, 6, 23, 0.28);
        }

        body.dark-mode.rumah-detail-layout main .house-detail-page::before {
            background:
                linear-gradient(115deg, rgba(2, 6, 23, 0.9), rgba(15, 23, 42, 0.84) 52%, rgba(17, 24, 39, 0.9)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
        }

        body.dark-mode.rumah-detail-layout main .house-detail-page-header,
        body.dark-mode.rumah-detail-layout main .house-detail-card {
            border-color: rgba(71, 85, 105, 0.58) !important;
            background: rgba(17, 24, 39, 0.82) !important;
            color: #e2e8f0 !important;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.24), inset 0 1px 0 rgba(255, 255, 255, 0.04) !important;
        }

        body.dark-mode.rumah-detail-layout main .house-detail-page h1,
        body.dark-mode.rumah-detail-layout main .house-detail-page h2,
        body.dark-mode.rumah-detail-layout main .house-detail-page h3,
        body.dark-mode.rumah-detail-layout main .house-detail-page p,
        body.dark-mode.rumah-detail-layout main .house-detail-page dt,
        body.dark-mode.rumah-detail-layout main .house-detail-page dd,
        body.dark-mode.rumah-detail-layout main .house-detail-page li,
        body.dark-mode.rumah-detail-layout main .house-detail-page .text-slate-400,
        body.dark-mode.rumah-detail-layout main .house-detail-page .text-slate-500,
        body.dark-mode.rumah-detail-layout main .house-detail-page .text-slate-600,
        body.dark-mode.rumah-detail-layout main .house-detail-page .text-slate-700,
        body.dark-mode.rumah-detail-layout main .house-detail-page .text-slate-800,
        body.dark-mode.rumah-detail-layout main .house-detail-page .text-slate-900 {
            color: #e2e8f0 !important;
        }

        body.dark-mode.rumah-detail-layout main .house-detail-page .house-detail-secondary-action {
            border-color: rgba(240, 177, 139, 0.3);
            background: rgba(164, 94, 55, 0.16);
            color: #f0b18b;
        }

        body.dark-mode.rumah-detail-layout main .house-detail-page .house-detail-secondary-action:hover {
            background: rgba(164, 94, 55, 0.28);
            color: #ffe4d2;
        }

        body.dark-mode.rumah-detail-layout main .house-detail-page .house-photo-card {
            border-color: #475569 !important;
            background: rgba(30, 41, 59, 0.74) !important;
        }

        body.dark-mode.rumah-detail-layout main .house-detail-page .border-slate-200,
        body.dark-mode.rumah-detail-layout main .house-detail-page .border-slate-300 {
            border-color: #475569 !important;
        }

        body.dark-mode.rumah-detail-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        body.dark-mode.rumah-detail-layout main select,
        body.dark-mode.rumah-detail-layout main textarea,
        body.dark-mode.rumah-detail-layout main input[type="file"] {
            border-color: #475569 !important;
            background: linear-gradient(145deg, #253247, #1a2638) !important;
            color: #f1f5f9 !important;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.3), 0 4px 10px rgba(0, 0, 0, 0.22) !important;
        }

        body.dark-mode.rumah-detail-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        body.dark-mode.rumah-detail-layout main select:focus,
        body.dark-mode.rumah-detail-layout main textarea:focus,
        body.dark-mode.rumah-detail-layout main input[type="file"]:focus {
            border-color: #d49a73 !important;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.24), 0 0 0 3px rgba(212, 154, 115, 0.18), 0 7px 14px rgba(0, 0, 0, 0.28) !important;
        }

        body.economy-layout main .economy-page {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            margin: -0.5rem;
            padding: clamp(1rem, 2.2vw, 2rem);
            border: 1px solid rgba(255, 255, 255, 0.62);
            border-radius: 1.5rem;
            background: rgba(235, 225, 210, 0.22);
        }

        body.economy-layout main .economy-page::before {
            position: absolute;
            z-index: -1;
            inset: 0;
            background:
                linear-gradient(115deg, rgba(247, 239, 226, 0.84), rgba(235, 226, 211, 0.68) 52%, rgba(245, 232, 214, 0.8)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
            content: '';
            filter: blur(2px);
            transform: scale(1.02);
        }

        body.economy-layout main .economy-page-header {
            padding: 1.1rem 1.25rem;
            border: 1px solid rgba(255, 255, 255, 0.74);
            border-radius: 1.1rem;
            background: rgba(255, 250, 243, 0.57);
            box-shadow: 0 10px 28px rgba(67, 48, 31, 0.08);
            backdrop-filter: blur(18px) saturate(125%);
            -webkit-backdrop-filter: blur(18px) saturate(125%);
        }

        body.economy-layout main .economy-card {
            border: 1px solid rgba(255, 255, 255, 0.76);
            border-radius: 1rem;
            background: rgba(255, 252, 247, 0.72);
            box-shadow: 0 12px 30px rgba(67, 48, 31, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(18px) saturate(130%);
            -webkit-backdrop-filter: blur(18px) saturate(130%);
        }

        body.economy-layout main .economy-page h1,
        body.economy-layout main .economy-page h2,
        body.economy-layout main .economy-page h3,
        body.economy-layout main .economy-page label {
            color: #293d45;
        }

        body.economy-layout main .economy-page .text-amber-700 {
            color: #a45e37;
        }

        body.economy-layout main .economy-page p,
        body.economy-layout main .economy-page dt,
        body.economy-layout main .economy-page .text-slate-500,
        body.economy-layout main .economy-page .text-slate-600,
        body.economy-layout main .economy-page .text-slate-700 {
            color: #66736f;
        }

        body.economy-layout main .economy-page thead th {
            background: rgba(236, 229, 217, 0.78);
            color: #65736f;
        }

        body.economy-layout main .economy-page tbody td {
            color: #344b4c;
        }

        body.economy-layout main .economy-page tbody tr {
            border-color: rgba(126, 112, 91, 0.14);
        }

        body.economy-layout main .economy-page tbody tr:hover {
            background: rgba(255, 255, 255, 0.42);
        }

        body.economy-layout main .economy-page .economy-primary-action {
            border: 1px solid rgba(52, 94, 99, 0.22);
            background: linear-gradient(135deg, #527b79, #365f63);
            color: #fff;
            box-shadow: 0 7px 16px rgba(38, 76, 80, 0.2);
        }

        body.economy-layout main .economy-page .economy-primary-action:hover {
            background: linear-gradient(135deg, #426d6d, #294f54);
        }

        body.economy-layout main .economy-page .economy-secondary-action {
            border: 1px solid rgba(82, 123, 145, 0.24);
            background: rgba(255, 255, 255, 0.58);
            color: #446a72;
        }

        body.economy-layout main .economy-page .economy-secondary-action:hover {
            background: rgba(255, 255, 255, 0.86);
            color: #314c5b;
        }

        body.economy-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        body.economy-layout main select,
        body.economy-layout main textarea {
            border-color: #d7c8b3 !important;
            border-radius: 0.65rem;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.96), rgba(245, 238, 227, 0.92)) !important;
            box-shadow: inset 0 2px 4px rgba(67, 48, 31, 0.08), 0 4px 9px rgba(67, 48, 31, 0.1) !important;
            transition: border-color 180ms ease, box-shadow 180ms ease, transform 180ms ease;
        }

        body.economy-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        body.economy-layout main select:focus,
        body.economy-layout main textarea:focus {
            border-color: #a45e37 !important;
            box-shadow: inset 0 1px 3px rgba(67, 48, 31, 0.06), 0 0 0 3px rgba(164, 94, 55, 0.13), 0 7px 14px rgba(67, 48, 31, 0.12) !important;
            transform: translateY(-1px);
        }

        body.dark-mode.economy-layout main .economy-page {
            border-color: rgba(71, 85, 105, 0.45);
            background: rgba(2, 6, 23, 0.28);
        }

        body.dark-mode.economy-layout main .economy-page::before {
            background:
                linear-gradient(115deg, rgba(2, 6, 23, 0.9), rgba(15, 23, 42, 0.84) 52%, rgba(17, 24, 39, 0.9)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
        }

        body.dark-mode.economy-layout main .economy-page-header,
        body.dark-mode.economy-layout main .economy-card {
            border-color: rgba(71, 85, 105, 0.58) !important;
            background: rgba(17, 24, 39, 0.82) !important;
            color: #e2e8f0 !important;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.24), inset 0 1px 0 rgba(255, 255, 255, 0.04) !important;
        }

        body.dark-mode.economy-layout main .economy-page h1,
        body.dark-mode.economy-layout main .economy-page h2,
        body.dark-mode.economy-layout main .economy-page h3,
        body.dark-mode.economy-layout main .economy-page label,
        body.dark-mode.economy-layout main .economy-page p,
        body.dark-mode.economy-layout main .economy-page dt,
        body.dark-mode.economy-layout main .economy-page dd,
        body.dark-mode.economy-layout main .economy-page tbody td,
        body.dark-mode.economy-layout main .economy-page .text-slate-500,
        body.dark-mode.economy-layout main .economy-page .text-slate-600,
        body.dark-mode.economy-layout main .economy-page .text-slate-700,
        body.dark-mode.economy-layout main .economy-page .text-slate-800,
        body.dark-mode.economy-layout main .economy-page .text-slate-900 {
            color: #e2e8f0 !important;
        }

        body.dark-mode.economy-layout main .economy-page thead th {
            background: rgba(30, 41, 59, 0.9) !important;
            color: #cbd5e1 !important;
        }

        body.dark-mode.economy-layout main .economy-page tbody td {
            background: transparent !important;
            border-color: #334155 !important;
        }

        body.dark-mode.economy-layout main .economy-page tbody tr:hover {
            background: rgba(51, 65, 85, 0.48);
        }

        body.dark-mode.economy-layout main .economy-page .economy-secondary-action {
            border-color: rgba(240, 177, 139, 0.3);
            background: rgba(164, 94, 55, 0.16);
            color: #f0b18b;
        }

        body.dark-mode.economy-layout main .economy-page .economy-secondary-action:hover {
            background: rgba(164, 94, 55, 0.28);
            color: #ffe4d2;
        }

        body.dark-mode.economy-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        body.dark-mode.economy-layout main select,
        body.dark-mode.economy-layout main textarea {
            border-color: #475569 !important;
            background: linear-gradient(145deg, #253247, #1a2638) !important;
            color: #f1f5f9 !important;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.3), 0 4px 10px rgba(0, 0, 0, 0.22) !important;
        }

        body.dark-mode.economy-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        body.dark-mode.economy-layout main select:focus,
        body.dark-mode.economy-layout main textarea:focus {
            border-color: #d49a73 !important;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.24), 0 0 0 3px rgba(212, 154, 115, 0.18), 0 7px 14px rgba(0, 0, 0, 0.28) !important;
        }

        body.health-layout main .health-page {
            position: relative;
            isolation: isolate;
            display: grid;
            gap: 1.25rem;
            margin: -0.5rem;
            padding: clamp(1rem, 2.2vw, 2rem);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.62);
            border-radius: 1.5rem;
            background: rgba(235, 225, 210, 0.22);
        }

        body.health-layout main .health-page::before {
            position: absolute;
            z-index: -1;
            inset: 0;
            background:
                linear-gradient(115deg, rgba(247, 239, 226, 0.84), rgba(235, 226, 211, 0.68) 52%, rgba(245, 232, 214, 0.8)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
            content: '';
            filter: blur(2px);
            transform: scale(1.02);
        }

        body.health-layout main .health-page > header {
            padding: 1.1rem 1.25rem;
            border: 1px solid rgba(255, 255, 255, 0.74);
            border-radius: 1.1rem;
            background: rgba(255, 250, 243, 0.57);
            box-shadow: 0 10px 28px rgba(67, 48, 31, 0.08);
            backdrop-filter: blur(18px) saturate(125%);
            -webkit-backdrop-filter: blur(18px) saturate(125%);
        }

        body.health-layout main .health-page > form,
        body.health-layout main .health-page > section,
        body.health-layout main .health-page .health-detail-card,
        body.health-layout main .health-page .health-followup-card,
        body.health-layout main .health-page .resident-health-detail-card,
        body.health-layout main .health-page .resident-health-edit-card {
            border: 1px solid rgba(255, 255, 255, 0.76);
            border-radius: 1rem;
            background: rgba(255, 252, 247, 0.72);
            box-shadow: 0 12px 30px rgba(67, 48, 31, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(18px) saturate(130%);
            -webkit-backdrop-filter: blur(18px) saturate(130%);
        }

        body.health-layout main .health-page h1,
        body.health-layout main .health-page h2,
        body.health-layout main .health-page h3,
        body.health-layout main .health-page label,
        body.health-layout main .health-page legend {
            color: #293d45;
        }

        body.health-layout main .health-page .text-amber-700 {
            color: #a45e37;
        }

        body.health-layout main .health-page p,
        body.health-layout main .health-page .text-slate-500,
        body.health-layout main .health-page .text-slate-600,
        body.health-layout main .health-page .text-slate-700 {
            color: #66736f;
        }

        body.health-layout main .health-page thead th {
            background: rgba(236, 229, 217, 0.78);
            color: #65736f;
        }

        body.health-layout main .health-page tbody td {
            color: #344b4c;
        }

        body.health-layout main .health-page tbody tr {
            border-color: rgba(126, 112, 91, 0.14);
        }

        body.health-layout main .health-page tbody tr:hover {
            background: rgba(255, 255, 255, 0.42);
        }

        body.health-layout main .health-page button[type="submit"],
        body.health-layout main .health-page a.resident-health-action--edit {
            border: 1px solid rgba(52, 94, 99, 0.22);
            border-radius: 0.65rem;
            background: linear-gradient(135deg, #527b79, #365f63);
            color: #fff;
            box-shadow: 0 7px 16px rgba(38, 76, 80, 0.2);
        }

        body.health-layout main .health-page button[type="submit"]:hover,
        body.health-layout main .health-page a.resident-health-action--edit:hover {
            background: linear-gradient(135deg, #426d6d, #294f54);
        }

        body.health-layout main .health-page a:not(.resident-health-action--edit) {
            border-radius: 0.65rem;
        }

        body.health-layout main .health-page .health-followup-panel {
            border-color: rgba(164, 94, 55, 0.24);
            background: rgba(245, 232, 214, 0.62);
        }

        body.health-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        body.health-layout main select,
        body.health-layout main textarea {
            border-color: #d7c8b3 !important;
            border-radius: 0.65rem;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.96), rgba(245, 238, 227, 0.92)) !important;
            box-shadow: inset 0 2px 4px rgba(67, 48, 31, 0.08), 0 4px 9px rgba(67, 48, 31, 0.1) !important;
            transition: border-color 180ms ease, box-shadow 180ms ease, transform 180ms ease;
        }

        body.health-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        body.health-layout main select:focus,
        body.health-layout main textarea:focus {
            border-color: #a45e37 !important;
            box-shadow: inset 0 1px 3px rgba(67, 48, 31, 0.06), 0 0 0 3px rgba(164, 94, 55, 0.13), 0 7px 14px rgba(67, 48, 31, 0.12) !important;
            transform: translateY(-1px);
        }

        body.dark-mode.health-layout main .health-page {
            border-color: rgba(71, 85, 105, 0.45);
            background: rgba(2, 6, 23, 0.28);
        }

        body.dark-mode.health-layout main .health-page::before {
            background:
                linear-gradient(115deg, rgba(2, 6, 23, 0.9), rgba(15, 23, 42, 0.84) 52%, rgba(17, 24, 39, 0.9)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
        }

        body.dark-mode.health-layout main .health-page > header,
        body.dark-mode.health-layout main .health-page > form,
        body.dark-mode.health-layout main .health-page > section,
        body.dark-mode.health-layout main .health-page .health-detail-card,
        body.dark-mode.health-layout main .health-page .health-followup-card,
        body.dark-mode.health-layout main .health-page .resident-health-detail-card,
        body.dark-mode.health-layout main .health-page .resident-health-edit-card {
            border-color: rgba(71, 85, 105, 0.58) !important;
            background: rgba(17, 24, 39, 0.82) !important;
            color: #e2e8f0 !important;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.24), inset 0 1px 0 rgba(255, 255, 255, 0.04) !important;
        }

        body.dark-mode.health-layout main .health-page h1,
        body.dark-mode.health-layout main .health-page h2,
        body.dark-mode.health-layout main .health-page h3,
        body.dark-mode.health-layout main .health-page label,
        body.dark-mode.health-layout main .health-page legend,
        body.dark-mode.health-layout main .health-page p,
        body.dark-mode.health-layout main .health-page tbody td,
        body.dark-mode.health-layout main .health-page dt,
        body.dark-mode.health-layout main .health-page dd,
        body.dark-mode.health-layout main .health-page .text-slate-500,
        body.dark-mode.health-layout main .health-page .text-slate-600,
        body.dark-mode.health-layout main .health-page .text-slate-700,
        body.dark-mode.health-layout main .health-page .text-slate-800,
        body.dark-mode.health-layout main .health-page .text-slate-900 {
            color: #e2e8f0 !important;
        }

        body.dark-mode.health-layout main .health-page thead th {
            background: rgba(30, 41, 59, 0.9) !important;
            color: #cbd5e1 !important;
        }

        body.dark-mode.health-layout main .health-page .health-followup-panel {
            border-color: #92400e !important;
            background: rgba(69, 26, 3, 0.72) !important;
        }

        body.dark-mode.health-layout main .health-page .health-followup-panel select,
        body.dark-mode.health-layout main .health-page .health-followup-panel input,
        body.dark-mode.health-layout main .health-page .health-followup-panel textarea,
        body.dark-mode.health-layout main .health-page .health-followup-panel .bg-white {
            border-color: #475569 !important;
            background: #1e293b !important;
            color: #f8fafc !important;
        }

        body.dark-mode.health-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        body.dark-mode.health-layout main select,
        body.dark-mode.health-layout main textarea {
            border-color: #475569 !important;
            background: linear-gradient(145deg, #253247, #1a2638) !important;
            color: #f1f5f9 !important;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.3), 0 4px 10px rgba(0, 0, 0, 0.22) !important;
        }

        body.dark-mode.health-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        body.dark-mode.health-layout main select:focus,
        body.dark-mode.health-layout main textarea:focus {
            border-color: #d49a73 !important;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.24), 0 0 0 3px rgba(212, 154, 115, 0.18), 0 7px 14px rgba(0, 0, 0, 0.28) !important;
        }

        body.service-layout main .admin-glass-page,
        body.complaint-layout main .admin-glass-page {
            position: relative;
            isolation: isolate;
            display: grid;
            gap: 1.25rem;
            margin: -0.5rem;
            padding: clamp(1rem, 2.2vw, 2rem);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.62);
            border-radius: 1.5rem;
            background: rgba(235, 225, 210, 0.22);
        }

        body.service-layout main .admin-glass-page::before,
        body.complaint-layout main .admin-glass-page::before {
            position: absolute;
            z-index: -1;
            inset: 0;
            background:
                linear-gradient(115deg, rgba(247, 239, 226, 0.84), rgba(235, 226, 211, 0.68) 52%, rgba(245, 232, 214, 0.8)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
            content: '';
            filter: blur(2px);
            transform: scale(1.02);
        }

        body.service-layout main .admin-glass-page > header,
        body.complaint-layout main .admin-glass-page > header {
            padding: 1.1rem 1.25rem;
            border: 1px solid rgba(255, 255, 255, 0.74);
            border-radius: 1.1rem;
            background: rgba(255, 250, 243, 0.57);
            box-shadow: 0 10px 28px rgba(67, 48, 31, 0.08);
            backdrop-filter: blur(18px) saturate(125%);
            -webkit-backdrop-filter: blur(18px) saturate(125%);
        }

        body.service-layout main .admin-glass-page section,
        body.complaint-layout main .admin-glass-page section,
        body.complaint-layout main .admin-glass-page > form,
        body.service-layout main .admin-glass-page article {
            border-color: rgba(255, 255, 255, 0.76) !important;
            border-radius: 1rem;
            background-color: rgba(255, 252, 247, 0.72) !important;
            box-shadow: 0 12px 30px rgba(67, 48, 31, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.72) !important;
            backdrop-filter: blur(18px) saturate(130%);
            -webkit-backdrop-filter: blur(18px) saturate(130%);
        }

        body.service-layout main .admin-glass-page > section.admin-glass-card-grid,
        body.complaint-layout main .admin-glass-page > section.admin-glass-card-grid {
            overflow: visible;
            border: 0 !important;
            border-radius: 0;
            background: transparent !important;
            box-shadow: none !important;
            backdrop-filter: none;
            -webkit-backdrop-filter: none;
        }

        body.complaint-layout main .report-page section.admin-glass-card-grid {
            overflow: visible;
            border: 0 !important;
            border-radius: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
        }

        body.service-layout main .admin-glass-page h1,
        body.service-layout main .admin-glass-page h2,
        body.service-layout main .admin-glass-page h3,
        body.complaint-layout main .admin-glass-page h1,
        body.complaint-layout main .admin-glass-page h2,
        body.complaint-layout main .admin-glass-page h3 {
            color: #293d45;
        }

        body.service-layout main .admin-glass-page p,
        body.service-layout main .admin-glass-page label,
        body.service-layout main .admin-glass-page dt,
        body.service-layout main .admin-glass-page dd,
        body.complaint-layout main .admin-glass-page p,
        body.complaint-layout main .admin-glass-page label,
        body.complaint-layout main .admin-glass-page dt,
        body.complaint-layout main .admin-glass-page dd {
            color: #526765;
        }

        body.service-layout main .admin-glass-page thead th,
        body.complaint-layout main .admin-glass-page thead th {
            background: rgba(236, 229, 217, 0.78);
            color: #65736f;
        }

        body.service-layout main .admin-glass-page tbody tr,
        body.complaint-layout main .admin-glass-page tbody tr {
            border-color: rgba(126, 112, 91, 0.14);
        }

        body.service-layout main .admin-glass-page tbody tr:hover,
        body.complaint-layout main .admin-glass-page tbody tr:hover {
            background: rgba(255, 255, 255, 0.42);
        }

        body.service-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        body.service-layout main select,
        body.service-layout main textarea,
        body.complaint-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        body.complaint-layout main select,
        body.complaint-layout main textarea {
            border-color: #d7c8b3 !important;
            border-radius: 0.65rem;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.96), rgba(245, 238, 227, 0.92)) !important;
            box-shadow: inset 0 2px 4px rgba(67, 48, 31, 0.08), 0 4px 9px rgba(67, 48, 31, 0.1) !important;
            transition: border-color 180ms ease, box-shadow 180ms ease, transform 180ms ease;
        }

        body.service-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        body.service-layout main select:focus,
        body.service-layout main textarea:focus,
        body.complaint-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        body.complaint-layout main select:focus,
        body.complaint-layout main textarea:focus {
            border-color: #a45e37 !important;
            box-shadow: inset 0 1px 3px rgba(67, 48, 31, 0.06), 0 0 0 3px rgba(164, 94, 55, 0.13), 0 7px 14px rgba(67, 48, 31, 0.12) !important;
            transform: translateY(-1px);
        }

        body.dark-mode.service-layout main .admin-glass-page,
        body.dark-mode.complaint-layout main .admin-glass-page {
            border-color: rgba(71, 85, 105, 0.45);
            background: rgba(2, 6, 23, 0.28);
        }

        body.dark-mode.service-layout main .admin-glass-page::before,
        body.dark-mode.complaint-layout main .admin-glass-page::before {
            background:
                linear-gradient(115deg, rgba(2, 6, 23, 0.9), rgba(15, 23, 42, 0.84) 52%, rgba(17, 24, 39, 0.9)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
        }

        body.dark-mode.service-layout main .admin-glass-page > header,
        body.dark-mode.complaint-layout main .admin-glass-page > header,
        body.dark-mode.service-layout main .admin-glass-page section,
        body.dark-mode.complaint-layout main .admin-glass-page section,
        body.dark-mode.complaint-layout main .admin-glass-page > form,
        body.dark-mode.service-layout main .admin-glass-page article,
        body.dark-mode.complaint-layout main .admin-glass-page .lapor-status-card {
            border-color: rgba(71, 85, 105, 0.58) !important;
            background: linear-gradient(145deg, rgba(30, 41, 59, 0.96), rgba(17, 24, 39, 0.96)) !important;
            color: #e2e8f0 !important;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.24), inset 0 1px 0 rgba(255, 255, 255, 0.04) !important;
        }

        body.dark-mode.service-layout main .admin-glass-page > section.admin-glass-card-grid,
        body.dark-mode.complaint-layout main .admin-glass-page > section.admin-glass-card-grid {
            border: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
            backdrop-filter: none;
            -webkit-backdrop-filter: none;
        }

        body.dark-mode.complaint-layout main .report-page section.admin-glass-card-grid {
            overflow: visible;
            border: 0 !important;
            border-radius: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
        }

        body.dark-mode.service-layout main .admin-glass-page h1,
        body.dark-mode.service-layout main .admin-glass-page h2,
        body.dark-mode.service-layout main .admin-glass-page h3,
        body.dark-mode.service-layout main .admin-glass-page p,
        body.dark-mode.service-layout main .admin-glass-page label,
        body.dark-mode.service-layout main .admin-glass-page dt,
        body.dark-mode.service-layout main .admin-glass-page dd,
        body.dark-mode.service-layout main .admin-glass-page td,
        body.dark-mode.complaint-layout main .admin-glass-page h1,
        body.dark-mode.complaint-layout main .admin-glass-page h2,
        body.dark-mode.complaint-layout main .admin-glass-page h3,
        body.dark-mode.complaint-layout main .admin-glass-page p,
        body.dark-mode.complaint-layout main .admin-glass-page label,
        body.dark-mode.complaint-layout main .admin-glass-page dt,
        body.dark-mode.complaint-layout main .admin-glass-page dd,
        body.dark-mode.complaint-layout main .admin-glass-page td {
            color: #e2e8f0 !important;
        }

        body.dark-mode.complaint-layout main .admin-glass-page .lapor-status-card > div > p:first-child {
            color: #cbd5e1 !important;
        }

        body.dark-mode.complaint-layout main .admin-glass-page .lapor-status-card > div > div > p {
            color: #f8fafc !important;
        }

        body.dark-mode.complaint-layout main .admin-glass-page .lapor-status-card > div > div > span {
            color: #94a3b8 !important;
        }

        body.dark-mode.complaint-layout main .admin-glass-page .lapor-status-card .bg-amber-50 {
            background: rgba(120, 53, 15, 0.38) !important;
            color: #fcd34d !important;
        }

        body.dark-mode.complaint-layout main .admin-glass-page .lapor-status-card .bg-sky-50 {
            background: rgba(7, 89, 133, 0.38) !important;
            color: #7dd3fc !important;
        }

        body.dark-mode.complaint-layout main .admin-glass-page .lapor-status-card .bg-emerald-50 {
            background: rgba(6, 95, 70, 0.38) !important;
            color: #6ee7b7 !important;
        }

        body.dark-mode.complaint-layout main .admin-glass-page .lapor-status-card .bg-rose-50 {
            background: rgba(159, 18, 57, 0.34) !important;
            color: #fda4af !important;
        }

        body.dark-mode.service-layout main .admin-glass-page thead th,
        body.dark-mode.complaint-layout main .admin-glass-page thead th {
            background: rgba(30, 41, 59, 0.9) !important;
            color: #cbd5e1 !important;
        }

        body.dark-mode.service-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        body.dark-mode.service-layout main select,
        body.dark-mode.service-layout main textarea,
        body.dark-mode.complaint-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        body.dark-mode.complaint-layout main select,
        body.dark-mode.complaint-layout main textarea {
            border-color: #475569 !important;
            background: linear-gradient(145deg, #253247, #1a2638) !important;
            color: #f1f5f9 !important;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.3), 0 4px 10px rgba(0, 0, 0, 0.22) !important;
        }

        body.dark-mode.service-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        body.dark-mode.service-layout main select:focus,
        body.dark-mode.service-layout main textarea:focus,
        body.dark-mode.complaint-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        body.dark-mode.complaint-layout main select:focus,
        body.dark-mode.complaint-layout main textarea:focus {
            border-color: #d49a73 !important;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.24), 0 0 0 3px rgba(212, 154, 115, 0.18), 0 7px 14px rgba(0, 0, 0, 0.28) !important;
        }

        body.complaint-layout main .report-page .report-access-card {
            border-color: var(--report-border) !important;
            background: color-mix(in srgb, var(--report-tint) 40%, rgba(255, 252, 247, 0.76)) !important;
            box-shadow: 0 12px 30px rgba(67, 48, 31, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.72) !important;
            backdrop-filter: blur(18px) saturate(130%);
            -webkit-backdrop-filter: blur(18px) saturate(130%);
            transition: transform 220ms ease, background-color 220ms ease, border-color 220ms ease, box-shadow 220ms ease;
        }

        body.complaint-layout main .report-page .report-access-card--blue { --report-accent: #527b91; --report-tint: #e0edf0; --report-border: #c5d9dd; }
        body.complaint-layout main .report-page .report-access-card--teal { --report-accent: #4f8178; --report-tint: #deeee5; --report-border: #c1ddcf; }
        body.complaint-layout main .report-page .report-access-card--violet { --report-accent: #817184; --report-tint: #eee7eb; --report-border: #d9cbd3; }
        body.complaint-layout main .report-page .report-access-card--orange { --report-accent: #bd7044; --report-tint: #f7e4d2; --report-border: #e9cdb5; }

        body.complaint-layout main .report-page .report-access-card__icon {
            border-radius: 9999px;
            background: var(--report-tint);
            color: var(--report-accent);
        }

        body.complaint-layout main .report-page .report-access-card__action {
            background: #a45e37;
            box-shadow: 0 6px 14px rgba(67, 48, 31, 0.16);
        }

        body.complaint-layout main .report-page .report-access-card__action:hover {
            background: #8f4e2d;
        }

        body.complaint-layout main .report-page .report-access-card__secondary {
            border-color: var(--report-border);
            background: rgba(255, 255, 255, 0.58);
            color: #526765;
        }

        body.complaint-layout main .report-page .report-access-card__secondary:hover {
            background: rgba(255, 255, 255, 0.86);
            color: #344b4c;
        }

        @media (hover: hover) and (prefers-reduced-motion: no-preference) {
            body.complaint-layout main .report-page .report-access-card:hover {
                transform: translateY(-4px);
                border-color: color-mix(in srgb, var(--report-accent) 48%, white) !important;
                background: color-mix(in srgb, var(--report-tint) 38%, rgba(255, 255, 255, 0.94)) !important;
                box-shadow: 0 18px 34px rgba(47, 74, 67, 0.18), inset 0 1px 0 rgba(255, 255, 255, 0.86) !important;
            }
        }

        body.complaint-layout main .report-page .report-stat-card {
            display: flex;
            min-height: 6.25rem;
            align-items: center;
            justify-content: flex-start;
            gap: 0.9rem;
            padding: 1rem;
            border-color: var(--report-stat-border) !important;
            background: color-mix(in srgb, var(--report-stat-tint) 40%, rgba(255, 252, 247, 0.76)) !important;
            text-align: left;
            box-shadow: 0 12px 30px rgba(67, 48, 31, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.72) !important;
            backdrop-filter: blur(18px) saturate(130%);
            -webkit-backdrop-filter: blur(18px) saturate(130%);
        }

        body.complaint-layout main .report-page .report-stat-card--blue { --report-stat-accent: #527b91; --report-stat-tint: #e0edf0; --report-stat-border: #c5d9dd; }
        body.complaint-layout main .report-page .report-stat-card--teal { --report-stat-accent: #4f8178; --report-stat-tint: #deeee5; --report-stat-border: #c1ddcf; }
        body.complaint-layout main .report-page .report-stat-card--violet { --report-stat-accent: #817184; --report-stat-tint: #eee7eb; --report-stat-border: #d9cbd3; }

        body.complaint-layout main .report-page .report-stat-card__icon {
            display: grid;
            width: 2.85rem;
            height: 2.85rem;
            flex: 0 0 auto;
            place-items: center;
            border-radius: 9999px;
            background: var(--report-stat-tint);
            color: var(--report-stat-accent);
        }

        body.complaint-layout main .report-page .report-stat-card__icon svg {
            width: 1.35rem;
            height: 1.35rem;
        }

        body.complaint-layout main .report-page .report-stat-card__label {
            color: #293d45;
            font-size: 0.75rem;
            font-weight: 700;
            line-height: 1.25rem;
        }

        body.complaint-layout main .report-page .report-stat-card__value {
            margin-top: 0.05rem;
            color: var(--report-stat-accent);
            font-size: 1.8rem;
            font-weight: 800;
            line-height: 2rem;
        }

        body.complaint-layout main .report-page .report-population-filter-grid > div {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.5rem;
        }

        body.complaint-layout main .report-page .report-population-search-input {
            padding-left: 2.5rem !important;
        }

        body.complaint-layout main .report-page .report-population-search-icon {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            z-index: 1;
            width: 0.875rem;
            height: 0.875rem;
            transform: translateY(-50%);
        }

        @media (min-width: 768px) {
            body.complaint-layout main .report-page .report-population-filter-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr)) auto;
                align-items: center;
            }

            body.complaint-layout main .report-page .report-population-filter-grid > div {
                flex-wrap: nowrap;
            }
        }

        body.complaint-layout main .report-page .report-summary-card {
            border-color: var(--report-stat-border) !important;
            background: color-mix(in srgb, var(--report-stat-tint) 40%, rgba(255, 252, 247, 0.76)) !important;
            box-shadow: 0 12px 30px rgba(67, 48, 31, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.72) !important;
            backdrop-filter: blur(18px) saturate(130%);
            -webkit-backdrop-filter: blur(18px) saturate(130%);
        }

        body.complaint-layout main .report-page .report-summary-card--blue { --report-stat-accent: #527b91; --report-stat-tint: #e0edf0; --report-stat-border: #c5d9dd; }
        body.complaint-layout main .report-page .report-summary-card--teal { --report-stat-accent: #4f8178; --report-stat-tint: #deeee5; --report-stat-border: #c1ddcf; }
        body.complaint-layout main .report-page .report-summary-card--orange { --report-stat-accent: #bd7044; --report-stat-tint: #f7e4d2; --report-stat-border: #e9cdb5; }
        body.complaint-layout main .report-page .report-summary-card--violet { --report-stat-accent: #817184; --report-stat-tint: #eee7eb; --report-stat-border: #d9cbd3; }

        body.complaint-layout main .report-page .report-summary-card__icon {
            border-radius: 9999px;
            background: var(--report-stat-tint);
            color: var(--report-stat-accent);
        }

        body.complaint-layout main .report-page .report-summary-card__label {
            color: #59696d;
        }

        body.complaint-layout main .report-page .report-summary-card__value {
            color: var(--report-stat-accent);
        }

        body.dark-mode.complaint-layout main .report-page header,
        body.dark-mode.complaint-layout main .report-page article {
            border-color: rgba(71, 85, 105, 0.58) !important;
            background: linear-gradient(145deg, rgba(30, 41, 59, 0.96), rgba(17, 24, 39, 0.96)) !important;
            color: #e2e8f0 !important;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.24), inset 0 1px 0 rgba(255, 255, 255, 0.04) !important;
        }

        body.dark-mode.complaint-layout main .report-page .report-stat-card {
            border-color: color-mix(in srgb, var(--report-stat-accent) 38%, #334155) !important;
            background: color-mix(in srgb, var(--report-stat-accent) 12%, rgba(17, 29, 45, 0.92)) !important;
        }

        body.dark-mode.complaint-layout main .report-page .report-stat-card__icon {
            background: color-mix(in srgb, var(--report-stat-accent) 22%, #1e293b);
            color: color-mix(in srgb, var(--report-stat-accent) 62%, #f8fafc);
        }

        body.dark-mode.complaint-layout main .report-page .report-stat-card__label {
            color: #c1ccd8 !important;
        }

        body.dark-mode.complaint-layout main .report-page .report-stat-card__value {
            color: color-mix(in srgb, var(--report-stat-accent) 65%, #fff) !important;
        }

        body.dark-mode.complaint-layout main .report-page .report-summary-card {
            border-color: color-mix(in srgb, var(--report-stat-accent) 38%, #334155) !important;
            background: color-mix(in srgb, var(--report-stat-accent) 12%, rgba(17, 29, 45, 0.92)) !important;
        }

        body.dark-mode.complaint-layout main .report-page .report-summary-card__icon {
            background: color-mix(in srgb, var(--report-stat-accent) 22%, #1e293b);
            color: color-mix(in srgb, var(--report-stat-accent) 62%, #f8fafc);
        }

        body.dark-mode.complaint-layout main .report-page .report-summary-card__label {
            color: #c1ccd8 !important;
        }

        body.dark-mode.complaint-layout main .report-page .report-summary-card__value {
            color: color-mix(in srgb, var(--report-stat-accent) 65%, #fff) !important;
        }

        body.dark-mode.complaint-layout main .report-page .report-access-card {
            border-color: color-mix(in srgb, var(--report-accent) 38%, #334155) !important;
            background: color-mix(in srgb, var(--report-accent) 12%, rgba(17, 29, 45, 0.92)) !important;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.22), inset 0 1px 0 rgba(255, 255, 255, 0.06) !important;
        }

        body.dark-mode.complaint-layout main .report-page .report-access-card__icon {
            background: color-mix(in srgb, var(--report-accent) 22%, #1e293b);
            color: color-mix(in srgb, var(--report-accent) 62%, #f8fafc);
        }

        body.dark-mode.complaint-layout main .report-page .report-access-card__action {
            background: #a45e37;
            color: #fff !important;
        }

        body.dark-mode.complaint-layout main .report-page .report-access-card__secondary {
            border-color: rgba(148, 163, 184, 0.28) !important;
            background: rgba(17, 29, 45, 0.76) !important;
            color: #e2e8f0 !important;
        }

        @media (hover: hover) and (prefers-reduced-motion: no-preference) {
            body.dark-mode.complaint-layout main .report-page .report-access-card:hover {
                transform: translateY(-4px);
                border-color: color-mix(in srgb, var(--report-accent) 55%, #24334d) !important;
                background: color-mix(in srgb, var(--report-accent) 18%, #162235) !important;
                box-shadow: 0 18px 34px rgba(0, 0, 0, 0.34), inset 0 1px 0 rgba(255, 255, 255, 0.08) !important;
            }
        }

        body.dark-mode.complaint-layout main .report-page h1,
        body.dark-mode.complaint-layout main .report-page h2,
        body.dark-mode.complaint-layout main .report-page h3,
        body.dark-mode.complaint-layout main .report-page label,
        body.dark-mode.complaint-layout main .report-page td,
        body.dark-mode.complaint-layout main .report-page strong,
        body.dark-mode.complaint-layout main .report-page .text-slate-700,
        body.dark-mode.complaint-layout main .report-page .text-slate-800,
        body.dark-mode.complaint-layout main .report-page .text-slate-900 {
            color: #e2e8f0 !important;
        }

        body.dark-mode.complaint-layout main .report-page .report-access-card h3 {
            color: #f1f5f9 !important;
        }

        body.dark-mode.complaint-layout main .report-page .report-access-card p {
            color: #cbd5e1 !important;
        }

        body.dark-mode.complaint-layout main .report-page p,
        body.dark-mode.complaint-layout main .report-page span.text-slate-400,
        body.dark-mode.complaint-layout main .report-page .text-slate-500,
        body.dark-mode.complaint-layout main .report-page .text-slate-600 {
            color: #a7b4c7 !important;
        }

        body.dark-mode.complaint-layout main .report-page td {
            border-color: rgba(71, 85, 105, 0.45) !important;
            background: rgba(15, 23, 42, 0.28) !important;
        }

        body.dark-mode.complaint-layout main .report-page .border-slate-100,
        body.dark-mode.complaint-layout main .report-page .border-slate-200 {
            border-color: rgba(71, 85, 105, 0.58) !important;
        }

        body.dark-mode.complaint-layout main .report-page .bg-slate-50,
        body.dark-mode.complaint-layout main .report-page .bg-slate-50\/60 {
            background: rgba(30, 41, 59, 0.72) !important;
        }

        body.dark-mode.complaint-layout main .report-page a.border-slate-200,
        body.dark-mode.complaint-layout main .report-page a.bg-white {
            border-color: #475569 !important;
            background: rgba(30, 41, 59, 0.82) !important;
            color: #e2e8f0 !important;
        }

        body.dark-mode.complaint-layout main .report-page a.bg-rose-50 {
            border-color: rgba(159, 18, 57, 0.55) !important;
            background: rgba(159, 18, 57, 0.28) !important;
            color: #fda4af !important;
        }

        body.assistance-layout main .assistance-page {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            margin: -0.5rem;
            padding: clamp(1rem, 2.2vw, 2rem);
            border: 1px solid rgba(255, 255, 255, 0.62);
            border-radius: 1.5rem;
            background: rgba(235, 225, 210, 0.22);
        }

        body.assistance-layout main .assistance-page::before {
            position: absolute;
            z-index: -1;
            inset: 0;
            background:
                linear-gradient(115deg, rgba(247, 239, 226, 0.84), rgba(235, 226, 211, 0.68) 52%, rgba(245, 232, 214, 0.8)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
            content: '';
            filter: blur(2px);
            transform: scale(1.02);
        }

        body.assistance-layout main .assistance-page-header {
            padding: 1.1rem 1.25rem;
            border: 1px solid rgba(255, 255, 255, 0.74);
            border-radius: 1.1rem;
            background: rgba(255, 250, 243, 0.57);
            box-shadow: 0 10px 28px rgba(67, 48, 31, 0.08);
            backdrop-filter: blur(18px) saturate(125%);
            -webkit-backdrop-filter: blur(18px) saturate(125%);
        }

        body.assistance-layout main .assistance-card {
            border: 1px solid rgba(255, 255, 255, 0.76);
            border-radius: 1rem;
            background: rgba(255, 252, 247, 0.72);
            box-shadow: 0 12px 30px rgba(67, 48, 31, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(18px) saturate(130%);
            -webkit-backdrop-filter: blur(18px) saturate(130%);
        }

        body.assistance-layout main .assistance-page h1,
        body.assistance-layout main .assistance-page h2,
        body.assistance-layout main .assistance-page h3,
        body.assistance-layout main .assistance-page label,
        body.assistance-layout main .assistance-page legend {
            color: #293d45;
        }

        body.assistance-layout main .assistance-page .text-amber-700 {
            color: #a45e37;
        }

        body.assistance-layout main .assistance-page p,
        body.assistance-layout main .assistance-page .text-slate-500,
        body.assistance-layout main .assistance-page .text-slate-600,
        body.assistance-layout main .assistance-page .text-slate-700 {
            color: #66736f;
        }

        body.assistance-layout main .assistance-page thead th {
            background: rgba(236, 229, 217, 0.78);
            color: #65736f;
        }

        body.assistance-layout main .assistance-page tbody td {
            color: #344b4c;
        }

        body.assistance-layout main .assistance-page tbody tr {
            border-color: rgba(126, 112, 91, 0.14);
        }

        body.assistance-layout main .assistance-page tbody tr:hover {
            background: rgba(255, 255, 255, 0.42);
        }

        body.assistance-layout main .assistance-page .assistance-primary-action {
            border: 1px solid rgba(52, 94, 99, 0.22);
            background: linear-gradient(135deg, #527b79, #365f63);
            color: #fff;
            box-shadow: 0 7px 16px rgba(38, 76, 80, 0.2);
        }

        body.assistance-layout main .assistance-page .assistance-primary-action:hover {
            background: linear-gradient(135deg, #426d6d, #294f54);
        }

        body.assistance-layout main .assistance-page .assistance-secondary-action {
            border: 1px solid rgba(82, 123, 145, 0.24);
            background: rgba(255, 255, 255, 0.58);
            color: #446a72;
        }

        body.assistance-layout main .assistance-page .assistance-secondary-action:hover {
            background: rgba(255, 255, 255, 0.86);
            color: #314c5b;
        }

        body.assistance-layout main .assistance-page .assistance-option {
            border-color: rgba(126, 112, 91, 0.2);
            border-radius: 0.65rem;
            background: rgba(255, 255, 255, 0.42);
        }

        body.assistance-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        body.assistance-layout main select,
        body.assistance-layout main textarea {
            border-color: #d7c8b3 !important;
            border-radius: 0.65rem;
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.96), rgba(245, 238, 227, 0.92)) !important;
            box-shadow: inset 0 2px 4px rgba(67, 48, 31, 0.08), 0 4px 9px rgba(67, 48, 31, 0.1) !important;
            transition: border-color 180ms ease, box-shadow 180ms ease, transform 180ms ease;
        }

        body.assistance-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        body.assistance-layout main select:focus,
        body.assistance-layout main textarea:focus {
            border-color: #a45e37 !important;
            box-shadow: inset 0 1px 3px rgba(67, 48, 31, 0.06), 0 0 0 3px rgba(164, 94, 55, 0.13), 0 7px 14px rgba(67, 48, 31, 0.12) !important;
            transform: translateY(-1px);
        }

        body.dark-mode.assistance-layout main .assistance-page {
            border-color: rgba(71, 85, 105, 0.45);
            background: rgba(2, 6, 23, 0.28);
        }

        body.dark-mode.assistance-layout main .assistance-page::before {
            background:
                linear-gradient(115deg, rgba(2, 6, 23, 0.9), rgba(15, 23, 42, 0.84) 52%, rgba(17, 24, 39, 0.9)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
        }

        body.dark-mode.assistance-layout main .assistance-page-header,
        body.dark-mode.assistance-layout main .assistance-card {
            border-color: rgba(71, 85, 105, 0.58) !important;
            background: rgba(17, 24, 39, 0.82) !important;
            color: #e2e8f0 !important;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.24), inset 0 1px 0 rgba(255, 255, 255, 0.04) !important;
        }

        body.dark-mode.assistance-layout main .assistance-page h1,
        body.dark-mode.assistance-layout main .assistance-page h2,
        body.dark-mode.assistance-layout main .assistance-page h3,
        body.dark-mode.assistance-layout main .assistance-page label,
        body.dark-mode.assistance-layout main .assistance-page legend,
        body.dark-mode.assistance-layout main .assistance-page p,
        body.dark-mode.assistance-layout main .assistance-page tbody td,
        body.dark-mode.assistance-layout main .assistance-page .text-slate-500,
        body.dark-mode.assistance-layout main .assistance-page .text-slate-600,
        body.dark-mode.assistance-layout main .assistance-page .text-slate-700,
        body.dark-mode.assistance-layout main .assistance-page .text-slate-800,
        body.dark-mode.assistance-layout main .assistance-page .text-slate-900 {
            color: #e2e8f0 !important;
        }

        body.dark-mode.assistance-layout main .assistance-page thead th {
            background: rgba(30, 41, 59, 0.9) !important;
            color: #cbd5e1 !important;
        }

        body.dark-mode.assistance-layout main .assistance-page tbody td {
            background: transparent !important;
            border-color: #334155 !important;
        }

        body.dark-mode.assistance-layout main .assistance-page tbody tr:hover {
            background: rgba(51, 65, 85, 0.48);
        }

        body.dark-mode.assistance-layout main .assistance-page .assistance-option {
            border-color: #475569 !important;
            background: rgba(30, 41, 59, 0.74) !important;
        }

        body.dark-mode.assistance-layout main .assistance-page .assistance-secondary-action {
            border-color: rgba(240, 177, 139, 0.3);
            background: rgba(164, 94, 55, 0.16);
            color: #f0b18b;
        }

        body.dark-mode.assistance-layout main .assistance-page .assistance-secondary-action:hover {
            background: rgba(164, 94, 55, 0.28);
            color: #ffe4d2;
        }

        body.dark-mode.assistance-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        body.dark-mode.assistance-layout main select,
        body.dark-mode.assistance-layout main textarea {
            border-color: #475569 !important;
            background: linear-gradient(145deg, #253247, #1a2638) !important;
            color: #f1f5f9 !important;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.3), 0 4px 10px rgba(0, 0, 0, 0.22) !important;
        }

        body.dark-mode.assistance-layout main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        body.dark-mode.assistance-layout main select:focus,
        body.dark-mode.assistance-layout main textarea:focus {
            border-color: #d49a73 !important;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.24), 0 0 0 3px rgba(212, 154, 115, 0.18), 0 7px 14px rgba(0, 0, 0, 0.28) !important;
        }

        #bss-topbar .topbar-glass {
            display: flex;
            min-height: 3.5rem;
            align-items: center;
            gap: 1rem;
            padding: 0.45rem 0.75rem 0.45rem 0.65rem;
            border: 1px solid rgba(255, 255, 255, 0.76);
            border-radius: 9999px;
            background: rgba(255, 250, 243, 0.72);
            box-shadow: 0 10px 28px rgba(67, 48, 31, 0.12), inset 0 1px 0 rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(20px) saturate(135%);
            -webkit-backdrop-filter: blur(20px) saturate(135%);
        }

        #bss-topbar .topbar-greeting {
            width: 15rem;
            flex: 0 0 15rem;
        }

        #bss-topbar .topbar-greeting-word {
            display: inline-block;
            margin-right: 0.28em;
            opacity: 0;
            animation: bss-greeting-word-in 1050ms cubic-bezier(0.2, 0.75, 0.25, 1) both;
            animation-delay: calc(var(--word-index, 0) * 480ms);
        }

        #bss-topbar .topbar-greeting-word--exit {
            animation: bss-greeting-word-out 520ms cubic-bezier(0.4, 0, 0.2, 1) both;
            animation-delay: 0ms;
        }

        @keyframes bss-greeting-word-in {
            from {
                opacity: 0;
                filter: blur(2px);
                transform: translateY(0.18em);
            }
            to {
                opacity: 1;
                filter: blur(0);
                transform: translateY(0);
            }
        }

        @keyframes bss-greeting-word-out {
            from {
                opacity: 1;
                filter: blur(0);
                transform: translateY(0);
            }
            to {
                opacity: 0;
                filter: blur(2px);
                transform: translateY(-0.12em);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #bss-topbar .topbar-greeting-word,
            #bss-topbar .topbar-greeting-word--exit {
                opacity: 1;
                animation: none;
                filter: none;
                transform: none;
            }
        }

        #bss-topbar .topbar-mobile-menu,
        #bss-topbar .topbar-action {
            display: inline-flex;
            width: 2.45rem;
            height: 2.45rem;
            flex: 0 0 auto;
            align-items: center;
            justify-content: center;
            border: 1px solid transparent;
            border-radius: 9999px;
            color: #53636b;
            transition: background-color 180ms ease, color 180ms ease, border-color 180ms ease;
        }

        #bss-topbar .topbar-mobile-menu svg,
        #bss-topbar .topbar-action svg {
            width: 1.1rem;
            height: 1.1rem;
        }

        #bss-topbar .topbar-mobile-menu:hover,
        #bss-topbar .topbar-action:hover {
            border-color: rgba(82, 123, 145, 0.16);
            background: rgba(82, 123, 145, 0.1);
            color: #314c5b;
        }

        #bss-topbar .topbar-search {
            display: flex;
            width: min(100%, 34rem);
            min-width: 8rem;
            height: 2.5rem;
            align-items: center;
            gap: 0.65rem;
            margin: 0 auto;
            padding: 0 0.9rem;
            border: 1px solid rgba(255, 255, 255, 0.72);
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.43);
            color: #77868a;
            box-shadow: inset 0 2px 4px rgba(67, 48, 31, 0.08), 0 4px 9px rgba(67, 48, 31, 0.12);
            transition: background-color 180ms ease, border-color 180ms ease, box-shadow 180ms ease, transform 180ms ease;
        }

        #bss-topbar .topbar-search:focus-within {
            border-color: rgba(164, 94, 55, 0.5);
            background: rgba(255, 255, 255, 0.78);
            box-shadow: inset 0 1px 3px rgba(67, 48, 31, 0.06), 0 0 0 3px rgba(164, 94, 55, 0.13), 0 7px 14px rgba(67, 48, 31, 0.14);
            transform: translateY(-1px);
        }

        #bss-topbar .topbar-search svg {
            width: 1rem;
            height: 1rem;
            flex: 0 0 auto;
        }

        #bss-topbar .topbar-search input {
            width: 100%;
            min-width: 0;
            border: 0 !important;
            outline: none !important;
            background: transparent !important;
            box-shadow: none !important;
            color: #293d45 !important;
            font-size: 0.76rem;
        }

        #bss-topbar .topbar-search input::placeholder {
            color: #77868a;
        }

        #bss-topbar .topbar-divider {
            width: 1px;
            height: 1.6rem;
            flex: 0 0 auto;
            background: rgba(83, 99, 107, 0.16);
        }

        #bss-topbar .topbar-notification-dot {
            position: absolute;
            top: 0.34rem;
            right: 0.36rem;
            width: 0.48rem;
            height: 0.48rem;
            border: 1.5px solid #fffaf3;
            border-radius: 9999px;
            background: #ef233c;
        }

        #bss-topbar .topbar-notification-count {
            position: absolute;
            top: 0.12rem;
            right: 0.04rem;
            display: grid;
            min-width: 1rem;
            height: 1rem;
            place-items: center;
            border: 1.5px solid #fffaf3;
            border-radius: 9999px;
            background: #ef233c;
            padding: 0 0.2rem;
            color: #fff;
            font-size: 0.55rem;
            font-weight: 800;
            line-height: 1;
        }

        #bss-notification-dropdown {
            border-color: rgba(255, 255, 255, 0.76);
            background: rgba(255, 252, 247, 0.88);
            box-shadow: 0 12px 30px rgba(67, 48, 31, 0.12), inset 0 1px 0 rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(18px) saturate(130%);
            -webkit-backdrop-filter: blur(18px) saturate(130%);
        }

        #bss-display-settings-dropdown {
            border-color: rgba(255, 255, 255, 0.76);
            background: rgba(255, 252, 247, 0.92);
            box-shadow: 0 12px 30px rgba(67, 48, 31, 0.12), inset 0 1px 0 rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(18px) saturate(130%);
            -webkit-backdrop-filter: blur(18px) saturate(130%);
        }

        #bss-notification-menu {
            order: 1;
        }

        #bss-display-settings {
            order: 2;
        }

        #bss-display-settings-dropdown .display-theme-option {
            display: flex;
            width: 100%;
            align-items: center;
            gap: 0.6rem;
            border-radius: 0.85rem;
            padding: 0.35rem 0.65rem;
            color: #304764;
            text-align: left;
            transition: background-color 160ms ease, color 160ms ease;
        }

        #bss-display-settings-dropdown .display-theme-option:hover,
        #bss-display-settings-dropdown .display-theme-option[aria-checked="true"] {
            background: rgba(82, 123, 145, 0.09);
        }

        #bss-display-settings-dropdown .display-theme-icon {
            display: grid;
            width: 1.25rem;
            height: 1.25rem;
            flex: 0 0 auto;
            place-items: center;
            color: #527b91;
        }

        #bss-display-settings-dropdown .display-theme-option[data-theme-option="dark"] .display-theme-icon {
            color: #527b91;
        }

        #bss-display-settings-dropdown .display-theme-indicator {
            position: relative;
            width: 2.4rem;
            height: 1.35rem;
            flex: 0 0 auto;
            border-radius: 9999px;
            background: #dce2eb;
            transition: background-color 160ms ease;
        }

        #bss-display-settings-dropdown .display-theme-indicator::after {
            position: absolute;
            top: 0.15rem;
            left: 0.15rem;
            width: 1.05rem;
            height: 1.05rem;
            border-radius: 9999px;
            background: #fff;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.2);
            content: "";
            transition: transform 160ms ease;
        }

        #bss-display-settings-dropdown .display-theme-option[aria-checked="true"] .display-theme-indicator {
            background: #527b91;
        }

        #bss-display-settings-dropdown .display-theme-option[aria-checked="true"] .display-theme-indicator::after {
            transform: translateX(1.05rem);
        }

        #bss-display-settings-dropdown .display-theme-toggle {
            justify-content: space-between;
            min-height: 2.5rem;
        }

        #bss-display-settings-dropdown .display-theme-toggle .display-theme-indicator {
            width: 2.6rem;
        }

        #bss-display-settings-dropdown .display-theme-toggle[aria-checked="true"] .display-theme-indicator {
            background: #527b91;
        }

        #bss-display-settings-dropdown .display-theme-toggle[aria-checked="true"] .display-theme-indicator::after {
            transform: translateX(1.25rem);
        }

        body.dark-mode #bss-display-settings-dropdown .display-theme-toggle[aria-checked="true"] .display-theme-indicator {
            background: #34d399;
        }

        body.dark-mode #bss-topbar .topbar-glass {
            border-color: rgba(255, 255, 255, 0.12);
            background: rgba(23, 28, 37, 0.82);
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.06);
        }

        body.dark-mode #bss-topbar .topbar-glass > .min-w-0.shrink-0 p:first-child {
            color: #f1f5f9;
        }

        body.dark-mode #bss-topbar .topbar-glass > .min-w-0.shrink-0 p:last-child {
            color: #aab6c5;
        }

        body.dark-mode #bss-topbar .topbar-mobile-menu,
        body.dark-mode #bss-topbar .topbar-action {
            color: #cbd5e1;
        }

        body.dark-mode #bss-topbar .topbar-mobile-menu:hover,
        body.dark-mode #bss-topbar .topbar-action:hover {
            border-color: rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
        }

        body.dark-mode #bss-topbar .topbar-search {
            border-color: rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.055);
            color: #aab6c5;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.2), 0 4px 9px rgba(0, 0, 0, 0.16);
        }

        body.dark-mode #bss-topbar .topbar-search:focus-within {
            border-color: rgba(125, 211, 252, 0.4);
            background: rgba(255, 255, 255, 0.09);
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.16), 0 0 0 3px rgba(125, 211, 252, 0.14), 0 7px 14px rgba(0, 0, 0, 0.22);
        }

        body.dark-mode #bss-topbar .topbar-search input {
            color: #f1f5f9 !important;
        }

        body.dark-mode #bss-topbar .topbar-search input::placeholder {
            color: #aab6c5;
        }

        body.dark-mode #bss-topbar .topbar-divider {
            background: rgba(203, 213, 225, 0.18);
        }

        body.dark-mode #bss-notification-dropdown {
            border-color: #334155;
            background: rgba(17, 29, 45, 0.94);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.06);
        }

        body.dark-mode #bss-display-settings-dropdown {
            border-color: #334155;
            background: rgba(17, 29, 45, 0.96);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.06);
        }

        body.dark-mode #bss-display-settings-dropdown .text-slate-900,
        body.dark-mode #bss-display-settings-dropdown .text-slate-800,
        body.dark-mode #bss-display-settings-dropdown .text-slate-700 {
            color: #f1f5f9;
        }

        body.dark-mode #bss-display-settings-dropdown .text-slate-600,
        body.dark-mode #bss-display-settings-dropdown .text-slate-500 {
            color: #aab6c5;
        }

        body.dark-mode #bss-display-settings-dropdown .border-slate-200 {
            border-color: #334155;
        }

        body.dark-mode #bss-display-settings-dropdown .border-slate-200.bg-white,
        body.dark-mode #bss-display-settings-dropdown .bg-white {
            background: rgba(30, 41, 59, 0.82);
        }

        body.dark-mode #bss-display-settings-dropdown .border-slate-200.bg-white svg {
            color: #cbd5e1;
        }

        body.dark-mode #bss-display-settings-dropdown .border-t {
            border-color: #334155;
        }

        body.dark-mode #bss-display-settings-dropdown .display-theme-option {
            color: #e2e8f0;
        }

        body.dark-mode #bss-display-settings-dropdown .display-theme-icon {
            color: #cbd5e1;
        }

        body.dark-mode #bss-display-settings-dropdown .display-theme-option:hover,
        body.dark-mode #bss-display-settings-dropdown .display-theme-option[aria-checked="true"] {
            background: rgba(255, 255, 255, 0.08);
        }

        body.dark-mode #bss-display-settings-dropdown a:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
        }

        body.dark-mode #bss-display-settings-dropdown button[type="submit"]:hover {
            background: rgba(239, 68, 68, 0.14);
            color: #fca5a5;
        }

        body.dark-mode #bss-notification-dropdown > div:first-child {
            border-color: #334155;
            color: #f1f5f9;
        }

        body.dark-mode #bss-notification-dropdown a {
            color: #cbd5e1;
        }

        body.dark-mode #bss-notification-dropdown a:hover {
            background: #1e293b;
            color: #fff;
        }

        @media (min-width: 1024px) {
            #bss-topbar {
                margin-left: 16rem;
            }

            body.sidebar-collapsed #bss-topbar {
                margin-left: 4.5rem;
            }

            #bss-topbar .topbar-mobile-menu {
                display: inline-flex;
            }
        }

        @media (max-width: 640px) {
            #bss-topbar {
                padding: 0.5rem 0.65rem;
            }

            #bss-topbar .topbar-glass {
                min-height: 3.15rem;
                gap: 0.4rem;
                padding: 0.35rem 0.45rem;
            }

            #bss-topbar .topbar-mobile-menu,
            #bss-topbar .topbar-action {
                width: 2.15rem;
                height: 2.15rem;
            }

            #bss-topbar .topbar-search {
                flex: 1 1 0;
                height: 2.25rem;
                min-width: 5.5rem;
                gap: 0.4rem;
                padding: 0 0.55rem;
            }

            #bss-topbar .topbar-glass > .min-w-0.shrink-0 {
                max-width: 5.25rem;
            }

            #bss-topbar .topbar-greeting {
                width: 5.25rem;
                flex-basis: 5.25rem;
            }

            #bss-topbar .topbar-search input {
                font-size: 0.68rem;
            }

            #bss-topbar .topbar-divider,
            #bss-topbar .topbar-audit-action,
            #bss-topbar .topbar-logout-action {
                display: none;
            }
        }

        body.dark-mode main button[type="submit"],
        body.dark-mode .edit-submit,
        body.dark-mode main .detail-toggle,
        body.dark-mode main .edit-toggle,
        body.dark-mode main .delete-toggle,
        body.dark-mode main .filter-search-btn,
        body.dark-mode main .add-family-btn,
        body.dark-mode main a[class*="rounded-lg"][class*="border"],
        body.dark-mode main a[class*="rounded-lg"][class*="bg-slate-900"] {
            border-color: #2f7d5f !important;
            background: #123c35 !important;
            color: #a7f3d0 !important;
            box-shadow: 0 8px 18px rgba(16, 185, 129, 0.12);
        }

        body.dark-mode main button[type="submit"]:hover,
        body.dark-mode .edit-submit:hover,
        body.dark-mode main .detail-toggle:hover,
        body.dark-mode main .edit-toggle:hover,
        body.dark-mode main .delete-toggle:hover,
        body.dark-mode main .filter-search-btn:hover,
        body.dark-mode main .filter-search-btn:focus-visible,
        body.dark-mode main .add-family-btn:hover,
        body.dark-mode main .add-family-btn:focus-visible,
        body.dark-mode main a[class*="rounded-lg"][class*="border"]:hover,
        body.dark-mode main a[class*="rounded-lg"][class*="border"]:focus-visible,
        body.dark-mode main a[class*="rounded-lg"][class*="bg-slate-900"]:hover,
        body.dark-mode main a[class*="rounded-lg"][class*="bg-slate-900"]:focus-visible {
            background: #1d5b4b !important;
            color: #d1fae5 !important;
        }

        body.dark-mode .border-slate-200,
        body.dark-mode .border-slate-300 {
            border-color: #334155 !important;
        }

        body.dark-mode .bg-slate-50 {
            background: #1e293b !important;
        }

        body.dark-mode .dashboard-page .dashboard-card {
            border-color: #24334d !important;
            background: #111827 !important;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2) !important;
        }

        body.dark-mode .dashboard-page .dashboard-card:hover {
            border-color: #2f8f72 !important;
            background: #162235 !important;
        }

        body.dark-mode .dashboard-page .dashboard-card .bg-\[\#effbf6\] {
            background: #123c35 !important;
        }

        body.dark-mode .dashboard-page .dashboard-card .bg-\[\#fffaf5\] {
            background: #422006 !important;
        }

        body.dark-mode .dashboard-page .dashboard-card .bg-\[\#f8fbff\] {
            background: #172554 !important;
        }

        body.dark-mode .dashboard-page .dashboard-card .border-\[\#edf1f5\],
        body.dark-mode .dashboard-page .dashboard-card .divide-\[\#edf1f5\] > :not([hidden]) ~ :not([hidden]) {
            border-color: #24334d !important;
        }

        body.dark-mode .dashboard-page .dashboard-title {
            color: #f8fafc !important;
        }

        body.dark-mode .dashboard-page .dashboard-muted {
            color: #94a3b8 !important;
        }

        body.dark-mode .dashboard-page .dashboard-divider {
            border-color: #334155 !important;
        }

        body.dark-mode .dashboard-page .dashboard-icon {
            background: #123c35 !important;
            color: #7ef0c2 !important;
        }

        body.dark-mode .dashboard-page .dashboard-arrow {
            color: #64748b !important;
        }

        body.dark-mode .dashboard-page .dashboard-card:hover .dashboard-arrow {
            color: #7ef0c2 !important;
        }

        .dashboard-page > section:first-of-type .dashboard-card > p,
        .dashboard-page > section:nth-of-type(2) .dashboard-card > p {
            text-align: center;
        }

        .dashboard-page > section:first-of-type .dashboard-card > p:first-child,
        .dashboard-page > section:nth-of-type(2) .dashboard-card > p:first-child {
            min-height: 2.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem !important;
            line-height: 1.25rem;
        }

        .dashboard-page > section:first-of-type .dashboard-card > p:nth-child(2),
        .dashboard-page > section:nth-of-type(2) .dashboard-card > p:nth-child(2) {
            font-size: 1.5rem !important;
            line-height: 2rem;
            font-weight: 700;
        }

        .dashboard-page > section:first-of-type .dashboard-card > p:last-child,
        .dashboard-page > section:nth-of-type(2) .dashboard-card > p:last-child {
            font-size: 0.75rem !important;
            line-height: 1rem;
        }

        .dashboard-page > section:first-of-type .dashboard-card {
            align-items: center !important;
            text-align: center !important;
        }

        .dashboard-page > section:first-of-type .dashboard-card > p {
            width: 100%;
            text-align: center !important;
        }

        main .dashboard-page section[aria-label="Statistik utama"] .dashboard-card {
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
        }

        main .dashboard-page section[aria-label="Statistik utama"] .dashboard-card > p {
            display: block !important;
            width: 100% !important;
            margin-left: auto !important;
            margin-right: auto !important;
            text-align: center !important;
        }

        .dashboard-page > section:first-of-type .dashboard-card:nth-child(1) > p:nth-child(2) { color: #008d5d !important; }
        .dashboard-page > section:first-of-type .dashboard-card:nth-child(2) > p:nth-child(2) { color: #2563eb !important; }
        .dashboard-page > section:first-of-type .dashboard-card:nth-child(3) > p:nth-child(2) { color: #c2410c !important; }
        .dashboard-page > section:first-of-type .dashboard-card:nth-child(4) > p:nth-child(2) { color: #be123c !important; }
        .dashboard-page > section:nth-of-type(2) .dashboard-card:nth-child(2) > p:nth-child(2) { color: #9a3412 !important; }
        .dashboard-page > section:nth-of-type(2) .dashboard-card:nth-child(3) > p:nth-child(2) { color: #2563eb !important; }

        body.dark-mode .dashboard-page > section:first-of-type .dashboard-card:nth-child(1) > p:nth-child(2) { color: #6ee7b7 !important; }
        body.dark-mode .dashboard-page > section:first-of-type .dashboard-card:nth-child(2) > p:nth-child(2) { color: #93c5fd !important; }
        body.dark-mode .dashboard-page > section:first-of-type .dashboard-card:nth-child(3) > p:nth-child(2) { color: #fdba74 !important; }
        body.dark-mode .dashboard-page > section:first-of-type .dashboard-card:nth-child(4) > p:nth-child(2) { color: #fda4af !important; }
        body.dark-mode .dashboard-page > section:nth-of-type(2) .dashboard-card:nth-child(2) > p:nth-child(2) { color: #fed7aa !important; }
        body.dark-mode .dashboard-page > section:nth-of-type(2) .dashboard-card:nth-child(3) > p:nth-child(2) { color: #93c5fd !important; }

        body.dark-mode .dashboard-page > section:first-of-type .dashboard-card > p:first-child,
        body.dark-mode .dashboard-page > section:nth-of-type(2) .dashboard-card > p:first-child {
            color: #cbd5e1 !important;
        }

        body.dark-mode .dashboard-page > section:first-of-type .dashboard-card > p:last-child,
        body.dark-mode .dashboard-page > section:nth-of-type(2) .dashboard-card > p:last-child {
            color: #94a3b8 !important;
        }

        .dashboard-bar-chart__label {
            color: #304764;
        }

        .dashboard-bar-chart__value {
            color: #17365d;
        }

        .dashboard-bar-chart__track {
            height: 0.75rem;
            overflow: hidden;
            border-radius: 9999px;
            background-color: #edf2f7;
            background-image: linear-gradient(to right, transparent 49.5%, rgba(148, 163, 184, 0.18) 50%, transparent 50.5%);
        }

        .dashboard-bar-chart__bar {
            height: 100%;
            min-width: 0.35rem;
            border-radius: 9999px;
            background: linear-gradient(90deg, #00a36c, #00c98a);
            transition: width 300ms ease;
        }

        .dashboard-bar-chart__bar--population {
            background: linear-gradient(90deg, #2563eb, #60a5fa);
        }

        .dashboard-category-chart__label {
            color: #526d89;
        }

        .dashboard-category-chart__bar {
            height: 100%;
            min-width: 0.35rem;
            border-radius: 9999px;
            background: var(--bar-color);
            transition: width 300ms ease;
        }

        body.dark-mode .dashboard-bar-chart__label,
        body.dark-mode .dashboard-bar-chart__value {
            color: #e2e8f0 !important;
        }

        body.dark-mode .dashboard-page .dashboard-bar-chart__row:hover {
            background-color: #1e293b !important;
        }

        body.dark-mode .dashboard-page .dashboard-bar-chart__action,
        body.dark-mode .dashboard-page .dashboard-bar-chart__detail {
            color: #6ee7b7 !important;
        }

        body.dark-mode .dashboard-bar-chart__track {
            background-color: #24334d;
            background-image: linear-gradient(to right, transparent 49.5%, rgba(148, 163, 184, 0.22) 50%, transparent 50.5%);
        }

        body.dark-mode .dashboard-bar-chart__bar {
            background: linear-gradient(90deg, #00a36c, #54e0ad);
        }

        body.dark-mode .dashboard-bar-chart__bar--population {
            background: linear-gradient(90deg, #3b82f6, #93c5fd);
        }

        body.dark-mode .dashboard-category-chart__label {
            color: #cbd5e1;
        }

        .dashboard-donut {
            position: relative;
            display: grid;
            width: 8rem;
            height: 8rem;
            flex: 0 0 auto;
            place-items: center;
            border-radius: 9999px;
            background: none;
        }

        .dashboard-donut-link {
            display: inline-block;
            border-radius: 9999px;
            transition: transform 180ms ease, filter 180ms ease;
        }

        .dashboard-donut-link:hover,
        .dashboard-donut-link:focus-visible {
            transform: scale(1.03);
            filter: brightness(1.04) drop-shadow(0 3px 4px rgb(15 23 42 / 0.24));
            outline: 2px solid #00a36c;
            outline-offset: 4px;
        }

        .dashboard-chart-link {
            min-width: 0;
            border-radius: 0.35rem;
            transition: color 180ms ease, background-color 180ms ease;
        }

        .dashboard-chart-link > span:first-child {
            min-width: 0;
            flex: 1 1 auto;
        }

        .dashboard-chart-link:hover,
        .dashboard-chart-link:focus-visible {
            background: #effbf6;
            color: #008d5d;
            outline: none;
        }

        body.dark-mode .dashboard-chart-link:hover,
        body.dark-mode .dashboard-chart-link:focus-visible {
            background: #1e293b;
            color: #e2e8f0;
        }

        .dashboard-donut--small {
            width: 8rem;
            height: 8rem;
        }

        .dashboard-donut--small .dashboard-donut__center {
            width: 5.75rem;
            height: 5.75rem;
        }

        .dashboard-verification__track {
            height: 0.65rem;
            overflow: hidden;
            border-radius: 9999px;
            background: #edf2f7;
        }

        .dashboard-verification__bar {
            height: 100%;
            min-width: 0.25rem;
            border-radius: 9999px;
            background: var(--bar-color);
        }

        body.dark-mode .dashboard-verification__track {
            background: #24334d;
        }

        .dashboard-donut__center {
            position: relative;
            z-index: 1;
            display: flex;
            width: 5.75rem;
            height: 5.75rem;
            flex: 0 0 5.75rem;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 9999px;
            background: #ffffff;
            color: #17365d;
        }

        .dashboard-donut__center strong {
            font-size: 1.5rem;
            line-height: 1.2;
        }

        .dashboard-donut__center span {
            color: #7a8fa7;
            max-width: 5rem;
            overflow: hidden;
            font-size: 0.625rem;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .dashboard-donut__chart {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            overflow: visible;
            pointer-events: none;
        }

        .dashboard-donut__slice {
            transform-box: view-box;
            transform-origin: 64px 64px;
            transition: transform 180ms ease, opacity 180ms ease;
        }

        .dashboard-donut__slice.is-selected {
            filter: drop-shadow(0 2px 3px rgb(15 23 42 / 0.25));
        }

        body.dark-mode .dashboard-donut__center {
            background: #111c2e;
            color: #f8fafc;
        }

        body.dark-mode .dashboard-donut__center span {
            color: #a6b4c7;
        }

        main button,
        main .btn-primary,
        main .btn-secondary,
        main .btn-danger,
        main .edit-submit,
        main a[class*="inline-flex"][class*="rounded"],
        main a[class*="inline-block"][class*="rounded"][class*="px-"],
        main a[class*="w-full"][class*="rounded"][class*="px-"],
        main a[class*="primary-action"],
        main a[class*="secondary-action"],
        main a[class*="detail-toggle"],
        main a[class*="edit-toggle"] {
            border-color: #a85b32 !important;
            background-color: #a85b32 !important;
            color: #ffffff !important;
            box-shadow: 0 5px 13px rgba(112, 59, 31, 0.18) !important;
        }

        main button:hover,
        main button:focus-visible,
        main .btn-primary:hover,
        main .btn-secondary:hover,
        main .btn-danger:hover,
        main .edit-submit:hover,
        main a[class*="inline-flex"][class*="rounded"]:hover,
        main a[class*="inline-flex"][class*="rounded"]:focus-visible,
        main a[class*="inline-block"][class*="rounded"][class*="px-"]:hover,
        main a[class*="inline-block"][class*="rounded"][class*="px-"]:focus-visible,
        main a[class*="w-full"][class*="rounded"][class*="px-"]:hover,
        main a[class*="w-full"][class*="rounded"][class*="px-"]:focus-visible,
        main a[class*="primary-action"]:hover,
        main a[class*="secondary-action"]:hover,
        main a[class*="detail-toggle"]:hover,
        main a[class*="edit-toggle"]:hover {
            border-color: #914a29 !important;
            background-color: #914a29 !important;
            color: #ffffff !important;
        }

        body.dark-mode main button,
        body.dark-mode main .btn-primary,
        body.dark-mode main .btn-secondary,
        body.dark-mode main .btn-danger,
        body.dark-mode main .edit-submit,
        body.dark-mode main a[class*="inline-flex"][class*="rounded"],
        body.dark-mode main a[class*="inline-block"][class*="rounded"][class*="px-"],
        body.dark-mode main a[class*="w-full"][class*="rounded"][class*="px-"],
        body.dark-mode main a[class*="primary-action"],
        body.dark-mode main a[class*="secondary-action"],
        body.dark-mode main a[class*="detail-toggle"],
        body.dark-mode main a[class*="edit-toggle"] {
            border-color: #2f7d5f !important;
            background-color: #123c35 !important;
            color: #a7f3d0 !important;
            box-shadow: 0 5px 13px rgba(16, 185, 129, 0.12) !important;
        }

        body.dark-mode main button:hover,
        body.dark-mode main button:focus-visible,
        body.dark-mode main .btn-primary:hover,
        body.dark-mode main .btn-secondary:hover,
        body.dark-mode main .btn-danger:hover,
        body.dark-mode main .edit-submit:hover,
        body.dark-mode main a[class*="inline-flex"][class*="rounded"]:hover,
        body.dark-mode main a[class*="inline-flex"][class*="rounded"]:focus-visible,
        body.dark-mode main a[class*="inline-block"][class*="rounded"][class*="px-"]:hover,
        body.dark-mode main a[class*="inline-block"][class*="rounded"][class*="px-"]:focus-visible,
        body.dark-mode main a[class*="w-full"][class*="rounded"][class*="px-"]:hover,
        body.dark-mode main a[class*="w-full"][class*="rounded"][class*="px-"]:focus-visible,
        body.dark-mode main a[class*="primary-action"]:hover,
        body.dark-mode main a[class*="secondary-action"]:hover,
        body.dark-mode main a[class*="detail-toggle"]:hover,
        body.dark-mode main a[class*="edit-toggle"]:hover {
            border-color: #3b9b74 !important;
            background-color: #1d5b4b !important;
            color: #d1fae5 !important;
        }

        main button:focus-visible,
        main a[class*="inline-flex"][class*="rounded"]:focus-visible,
        main a[class*="inline-block"][class*="rounded"][class*="px-"]:focus-visible,
        main a[class*="w-full"][class*="rounded"][class*="px-"]:focus-visible,
        main a[class*="primary-action"]:focus-visible,
        main a[class*="secondary-action"]:focus-visible {
            outline: 3px solid rgba(168, 91, 50, 0.3);
            outline-offset: 2px;
        }

        body.dark-mode main button:focus-visible,
        body.dark-mode main a[class*="inline-flex"][class*="rounded"]:focus-visible,
        body.dark-mode main a[class*="inline-block"][class*="rounded"][class*="px-"]:focus-visible,
        body.dark-mode main a[class*="w-full"][class*="rounded"][class*="px-"]:focus-visible,
        body.dark-mode main a[class*="primary-action"]:focus-visible,
        body.dark-mode main a[class*="secondary-action"]:focus-visible {
            outline-color: rgba(52, 211, 153, 0.38);
        }

        main button:disabled {
            cursor: not-allowed;
            opacity: 0.55;
        }

        main button[data-password-toggle],
        main button[data-password-toggle]:hover,
        main button[data-password-toggle]:focus-visible {
            border: 0 !important;
            border-color: transparent !important;
            background: transparent !important;
            background-color: transparent !important;
            color: #64748b !important;
            padding: 0 !important;
            box-shadow: none !important;
        }

        body.dark-mode main button[data-password-toggle],
        body.dark-mode main button[data-password-toggle]:hover,
        body.dark-mode main button[data-password-toggle]:focus-visible {
            border: 0 !important;
            border-color: transparent !important;
            background: transparent !important;
            background-color: transparent !important;
            color: #cbd5e1 !important;
            box-shadow: none !important;
        }

        main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        main select,
        main textarea {
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.78), inset 0 -2px 3px rgba(15, 23, 42, 0.06), 0 4px 8px rgba(15, 23, 42, 0.1) !important;
            transition: border-color 180ms ease, box-shadow 180ms ease, transform 180ms ease;
        }

        main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        main select:focus,
        main textarea:focus {
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.72), inset 0 -1px 2px rgba(15, 23, 42, 0.04), 0 0 0 3px rgba(164, 94, 55, 0.14), 0 7px 13px rgba(67, 48, 31, 0.14) !important;
            transform: translateY(-1px);
        }

        body.dark-mode main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
        body.dark-mode main select,
        body.dark-mode main textarea {
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.07), inset 0 -2px 3px rgba(0, 0, 0, 0.22), 0 4px 9px rgba(0, 0, 0, 0.24) !important;
        }

        body.dark-mode main input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
        body.dark-mode main select:focus,
        body.dark-mode main textarea:focus {
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.06), 0 0 0 3px rgba(212, 154, 115, 0.2), 0 7px 14px rgba(0, 0, 0, 0.32) !important;
        }
    </style>
    </head>
    <body data-role="{{ $role ?? '' }}" @class(['bss-glass-layout' => request()->routeIs('dashboard', 'profile.edit', 'wilayah.*', 'jabatan.*', 'keluarga.*', 'aparatur.*', 'desil-dtsn.*', 'penduduk.index', 'penduduk.create', 'penduduk.show', 'penduduk.edit', 'penduduk.map', 'rumah.index', 'rumah.show', 'ekonomi-keluarga.*', 'jenis-bantuan.*', 'penerima-bantuan.*', 'kesehatan-keluarga.*', 'kesehatan-penduduk.*', 'permohonan-layanan.*', 'lapor-bongki-admin.*', 'dokumen.*', 'admin.galeri.*', 'admin.berita.*', 'admin.pengumuman.*', 'reports.*', 'audit.index', 'notifications.index', 'users.index', 'users.show', 'users.edit'), 'family-layout' => request()->routeIs('keluarga.*'), 'aparatur-layout' => request()->routeIs('aparatur.*'), 'desil-layout' => request()->routeIs('desil-dtsn.*'), 'penduduk-layout' => request()->routeIs('penduduk.index', 'penduduk.create', 'penduduk.show', 'penduduk.edit', 'penduduk.map'), 'rumah-detail-layout' => request()->routeIs('rumah.index', 'rumah.show'), 'economy-layout' => request()->routeIs('ekonomi-keluarga.*'), 'assistance-layout' => request()->routeIs('jenis-bantuan.*', 'penerima-bantuan.*'), 'health-layout' => request()->routeIs('kesehatan-keluarga.*', 'kesehatan-penduduk.*'), 'service-layout' => request()->routeIs('permohonan-layanan.*'), 'complaint-layout' => request()->routeIs('lapor-bongki-admin.*', 'dokumen.*', 'admin.galeri.*', 'admin.berita.*', 'admin.pengumuman.*', 'reports.*', 'audit.index', 'notifications.index', 'users.index', 'users.show', 'users.edit'), 'min-h-screen', 'bg-[#f4f7fb]', 'text-[#142b49]', 'antialiased'])>
    @php
        $user = auth()->user();
        $role = $user?->role?->name;
        $roleDisplayName = $role === 'SUPER ADMIN' ? 'Administrator BSS' : $role;
        $greetingPeriod = now()->hour < 11 ? 'pagi' : (now()->hour < 15 ? 'siang' : (now()->hour < 18 ? 'sore' : 'malam'));
        $greetingWords = preg_split('/\s+/', trim('Selamat '.$greetingPeriod.', '.($user?->name ?? ''))) ?: [];
        $navigation = [
            ['label' => 'Dashboard', 'route' => 'dashboard', 'group' => null, 'roles' => ['SUPER ADMIN', 'ADMIN', 'PETUGAS', 'PIMPINAN'], 'icon' => '<path d="M4 11.5 10 6l6 5.5v6H4v-6Z"/><path d="M8 17.5v-4h4v4"/>'],
            ['label' => 'Wilayah', 'route' => 'wilayah.index', 'group' => 'Master Data', 'roles' => ['SUPER ADMIN', 'ADMIN', 'PETUGAS', 'PIMPINAN'], 'icon' => '<path d="M4 5.5 10 3l6 2.5v9L10 17l-6-2.5v-9Z"/><path d="M10 3v14M4 5.5l6 2.5 6-2.5"/>'],
            ['label' => 'Jabatan', 'route' => 'jabatan.index', 'active' => 'jabatan.*', 'group' => 'Master Data', 'roles' => ['SUPER ADMIN', 'ADMIN', 'PIMPINAN'], 'icon' => '<path d="M10 3v4M5 7h10M5 7v4M15 7v4M5 11h10M5 11v5M10 11v5M15 11v5"/><circle cx="10" cy="4" r="1"/>'],
            ['label' => 'Aparatur', 'route' => 'aparatur.index', 'active' => 'aparatur.*', 'group' => 'Master Data', 'roles' => ['SUPER ADMIN', 'ADMIN', 'PIMPINAN'], 'icon' => '<circle cx="10" cy="6.5" r="2.5"/><path d="M4 17c.4-3 2.4-4.5 6-4.5s5.6 1.5 6 4.5M4 10h2M14 10h2"/>'],
            ['label' => 'Keluarga', 'route' => 'keluarga.index', 'group' => 'Kependudukan', 'roles' => ['SUPER ADMIN', 'ADMIN', 'PETUGAS', 'PIMPINAN'], 'icon' => '<circle cx="8" cy="7" r="2.3"/><circle cx="13.5" cy="8" r="1.8"/><path d="M3.8 16c.3-2.3 1.8-3.5 4.2-3.5s3.9 1.2 4.2 3.5M12 13.2c2.3-.7 4 .3 4.3 2.8"/>'],
            ['label' => 'Desil DTSN', 'route' => 'desil-dtsn.index', 'group' => null, 'roles' => ['SUPER ADMIN', 'ADMIN', 'PETUGAS', 'PIMPINAN'], 'icon' => '<path d="M4 16V8.5L10 5l6 3.5V16H4Z"/><path d="M7 16v-4h6v4M6 9.5h8"/>'],
            ['label' => 'Penduduk', 'route' => 'penduduk.index', 'group' => null, 'roles' => ['SUPER ADMIN', 'ADMIN', 'PETUGAS', 'PIMPINAN'], 'icon' => '<circle cx="10" cy="7" r="2.6"/><path d="M4.5 17c.4-3 2.2-4.5 5.5-4.5s5.1 1.5 5.5 4.5"/>'],
            ['label' => 'Peta Penduduk', 'route' => 'penduduk.map', 'group' => null, 'roles' => ['SUPER ADMIN', 'ADMIN', 'PETUGAS', 'PIMPINAN'], 'icon' => '<path d="M4 5.5 10 3l6 2.5v9L10 17l-6-2.5v-9Z"/><path d="M10 3v14M4 5.5l6 2.5 6-2.5"/><circle cx="10" cy="9" r="1.2"/>'],
            ['label' => 'Rumah', 'route' => 'rumah.index', 'group' => 'Kondisi Keluarga', 'roles' => ['SUPER ADMIN', 'ADMIN', 'PETUGAS', 'PIMPINAN'], 'icon' => '<path d="m3 10 7-6 7 6v6.5H3V10Z"/><path d="M8 16.5v-4h4v4"/>'],
            ['label' => 'Ekonomi Keluarga', 'route' => 'ekonomi-keluarga.index', 'group' => null, 'roles' => ['SUPER ADMIN', 'ADMIN', 'PETUGAS', 'PIMPINAN'], 'icon' => '<path d="M4 15.5V9M8 15.5V5M12 15.5v-3M16 15.5V7"/>'],
            ['label' => 'Jenis Bantuan', 'route' => 'jenis-bantuan.index', 'group' => 'Sosial', 'roles' => ['SUPER ADMIN', 'ADMIN', 'PETUGAS', 'PIMPINAN'], 'icon' => '<path d="M10 4v12M4 10h12"/><circle cx="10" cy="10" r="7"/>'],
            ['label' => 'Penerima Bantuan', 'route' => 'penerima-bantuan.index', 'group' => null, 'roles' => ['SUPER ADMIN', 'ADMIN', 'PETUGAS', 'PIMPINAN'], 'icon' => '<path d="M3.5 7.5h13v8h-13zM6 7.5V6h8v1.5M6.5 11h7"/>'],
            ['label' => 'Kesehatan Keluarga', 'route' => 'kesehatan-keluarga.index', 'group' => 'Kesehatan', 'roles' => ['SUPER ADMIN', 'ADMIN', 'PETUGAS', 'PIMPINAN'], 'icon' => '<path d="M10 16.5S4 13 4 8.5A3 3 0 0 1 10 7a3 3 0 0 1 6 1.5c0 4.5-6 8-6 8Z"/><path d="M7.5 10h5M10 7.5v5"/>'],
            ['label' => 'Kesehatan Penduduk', 'route' => 'kesehatan-penduduk.index', 'group' => null, 'roles' => ['SUPER ADMIN', 'ADMIN', 'PETUGAS', 'PIMPINAN'], 'icon' => '<path d="M4 15.5V6.5h12v9H4Z"/><path d="M7 10h6M10 7v6"/>'],
            ['label' => 'Arsip Dokumen', 'route' => 'dokumen.index', 'group' => 'Dokumen & Histori', 'roles' => ['SUPER ADMIN', 'ADMIN', 'PETUGAS', 'PIMPINAN'], 'icon' => '<path d="M5 3.5h6l4 4v9H5v-13Z"/><path d="M11 3.5v4h4M7.5 11h5M7.5 14h5"/>'],
            ['label' => 'Persuratan', 'route' => 'permohonan-layanan.index', 'active' => 'permohonan-layanan.*', 'group' => 'Layanan Publik', 'roles' => ['SUPER ADMIN', 'ADMIN', 'PETUGAS', 'PIMPINAN'], 'permission' => 'service-applications.view', 'icon' => '<path d="M4 5h12v10H4z"/><path d="m4 6 6 4 6-4M7 17h6"/>'],
            ['label' => 'Lapor Bongki', 'route' => 'lapor-bongki-admin.index', 'active' => 'lapor-bongki-admin.*', 'group' => null, 'roles' => ['SUPER ADMIN', 'ADMIN', 'PETUGAS', 'PIMPINAN'], 'permission' => 'complaints.view', 'icon' => '<path d="M3.5 4.5h13v9h-7l-4 3v-3h-2z"/><path d="M7 8h6M7 10.5h4"/>'],
            ['label' => 'Galeri', 'route' => 'admin.galeri.index', 'active' => 'admin.galeri.*', 'group' => 'Website Publik', 'roles' => ['SUPER ADMIN', 'ADMIN'], 'permission' => 'gallery.manage', 'icon' => '<rect x="3" y="4" width="14" height="12" rx="1.5"/><circle cx="7.5" cy="8" r="1.2"/><path d="m4 14 4-4 3 3 2-2 4 4"/>'],
            ['label' => 'Berita', 'route' => 'admin.berita.index', 'active' => 'admin.berita.*', 'group' => 'Website Publik', 'roles' => ['SUPER ADMIN', 'ADMIN'], 'permission' => 'news.manage', 'icon' => '<path d="M4 3.5h12v13H4z"/><path d="M7 7h6M7 10h6M7 13h4"/>'],
            ['label' => 'Pengumuman', 'route' => 'admin.pengumuman.index', 'active' => 'admin.pengumuman.*', 'group' => null, 'roles' => ['SUPER ADMIN', 'ADMIN'], 'permission' => 'announcements.manage', 'icon' => '<path d="M4 4.5h12v11H4z"/><path d="M7 8h6M7 11h4M10 2.5v2M5 15.5v2M15 15.5v2"/>'],
            ['label' => 'Audit Log', 'route' => 'audit.index', 'group' => null, 'roles' => ['SUPER ADMIN', 'ADMIN', 'PIMPINAN'], 'icon' => '<circle cx="10" cy="10" r="6.5"/><path d="M10 6v4l2.5 1.5"/>'],
            ['label' => 'Notifikasi', 'route' => 'notifications.index', 'group' => null, 'roles' => ['SUPER ADMIN', 'ADMIN', 'PETUGAS', 'PIMPINAN'], 'permission' => 'notifications.view', 'icon' => '<path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 8.5h18C21 16 18 16 18 9ZM10 21h4"/>'],
            ['label' => 'User & Role', 'route' => 'users.index', 'group' => 'Administrasi', 'roles' => ['SUPER ADMIN'], 'icon' => '<circle cx="8" cy="7" r="2.5"/><path d="M3.5 16c.4-2.7 2-4.2 4.5-4.2s4.1 1.5 4.5 4.2M14 8h4M16 6v4"/>'],
            ['label' => 'Laporan', 'route' => 'reports.index', 'group' => 'Administrasi', 'roles' => ['SUPER ADMIN', 'ADMIN', 'PIMPINAN'], 'icon' => '<path d="M5 3.5h10v13H5v-13Z"/><path d="M7.5 7.5h5M7.5 10.5h5M7.5 13.5h3"/>'],
            ['label' => 'Pengaturan', 'route' => 'settings.index', 'group' => null, 'roles' => ['SUPER ADMIN'], 'icon' => '<circle cx="10" cy="10" r="2.5"/><path d="M10 3v2M10 15v2M3 10h2M15 10h2"/>'],
        ];
        $navigation = collect($navigation)->filter(fn (array $item) => in_array($role, $item['roles'], true) && (! isset($item['permission']) || $user?->role?->hasPermission($item['permission'])))->values();
        if ($role === 'PETUGAS') {
            $navigation = $navigation->whereIn('route', ['dashboard', 'permohonan-layanan.index', 'lapor-bongki-admin.index', 'notifications.index'])->values();
        }
        $currentGroup = null;
        $initials = collect(preg_split('/\s+/', trim($user?->name ?? 'User')))->filter()->map(fn (string $part) => strtoupper(substr($part, 0, 1)))->take(2)->implode('');
        $unreadNotificationCount = $user?->role?->hasPermission('notifications.view')
            ? \App\Models\SystemNotification::query()
                ->whereNull('read_at')
                ->where(fn ($query) => $query->whereNull('user_id')->orWhere('user_id', $user->id))
                ->count()
            : 0;
        $pendingServiceApplicationCount = $user?->role?->hasPermission('service-applications.view')
            ? \App\Models\PermohonanLayanan::query()
                ->where('status', 'MENUNGGU')
                ->count()
            : 0;
        $pendingComplaintCount = $user?->role?->hasPermission('complaints.view')
            ? \App\Models\LaporBongki::query()
                ->where('status', 'MENUNGGU')
                ->count()
            : 0;
    @endphp

    <div id="sidebar-overlay" class="fixed inset-0 z-30 hidden bg-[#081b33]/40 lg:hidden"></div>
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-[256px] -translate-x-full flex-col border-r border-[#173655] bg-[#0b2342] transition-transform duration-200 lg:translate-x-0">
        <div class="sidebar-brand flex h-[68px] shrink-0 items-center gap-2 border-b border-[#173655] px-3">
            <div class="sidebar-brand-logo flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-white/20 bg-white/10">
                <img src="{{ asset('images/logo-bss-bongki.png') }}" alt="Logo BSS Bongki" width="32" height="32" decoding="sync" fetchpriority="high" class="h-8 w-8 rounded-lg object-contain">
            </div>
            <div class="sidebar-brand-copy min-w-0 flex-1">
                <p class="text-[15px] font-extrabold tracking-[0.12em] text-white">BSS Bongki</p>
                <p class="text-[10px] font-bold tracking-[0.08em] text-[#b8c9dc]">Bongki Smart Service</p>
            </div>
        </div>
        <a href="{{ route('profile.edit') }}" class="sidebar-user-card" aria-label="Buka profil {{ $user?->name }}">
            @if ($user?->profile_photo_path)
                <img class="sidebar-user-photo" src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="Foto profil {{ $user->name }}">
            @else
                <span class="sidebar-user-fallback" aria-hidden="true">{{ $initials }}</span>
            @endif
            <span class="sidebar-user-copy">
                <span class="block truncate text-xs font-bold">{{ $user?->name }}</span>
                <span class="mt-0.5 block truncate text-[10px] font-medium text-[#aebed0]">{{ $roleDisplayName }}</span>
            </span>
        </a>
        <label class="sidebar-search" for="sidebar-search"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><circle cx="8.8" cy="8.8" r="5.6"/><path d="m13 13 4 4"/></svg><input id="sidebar-search" type="search" placeholder="Cari menu..." autocomplete="off" aria-label="Cari menu navigasi"></label>
        <nav id="sidebar-nav" class="flex-1 overflow-y-auto px-3 py-5" aria-label="Navigasi utama">
            <p class="sidebar-section-label px-3 pb-3 text-[10px] font-bold uppercase tracking-[0.18em] text-[#83a0bb]">Menu</p>
            @foreach ($navigation as $item)
                @if ($item['group'] !== $currentGroup)
                    @php $currentGroup = $item['group']; @endphp
                    @if ($item['group'])<p class="sidebar-section-label mt-5 px-3 pb-2 text-[10px] font-bold uppercase tracking-[0.16em] text-[#9aabbb]">{{ $item['group'] }}</p>@endif
                @endif
                <a href="{{ route(str_ends_with($item['route'], '.*') ? str_replace('.*', '.create', $item['route']) : $item['route']) }}" title="{{ $item['label'] }}" class="sidebar-link mb-1 flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13px] font-medium transition {{ request()->routeIs($item['active'] ?? $item['route']) ? 'sidebar-active bg-[#078f83] font-bold text-white shadow-[0_4px_12px_rgba(0,184,122,0.2)]' : 'text-[#c1cfde] hover:bg-[#173b5f] hover:text-white' }}"><svg class="h-[18px] w-[18px] shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $item['icon'] !!}</svg><span>{{ $item['label'] }}</span></a>
            @endforeach
            <p id="sidebar-no-results" hidden class="px-3 py-4 text-xs text-[#9da3ad]" role="status">Menu tidak ditemukan.</p>
        </nav>
        <div class="sidebar-footer flex flex-col gap-2 border-t border-[#173655] p-3">
            <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="mx-auto flex w-44 items-center justify-center gap-2 rounded-lg border border-[#294665] bg-[#102d4e] px-3 py-2.5 text-sm font-bold text-[#d6e1ed] transition hover:border-red-400 hover:bg-[#3f1d2a] hover:text-red-200"><svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 5h5v14h-5M10 8l-4 4 4 4M16 12H6"/></svg><span>Logout</span></button></form>
        </div>
    </aside>
    @if (request()->routeIs('dashboard', 'profile.edit', 'wilayah.*', 'jabatan.*', 'keluarga.*', 'aparatur.*', 'desil-dtsn.*', 'penduduk.index', 'penduduk.create', 'penduduk.show', 'penduduk.edit', 'penduduk.map', 'rumah.index', 'rumah.show', 'ekonomi-keluarga.*', 'jenis-bantuan.*', 'penerima-bantuan.*', 'kesehatan-keluarga.*', 'kesehatan-penduduk.*', 'permohonan-layanan.*', 'lapor-bongki-admin.*', 'dokumen.*', 'admin.galeri.*', 'admin.berita.*', 'admin.pengumuman.*', 'reports.*', 'audit.index', 'notifications.index', 'users.index', 'users.show', 'users.edit'))
    <header id="bss-topbar">
        <div class="topbar-glass">
            <button type="button" id="bss-sidebar-toggle" aria-label="Buka menu navigasi" class="topbar-mobile-menu lg:hidden">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <div class="topbar-greeting min-w-0 shrink-0">
                <p id="bss-greeting-line" class="truncate text-sm font-bold text-[#293d45]" data-greeting-initial="{{ implode(' ', $greetingWords) }}" aria-label="{{ implode(' ', $greetingWords) }}">
                    @foreach ($greetingWords as $wordIndex => $word)
                        <span class="topbar-greeting-word" style="--word-index: {{ $wordIndex }}" aria-hidden="true">{{ $word }}</span>
                    @endforeach
                </p>
            </div>
            @if ($navigation->contains(fn (array $item) => $item['route'] === 'penduduk.index'))
                <form action="{{ route('penduduk.index') }}" method="GET" class="topbar-search">
                    <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><circle cx="8.8" cy="8.8" r="5.6"/><path d="m13 13 4 4"/></svg>
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari nama, NIK, atau No. KK..." aria-label="Cari penduduk berdasarkan nama, NIK, atau nomor KK">
                </form>
            @else
                <div class="flex-1"></div>
            @endif
            <div class="relative" id="bss-display-settings">
                <button type="button" id="bss-display-settings-toggle" aria-label="Buka pengaturan tampilan dan akun" title="Pengaturan tampilan dan akun" aria-haspopup="true" aria-expanded="false" class="topbar-action">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1a1.7 1.7 0 0 1-2.4 2.4l-.1-.1a1.7 1.7 0 0 0-2.9 1.2v.2a1.7 1.7 0 0 1-3.4 0v-.2a1.7 1.7 0 0 0-2.9-1.2l-.1.1a1.7 1.7 0 1 1-2.4-2.4l.1-.1a1.7 1.7 0 0 0-1.2-2.9H4a1.7 1.7 0 0 1 0-3.4h.2a1.7 1.7 0 0 0 1.2-2.9l-.1-.1a1.7 1.7 0 1 1 2.4-2.4l.1.1a1.7 1.7 0 0 0 2.9-1.2V2a1.7 1.7 0 0 1 3.4 0v.2a1.7 1.7 0 0 0 2.9 1.2l.1-.1a1.7 1.7 0 1 1 2.4 2.4l-.1.1a1.7 1.7 0 0 0 1.2 2.9h.2a1.7 1.7 0 0 1 0 3.4h-.2a1.7 1.7 0 0 0-1.2 2.9Z"/></svg>
                </button>
                <div id="bss-display-settings-dropdown" class="absolute right-0 top-12 z-50 hidden w-[min(22rem,calc(100vw-2rem))] overflow-hidden rounded-2xl border bg-white p-3 text-slate-800">
                    <div class="flex items-center gap-3 px-1 py-1.5">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-white">
                            @if ($user?->profile_photo_path)
                                <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="Foto profil {{ $user?->name }}" class="h-full w-full object-cover">
                            @else
                                <img src="{{ asset('images/logo/logo.png') }}" alt="Logo Kabupaten Sinjai" class="h-10 w-10 object-contain">
                            @endif
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-slate-900">{{ $user?->name }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $roleDisplayName }}</p>
                        </div>
                    </div>

                    <div class="mt-3 space-y-1">
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3.2"/><path d="M5.5 20c.4-3.7 2.6-5.7 6.5-5.7s6.1 2 6.5 5.7"/></svg>
                            Profil
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm font-medium text-slate-600 transition hover:bg-red-50 hover:text-red-700">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 5H5v14h5M14 8l4 4-4 4M8 12h10"/></svg>
                                Keluar
                            </button>
                        </form>
                    </div>

                    <div class="mt-2 border-t border-slate-200 pt-2.5">
                        <p class="px-2 pb-1.5 text-xs font-bold text-slate-700">Pengaturan Tampilan</p>
                        <button type="button" class="display-theme-option display-theme-toggle" data-theme-toggle role="switch" aria-label="Mode Terang/Gelap" aria-checked="false">
                            <span class="text-sm font-medium">Ganti Mode Tampilan</span>
                            <span class="display-theme-indicator" aria-hidden="true"></span>
                        </button>
                    </div>
                </div>
            </div>
            @if ($user?->role?->hasPermission('notifications.view'))
                <div class="relative" id="bss-notification-menu">
                    <button type="button" id="bss-notification-toggle" aria-label="Buka pemberitahuan" aria-haspopup="true" aria-expanded="false" class="topbar-action relative">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 8.5h18C21 16 18 16 18 9ZM10 21h4"/></svg>
                        @if ($unreadNotificationCount > 0)
                            <span class="topbar-notification-count" aria-label="{{ $unreadNotificationCount }} pemberitahuan belum dibaca">{{ $unreadNotificationCount > 9 ? '9+' : $unreadNotificationCount }}</span>
                        @endif
                    </button>
                    <div id="bss-notification-dropdown" class="absolute right-0 top-12 z-50 hidden w-[min(18rem,calc(100vw-2rem))] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">
                        <div class="border-b border-slate-100 px-4 py-3 text-sm font-bold text-slate-800">Pemberitahuan</div>
                        <div class="py-1">
                            @if ($user?->role?->hasPermission('complaints.view'))
                                <a href="{{ route('lapor-bongki-admin.index', ['status' => 'MENUNGGU']) }}" class="flex items-center justify-between gap-3 px-4 py-2 text-sm text-slate-600 transition hover:bg-slate-50 hover:text-slate-900"><span>Lapor Bongki</span><span class="rounded-full bg-amber-50 px-2 py-0.5 text-xs font-bold text-amber-700">{{ $pendingComplaintCount }}</span></a>
                            @endif
                            @if ($user?->role?->hasPermission('service-applications.view'))
                                <a href="{{ route('permohonan-layanan.index') }}" class="flex items-center justify-between gap-3 px-4 py-2 text-sm text-slate-600 transition hover:bg-slate-50 hover:text-slate-900"><span>Permohonan Surat</span><span class="rounded-full bg-amber-50 px-2 py-0.5 text-xs font-bold text-amber-700">{{ $pendingServiceApplicationCount }}</span></a>
                            @endif
                            <a href="{{ route('notifications.index') }}" class="block border-t border-slate-100 px-4 py-3 text-center text-xs font-semibold text-teal-700 hover:bg-slate-50">Lihat semua pemberitahuan</a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </header>
    @endif
    <div id="app-shell" class="min-h-screen lg:pl-[256px]"><header class="sticky top-0 z-20 flex h-[68px] items-center justify-between border-b border-[#e1e8f0] bg-white/95 px-5 backdrop-blur sm:px-8"><div class="flex items-center gap-4"><button type="button" id="sidebar-toggle" aria-label="Buka menu navigasi" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#dfe7ef] text-[#526d89] hover:bg-[#f4f7fb] lg:hidden"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button><div class="flex flex-col gap-0.5"><p class="hidden text-[11px] font-bold uppercase tracking-[0.14em] text-[#17365d] sm:block">Kelurahan Bongki</p><p class="hidden text-[10px] font-bold tracking-[0.08em] text-[#17365d] sm:block">Kec. Sinjai Utara Kab. Sinjai</p></div></div><div class="flex items-center gap-2 sm:gap-4"><button type="button" id="theme-toggle" aria-label="Ganti tema" title="Ganti tema" class="inline-flex h-9 w-9 items-center justify-center rounded-full text-[#607891] transition hover:bg-[#f4f7fb] hover:text-[#17365d]"><svg class="h-[18px] w-[18px]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M16.8 12.3a6.8 6.8 0 0 1-9.1-9.1A6.9 6.9 0 1 0 16.8 12.3Z"/></svg></button>@if ($user?->role?->hasPermission('notifications.view'))<div class="relative" id="notification-menu"><button type="button" id="notification-toggle" aria-label="Buka pemberitahuan" aria-haspopup="true" aria-expanded="false" class="relative inline-flex h-9 w-9 items-center justify-center rounded-full text-[#607891] transition hover:bg-[#f4f7fb] hover:text-[#17365d] focus:outline-none focus:ring-2 focus:ring-emerald-500"><svg class="h-[19px] w-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 8.5h18C21 16 18 16 18 9ZM10 21h4"/></svg>@if ($unreadNotificationCount > 0)<span class="absolute right-1 top-1 h-2 w-2 rounded-full bg-rose-500 ring-2 ring-white" aria-label="{{ $unreadNotificationCount }} pemberitahuan belum dibaca"></span>@endif</button><div id="notification-dropdown" class="absolute right-0 top-12 z-50 hidden w-[min(18rem,calc(100vw-2rem))] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl"><div class="border-b border-slate-100 px-4 py-3 text-sm font-bold text-slate-800">Pemberitahuan</div><div class="py-1">@if ($user?->role?->hasPermission('complaints.view'))<a href="{{ route('lapor-bongki-admin.index', ['status' => 'MENUNGGU']) }}" class="flex items-center justify-between gap-3 px-4 py-2 text-sm text-slate-600 transition hover:bg-slate-50 hover:text-slate-900"><span class="flex items-center gap-2.5"><svg class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M3 3h14v10H9l-4 4v-4H3V3Z"/></svg>Lapor Bongki</span><span class="rounded-full bg-amber-50 px-2 py-0.5 text-xs font-bold text-amber-700">{{ $pendingComplaintCount }}</span></a>@endif @if ($user?->role?->hasPermission('service-applications.view'))<a href="{{ route('permohonan-layanan.index') }}" class="flex items-center justify-between gap-3 px-4 py-2 text-sm text-slate-600 transition hover:bg-slate-50 hover:text-slate-900"><span class="flex items-center gap-2.5"><svg class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M3 3h14v10H9l-4 4v-4H3V3Z"/></svg>Permohonan Surat</span><span class="rounded-full bg-amber-50 px-2 py-0.5 text-xs font-bold text-amber-700">{{ $pendingServiceApplicationCount }}</span></a>@endif <a href="{{ route('notifications.index') }}" class="block border-t border-slate-100 px-4 py-3 text-center text-xs font-semibold text-teal-700 hover:bg-slate-50">Lihat semua pemberitahuan</a></div></div></div>@endif @if ($user?->role?->hasPermission('audit.view'))<a href="{{ route('audit.index') }}" aria-label="Buka audit log" title="Audit Log" class="relative inline-flex h-9 w-9 items-center justify-center rounded-full text-[#607891] transition hover:bg-[#f4f7fb] hover:text-[#17365d]"><svg class="h-[19px] w-[19px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></a>@endif<div class="hidden h-7 w-px bg-[#e1e8f0] sm:block"></div><div class="flex items-center gap-2"><div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#00b87a] text-sm font-bold text-white">{{ $initials }}</div><div class="hidden text-left sm:block"><p class="text-sm font-bold text-[#304764]">{{ $user?->name }}</p><p class="text-[10px] font-semibold uppercase tracking-[0.1em] text-[#8a9caf]">{{ $roleDisplayName }}</p></div></div><form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" aria-label="Keluar" title="Keluar" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-[#dfe7ef] text-[#607891] transition hover:border-red-200 hover:bg-red-50 hover:text-red-600"><svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M10 5H5v14h5M14 8l4 4-4 4M8 12h10"/></svg></button></form></div></header><main class="mx-auto max-w-[1440px] px-5 py-2 sm:px-8 sm:py-3">@if (session('success'))<div class="mb-3 rounded-lg border border-[#b9ead4] bg-[#effbf6] px-4 py-2.5 text-sm text-[#006f4a]">{{ session('success') }}</div>@endif @if ($errors->any())<div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif @yield('content')</main></div>
    <script>
        const sidebar = document.getElementById('sidebar'); const sidebarNav = document.getElementById('sidebar-nav'); const sidebarOverlay = document.getElementById('sidebar-overlay'); const sidebarToggle = document.getElementById('bss-sidebar-toggle'); const sidebarSearch = document.getElementById('sidebar-search'); const sidebarNoResults = document.getElementById('sidebar-no-results'); const displaySettings = document.getElementById('bss-display-settings'); const displaySettingsToggle = document.getElementById('bss-display-settings-toggle'); const displaySettingsDropdown = document.getElementById('bss-display-settings-dropdown');
        const logoutForm = document.querySelector('form[action$="/logout"]');
        logoutForm?.addEventListener('submit', () => {
            document.documentElement.classList.add('is-logging-out');
            const logoutButton = logoutForm.querySelector('button[type="submit"]');
            if (logoutButton) logoutButton.disabled = true;
        });

        const greetingLine = document.getElementById('bss-greeting-line');
        if (greetingLine) {
            const greetingMessages = [
                greetingLine.dataset.greetingInitial,
                'Bongki Smart Service',
                'Kantor Kelurahan Bongki',
                'Kecamatan Sinjai Utara',
            ].filter(Boolean);
            const wordDelay = 480;
            const wordDuration = 1050;
            const transitionDuration = 520;
            const readingPause = 2400;
            let greetingIndex = 0;

            const revealGreeting = (message) => {
                const words = message.split(/\s+/);
                greetingLine.setAttribute('aria-label', message);
                greetingLine.replaceChildren(...words.map((word, index) => {
                    const wordElement = document.createElement('span');
                    wordElement.className = 'topbar-greeting-word';
                    wordElement.style.setProperty('--word-index', String(index));
                    wordElement.setAttribute('aria-hidden', 'true');
                    wordElement.textContent = word;
                    return wordElement;
                }));

                const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                const revealDuration = prefersReducedMotion ? 0 : (words.length - 1) * wordDelay + wordDuration;
                window.setTimeout(() => {
                    greetingIndex = (greetingIndex + 1) % greetingMessages.length;
                    transitionGreeting(greetingMessages[greetingIndex]);
                }, revealDuration + readingPause);
            };

            const transitionGreeting = (message) => {
                const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                if (prefersReducedMotion) {
                    revealGreeting(message);
                    return;
                }

                const currentWords = Array.from(greetingLine.querySelectorAll('.topbar-greeting-word'));
                currentWords.forEach((word, index) => {
                    word.style.setProperty('--word-index', String(index));
                    word.classList.add('topbar-greeting-word--exit');
                });
                window.setTimeout(() => revealGreeting(message), transitionDuration);
            };

            const initialWordCount = greetingMessages[0].split(/\s+/).length;
            const initialRevealDuration = window.matchMedia('(prefers-reduced-motion: reduce)').matches
                ? 0
                : (initialWordCount - 1) * wordDelay + wordDuration;
            window.setTimeout(() => {
                greetingIndex = (greetingIndex + 1) % greetingMessages.length;
                transitionGreeting(greetingMessages[greetingIndex]);
            }, initialRevealDuration + readingPause);
        }
        const setSidebar = (isOpen) => { sidebar?.classList.toggle('-translate-x-full', !isOpen); sidebarOverlay?.classList.toggle('hidden', !isOpen); sidebarToggle?.setAttribute('aria-expanded', String(isOpen)); sidebarToggle?.setAttribute('aria-label', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'); sidebarToggle?.setAttribute('title', isOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'); };
        const setSidebarCollapsed = (isCollapsed) => { document.body.classList.toggle('sidebar-collapsed', isCollapsed); sidebarToggle?.setAttribute('aria-expanded', String(!isCollapsed)); sidebarToggle?.setAttribute('aria-label', isCollapsed ? 'Lebarkan sidebar' : 'Ciutkan sidebar'); sidebarToggle?.setAttribute('title', isCollapsed ? 'Lebarkan sidebar' : 'Ciutkan sidebar'); };
        const setTheme = (isDark) => { document.body.classList.toggle('dark-mode', isDark); displaySettingsDropdown?.querySelector('[data-theme-toggle]')?.setAttribute('aria-checked', String(isDark)); };
        sidebarSearch?.addEventListener('input', () => {
            if (!sidebarNav) return;
            const query = sidebarSearch.value.trim().toLocaleLowerCase('id');
            let currentSection = null;
            let visibleLinks = 0;
            Array.from(sidebarNav.children).forEach((item) => {
                if (item.classList.contains('sidebar-section-label')) {
                    currentSection = item;
                    item.hidden = query.length > 0;
                    return;
                }
                if (!item.classList.contains('sidebar-link')) return;
                item.hidden = !item.textContent.trim().toLocaleLowerCase('id').includes(query);
                if (!item.hidden) {
                    visibleLinks++;
                    if (currentSection) currentSection.hidden = false;
                }
            });
            if (sidebarNoResults) sidebarNoResults.hidden = visibleLinks > 0;
        });
        const sidebarScrollKey = 'bss-sidebar-scroll-top';
        const sidebarCollapsedKey = 'bss-sidebar-collapsed';
        setSidebarCollapsed(localStorage.getItem(sidebarCollapsedKey) === 'true');
        if (sidebarNav) {
            sidebarNav.querySelectorAll('.sidebar-link').forEach((link) => link.addEventListener('click', () => sessionStorage.setItem(sidebarScrollKey, String(sidebarNav.scrollTop))));
            requestAnimationFrame(() => requestAnimationFrame(() => {
                const savedSidebarScroll = Number(sessionStorage.getItem(sidebarScrollKey));
                if (Number.isFinite(savedSidebarScroll) && savedSidebarScroll > 0) {
                    sidebarNav.scrollTop = savedSidebarScroll;
                }

                const activeLink = sidebarNav.querySelector('.sidebar-active');
                if (activeLink) {
                    const navBounds = sidebarNav.getBoundingClientRect();
                    const linkBounds = activeLink.getBoundingClientRect();
                    if (linkBounds.top < navBounds.top || linkBounds.bottom > navBounds.bottom) {
                        activeLink.scrollIntoView({ block: 'nearest' });
                    }
                }
            }));
        }
        const notificationMenu = document.getElementById('bss-notification-menu'); const notificationToggle = document.getElementById('bss-notification-toggle'); const notificationDropdown = document.getElementById('bss-notification-dropdown');
        notificationToggle?.addEventListener('click', () => { const isOpen = !notificationDropdown?.classList.contains('hidden'); notificationDropdown?.classList.toggle('hidden', isOpen); notificationToggle.setAttribute('aria-expanded', String(!isOpen)); });
        displaySettingsToggle?.addEventListener('click', () => { const isOpen = !displaySettingsDropdown?.classList.contains('hidden'); displaySettingsDropdown?.classList.toggle('hidden', isOpen); displaySettingsToggle.setAttribute('aria-expanded', String(!isOpen)); });
        displaySettingsDropdown?.querySelector('[data-theme-toggle]')?.addEventListener('click', () => { const isDark = !document.body.classList.contains('dark-mode'); setTheme(isDark); localStorage.setItem('bss-theme', isDark ? 'dark' : 'light'); });
        document.addEventListener('click', (event) => {
            if (notificationMenu && !notificationMenu.contains(event.target)) { notificationDropdown?.classList.add('hidden'); notificationToggle?.setAttribute('aria-expanded', 'false'); }
            if (displaySettings && !displaySettings.contains(event.target)) { displaySettingsDropdown?.classList.add('hidden'); displaySettingsToggle?.setAttribute('aria-expanded', 'false'); }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') return;
            if (notificationDropdown && !notificationDropdown.classList.contains('hidden')) { notificationDropdown.classList.add('hidden'); notificationToggle?.setAttribute('aria-expanded', 'false'); notificationToggle?.focus(); }
            if (displaySettingsDropdown && !displaySettingsDropdown.classList.contains('hidden')) { displaySettingsDropdown.classList.add('hidden'); displaySettingsToggle?.setAttribute('aria-expanded', 'false'); displaySettingsToggle?.focus(); }
        });
        const successAlert = Array.from(document.querySelectorAll('main > div')).find((element) => element.classList.contains('mb-3') && element.classList.contains('bg-[#effbf6]')); if (successAlert) { setTimeout(() => { successAlert.style.opacity = '0'; successAlert.style.transition = 'opacity 300ms ease'; setTimeout(() => successAlert.remove(), 300); }, 4000); }
        sidebarToggle?.addEventListener('click', () => {
            if (window.matchMedia('(min-width: 1024px)').matches) {
                const isCollapsed = !document.body.classList.contains('sidebar-collapsed');
                setSidebarCollapsed(isCollapsed);
                localStorage.setItem(sidebarCollapsedKey, String(isCollapsed));
                return;
            }
            setSidebar(sidebar?.classList.contains('-translate-x-full') ?? true);
        });
        sidebarOverlay?.addEventListener('click', () => setSidebar(false)); setTheme(localStorage.getItem('bss-theme') === 'dark');
    </script>
<x-confirm-dialog />
</body>
</html>