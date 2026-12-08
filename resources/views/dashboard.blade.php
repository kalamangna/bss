@extends('layouts.admin')

@section('title', 'Dashboard BSS Bongki')
@section('page_heading', 'Dashboard BSS Bongki')

@section('content')
    @php
        $roleLabel = $role === 'SUPER ADMIN' ? 'Administrator BSS' : $role;
        $statCards = [
            ['label' => 'Keluarga aktif', 'value' => $statistics['keluarga'], 'route' => 'keluarga.index', 'variant' => 'blue', 'icon' => '<path d="m3 10 7-6 7 6v6.5H3V10Z"/><path d="M8 16.5v-4h4v4"/>'],
            ['label' => 'Penduduk aktif', 'value' => $statistics['penduduk'], 'route' => 'penduduk.index', 'variant' => 'teal', 'icon' => '<circle cx="8" cy="7" r="2.3"/><circle cx="13.5" cy="8" r="1.8"/><path d="M3.8 16c.3-2.3 1.8-3.5 4.2-3.5s3.9 1.2 4.2 3.5M12 13.2c2.3-.7 4 .3 4.3 2.8"/>'],
            ['label' => 'Wilayah aktif', 'value' => $statistics['wilayah'], 'route' => 'wilayah.index', 'variant' => 'violet', 'icon' => '<path d="M4 5.5 10 3l6 2.5v9L10 17l-6-2.5v-9Z"/><path d="M10 3v14M4 5.5l6 2.5 6-2.5"/>'],
            ['label' => 'Keluarga penerima bantuan', 'value' => $statistics['bantuan'], 'route' => 'penerima-bantuan.index', 'variant' => 'orange', 'icon' => '<path d="M10 16.5S4 13 4 8.5A3 3 0 0 1 10 7a3 3 0 0 1 6 1.5c0 4.5-6 8-6 8Z"/><path d="M7.5 10h5M10 7.5v5"/>'],
        ];
        $dashboardShortcuts = [
            ['label' => 'Persuratan', 'value' => $statistics['persuratan'], 'route' => 'permohonan-layanan.index', 'variant' => 'blue', 'icon' => '<path d="M3.5 5.5h13v9h-13z"/><path d="m4 6 6 4.5L16 6M7 17h6"/>', 'permission' => 'service-applications.view'],
            ['label' => 'Lapor Bongki', 'value' => $statistics['lapor_bongki'], 'route' => 'lapor-bongki-admin.index', 'variant' => 'orange', 'icon' => '<path d="M3.5 4.5h13v9h-7l-4 3v-3h-2z"/><path d="M7 8h6M7 10.5h4"/>', 'permission' => 'complaints.view'],
            ['label' => 'Peta Penduduk', 'value' => $statistics['penduduk'], 'route' => 'penduduk.map', 'variant' => 'teal', 'icon' => '<path d="M4 5.5 10 3l6 2.5v9L10 17l-6-2.5v-9Z"/><path d="M10 3v14M4 5.5l6 2.5 6-2.5"/><circle cx="10" cy="9" r="1.2"/>'],
            ['label' => 'Desil DTSN', 'value' => $statistics['desil_dtsn'], 'route' => 'desil-dtsn.index', 'variant' => 'violet', 'icon' => '<path d="M4 16V8.5L10 5l6 3.5V16H4Z"/><path d="M7 16v-4h6v4M6 9.5h8"/>'],
        ];
        $dashboardShortcuts = array_values(array_filter($dashboardShortcuts, fn (array $shortcut) => ! isset($shortcut['permission']) || auth()->user()?->role?->hasPermission($shortcut['permission'])));
        $quickActions = match ($role) {
            'PIMPINAN' => [
                ['label' => 'Buka laporan', 'description' => 'Lihat dan ekspor laporan BSS.', 'route' => 'reports.index'],
                ['label' => 'Lihat wilayah', 'description' => 'Bandingkan data antarwilayah.', 'route' => 'wilayah.index'],
                ['label' => 'Audit log', 'description' => 'Tinjau perubahan data terbaru.', 'route' => 'audit.index'],
            ],
            'PETUGAS' => [
                ['label' => 'Data keluarga', 'description' => 'Tambah atau perbarui data KK.', 'route' => 'keluarga.index'],
                ['label' => 'Data penduduk', 'description' => 'Kelola anggota setiap keluarga.', 'route' => 'penduduk.index'],
            ],
            default => [
                ['label' => 'Data keluarga', 'description' => 'Kelola data KK dan wilayah.', 'route' => 'keluarga.index'],
                ['label' => 'Data penduduk', 'description' => 'Kelola anggota setiap keluarga.', 'route' => 'penduduk.index'],
                ['label' => 'Buka laporan', 'description' => 'Lihat dan ekspor laporan BSS.', 'route' => 'reports.index'],
            ],
        };
        $maxFamilies = max(1, (int) $wilayahSummary->max('keluarga_count'));
        $activePopulationQuery = ['status_aktif' => 1];
        $donutSegments = fn ($segments) => $segments->map(fn ($segment) => [
            'label' => $segment['label'],
            'count' => $segment['count'],
            'start' => $segment['start'],
            'end' => $segment['end'],
            'color' => $segment['color'],
        ])->values();
        $ageDonutSegments = $donutSegments($ageSegments);
        $genderDonutSegments = $donutSegments($genderSegments);
        $religionDonutSegments = $donutSegments($religionSegments);
        $maritalDonutSegments = $donutSegments($maritalSegments);
        $votingDonutSegments = $donutSegments($votingSegments);
    @endphp

    <style>
        .dashboard-stat-card {
            display: flex !important;
            min-height: 6.25rem;
            flex-direction: row !important;
            align-items: center !important;
            justify-content: flex-start !important;
            gap: 0.9rem;
            padding: 1rem !important;
            text-align: left !important;
        }

        .dashboard-stat-card__icon,
        .dashboard-status-card__icon {
            display: grid;
            width: 2.85rem;
            height: 2.85rem;
            flex: 0 0 auto;
            place-items: center;
            border-radius: 9999px;
        }

        .dashboard-stat-card__icon svg,
        .dashboard-status-card__icon svg {
            width: 1.35rem;
            height: 1.35rem;
            fill: none;
            stroke: currentColor;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-width: 1.8;
        }

        .dashboard-stat-card--blue { --stat-accent: #2878d0; --stat-tint: #e5f2ff; --stat-border: #c8def8; }
        .dashboard-stat-card--teal { --stat-accent: #078f83; --stat-tint: #dff8f0; --stat-border: #b9ead4; }
        .dashboard-stat-card--violet { --stat-accent: #7458cf; --stat-tint: #eee9ff; --stat-border: #ddd4fb; }
        .dashboard-stat-card--orange { --stat-accent: #d97706; --stat-tint: #fff0d9; --stat-border: #f6d9ae; }

        .dashboard-stat-card {
            border-color: var(--stat-border) !important;
            background: color-mix(in srgb, var(--stat-tint) 28%, #fff) !important;
        }

        .dashboard-shortcut-card {
            justify-content: center !important;
        }

        .dashboard-shortcut-card__content {
            width: min(100%, 9.5rem);
            text-align: center;
        }

        .dashboard-stat-card__icon {
            background: var(--stat-tint);
            color: var(--stat-accent);
        }

        .dashboard-stat-card__label {
            color: #304764;
            font-size: 0.75rem;
            font-weight: 700;
            line-height: 1.25rem;
        }

        .dashboard-stat-card__value {
            margin-top: 0.05rem !important;
            color: #102b55 !important;
            font-size: 1.8rem !important;
            font-weight: 800 !important;
            line-height: 2rem !important;
        }

        .dashboard-stat-card__link {
            margin-top: 0.1rem !important;
            color: #71849a !important;
            font-size: 0.65rem !important;
        }

        .dashboard-shortcut-card__description {
            margin-top: 0.35rem;
            color: #71849a;
            font-size: 0.68rem;
            line-height: 1.2rem;
        }

        .dashboard-status-card {
            position: relative;
            gap: 0.55rem;
            overflow: hidden;
            border-radius: 0.85rem !important;
        }

        .dashboard-status-card__icon {
            width: 2.5rem;
            height: 2.5rem;
            background: var(--status-tint);
            color: var(--status-accent);
        }

        .dashboard-status-card__icon svg {
            width: 1.2rem;
            height: 1.2rem;
        }

        .dashboard-status-card--teal { --status-accent: #078f83; --status-tint: #dff8f0; --status-border: #b9ead4; }
        .dashboard-status-card--red { --status-accent: #dc2626; --status-tint: #fee2e2; --status-border: #fecaca; }
        .dashboard-status-card--amber { --status-accent: #d97706; --status-tint: #fef0c7; --status-border: #f6d9a3; }
        .dashboard-status-card--blue { --status-accent: #2878d0; --status-tint: #e5f2ff; --status-border: #c8def8; }
        .dashboard-status-card--violet { --status-accent: #7458cf; --status-tint: #eee9ff; --status-border: #ddd4fb; }

        .dashboard-status-card {
            border-color: var(--status-border) !important;
        }

        .dashboard-status-card__value {
            color: var(--status-accent) !important;
        }

        body.dark-mode .dashboard-stat-card,
        body.dark-mode .dashboard-status-card {
            border-color: #294665 !important;
            background: #111d30 !important;
        }

        body.dark-mode .dashboard-stat-card__icon,
        body.dark-mode .dashboard-status-card__icon {
            background: color-mix(in srgb, var(--stat-tint, var(--status-tint)) 22%, #10233d);
            color: color-mix(in srgb, var(--stat-accent, var(--status-accent)) 75%, #fff);
        }

        body.dark-mode .dashboard-stat-card__label { color: #cbd5e1; }
        body.dark-mode .dashboard-stat-card__value { color: #f8fafc !important; }
        body.dark-mode .dashboard-shortcut-card__description { color: #aab6c5; }
        body.dark-mode .dashboard-status-card__value { color: color-mix(in srgb, var(--status-accent) 65%, #fff) !important; }

        .dashboard-region-heading {
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

        .dashboard-region-heading__icon,
        .dashboard-region-row__icon,
        .dashboard-region-family__icon {
            display: inline-grid;
            flex: 0 0 auto;
            place-items: center;
            border-radius: 9999px;
        }

        .dashboard-region-heading__icon {
            width: 2.4rem;
            height: 2.4rem;
            background: #e5f2ff;
            color: #2878d0;
        }

        .dashboard-region-heading__icon svg {
            width: 1.35rem;
            height: 1.35rem;
        }

        .dashboard-region-heading__icon svg,
        .dashboard-region-row__icon svg,
        .dashboard-region-family__icon svg {
            fill: none;
            stroke: currentColor;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-width: 1.8;
        }

        .dashboard-region-row__icon {
            width: 1.65rem;
            height: 1.65rem;
            background: #effbf6;
            color: #078f83;
        }

        .dashboard-region-row__icon svg {
            width: 0.95rem;
            height: 0.95rem;
        }

        .dashboard-region-family__icon {
            width: 1.25rem;
            height: 1.25rem;
            background: #eef5ff;
            color: #2878d0;
        }

        .dashboard-region-family__icon svg {
            width: 0.8rem;
            height: 0.8rem;
        }

        body.dark-mode .dashboard-region-heading__icon,
        body.dark-mode .dashboard-region-row__icon,
        body.dark-mode .dashboard-region-family__icon {
            background: #17304b;
            color: #7dd3fc;
        }

        .dashboard-insight-heading {
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

        .dashboard-insight-heading__icon {
            display: inline-grid;
            width: 2.4rem;
            height: 2.4rem;
            flex: 0 0 auto;
            place-items: center;
            border-radius: 9999px;
            background: var(--insight-tint);
            color: var(--insight-accent);
        }

        .dashboard-insight-heading__icon svg {
            width: 1.3rem;
            height: 1.3rem;
            fill: none;
            stroke: currentColor;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-width: 1.8;
        }

        .dashboard-insight-heading--age { --insight-accent: #7c3aed; --insight-tint: #f1eaff; }
        .dashboard-insight-heading--gender { --insight-accent: #2563eb; --insight-tint: #e5f2ff; }
        .dashboard-insight-heading--religion { --insight-accent: #078f83; --insight-tint: #dff8f0; }
        .dashboard-insight-heading--job { --insight-accent: #d97706; --insight-tint: #fff0d9; }
        .dashboard-insight-heading--marital { --insight-accent: #db2777; --insight-tint: #fce7f3; }
        .dashboard-insight-heading--voting { --insight-accent: #2878d0; --insight-tint: #e5f2ff; }
        .dashboard-insight-heading--education { --insight-accent: #8b5bd1; --insight-tint: #f3e8ff; }

        body.dark-mode .dashboard-insight-heading__icon {
            background: color-mix(in srgb, var(--insight-tint) 20%, #10233d);
            color: color-mix(in srgb, var(--insight-accent) 72%, #fff);
        }

        .dashboard-page {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            margin: -0.5rem;
            padding: clamp(1rem, 2.2vw, 2rem);
            border: 1px solid rgba(255, 255, 255, 0.62);
            border-radius: 1.5rem;
            background: rgba(235, 225, 210, 0.22);
        }

        .dashboard-page::before {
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

        .dashboard-page > header {
            padding: 1.1rem 1.25rem;
            border: 1px solid rgba(255, 255, 255, 0.74);
            border-radius: 1.1rem;
            background: rgba(255, 250, 243, 0.57);
            box-shadow: 0 10px 28px rgba(67, 48, 31, 0.08);
            backdrop-filter: blur(18px) saturate(125%);
        }

        .dashboard-page .dashboard-card {
            border-color: rgba(255, 255, 255, 0.76) !important;
            background: rgba(255, 252, 247, 0.72) !important;
            box-shadow: 0 12px 30px rgba(67, 48, 31, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.72) !important;
            backdrop-filter: blur(18px) saturate(130%);
            -webkit-backdrop-filter: blur(18px) saturate(130%);
            transition: background-color 220ms ease, border-color 220ms ease, box-shadow 220ms ease, translate 220ms ease;
        }

        @media (hover: hover) and (prefers-reduced-motion: no-preference) {
            .dashboard-page .dashboard-card:hover {
                translate: 0 -3px;
                border-color: color-mix(in srgb, var(--stat-accent, #078f83) 48%, white) !important;
                background: color-mix(in srgb, var(--stat-tint, #dff8f0) 38%, rgba(255, 255, 255, 0.94)) !important;
                box-shadow: 0 18px 34px rgba(47, 74, 67, 0.18), inset 0 1px 0 rgba(255, 255, 255, 0.86) !important;
            }

            body.dark-mode .dashboard-page .dashboard-card:hover {
                border-color: color-mix(in srgb, var(--stat-accent, #4fba9a) 55%, #24334d) !important;
                background: color-mix(in srgb, var(--stat-accent, #2f8f72) 18%, #162235) !important;
                box-shadow: 0 18px 34px rgba(0, 0, 0, 0.34), inset 0 1px 0 rgba(255, 255, 255, 0.08) !important;
            }
        }

        .dashboard-page .dashboard-card:focus-visible {
            outline: 3px solid rgba(8, 143, 131, 0.45);
            outline-offset: 3px;
        }

        .dashboard-page .dashboard-stat-card {
            background: color-mix(in srgb, var(--stat-tint) 40%, rgba(255, 252, 247, 0.76)) !important;
        }

        .dashboard-page .dashboard-stat-card--blue { --stat-accent: #527b91; --stat-tint: #e0edf0; --stat-border: #c5d9dd; }
        .dashboard-page .dashboard-stat-card--teal { --stat-accent: #4f8178; --stat-tint: #deeee5; --stat-border: #c1ddcf; }
        .dashboard-page .dashboard-stat-card--violet { --stat-accent: #817184; --stat-tint: #eee7eb; --stat-border: #d9cbd3; }
        .dashboard-page .dashboard-stat-card--orange { --stat-accent: #bd7044; --stat-tint: #f7e4d2; --stat-border: #e9cdb5; }

        .dashboard-page h2.dashboard-title {
            color: #293d45 !important;
        }

        .dashboard-page .dashboard-muted {
            color: #59696d !important;
        }

        .dashboard-page p.uppercase {
            color: #a45e37 !important;
        }

        .dashboard-page .dashboard-stat-card__label,
        .dashboard-page .dashboard-stat-card__value {
            color: #293d45 !important;
        }

        .dashboard-page .dashboard-stat-card__link,
        .dashboard-page .dashboard-bar-chart__action,
        .dashboard-page .dashboard-bar-chart__detail {
            color: #a45e37 !important;
        }

        .dashboard-page .dashboard-region-heading__icon,
        .dashboard-page .dashboard-region-row__icon,
        .dashboard-page .dashboard-region-family__icon {
            background: rgba(255, 255, 255, 0.64);
            color: #a45e37;
        }

        .dashboard-page .dashboard-insight-heading--age { --insight-accent: #97704c; --insight-tint: #f2e4d1; }
        .dashboard-page .dashboard-insight-heading--gender { --insight-accent: #527b91; --insight-tint: #e0edf0; }
        .dashboard-page .dashboard-insight-heading--religion { --insight-accent: #4f8178; --insight-tint: #deeee5; }
        .dashboard-page .dashboard-insight-heading--job { --insight-accent: #bd7044; --insight-tint: #f7e4d2; }
        .dashboard-page .dashboard-insight-heading--marital { --insight-accent: #a15e70; --insight-tint: #f2e1e4; }
        .dashboard-page .dashboard-insight-heading--voting { --insight-accent: #527b91; --insight-tint: #e0edf0; }
        .dashboard-page .dashboard-insight-heading--education { --insight-accent: #817184; --insight-tint: #eee7eb; }

        .dashboard-page .dashboard-bar-chart__track {
            background: rgba(121, 104, 85, 0.14);
        }

        .dashboard-page .dashboard-bar-chart__bar--population {
            background: linear-gradient(90deg, #527b91, #78a99d);
        }

        .dashboard-page .dashboard-category-chart__bar {
            background: linear-gradient(90deg, var(--bar-color), color-mix(in srgb, var(--bar-color) 66%, #f5dfc6));
        }

        .dashboard-page .dashboard-bar-chart__row:hover,
        .dashboard-page .dashboard-chart-link:hover {
            background: rgba(255, 255, 255, 0.45);
        }

        body.dark-mode .dashboard-page {
            border-color: rgba(148, 163, 184, 0.22);
            background: rgba(10, 20, 32, 0.24);
        }

        body.dark-mode .dashboard-page::before {
            background:
                linear-gradient(115deg, rgba(12, 24, 38, 0.84), rgba(18, 30, 43, 0.74) 52%, rgba(24, 30, 40, 0.82)),
                url('{{ asset('images/kantor-kelurahan-bongki.png') }}') center / cover;
            filter: blur(2px) saturate(65%);
        }

        body.dark-mode .dashboard-page > header,
        body.dark-mode .dashboard-page .dashboard-card {
            border-color: rgba(148, 163, 184, 0.24) !important;
            background: rgba(17, 29, 45, 0.76) !important;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.22), inset 0 1px 0 rgba(255, 255, 255, 0.06) !important;
        }

        body.dark-mode .dashboard-page h2.dashboard-title,
        body.dark-mode .dashboard-page .dashboard-stat-card__label,
        body.dark-mode .dashboard-page .dashboard-stat-card__value {
            color: #f1f5f9 !important;
        }

        body.dark-mode .dashboard-page .dashboard-muted,
        body.dark-mode .dashboard-page .dashboard-stat-card__link {
            color: #c1ccd8 !important;
        }

        body.dark-mode .dashboard-page p.uppercase,
        body.dark-mode .dashboard-page .dashboard-bar-chart__action,
        body.dark-mode .dashboard-page .dashboard-bar-chart__detail {
            color: #f0b887 !important;
        }

        body.dark-mode .dashboard-page .dashboard-stat-card {
            background: color-mix(in srgb, var(--stat-tint) 18%, rgba(17, 29, 45, 0.9)) !important;
        }

        body.dark-mode .dashboard-page .dashboard-region-heading__icon,
        body.dark-mode .dashboard-page .dashboard-region-row__icon,
        body.dark-mode .dashboard-page .dashboard-region-family__icon {
            background: rgba(255, 255, 255, 0.08);
            color: #f0b887;
        }

        body.dark-mode .dashboard-page .dashboard-bar-chart__track {
            background: rgba(203, 213, 225, 0.16);
        }

        body.dark-mode .dashboard-page .dashboard-bar-chart__row:hover,
        body.dark-mode .dashboard-page .dashboard-chart-link:hover {
            background: rgba(255, 255, 255, 0.08);
        }

        @media (max-width: 640px) {
            .dashboard-page {
                margin: -0.25rem;
                padding: 0.85rem;
                border-radius: 1.1rem;
            }

            .dashboard-page > header {
                padding: 1rem;
            }
        }
    </style>

    <div class="dashboard-page space-y-7">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="dashboard-muted text-sm text-[#7a8fa7]">Selamat datang kembali,</p>
                <h2 class="dashboard-title mt-1 text-2xl font-bold tracking-tight text-[#17365d]">Dashboard BSS Bongki</h2>
                <p class="dashboard-muted mt-1 max-w-2xl text-sm text-[#7a8fa7]">Pantau kondisi data dan pekerjaan yang membutuhkan tindak lanjut.</p>
            </div>
            <div class="text-right">
                <p class="text-xs font-bold uppercase tracking-[0.12em] text-[#00a36c]">{{ $roleLabel }}</p>
                <p class="dashboard-muted mt-1 text-xs text-[#8a9caf]">{{ now()->locale('id')->translatedFormat('l, d F Y H:i') }} WITA</p>
            </div>
        </header>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Statistik utama">
            @foreach ($statCards as $statistic)
                <a href="{{ route($statistic['route']) }}" class="dashboard-card dashboard-stat-card dashboard-stat-card--{{ $statistic['variant'] }} rounded-xl border bg-white text-left shadow-[0_4px_16px_rgba(29,62,95,0.04)]">
                    <span class="dashboard-stat-card__icon" aria-hidden="true"><svg viewBox="0 0 20 20">{!! $statistic['icon'] !!}</svg></span>
                    <span class="min-w-0">
                        <span class="dashboard-stat-card__label block">{{ $statistic['label'] }}</span>
                        <span class="dashboard-stat-card__value block">{{ number_format($statistic['value'], 0, ',', '.') }}</span>
                        <span class="dashboard-stat-card__link block">Buka data terkait <span aria-hidden="true">&rarr;</span></span>
                    </span>
                </a>
            @endforeach
        </section>

        <section class="-mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Akses menu utama">
            @foreach ($dashboardShortcuts as $shortcut)
                <a href="{{ route($shortcut['route']) }}" class="dashboard-card dashboard-stat-card dashboard-shortcut-card dashboard-stat-card--{{ $shortcut['variant'] }} rounded-xl border bg-white text-left shadow-[0_4px_16px_rgba(29,62,95,0.04)]">
                    <span class="dashboard-stat-card__icon" aria-hidden="true"><svg viewBox="0 0 20 20">{!! $shortcut['icon'] !!}</svg></span>
                    <span class="dashboard-shortcut-card__content min-w-0">
                        <span class="dashboard-stat-card__label block">{{ $shortcut['label'] }}</span>
                        <span class="dashboard-stat-card__value block">{{ number_format($shortcut['value'], 0, ',', '.') }}</span>
                        <span class="dashboard-stat-card__link block">Buka data terkait <span aria-hidden="true">&rarr;</span></span>
                    </span>
                </a>
            @endforeach
        </section>

        <section class="grid gap-5 xl:grid-cols-3">
            <div class="dashboard-card rounded-xl border border-[#dfe7ef] bg-white p-5 shadow-[0_4px_16px_rgba(29,62,95,0.04)]">
                <div class="dashboard-insight-heading dashboard-insight-heading--age"><span class="dashboard-insight-heading__icon" aria-hidden="true"><svg viewBox="0 0 20 20"><circle cx="10" cy="10" r="7"/><path d="M10 6v4l2.5 2.5M10 3v1"/></svg></span><div><p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#00a36c]">Komposisi penduduk</p><h2 class="dashboard-title mt-1 text-lg font-bold text-[#17365d]">Klasifikasi usia</h2></div></div>
                <div class="mt-5 flex flex-col items-center gap-4 sm:flex-row sm:items-center sm:justify-center">
                    <a href="{{ route('penduduk.index', $activePopulationQuery) }}" class="dashboard-donut-link" data-donut-segments='@json($ageDonutSegments)'><div class="dashboard-donut dashboard-donut--small" role="img" aria-label="Distribusi penduduk berdasarkan klasifikasi usia">
                        <svg class="dashboard-donut__chart" viewBox="0 0 128 128" aria-hidden="true"></svg>
                        <div class="dashboard-donut__center"><strong>{{ number_format($ageTotal, 0, ',', '.') }}</strong><span>penduduk</span></div>
                    </div></a>
                    <div class="w-full max-w-xs space-y-2">
                        @foreach ($ageSegments as $segment)
                            <a href="{{ route('penduduk.index', array_merge($activePopulationQuery, $segment['query'])) }}" class="dashboard-chart-link flex items-center justify-between gap-2 rounded px-1 py-0.5 text-xs"><span class="flex min-w-0 items-center gap-1.5"><span class="h-2 w-2 shrink-0 rounded-full" style="background: {{ $segment['color'] }}"></span><span class="dashboard-muted truncate">{{ $segment['label'] }}</span></span><span class="dashboard-title shrink-0 font-bold">{{ number_format($segment['count'], 0, ',', '.') }}</span></a>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="dashboard-card rounded-xl border border-[#dfe7ef] bg-white p-5 shadow-[0_4px_16px_rgba(29,62,95,0.04)]">
                <div class="dashboard-insight-heading dashboard-insight-heading--gender"><span class="dashboard-insight-heading__icon" aria-hidden="true"><svg viewBox="0 0 20 20"><circle cx="7.5" cy="7" r="2.5"/><circle cx="13" cy="8" r="2"/><path d="M2.5 16c.3-2.8 2-4.2 5-4.2s4.7 1.4 5 4.2M12 12.3c2.5-.5 4.2.8 4.5 3.7"/></svg></span><div><p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#00a36c]">Komposisi penduduk</p><h2 class="dashboard-title mt-1 text-lg font-bold text-[#17365d]">Jenis kelamin</h2></div></div>
                <div class="mt-5 flex flex-col items-center gap-4 sm:flex-row sm:justify-center">
                    <a href="{{ route('penduduk.index', $activePopulationQuery) }}" class="dashboard-donut-link" data-donut-segments='@json($genderDonutSegments)'><div class="dashboard-donut dashboard-donut--small" role="img" aria-label="Distribusi penduduk berdasarkan jenis kelamin"><svg class="dashboard-donut__chart" viewBox="0 0 128 128" aria-hidden="true"></svg><div class="dashboard-donut__center"><strong>{{ number_format($genderTotal, 0, ',', '.') }}</strong><span>penduduk</span></div></div></a>
                    <div class="w-full max-w-xs space-y-2">@foreach ($genderSegments as $segment)<a href="{{ route('penduduk.index', array_merge($activePopulationQuery, $segment['query'])) }}" class="dashboard-chart-link flex items-center justify-between gap-2 rounded px-1 py-0.5 text-xs"><span class="flex min-w-0 items-center gap-1.5"><span class="h-2 w-2 shrink-0 rounded-full" style="background: {{ $segment['color'] }}"></span><span class="dashboard-muted truncate">{{ $segment['label'] }}</span></span><span class="dashboard-title shrink-0 font-bold">{{ number_format($segment['count'], 0, ',', '.') }}</span></a>@endforeach</div>
                </div>
            </div>
            <div class="dashboard-card rounded-xl border border-[#dfe7ef] bg-white p-5 shadow-[0_4px_16px_rgba(29,62,95,0.04)]">
                <div class="dashboard-insight-heading dashboard-insight-heading--religion"><span class="dashboard-insight-heading__icon" aria-hidden="true"><svg viewBox="0 0 20 20"><path d="M10 3 4 6v4.5c0 3.1 2.5 5.5 6 7.5 3.5-2 6-4.4 6-7.5V6l-6-3Z"/><path d="M10 6.5v6M7 9.5h6"/></svg></span><div><p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#00a36c]">Komposisi penduduk</p><h2 class="dashboard-title mt-1 text-lg font-bold text-[#17365d]">Agama</h2></div></div>
                @php($religionTotal = $religionSegments->sum('count'))
                <div class="mt-5 flex flex-col items-center gap-4 sm:flex-row sm:items-center sm:justify-center">
                    <a href="{{ route('penduduk.index', $activePopulationQuery) }}" class="dashboard-donut-link" data-donut-segments='@json($religionDonutSegments)'><div class="dashboard-donut dashboard-donut--small" role="img" aria-label="Distribusi penduduk berdasarkan agama"><svg class="dashboard-donut__chart" viewBox="0 0 128 128" aria-hidden="true"></svg><div class="dashboard-donut__center"><strong>{{ number_format($religionTotal, 0, ',', '.') }}</strong><span>penduduk</span></div></div></a>
                    <div class="w-full max-w-xs space-y-2">@foreach ($religionSegments as $segment)<a href="{{ route('penduduk.index', array_merge($activePopulationQuery, $segment['query'])) }}" class="dashboard-chart-link flex items-center justify-between gap-2 rounded px-1 py-0.5 text-xs"><span class="flex min-w-0 items-center gap-1.5"><span class="h-2 w-2 shrink-0 rounded-full" style="background: {{ $segment['color'] }}"></span><span class="dashboard-muted truncate">{{ $segment['label'] }}</span></span><span class="dashboard-title shrink-0 font-bold">{{ number_format($segment['count'], 0, ',', '.') }}</span></a>@endforeach</div>
                </div>
            </div>
        </section>

        <section class="grid gap-5 xl:grid-cols-3">
            <div class="dashboard-card rounded-xl border border-[#dfe7ef] bg-white p-5 shadow-[0_4px_16px_rgba(29,62,95,0.04)]">
                <div class="dashboard-insight-heading dashboard-insight-heading--job"><span class="dashboard-insight-heading__icon" aria-hidden="true"><svg viewBox="0 0 20 20"><rect x="3.5" y="6.5" width="13" height="9.5" rx="1.5"/><path d="M7 6.5V4h6v2.5M3.5 10h13M8 9.5v1.5h4V9.5"/></svg></span><div><p class="text-xs font-bold uppercase tracking-[0.14em] text-[#00a36c]">Komposisi penduduk</p><h2 class="dashboard-title mt-1 text-xl font-bold text-[#17365d]">Jenis pekerjaan</h2></div></div>
                <div class="dashboard-category-chart mt-5 space-y-3" role="img" aria-label="Distribusi penduduk berdasarkan jenis pekerjaan">
                    @forelse ($jobSegments as $segment)
                        <div>
                            <div class="mb-1 flex items-center justify-between gap-3 text-xs"><span class="dashboard-category-chart__label min-w-0 truncate">{{ $segment['label'] }}</span><span class="dashboard-title shrink-0 font-bold">{{ number_format($segment['count'], 0, ',', '.') }}</span></div>
                            <div class="dashboard-bar-chart__track"><div class="dashboard-category-chart__bar" style="--bar-color: {{ $segment['color'] }}; width: {{ $segment['count'] / max(1, (int) $jobSegments->max('count')) * 100 }}%"></div></div>
                        </div>
                    @empty
                        <p class="py-6 text-sm text-[#7a8fa7]">Belum ada data pekerjaan.</p>
                    @endforelse
                </div>
            </div>
            <div class="dashboard-card rounded-xl border border-[#dfe7ef] bg-white p-5 shadow-[0_4px_16px_rgba(29,62,95,0.04)]">
                <div class="dashboard-insight-heading dashboard-insight-heading--marital"><span class="dashboard-insight-heading__icon" aria-hidden="true"><svg viewBox="0 0 20 20"><path d="M10 16.5S3.5 12.8 3.5 8A3.5 3.5 0 0 1 10 6.4 3.5 3.5 0 0 1 16.5 8c0 4.8-6.5 8.5-6.5 8.5Z"/></svg></span><div><p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#00a36c]">Komposisi penduduk</p><h2 class="dashboard-title mt-1 text-lg font-bold text-[#17365d]">Status perkawinan</h2></div></div>
                @php($maritalTotal = $maritalSegments->sum('count'))
                <div class="mt-5 flex flex-col items-center gap-4 sm:flex-row sm:items-center sm:justify-center">
                    <a href="{{ route('penduduk.index', $activePopulationQuery) }}" class="dashboard-donut-link" data-donut-segments='@json($maritalDonutSegments)'><div class="dashboard-donut dashboard-donut--small" role="img" aria-label="Distribusi penduduk berdasarkan status perkawinan"><svg class="dashboard-donut__chart" viewBox="0 0 128 128" aria-hidden="true"></svg><div class="dashboard-donut__center"><strong>{{ number_format($maritalTotal, 0, ',', '.') }}</strong><span>penduduk</span></div></div></a>
                    <div class="w-full max-w-xs space-y-2">@foreach ($maritalSegments as $segment)<a href="{{ route('penduduk.index', array_merge($activePopulationQuery, $segment['query'])) }}" class="dashboard-chart-link flex items-center justify-between gap-2 rounded px-1 py-0.5 text-xs"><span class="flex min-w-0 items-center gap-1.5"><span class="h-2 w-2 shrink-0 rounded-full" style="background: {{ $segment['color'] }}"></span><span class="dashboard-muted truncate">{{ $segment['label'] }}</span></span><span class="dashboard-title shrink-0 font-bold">{{ number_format($segment['count'], 0, ',', '.') }}</span></a>@endforeach</div>
                </div>
            </div>
            <div class="dashboard-card rounded-xl border border-[#dfe7ef] bg-white p-5 shadow-[0_4px_16px_rgba(29,62,95,0.04)] xl:order-3">
                <div class="dashboard-insight-heading dashboard-insight-heading--voting"><span class="dashboard-insight-heading__icon" aria-hidden="true"><svg viewBox="0 0 20 20"><path d="M4 3.5h12v13H4z"/><path d="m7 10 2 2 4-4"/></svg></span><div><p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#00a36c]">Administrasi kependudukan</p><h2 class="dashboard-title mt-1 text-lg font-bold text-[#17365d]">Wajib pilih (&gt;=17 tahun)</h2></div></div>
                @php($votingTotal = $votingSegments->sum('count'))
                <div class="mt-5 flex flex-col items-center gap-4 sm:flex-row sm:items-center sm:justify-center">
                    <a href="{{ route('penduduk.index', $activePopulationQuery) }}" class="dashboard-donut-link" data-donut-segments='@json($votingDonutSegments)'><div class="dashboard-donut dashboard-donut--small" role="img" aria-label="Distribusi penduduk berdasarkan kelompok wajib pilih"><svg class="dashboard-donut__chart" viewBox="0 0 128 128" aria-hidden="true"></svg><div class="dashboard-donut__center"><strong>{{ number_format($votingTotal, 0, ',', '.') }}</strong><span>penduduk</span></div></div></a>
                    <div class="w-full max-w-xs min-w-0 space-y-2">@foreach ($votingSegments as $segment)<a href="{{ route('penduduk.index', array_merge($activePopulationQuery, $segment['query'])) }}" class="dashboard-chart-link flex min-w-0 items-center justify-between gap-2 rounded px-1 py-0.5 text-xs"><span class="flex min-w-0 flex-1 items-center gap-1.5"><span class="h-2 w-2 shrink-0 rounded-full" style="background: {{ $segment['color'] }}"></span><span class="dashboard-muted min-w-0 truncate">{{ $segment['label'] }}</span></span><span class="dashboard-title shrink-0 font-bold">{{ number_format($segment['count'], 0, ',', '.') }}</span></a>@endforeach</div>
                </div>
            </div>
        </section>

        <section class="grid gap-5">
            <div class="dashboard-card rounded-xl border border-[#dfe7ef] bg-white p-5 shadow-[0_4px_16px_rgba(29,62,95,0.04)]">
                <div class="dashboard-insight-heading dashboard-insight-heading--education"><span class="dashboard-insight-heading__icon" aria-hidden="true"><svg viewBox="0 0 20 20"><path d="m2.5 7 7.5-4 7.5 4-7.5 4-7.5-4Z"/><path d="M5.5 9v4c2.8 2.2 6.2 2.2 9 0V9M17.5 7v5"/></svg></span><div><p class="text-xs font-bold uppercase tracking-[0.14em] text-[#00a36c]">Komposisi penduduk</p><h2 class="dashboard-title mt-1 text-xl font-bold text-[#17365d]">Pendidikan</h2></div></div>
                <div class="dashboard-category-chart mt-5 space-y-3" role="img" aria-label="Distribusi penduduk berdasarkan pendidikan terakhir">
                    @forelse ($educationSegments as $segment)
                        <div>
                            <div class="mb-1 flex items-center justify-between gap-3 text-xs"><span class="dashboard-category-chart__label min-w-0 truncate">{{ $segment['label'] }}</span><span class="dashboard-title shrink-0 font-bold">{{ number_format($segment['count'], 0, ',', '.') }}</span></div>
                            <div class="dashboard-bar-chart__track"><div class="dashboard-category-chart__bar" style="--bar-color: {{ $segment['color'] }}; width: {{ $segment['count'] / max(1, (int) $educationSegments->max('count')) * 100 }}%"></div></div>
                        </div>
                    @empty
                        <p class="py-6 text-sm text-[#7a8fa7]">Belum ada data pendidikan.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="grid gap-5">
            <div class="dashboard-card rounded-xl border border-[#dfe7ef] bg-white p-5 shadow-[0_4px_16px_rgba(29,62,95,0.04)]">
                <div class="flex items-end justify-between gap-3"><div class="dashboard-region-heading"><span class="dashboard-region-heading__icon" aria-hidden="true"><svg viewBox="0 0 20 20"><path d="M4 16V9M8 16V5M12 16v-4M16 16V7"/></svg></span><div><p class="text-xs font-bold uppercase tracking-[0.14em] text-[#00a36c]">Sebaran data</p><h2 class="dashboard-title mt-1 text-xl font-bold text-[#17365d]">Keluarga per wilayah</h2></div></div><a href="{{ route('wilayah.index') }}" class="dashboard-bar-chart__action text-xs font-bold text-[#008d5d]">Lihat wilayah <span aria-hidden="true">&rarr;</span></a></div>
                <div class="dashboard-bar-chart mt-5 space-y-4" role="img" aria-label="Chart jumlah keluarga dan penduduk per wilayah">
                    @forelse ($wilayahSummary as $wilayah)
                        <a href="{{ route('wilayah.show', $wilayah) }}" class="dashboard-bar-chart__row block rounded-lg transition hover:bg-[#f4f7fb]">
                            <div class="mb-1 flex items-center justify-between gap-3 text-sm"><span class="flex min-w-0 items-center gap-2"><span class="dashboard-region-row__icon" aria-hidden="true"><svg viewBox="0 0 20 20"><path d="M16 8.5c0 4-6 8.5-6 8.5S4 12.5 4 8.5a6 6 0 1 1 12 0Z"/><circle cx="10" cy="8.5" r="2"/></svg></span><span class="dashboard-bar-chart__label min-w-0 truncate font-medium">{{ $wilayah->lingkungan }} <span class="dashboard-muted font-normal">(RW {{ $wilayah->rw }}, RT {{ $wilayah->rt }})</span></span></span><span class="dashboard-bar-chart__value shrink-0 font-bold">{{ number_format($wilayah->penduduk_count, 0, ',', '.') }} penduduk</span></div>
                            <div class="dashboard-bar-chart__track" aria-hidden="true"><div class="dashboard-bar-chart__bar dashboard-bar-chart__bar--population" style="width: {{ $wilayah->penduduk_count > 0 ? min(100, ($wilayah->penduduk_count / max(1, (int) $wilayahSummary->max('penduduk_count'))) * 100) : 0 }}%"></div></div>
                            <div class="mt-1 flex items-center justify-between gap-3 text-xs"><span class="flex items-center gap-1.5"><span class="dashboard-region-family__icon" aria-hidden="true"><svg viewBox="0 0 20 20"><circle cx="8" cy="7" r="2.4"/><circle cx="13.5" cy="8" r="1.8"/><path d="M3.5 16c.3-2.6 1.8-4 4.5-4s4.2 1.4 4.5 4M12 13c2.2-.5 3.8.5 4.2 2.5"/></svg></span><span class="dashboard-muted">Keluarga aktif</span></span><span class="dashboard-bar-chart__value font-semibold">{{ number_format($wilayah->keluarga_count, 0, ',', '.') }} KK</span></div>
                            <p class="dashboard-bar-chart__detail mt-1 text-right text-[11px] font-semibold text-[#008d5d]">Lihat detail wilayah <span aria-hidden="true">&rarr;</span></p>
                        </a>
                    @empty
                        <p class="py-6 text-sm text-[#7a8fa7]">Belum ada data wilayah aktif.</p>
                    @endforelse
                </div>
            </div>
        </section>

    </div>
    <style>
        .dashboard-donut-link {
            position: relative;
        }

        .dashboard-donut-tooltip {
            position: absolute;
            z-index: 5;
            pointer-events: none;
            min-width: max-content;
            transform: translate(-50%, -100%);
            border-radius: 0.5rem;
            background: #008dca;
            padding: 0.5rem 0.7rem;
            color: #ffffff;
            font-size: 0.7rem;
            font-weight: 700;
            line-height: 1.25;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.18);
        }

        body.dark-mode .dashboard-donut-tooltip {
            background: #0284c7;
        }
    </style>
    <script>
        document.querySelectorAll('.dashboard-donut-link[data-donut-segments]').forEach((donutLink) => {
            let segments;

            try {
                segments = JSON.parse(donutLink.dataset.donutSegments);
            } catch {
                return;
            }

            const donut = donutLink.querySelector('.dashboard-donut');
            const center = donut?.querySelector('.dashboard-donut__center');
            if (!donut || !center || !segments?.length) {
                return;
            }

            const value = center.querySelector('strong');
            const label = center.querySelector('span');
            const chart = donut.querySelector('.dashboard-donut__chart');
            const total = segments.reduce((sum, segment) => sum + Number(segment.count || 0), 0);
            if (!value || !label || !chart || total <= 0) return;

            const totalLabel = label.textContent.trim();
            let selectedIndex = -1;
            let pinnedIndex = -1;
            const tooltip = document.createElement('span');
            tooltip.className = 'dashboard-donut-tooltip hidden';
            donutLink.appendChild(tooltip);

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

            segments.forEach((segment, index) => {
                const count = Number(segment.count || 0);
                if (count <= 0) return;
                const start = Number(segment.start) * 3.6;
                const end = Number(segment.end) * 3.6;
                const middle = (start + end) / 2;
                const slice = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                const offset = end - start >= 359.99 ? 0 : 6;
                slice.setAttribute('d', sectorPath(start, end));
                slice.setAttribute('fill', segment.color || '#94a3b8');
                slice.setAttribute('fill-rule', 'evenodd');
                slice.setAttribute('class', 'dashboard-donut__slice');
                slice.dataset.itemIndex = String(index);
                slice.dataset.transform = `translate(${Math.sin(middle * Math.PI / 180) * offset}px, ${-Math.cos(middle * Math.PI / 180) * offset}px)`;
                chart.appendChild(slice);
            });

            const resetSelection = () => {
                selectedIndex = -1;
                pinnedIndex = -1;
                chart.querySelectorAll('.dashboard-donut__slice').forEach((slice) => {
                    slice.classList.remove('is-selected');
                    slice.style.transform = '';
                });
                value.textContent = total.toLocaleString('id-ID');
                label.textContent = totalLabel;
                tooltip.classList.add('hidden');
            };

            const selectItem = (index, point, pin = false) => {
                const segment = segments[index];
                if (!segment) return;
                selectedIndex = index;
                if (pin) pinnedIndex = index;
                chart.querySelectorAll('.dashboard-donut__slice').forEach((slice) => {
                    const isSelected = Number(slice.dataset.itemIndex) === index;
                    slice.classList.toggle('is-selected', isSelected);
                    slice.style.transform = isSelected ? slice.dataset.transform : '';
                });
                value.textContent = Number(segment.count).toLocaleString('id-ID');
                label.textContent = segment.label === 'Wajib pilih (>=17 tahun)'
                    ? '(>=17 Tahun)'
                    : segment.label === 'Belum wajib pilih (<17 tahun)'
                        ? '(<17 Tahun)'
                        : segment.label.toLowerCase().includes('tidak diketahui')
                            ? 'Tidak Diketahui'
                            : segment.label;
                tooltip.textContent = `${segment.label}: ${Number(segment.count).toLocaleString('id-ID')} ${totalLabel}`;
                tooltip.classList.remove('hidden');

                const bounds = donut.getBoundingClientRect();
                const x = point?.x ?? bounds.width / 2;
                const y = point?.y ?? bounds.height * 0.2;
                tooltip.style.left = `${Math.min(Math.max(x, 20), bounds.width - 20)}px`;
                tooltip.style.top = `${Math.max(y - 8, 12)}px`;
            };

            const itemAtPoint = (event) => {
                const bounds = donut.getBoundingClientRect();
                const x = event.clientX - bounds.left - bounds.width / 2;
                const y = event.clientY - bounds.top - bounds.height / 2;
                if (Math.hypot(x, y) < bounds.width * 0.34) return -1;

                let angle = Math.atan2(x, -y) * (180 / Math.PI);
                if (angle < 0) angle += 360;
                const target = angle / 360 * total;
                let accumulated = 0;
                for (let index = 0; index < segments.length; index++) {
                    accumulated += Number(segments[index].count || 0);
                    if (target < accumulated) return index;
                }
                return segments.length - 1;
            };

            donut.addEventListener('pointermove', (event) => {
                if (event.pointerType !== 'mouse' || pinnedIndex >= 0) return;
                const index = itemAtPoint(event);
                if (index >= 0) {
                    const bounds = donut.getBoundingClientRect();
                    selectItem(index, { x: event.clientX - bounds.left, y: event.clientY - bounds.top });
                } else if (selectedIndex < 0) {
                    tooltip.classList.add('hidden');
                }
            });
            donut.addEventListener('pointerleave', () => tooltip.classList.add('hidden'));
            donutLink.addEventListener('click', (event) => {
                event.preventDefault();
                const index = itemAtPoint(event);
                if (index < 0) {
                    resetSelection();
                    return;
                }
                const bounds = donut.getBoundingClientRect();
                selectItem(index, { x: event.clientX - bounds.left, y: event.clientY - bounds.top }, true);
            });
            donutLink.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    event.preventDefault();
                    resetSelection();
                } else if (['Enter', ' ', 'ArrowRight', 'ArrowDown', 'ArrowLeft', 'ArrowUp'].includes(event.key)) {
                    event.preventDefault();
                    const step = ['ArrowLeft', 'ArrowUp'].includes(event.key) ? -1 : 1;
                    selectItem((selectedIndex + step + segments.length) % segments.length);
                }
            });
            center.addEventListener('click', (event) => {
                event.stopPropagation();
                resetSelection();
            });
        });
    </script>
@endsection
