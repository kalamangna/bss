<section id="peta-penduduk" class="scroll-mt-20 border-b border-slate-200 bg-white">
    <div class="mx-auto max-w-7xl px-5 py-10 sm:px-8 sm:py-14">
        <header class="public-section-heading mb-6 text-center">
            <p class="public-title-eyebrow text-xs font-bold uppercase tracking-[0.16em] text-emerald-700">Kelurahan Bongki</p>
            <h2 class="public-title mt-2 text-3xl font-black tracking-tight text-[#17365d] sm:text-4xl">Peta Penduduk &amp; Wilayah</h2>
        </header>

        <section class="public-map-toolbar grid grid-cols-2 gap-2 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:grid-cols-3 lg:grid-cols-6">
            <label class="public-map-filter public-map-filter--teal text-center text-xs font-medium">
                <span class="public-map-filter__title"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4 7 8-4 8 4-8 4-8-4Z"/><path d="m4 12 8 4 8-4"/><path d="m4 17 8 4 8-4"/></svg>Tampilkan</span>
                <select id="public-map-category" class="mt-1 block w-full rounded-lg border px-2 py-1.5 text-xs">
                    <option value="">Semua</option>
                    <optgroup label="Jenis kelamin">
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </optgroup>
                    <optgroup label="Kategori penduduk">
                        <option value="Bayi/Balita">Bayi/Balita</option>
                        <option value="Dewasa">Dewasa</option>
                        <option value="Ibu Hamil">Ibu Hamil</option>
                        <option value="Lansia">Lansia</option>
                    </optgroup>
                </select>
            </label>
            <label class="public-map-filter public-map-filter--blue text-center text-xs font-medium">
                <span class="public-map-filter__title"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16l-6.5 7.2V19l-3 1v-7.8L4 5Z"/></svg>Lingkungan</span>
                <select id="public-map-environment" class="mt-1 block w-full rounded-lg border px-2 py-1.5 text-xs">
                    <option value="">Semua lingkungan</option>
                    @foreach ($lingkunganOptions as $lingkungan)
                        <option value="{{ $lingkungan }}">{{ $lingkungan }}</option>
                    @endforeach
                </select>
            </label>
            <label class="public-map-filter public-map-filter--purple text-center text-xs font-medium">
                <span class="public-map-filter__title"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v14H4z"/><path d="M8 9h8M8 13h5"/></svg>RT</span>
                <select id="public-map-rt" class="mt-1 block w-full rounded-lg border px-2 py-1.5 text-xs">
                    <option value="">Semua RT</option>
                </select>
            </label>
            <label class="public-map-filter public-map-filter--violet text-center text-xs font-medium">
                <span class="public-map-filter__title"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v14H4z"/><path d="M8 9h8M8 13h5"/></svg>RW</span>
                <select id="public-map-rw" class="mt-1 block w-full rounded-lg border px-2 py-1.5 text-xs">
                    <option value="">Semua RW</option>
                </select>
            </label>
            <label class="public-map-filter public-map-filter--pink text-center text-xs font-medium">
                <span class="public-map-filter__title"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>Cari penduduk</span>
                <input id="public-map-search" type="search" placeholder="Nama penduduk" class="mt-1 block w-full rounded-lg border px-2 py-1.5 text-xs">
            </label>
            <label class="public-map-filter text-center text-xs font-medium">
                <span class="public-map-filter__title">Tampilan peta</span>
                <select id="public-map-basemap" class="mt-1 block w-full rounded-lg border px-2 py-1.5 text-xs">
                    <option value="satellite">Satelit</option>
                    <option value="street">Jalan</option>
                </select>
            </label>
        </section>
        <div class="public-map-summary mt-3 flex w-full items-center justify-between gap-3 rounded-lg px-3 py-2.5 text-sm text-slate-600">
            <span class="whitespace-nowrap"><strong id="public-map-visible-count" class="text-slate-900">{{ $totalResidents }}</strong> penduduk ditampilkan</span>
            <span id="public-map-location-count" class="shrink-0 whitespace-nowrap text-right text-xs text-slate-500">{{ $locatedResidents }} memiliki lokasi rumah</span>
        </div>

        <section class="mt-5 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <nav id="public-map-drilldown" class="flex flex-wrap items-center gap-2 border-b border-slate-200 px-4 py-3" aria-label="Navigasi cakupan peta"></nav>
            <p id="public-map-instruction" class="border-b border-slate-200 bg-slate-50 px-4 py-2 text-sm text-slate-600">Pilih Lingkungan pada peta untuk mulai menelusuri wilayah.</p>
            <div id="public-resident-map" class="public-resident-map" aria-label="Peta lokasi rumah penduduk Kelurahan Bongki"></div>
            <div class="public-map-footer grid gap-2 border-t border-slate-200 px-4 py-3 text-xs text-slate-500 sm:grid-cols-[auto_1fr] sm:items-center sm:gap-x-6">
                <p class="flex flex-wrap items-center gap-x-5 gap-y-1">
                    <span class="inline-flex items-center gap-1.5"><span class="inline-block h-2.5 w-2.5 rounded-full bg-blue-600"></span>Laki-laki</span>
                    <span class="inline-flex items-center gap-1.5"><span class="public-map-legend-dot public-map-legend-dot--female" aria-hidden="true"></span>Perempuan</span>
                </p>
                <p id="public-map-status" class="text-right sm:justify-self-end" aria-live="polite">Lokasi pin mengikuti koordinat rumah keluarga.</p>
                <p id="public-map-boundary-status" class="sm:col-span-2" aria-live="polite">Memuat batas RT/RW dari folder referensi Kelurahan Bongki...</p>
            </div>
        </section>

    </div>

<style>
        .public-map-filter {
            --filter-color: #078f83;
            --filter-tint: #effbf6;
            --filter-border: #b9ead4;
            display: block;
            min-width: 0;
            min-height: 4.25rem;
            padding: 0.5rem;
            border: 1px solid var(--filter-border);
            border-radius: 0.8rem;
            background: var(--filter-tint);
            color: #475569;
        }
        .public-map-filter--blue { --filter-color: #2878d0; --filter-tint: #f1f7ff; --filter-border: #c8def8; }
        .public-map-filter--violet { --filter-color: #7458cf; --filter-tint: #f6f3ff; --filter-border: #ddd4fb; }
        .public-map-filter--purple { --filter-color: #8b5bd1; --filter-tint: #faf5ff; --filter-border: #e8d5fa; }
        .public-map-filter--orange { --filter-color: #d97706; --filter-tint: #fff8ed; --filter-border: #f6d9ae; }
        .public-map-filter--pink { --filter-color: #d34b83; --filter-tint: #fff3f7; --filter-border: #f5d0df; }
        .public-map-filter__title {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.3rem;
            color: var(--filter-color);
            font-weight: 700;
        }
        .public-map-filter__title svg {
            width: 0.9rem;
            height: 0.9rem;
            fill: none;
            stroke: var(--filter-color);
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .public-map-filter select { text-align: center; text-align-last: center; }
        .public-map-filter input { text-align: center; }
        .public-map-filter select,
        .public-map-filter input { border-color: var(--filter-border); background-color: #fff; }
        .public-map-summary {
            border: 1px solid #c8def8;
            background: linear-gradient(100deg, #effbf6 0%, #f1f7ff 58%, #f6f3ff 100%);
        }
        .public-dark .public-map-filter { --filter-tint: #13253d; --filter-border: #294665; color: #cbd5e1; }
        .public-dark .public-map-filter select,
        .public-dark .public-map-filter input { background-color: #0f172a; color: #f8fafc; }
        .public-dark .public-map-summary {
            border-color: #294665;
            background: linear-gradient(100deg, #123c35, #172554 58%, #31204a);
        }
        .public-resident-map {
            position: relative;
            z-index: 0;
            isolation: isolate;
            width: 100%;
            height: min(78vh, 48rem);
            min-height: 30rem;
        }
        @media (min-width: 640px) {
            .public-resident-map { min-height: 30rem; }
        }
        .public-map-footer { background: var(--public-surface, #fff); }
        .public-dark .public-map-footer { border-color: #334155; background: #0f1b2d; color: #a6b4c7; }
        .public-map-legend-dot { display: inline-block; width: 0.625rem; height: 0.625rem; flex: 0 0 0.625rem; border-radius: 9999px; }
        .public-map-legend-dot--female { background-color: #db2777; }
        .public-map-pin { display: flex; width: 2rem; height: 2rem; align-items: center; justify-content: center; border: 3px solid #fff; border-radius: 999px 999px 999px 0; box-shadow: 0 4px 12px rgb(15 23 42 / 0.28); color: #fff; font-size: 0.72rem; font-weight: 800; transform: rotate(-45deg); }
        .public-map-pin span { transform: rotate(45deg); }
        .public-map-pin--male { background: #2563eb; }
        .public-map-pin--female { background: #db2777; }
        .public-map-pin--mixed { background: linear-gradient(135deg, #2563eb 0 50%, #db2777 50% 100%); }
        .public-map-popup { min-width: 14rem; color: #1e293b; }
        .public-map-popup h2 { margin: 0 0 0.45rem; font-size: 0.95rem; font-weight: 800; }
        .public-map-popup > p { margin: -0.2rem 0 0.7rem; color: #64748b; font-size: 0.75rem; }
        .public-map-popup ul { display: grid; max-height: 13rem; gap: 0.55rem; margin: 0; padding: 0; overflow-y: auto; list-style: none; }
        .public-map-popup li { border-top: 1px solid #e2e8f0; padding-top: 0.5rem; }
        .public-map-popup li strong, .public-map-popup li span { display: block; }
        .public-map-popup li strong { font-size: 0.8rem; }
        .public-map-popup li span { margin-top: 0.12rem; color: #64748b; font-size: 0.7rem; }
        .public-resident-map .leaflet-control-zoom a,
        .public-resident-map .leaflet-control-attribution { color: #334155; }
        .public-dark .public-resident-map .leaflet-popup-content-wrapper,
        .public-dark .public-resident-map .leaflet-popup-tip { background: #0f172a; }
        .public-dark .public-resident-map .leaflet-popup-content,
        .public-dark .public-map-popup,
        .public-dark .public-map-popup h2 { color: #f8fafc; }
        .public-dark .public-map-popup > p,
        .public-dark .public-map-popup li span { color: #94a3b8; }
        .public-dark .public-map-popup li { border-color: #334155; }
        .public-dark .public-resident-map .leaflet-popup-close-button { color: #cbd5e1; }
        .public-dark .public-resident-map .leaflet-control-zoom a {
            border-color: #334155;
            background: #0f172a;
            color: #e2e8f0;
        }
        .public-dark .public-resident-map .leaflet-control-zoom a:hover { background: #1e293b; }
        .public-dark .public-resident-map .leaflet-control-attribution {
            background: rgb(15 23 42 / 0.88);
            color: #cbd5e1;
        }
    </style>
<script>
        document.addEventListener('DOMContentLoaded', () => {
            const points = @json($mapPoints);
            const wilayahFilters = @json($wilayahFilters);
            const mapElement = document.getElementById('public-resident-map');
            const categoryFilter = document.getElementById('public-map-category');
            const environmentFilter = document.getElementById('public-map-environment');
            const rwFilter = document.getElementById('public-map-rw');
            const rtFilter = document.getElementById('public-map-rt');
            const searchInput = document.getElementById('public-map-search');
            const basemapFilter = document.getElementById('public-map-basemap');
            const drilldownElement = document.getElementById('public-map-drilldown');
            const drilldownInstruction = document.getElementById('public-map-instruction');
            const visibleCount = document.getElementById('public-map-visible-count');
            const mapStatus = document.getElementById('public-map-status');
            const locationCount = document.getElementById('public-map-location-count');
            const boundaryStatus = document.getElementById('public-map-boundary-status');

            const setOptions = (select, placeholder, values) => {
                select.replaceChildren(new Option(placeholder, ''));
                values.forEach((value) => select.add(new Option(value, value)));
            };
            const sortValues = (values) => [...new Set(values)].filter(Boolean)
                .sort((first, second) => first.localeCompare(second, 'id-ID', { numeric: true }));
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
                const crumbs = [{ label: 'Kelurahan Bongki' }];
                if (mapSelection.environment) crumbs.push({ label: `Lingkungan ${mapSelection.environment}` });
                if (mapSelection.rw) crumbs.push({ label: `RW ${mapSelection.rw}` });
                if (mapSelection.rt) crumbs.push({ label: `RT ${mapSelection.rt}` });
                drilldownElement.innerHTML = crumbs.map((crumb, index) => {
                    const active = index === crumbs.length - 1;
                    return `<button type="button" data-map-level="${index}" class="rounded-full border px-3 py-1.5 text-xs font-semibold ${active ? 'border-blue-700 bg-blue-700 text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-slate-100'}">${escapeHtml(crumb.label)}</button>`;
                }).join('<span class="text-slate-400" aria-hidden="true">›</span>');
                const instructions = {
                    kelurahan: 'Pilih salah satu Lingkungan pada peta.',
                    lingkungan: `Pilih salah satu RW di Lingkungan ${mapSelection.environment}.`,
                    rw: `Pilih RT di RW ${mapSelection.rw}, Lingkungan ${mapSelection.environment}.`,
                    rt: `Pilih pin rumah di RT ${mapSelection.rt} untuk melihat ringkasan lokasi.`,
                };
                drilldownInstruction.textContent = instructions[selectionStage()];
            };
            const findOptionValue = (select, value, normalize) => [...select.options]
                .find((option) => normalize(option.value) === value)?.value || '';
            const setMapSelection = (environment, rw = '', rt = '') => {
                mapSelection.environment = environment;
                mapSelection.rw = rw;
                mapSelection.rt = rt;
                environmentFilter.value = findOptionValue(environmentFilter, environment, normalizeEnvironment);
                updateWilayahFilters();
                if (environment && !environmentFilter.value) {
                    environmentFilter.add(new Option(environment, environment));
                    environmentFilter.value = environment;
                }
                const boundaryRws = sortValues(boundaryFeatures
                    .filter((feature) => normalizeEnvironment(feature.properties?.environment) === environment)
                    .map((feature) => normalizeCode(feature.properties?.rw)));
                setOptions(rwFilter, 'Semua RW', boundaryRws);
                if (rw) {
                    rwFilter.value = rw;
                    const boundaryRts = sortValues(boundaryFeatures
                        .filter((feature) => normalizeEnvironment(feature.properties?.environment) === environment
                            && normalizeCode(feature.properties?.rw) === rw)
                        .map((feature) => normalizeCode(feature.properties?.rt)));
                    setOptions(rtFilter, 'Semua RT', boundaryRts);
                }
                if (rt) rtFilter.value = rt;
                updateDrilldown();
                applyFilters();
                updateBoundaryLayer();
            };
            drilldownElement.addEventListener('click', (event) => {
                const button = event.target.closest('[data-map-level]');
                if (!button) return;
                const level = Number(button.dataset.mapLevel);
                if (level === 0) setMapSelection('');
                else if (level === 1) setMapSelection(mapSelection.environment);
                else if (level === 2) setMapSelection(mapSelection.environment, mapSelection.rw);
            });
            const updateWilayahFilters = () => {
                const rwMap = environmentFilter.value ? wilayahFilters[environmentFilter.value] || {} : {};
                const rwValues = sortValues(Object.keys(rwMap));
                setOptions(rwFilter, 'Semua RW', rwValues);
                setOptions(rtFilter, 'Semua RT', []);
            };
            const updateRtFilter = () => {
                const rtValues = environmentFilter.value && rwFilter.value
                    ? wilayahFilters[environmentFilter.value]?.[rwFilter.value] || []
                    : [];
                setOptions(rtFilter, 'Semua RT', sortValues(rtValues));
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
            updateWilayahFilters();

            if (!mapElement || typeof L === 'undefined') {
                mapStatus.textContent = 'Peta tidak dapat dimuat. Silakan muat ulang halaman.';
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
            basemapFilter.addEventListener('change', () => {
                Object.values(basemaps).forEach((layer) => map.removeLayer(layer));
                basemaps[basemapFilter.value].addTo(map);
            });
            let boundaryFeatures = [];
            let boundaryLayer = null;
            const updateBoundaryLayer = () => {
                if (boundaryLayer) map.removeLayer(boundaryLayer);
                boundaryLayer = null;
                if (!boundaryFeatures.length) return;

                const features = boundaryFeatures.filter((feature) => {
                    const properties = feature.properties || {};
                    return (!mapSelection.environment || normalizeEnvironment(properties.environment) === mapSelection.environment)
                        && (!mapSelection.rw || normalizeCode(properties.rw) === mapSelection.rw)
                        && (!mapSelection.rt || normalizeCode(properties.rt) === mapSelection.rt);
                });
                if (!features.length) {
                    boundaryStatus.textContent = 'Batas peta lokal tidak tersedia untuk pilihan wilayah ini.';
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
                boundaryLayer = L.geoJSON({ type: 'FeatureCollection', features }, {
                    style: (feature) => {
                        const properties = feature.properties || {};
                        const color = level === 'kelurahan'
                            ? colors[normalizeEnvironment(properties.environment)] || '#0f766e'
                            : level === 'lingkungan'
                                ? rwColors[(Number(properties.rw) - 1) % rwColors.length]
                                : level === 'rw'
                                    ? rtColors[(Number(properties.rt) - 1) % rtColors.length]
                                    : '#f59e0b';
                        return { color, weight: level === 'rt' ? 3 : 1.5, opacity: 0.95, fillColor: color, fillOpacity: 0.3 };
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
                const bounds = boundaryLayer.getBounds();
                if (bounds.isValid()) map.fitBounds(bounds, { padding: [28, 28], maxZoom: level === 'rt' ? 18 : level === 'rw' ? 17 : 16 });
                boundaryStatus.textContent = `${features.length.toLocaleString('id-ID')} batas RT lokal ditampilkan.`;
            };
            fetch(@json(asset('data/bongki-rt-boundaries.geojson')))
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
                    boundaryStatus.textContent = 'Batas RT/RW dari folder PETA KELURAHAN BONGKI gagal dimuat.';
                });
            const markerGroups = new Map();
            const escapeHtml = (value) => String(value ?? '').replace(/[&<>'"]/g, (character) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#039;', '"': '&quot;' }[character]));
            const formatEnvironment = (value) => String(value ?? '').toLocaleLowerCase('id-ID')
                .replace(/^./u, (character) => character.toLocaleUpperCase('id-ID'));
            const markerIcon = (visiblePoints) => {
                const genders = new Set(visiblePoints.map((point) => point.gender));
                const genderClass = genders.size === 1 && genders.has('Perempuan')
                    ? 'public-map-pin--female'
                    : genders.size === 1 && genders.has('Laki-laki')
                        ? 'public-map-pin--male'
                        : 'public-map-pin--mixed';

                return L.divIcon({
                    className: '',
                    html: `<div class="public-map-pin ${genderClass}"><span>P</span></div>`,
                    iconSize: [32, 32],
                    iconAnchor: [16, 32],
                    popupAnchor: [0, -30],
                });
            };
            const popup = (group, visiblePoints) => `<div class="public-map-popup"><h2>${visiblePoints.length} penduduk di lokasi ini</h2><p>${escapeHtml(group.points[0].environment)} · RT ${escapeHtml(group.points[0].rt)} / RW ${escapeHtml(group.points[0].rw)}</p><ul>${visiblePoints.map((point) => `<li><strong>${escapeHtml(point.name)}</strong><span>${escapeHtml(point.gender)} · ${escapeHtml(point.age)} · ${escapeHtml(point.relationship)}</span><span>NIK: ${escapeHtml(point.nik)} · No. KK: ${escapeHtml(point.noKk)}</span>${point.categories.length ? `<span>${point.categories.map(escapeHtml).join(' · ')}</span>` : ''}</li>`).join('')}</ul></div>`;

            points.filter((point) => point.latitude !== null && point.longitude !== null).forEach((point) => {
                const key = `${point.latitude},${point.longitude}`;
                const group = markerGroups.get(key) || { latitude: point.latitude, longitude: point.longitude, points: [] };
                group.points.push(point);
                markerGroups.set(key, group);
            });
            markerGroups.forEach((group) => {
                group.marker = L.marker([group.latitude, group.longitude], { icon: markerIcon(group.points) })
                    .bindPopup(popup(group, group.points));
            });

            const matches = (point) => {
                const category = categoryFilter.value;
                const categoryMatch = !category
                    || (['Laki-laki', 'Perempuan'].includes(category)
                        ? point.gender === category
                        : point.categories.includes(category));
                const search = searchInput.value.trim().toLocaleLowerCase('id-ID');

                return categoryMatch
                    && (!environmentFilter.value || normalizeEnvironment(point.environment) === normalizeEnvironment(environmentFilter.value))
                    && (!rwFilter.value || normalizeCode(point.rw) === normalizeCode(rwFilter.value))
                    && (!rtFilter.value || normalizeCode(point.rt) === normalizeCode(rtFilter.value))
                    && (!search || point.name.toLocaleLowerCase('id-ID').includes(search));
            };
            const applyFilters = () => {
                const visible = points.filter(matches);
                let visibleLocations = 0;
                markerGroups.forEach((group) => {
                    const visiblePoints = group.points.filter(matches);
                    if (visiblePoints.length && mapSelection.rt) {
                        group.marker.setIcon(markerIcon(visiblePoints)).bindPopup(popup(group, visiblePoints)).addTo(map);
                        visibleLocations++;
                    } else {
                        group.marker.remove();
                    }
                });
                visibleCount.textContent = visible.length.toLocaleString('id-ID');
                locationCount.textContent = `${visibleLocations.toLocaleString('id-ID')} memiliki lokasi rumah`;
                mapStatus.textContent = 'Lokasi pin mengikuti koordinat rumah keluarga.';
            };

            categoryFilter.addEventListener('change', applyFilters);
            searchInput.addEventListener('input', applyFilters);
            updateDrilldown();
            const locatedPoints = points.filter((point) => point.latitude !== null && point.longitude !== null);
            if (locatedPoints.length) {
                map.fitBounds(L.latLngBounds(locatedPoints.map((point) => [point.latitude, point.longitude])), { padding: [30, 30], maxZoom: 17 });
            }
            window.setTimeout(() => map.invalidateSize(), 100);
        });
    </script>
</section>
