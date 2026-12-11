@extends('layouts.admin')

@section('title', 'Peta Penduduk')
@section('page_heading', 'Peta Penduduk')
@section('content')
    <div class="penduduk-page resident-map-page space-y-5">
        <header class="penduduk-page-header flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="space-y-0.5">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#078f83]">BSS Bongki</p>
                <h1 class="text-3xl font-semibold leading-tight tracking-tight text-[#17365d]">Lokasi dan Data Penduduk</h1>
                <p class="-mt-0.5 text-sm text-slate-500">Klik pin untuk melihat ringkasan penduduk dan membuka profil</p>
            </div>
            <a href="{{ route('penduduk.index') }}" class="penduduk-secondary-action inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold">Daftar penduduk</a>
        </header>

        <section class="penduduk-card resident-map-toolbar grid grid-cols-2 gap-3 p-4 sm:grid-cols-3 lg:grid-cols-6 lg:items-end">
            <label class="resident-map-filter-label resident-map-filter-label--teal block text-center text-sm font-medium text-slate-700">
                <span class="resident-map-filter-label__title"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4 7 8-4 8 4-8 4-8-4Z"/><path d="m4 12 8 4 8-4"/><path d="m4 17 8 4 8-4"/></svg>Tampilkan</span>
                <select id="resident-gender-filter" class="mt-1 block w-full border-slate-300 px-3 py-2">
                    <option value="">Semua</option>
                    <optgroup label="Jenis kelamin">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </optgroup>
                    <optgroup label="Kategori penduduk">
                        <option value="Bayi/Balita">Bayi dan Balita</option>
                        <option value="Dewasa">Dewasa</option>
                        <option value="Ibu Hamil">Ibu Hamil</option>
                        <option value="Lansia">Lansia</option>
                    </optgroup>
                </select>
            </label>
            <label class="resident-map-filter-label resident-map-filter-label--blue block text-center text-sm font-medium text-slate-700">
                <span class="resident-map-filter-label__title"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16l-6.5 7.2V19l-3 1v-7.8L4 5Z"/></svg>Lingkungan</span>
                <select id="resident-environment-filter" class="mt-1 block w-full border-slate-300 px-3 py-2">
                    <option value="">Semua Lingkungan</option>
                    @foreach ($lingkunganOptions as $lingkungan)
                        <option value="{{ $lingkungan }}">Lingkungan {{ ucfirst(strtolower($lingkungan)) }}</option>
                    @endforeach
                </select>
            </label>
            <label class="resident-map-filter-label resident-map-filter-label--purple block text-center text-sm font-medium text-slate-700">
                <span class="resident-map-filter-label__title"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v14H4z"/><path d="M8 9h8M8 13h5"/></svg>RT</span>
                <select id="resident-rt-filter" class="mt-1 block w-full border-slate-300 px-3 py-2">
                    <option value="">Semua RT</option>
                </select>
            </label>
            <label class="resident-map-filter-label resident-map-filter-label--violet block text-center text-sm font-medium text-slate-700">
                <span class="resident-map-filter-label__title"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v14H4z"/><path d="M8 9h8M8 13h5"/></svg>RW</span>
                <select id="resident-rw-filter" class="mt-1 block w-full border-slate-300 px-3 py-2">
                    <option value="">Semua RW</option>
                </select>
            </label>
            <label class="resident-map-filter-label resident-map-filter-label--pink block text-center text-sm font-medium text-slate-700">
                <span class="resident-map-filter-label__title"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>Cari penduduk</span>
                <input id="resident-search" type="search" placeholder="Nama, NIK, atau No. KK" class="mt-1 block w-full border-slate-300 px-3 py-2">
            </label>
            <label class="resident-map-filter-label block text-center text-sm font-medium text-slate-700">
                <span class="resident-map-filter-label__title">Tampilan peta</span>
                <select id="resident-map-basemap" class="mt-1 block w-full border-slate-300 px-3 py-2">
                    <option value="satellite">Satelit</option>
                    <option value="street">Jalan</option>
                </select>
            </label>
            <div class="resident-map-summary flex items-center justify-between gap-3 rounded-lg bg-slate-50 px-3 py-2.5 text-sm text-slate-600">
                <span><strong id="resident-visible-count" class="text-slate-900">{{ $totalResidents }}</strong> penduduk ditampilkan</span>
                <span class="shrink-0 text-xs text-slate-500">{{ $locatedResidents }} memiliki lokasi rumah</span>
            </div>
        </section>

        <section class="penduduk-card overflow-hidden">
            <nav id="resident-map-drilldown" class="flex flex-wrap items-center gap-2 border-b border-slate-200 px-4 py-3" aria-label="Navigasi cakupan peta"></nav>
            <p id="resident-map-instruction" class="border-b border-slate-200 bg-slate-50 px-4 py-2 text-sm text-slate-600">Pilih Lingkungan pada peta untuk mulai menelusuri wilayah.</p>
            <div id="resident-map" class="resident-map h-[min(78vh,48rem)] min-h-[30rem] w-full" aria-label="Peta lokasi penduduk Kelurahan Bongki"></div>
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-4 py-3 text-xs text-slate-500">
                <p><span class="resident-map-legend resident-map-legend--male" aria-hidden="true"></span>Laki-laki <span class="resident-map-legend resident-map-legend--female ml-3" aria-hidden="true"></span>Perempuan</p>
                <p id="resident-map-status">Lokasi pin mengikuti koordinat rumah keluarga.</p>
                <p id="bongki-boundary-status" class="w-full">Memuat batas RT/RW Kelurahan Bongki...</p>
            </div>
        </section>

    </div>

    <style>
        .resident-map-filter-label {
            --filter-color: #078f83;
            --filter-tint: #effbf6;
            --filter-border: #b9ead4;
            display: block;
            min-height: 5.1rem;
            padding: 0.7rem;
            border: 1px solid var(--filter-border);
            border-radius: 0.8rem;
            background: var(--filter-tint);
        }

        .resident-map-filter-label--blue {
            --filter-color: #2878d0;
            --filter-tint: #f1f7ff;
            --filter-border: #c8def8;
        }

        .resident-map-filter-label--violet {
            --filter-color: #7458cf;
            --filter-tint: #f6f3ff;
            --filter-border: #ddd4fb;
        }

        .resident-map-filter-label--purple {
            --filter-color: #8b5bd1;
            --filter-tint: #faf5ff;
            --filter-border: #e8d5fa;
        }

        .resident-map-filter-label--orange {
            --filter-color: #d97706;
            --filter-tint: #fff8ed;
            --filter-border: #f6d9ae;
        }

        .resident-map-filter-label--pink {
            --filter-color: #d34b83;
            --filter-tint: #fff3f7;
            --filter-border: #f5d0df;
        }

        .resident-map-filter-label__title {
            color: var(--filter-color);
            font-weight: 700;
        }

        .resident-map-filter-label__title {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.3rem;
        }

        .resident-map-filter-label__title svg {
            width: 0.9rem;
            height: 0.9rem;
            fill: none;
            stroke: var(--filter-color);
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .resident-map-filter-label select {
            text-align: center;
            text-align-last: center;
        }

        .resident-map-filter-label input {
            text-align: center;
        }

        .resident-map-filter-label select,
        .resident-map-filter-label input {
            border-color: var(--filter-border);
            background-color: #fff;
        }

        .resident-map-summary {
            grid-column: 1 / -1;
            width: 100%;
            border: 1px solid #c8def8;
            background: linear-gradient(100deg, #effbf6 0%, #f1f7ff 58%, #f6f3ff 100%);
        }

        body.dark-mode .resident-map-filter-label {
            --filter-tint: #13253d;
            --filter-border: #294665;
        }

        body.dark-mode .resident-map-filter-label__title {
            color: var(--filter-color) !important;
        }

        body.dark-mode .resident-map-filter-label__title svg {
            stroke: var(--filter-color);
        }

        body.dark-mode .resident-map-filter-label select,
        body.dark-mode .resident-map-filter-label input {
            background-color: #0f172a;
        }

        body.dark-mode .resident-map-summary {
            border-color: #294665;
            background: linear-gradient(100deg, #123c35, #172554 58%, #31204a);
        }

        .resident-map .leaflet-control-zoom a,
        .resident-map .leaflet-control-attribution {
            color: #334155;
        }

        .resident-map-pin {
            display: flex;
            width: 2rem;
            height: 2rem;
            align-items: center;
            justify-content: center;
            border: 3px solid #fff;
            border-radius: 999px 999px 999px 0;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.28);
            color: #fff;
            font-size: 0.72rem;
            font-weight: 800;
            transform: rotate(-45deg);
        }

        .resident-map-pin span { transform: rotate(45deg); }
        .resident-map-pin--male { background: #2563eb; }
        .resident-map-pin--female { background: #db2777; }
        .resident-map-pin--mixed { background: linear-gradient(135deg, #2563eb 0 50%, #db2777 50% 100%); }
        .resident-map-legend { display: inline-block; width: 0.65rem; height: 0.65rem; margin-right: 0.25rem; border-radius: 999px; vertical-align: -1px; }
        .resident-map-legend--male { background: #2563eb; }
        .resident-map-legend--female { background: #db2777; }
        .resident-popup { min-width: 14rem; color: #1e293b; }
        .resident-popup h3 { margin: 0 0 0.45rem; font-size: 0.95rem; font-weight: 800; text-transform: uppercase; }
        .resident-popup-location { margin: -0.2rem 0 0.7rem; color: #64748b; font-size: 0.75rem; }
        .resident-popup ul { display: grid; gap: 0.55rem; max-height: 13rem; margin: 0; padding: 0; list-style: none; overflow-y: auto; }
        .resident-popup li { border-top: 1px solid #e2e8f0; padding-top: 0.5rem; }
        .resident-popup li strong, .resident-popup li span { display: block; }
        .resident-popup li strong { font-size: 0.8rem; }
        .resident-popup li span { margin-top: 0.12rem; color: #64748b; font-size: 0.7rem; }
        .resident-popup-house { border-top: 1px solid #e2e8f0; padding-top: 0.5rem; }
        .resident-popup-house img { width: 100%; max-height: 7rem; margin-bottom: 0.4rem; border-radius: 0.45rem; object-fit: cover; }
        .resident-popup-house strong { display: block; font-size: 0.8rem; }
        .resident-popup a { display: block; margin-top: 0.75rem; border-radius: 0.45rem; background: #0f766e; padding: 0.5rem 0.65rem; color: #fff; font-size: 0.75rem; font-weight: 700; text-align: center; text-decoration: none; }
        .resident-popup li a { display: inline-block; margin-top: 0.25rem; background: transparent; padding: 0; color: #0f766e; text-align: left; }
        .resident-popup a:hover { background: #115e59; }

        body.dark-mode .resident-map .leaflet-popup-content-wrapper,
        body.dark-mode .resident-map .leaflet-popup-tip { background: #0f172a; }
        body.dark-mode .resident-map .leaflet-popup-content { color: #e2e8f0; }
        body.dark-mode .resident-popup,
        body.dark-mode .resident-popup h3,
        body.dark-mode .resident-popup li strong { color: #f8fafc; }
        body.dark-mode .resident-popup-location,
        body.dark-mode .resident-popup li span { color: #94a3b8; }
        body.dark-mode .resident-popup li { border-color: #334155; }
        body.dark-mode .resident-popup-house { border-color: #334155; }
        body.dark-mode .resident-popup li a { color: #5eead4; }
        body.dark-mode .resident-popup a:hover { background: #115e59; }
        body.dark-mode .resident-map .leaflet-popup-close-button { color: #cbd5e1; }
        body.dark-mode .resident-map .leaflet-popup-close-button:hover { color: #fff; }

        body.dark-mode .resident-map-toolbar,
        body.dark-mode .resident-map-page > section { border-color: #334155; background: #0f172a; }
        body.dark-mode .resident-map-toolbar label,
        body.dark-mode .resident-map-page h1 { color: #f8fafc; }
        body.dark-mode .resident-map-toolbar select,
        body.dark-mode .resident-map-toolbar input { border-color: #475569; background: #1e293b; color: #f8fafc; }
        body.dark-mode .resident-map-summary { border: 1px solid #334155; background: #1e293b; color: #cbd5e1; }
        body.dark-mode .resident-map-summary strong { color: #f8fafc; }
        body.dark-mode .resident-map-summary .text-slate-500 { color: #94a3b8; }
        body.dark-mode .resident-map-toolbar > div:not(.resident-map-summary),
        body.dark-mode .resident-map-page .border-t { border-color: #334155; background: #1e293b; }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const points = @json($mapPoints);
            const wilayahFilters = @json($wilayahFilters);
            const mapElement = document.getElementById('resident-map');
            const genderFilter = document.getElementById('resident-gender-filter');
            const environmentFilter = document.getElementById('resident-environment-filter');
            const rwFilter = document.getElementById('resident-rw-filter');
            const rtFilter = document.getElementById('resident-rt-filter');
            const searchInput = document.getElementById('resident-search');
            const visibleCount = document.getElementById('resident-visible-count');
            const mapStatus = document.getElementById('resident-map-status');
            const bongkiBoundaryStatus = document.getElementById('bongki-boundary-status');
            const drilldownElement = document.getElementById('resident-map-drilldown');
            const drilldownInstruction = document.getElementById('resident-map-instruction');
            const basemapFilter = document.getElementById('resident-map-basemap');
            if (!mapElement) return;
            if (typeof L === 'undefined') {
                bongkiBoundaryStatus.textContent = 'Peta gagal dimuat. Muat ulang halaman atau hubungi administrator.';
                return;
            }

            const map = L.map(mapElement, { zoomControl: true }).setView([-5.1242, 120.2536], 14);
            const basemaps = {
                satellite: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    maxNativeZoom: 20,
                    maxZoom: 20,
                    attribution: 'Tiles &copy; Esri, Maxar, Earthstar Geographics, and the GIS User Community',
                }),
                street: L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors',
                }),
            };
            basemaps[basemapFilter.value].addTo(map);
            const boundaryUrl = @json(asset('data/bongki-rt-boundaries.geojson'));
            let boundaryFeatures = [];
            let selectedBoundaryLayer = null;
            const mapSelection = { environment: '', rw: '', rt: '' };
            const normalizeEnvironment = (value) => String(value ?? '')
                .trim()
                .replace(/^lingkungan\s+/i, '')
                .toUpperCase();
            const normalizeCode = (value) => {
                const number = Number.parseInt(String(value ?? ''), 10);
                return Number.isNaN(number) ? '' : String(number).padStart(3, '0');
            };

            const selectionStage = () => !mapSelection.environment ? 'kelurahan'
                : !mapSelection.rw ? 'lingkungan'
                    : !mapSelection.rt ? 'rw' : 'rt';
            const updateDrilldown = () => {
                const crumbs = [{ level: 'kelurahan', label: 'Kelurahan Bongki' }];
                if (mapSelection.environment) crumbs.push({ level: 'lingkungan', label: `Lingkungan ${mapSelection.environment}` });
                if (mapSelection.rw) crumbs.push({ level: 'rw', label: `RW ${mapSelection.rw}` });
                if (mapSelection.rt) crumbs.push({ level: 'rt', label: `RT ${mapSelection.rt}` });
                drilldownElement.innerHTML = crumbs.map((crumb, index) => {
                    const active = index === crumbs.length - 1;
                    return `<button type="button" data-map-level="${index}" class="rounded-full border px-3 py-1.5 text-xs font-semibold ${active ? 'border-blue-700 bg-blue-700 text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-100'}">${escapeHtml(crumb.label)}</button>`;
                }).join('<span class="text-slate-400" aria-hidden="true">›</span>');
                const instructions = {
                    kelurahan: 'Pilih salah satu Lingkungan pada peta.',
                    lingkungan: `Pilih salah satu RW di Lingkungan ${mapSelection.environment}.`,
                    rw: `Pilih RT di RW ${mapSelection.rw}, Lingkungan ${mapSelection.environment}.`,
                    rt: `Pilih pin rumah di RT ${mapSelection.rt} untuk membuka detail rumah dan keluarga.`,
                };
                drilldownInstruction.textContent = instructions[selectionStage()];
            };
            const setMapSelection = (environment, rw = '', rt = '') => {
                mapSelection.environment = environment;
                mapSelection.rw = rw;
                mapSelection.rt = rt;
                environmentFilter.value = environment;
                updateWilayahFilters();
                if (rw) {
                    rwFilter.value = rw;
                    updateRtFilter();
                }
                if (rt) rtFilter.value = rt;
                updateDrilldown();
                applyFilters();
                updateBoundaryLayer();
                updateReferenceMap();
            };
            drilldownElement.addEventListener('click', (event) => {
                const button = event.target.closest('[data-map-level]');
                if (!button) return;
                const level = Number(button.dataset.mapLevel);
                if (level === 0) setMapSelection('');
                else if (level === 1) setMapSelection(mapSelection.environment);
                else if (level === 2) setMapSelection(mapSelection.environment, mapSelection.rw);
            });
            basemapFilter.addEventListener('change', () => {
                Object.values(basemaps).forEach((layer) => map.removeLayer(layer));
                basemaps[basemapFilter.value].addTo(map);
            });

            const selectedBoundaryFeatures = () => {
                return boundaryFeatures.filter((feature) => {
                    const properties = feature.properties || {};
                    return (!mapSelection.environment || normalizeEnvironment(properties.environment) === mapSelection.environment)
                        && (!mapSelection.rw || normalizeCode(properties.rw) === mapSelection.rw)
                        && (!mapSelection.rt || normalizeCode(properties.rt) === mapSelection.rt);
                });
            };

            const updateBoundaryLayer = () => {
                if (selectedBoundaryLayer) {
                    map.removeLayer(selectedBoundaryLayer);
                    selectedBoundaryLayer = null;
                }

                const features = selectedBoundaryFeatures();
                if (!features.length) {
                    if (boundaryFeatures.length) {
                        bongkiBoundaryStatus.textContent = 'Pilih Lingkungan, RW, dan RT sesuai cakupan untuk melihat batas peta.';
                    }
                    return;
                }

                const colors = {
                    BENTENG: '#dc2626',
                    PARUNTU: '#2563eb',
                    POPANDA: '#16a34a',
                    SAMAENRE: '#9333ea',
                };
                const level = selectionStage();
                const rwColors = ['#2563eb', '#0891b2', '#7c3aed', '#db2777', '#d97706', '#059669'];
                const rtColors = ['#eab308', '#0ea5e9', '#ec4899', '#84cc16', '#f97316', '#8b5cf6'];
                selectedBoundaryLayer = L.geoJSON({ type: 'FeatureCollection', features }, {
                    style: (feature) => {
                        const properties = feature.properties || {};
                        const color = level === 'kelurahan'
                            ? colors[normalizeEnvironment(properties.environment)] || '#0f766e'
                            : level === 'lingkungan'
                                ? rwColors[(Number(properties.rw) - 1) % rwColors.length]
                                : level === 'rw'
                                    ? rtColors[(Number(properties.rt) - 1) % rtColors.length]
                                    : '#f59e0b';
                        return {
                            color,
                            weight: level === 'rt' ? 3 : 1.5,
                            opacity: 0.95,
                            fillColor: color,
                            fillOpacity: level === 'kelurahan' ? 0.16 : 0.3,
                        };
                    },
                    onEachFeature: (feature, layer) => {
                        const properties = feature.properties || {};
                        const label = `<strong>Lingkungan ${escapeHtml(formatEnvironment(properties.environment))}</strong><br>RW ${escapeHtml(properties.rw)} / RT ${escapeHtml(properties.rt)}`;
                        layer.bindTooltip(label);
                        if (level !== 'rt') {
                            layer.on('click', () => {
                                if (level === 'kelurahan') setMapSelection(normalizeEnvironment(properties.environment));
                                else if (level === 'lingkungan') setMapSelection(mapSelection.environment, normalizeCode(properties.rw));
                                else setMapSelection(mapSelection.environment, mapSelection.rw, normalizeCode(properties.rt));
                            });
                        }
                    },
                }).addTo(map);
                const bounds = selectedBoundaryLayer.getBounds();
                if (bounds.isValid()) map.fitBounds(bounds, { padding: [28, 28], maxZoom: level === 'rt' ? 18 : level === 'rw' ? 17 : 16 });
                bongkiBoundaryStatus.textContent = `${features.length.toLocaleString('id-ID')} batas RT lokal ditampilkan.`;
            };

            fetch(boundaryUrl)
                .then((response) => {
                    if (!response.ok) throw new Error('Bongki boundary data could not be loaded');
                    return response.json();
                })
                .then((geojson) => {
                    if (geojson.type !== 'FeatureCollection' || !Array.isArray(geojson.features)) {
                        throw new Error('Bongki boundary data has an invalid GeoJSON structure');
                    }
                    boundaryFeatures = geojson.features;
                    updateBoundaryLayer();
                })
                .catch(() => {
                    bongkiBoundaryStatus.textContent = 'Batas RT/RW Kelurahan Bongki gagal dimuat; periksa berkas GeoJSON peta.';
                });

            const markerGroups = new Map();

            const setOptions = (select, placeholder, values) => {
                select.replaceChildren(new Option(placeholder, ''));
                values.forEach((value) => select.add(new Option(value, value)));
            };

            const updateWilayahFilters = () => {
                const environment = environmentFilter.value;
                const rwMap = environment ? (wilayahFilters[environment] || {}) : {};
                const rwValues = Object.keys(rwMap);
                setOptions(rwFilter, 'Semua RW', rwValues);
                setOptions(rtFilter, 'Semua RT', []);
                rwFilter.disabled = !environment;
                rtFilter.disabled = true;
            };

            const updateRtFilter = () => {
                const environment = environmentFilter.value;
                const rw = rwFilter.value;
                const rtValues = environment && rw && wilayahFilters[environment]?.[rw]
                    ? wilayahFilters[environment][rw]
                    : [];
                setOptions(rtFilter, 'Semua RT', rtValues);
                rtFilter.disabled = !environment || !rw;
            };

            const markerIcon = (visiblePoints) => {
                const genders = new Set(visiblePoints.map((point) => point.gender));
                const genderClass = genders.size === 1 && genders.has('Perempuan')
                    ? 'resident-map-pin--female'
                    : genders.size === 1 && genders.has('Laki-laki')
                        ? 'resident-map-pin--male'
                        : 'resident-map-pin--mixed';

                return L.divIcon({
                className: '',
                html: `<div class="resident-map-pin ${genderClass}"><span>P</span></div>`,
                iconSize: [32, 32],
                iconAnchor: [16, 32],
                popupAnchor: [0, -30],
                });
            };

            const escapeHtml = (value) => String(value ?? '').replace(/[&<>'"]/g, (character) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#039;', '"': '&quot;' }[character]));
            const formatEnvironment = (value) => String(value ?? '').toLocaleLowerCase('id-ID')
                .replace(/^./u, (character) => character.toLocaleUpperCase('id-ID'));
            const matches = (point) => {
                const displayFilter = genderFilter.value;
                const environment = environmentFilter.value;
                const rw = rwFilter.value;
                const rt = rtFilter.value;
                const search = searchInput.value.trim().toLowerCase();
                const genderMatch = !displayFilter || ['Laki-laki', 'Perempuan'].includes(displayFilter) && point.gender === displayFilter;
                const categoryMatch = !displayFilter || !['Laki-laki', 'Perempuan'].includes(displayFilter) && point.categories.includes(displayFilter);
                return (!displayFilter || genderMatch || categoryMatch)
                    && (!environment || normalizeEnvironment(point.environment) === normalizeEnvironment(environment))
                    && (!rw || normalizeCode(point.rw) === normalizeCode(rw))
                    && (!rt || normalizeCode(point.rt) === normalizeCode(rt))
                    && (!search || `${point.name} ${point.nik} ${point.noKk} ${point.noKkSearchable || ''}`.toLowerCase().includes(search));
            };

            const popup = (group, visiblePoints = group.points) => {
                const houses = [...new Map(visiblePoints.filter((point) => point.houseId).map((point) => [point.houseId, point])).values()];
                const familyNames = [...new Set(visiblePoints.map((point) => point.familyName))];
                const houseCards = houses.map((house) => `<article class="resident-popup-house">${house.housePhoto ? `<img src="${escapeHtml(house.housePhoto)}" alt="Foto rumah" loading="lazy">` : ''}<strong>${escapeHtml(familyNames.join(', '))}</strong><a href="${escapeHtml(house.houseDetailUrl)}">Buka detail rumah &rarr;</a></article>`).join('');
                return `<div class="resident-popup"><h3>${houses.length} rumah · ${visiblePoints.length} penduduk</h3><p class="resident-popup-location">${escapeHtml(group.points[0].environment)} · RT ${escapeHtml(group.points[0].rt)} / RW ${escapeHtml(group.points[0].rw)}</p>${houseCards}<ul>${visiblePoints.map((point) => `<li><strong>${escapeHtml(point.name)}</strong><span>${escapeHtml(point.gender)} · ${escapeHtml(point.age)} · KK ${escapeHtml(point.noKk)}</span><a href="${escapeHtml(point.mapProfileUrl)}" target="_self" rel="noopener">Lihat profil &rarr;</a></li>`).join('')}</ul></div>`;
            };

            points.filter((point) => point.latitude !== null && point.longitude !== null).forEach((point) => {
                const key = `${point.latitude},${point.longitude}`;
                const group = markerGroups.get(key) || { latitude: point.latitude, longitude: point.longitude, points: [] };
                group.points.push(point);
                markerGroups.set(key, group);
            });

            markerGroups.forEach((group) => {
                group.marker = L.marker([group.latitude, group.longitude], { icon: markerIcon(group.points) }).bindPopup(popup(group));
            });

            const applyFilters = () => {
                const visible = points.filter(matches);
                let located = 0;
                markerGroups.forEach((group) => {
                    const visiblePoints = group.points.filter(matches);
                    if (visiblePoints.length > 0 && mapSelection.rt) {
                        group.marker.setIcon(markerIcon(visiblePoints)).addTo(map).bindPopup(popup(group, visiblePoints));
                        located++;
                    } else {
                        group.marker.remove();
                    }
                });
                visibleCount.textContent = new Set(visible.map((point) => point.id)).size.toLocaleString('id-ID');
                mapStatus.textContent = `${located.toLocaleString('id-ID')} lokasi rumah terlihat dari ${visible.length.toLocaleString('id-ID')} penduduk terpilih.`;
            };

            environmentFilter.addEventListener('change', () => {
                updateWilayahFilters();
                mapSelection.environment = normalizeEnvironment(environmentFilter.value);
                mapSelection.rw = '';
                mapSelection.rt = '';
                updateDrilldown();
                applyFilters();
                updateBoundaryLayer();
            });
            rwFilter.addEventListener('change', () => {
                updateRtFilter();
                mapSelection.environment = normalizeEnvironment(environmentFilter.value);
                mapSelection.rw = normalizeCode(rwFilter.value);
                mapSelection.rt = '';
                updateDrilldown();
                applyFilters();
                updateBoundaryLayer();
            });
            rtFilter.addEventListener('change', () => {
                mapSelection.environment = normalizeEnvironment(environmentFilter.value);
                mapSelection.rw = normalizeCode(rwFilter.value);
                mapSelection.rt = normalizeCode(rtFilter.value);
                updateDrilldown();
                applyFilters();
                updateBoundaryLayer();
            });
            genderFilter.addEventListener('change', applyFilters);
            searchInput.addEventListener('input', applyFilters);
            updateWilayahFilters();
            updateDrilldown();
            window.setTimeout(() => map.invalidateSize(), 100);
        });
    </script>
@endsection
