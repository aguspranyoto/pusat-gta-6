import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

// Exposed globally so Admin map coordinate picker reuses the exact Leaflet instance.
window.L = L;

const STORAGE_FOUND_KEY = 'pusatgta6_found_markers_v1';
const STORAGE_PREFS_KEY = 'pusatgta6_map_prefs_v3';
const STORAGE_CACHE_KEY = 'pusatgta6_markers_cache_v3';
const CACHE_TTL_MS = 6 * 60 * 60 * 1000;

// Vibrant color-coded icon palette inspired by modern open-world interactive atlases
const PIN_STYLES = {
    landmark: { bg: '#f97316', fg: '#ffffff', shape: 'circle', paths: ['M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5z'] },
    airport: { bg: '#60a5fa', fg: '#0f172a', shape: 'square', paths: ['M21 16v-2l-8-5V3.5a1.5 1.5 0 00-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z'] },
    safehouse: { bg: '#fb923c', fg: '#ffffff', shape: 'circle', paths: ['M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z'] },
    shop: { bg: '#f59e0b', fg: '#0f172a', shape: 'square', paths: ['M18.36 9l.6 3H5.04l.6-3h12.72M20 4H4v2h16V4zm0 3H4l-1 5v2h1v6h10v-6h4v6h2v-6h1v-2l-1-5zM6 18v-4h6v4H6z'] },
    mission: { bg: '#ec4899', fg: '#ffffff', shape: 'circle', paths: ['M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z'] },
    race: { bg: '#f43f5e', fg: '#ffffff', shape: 'circle', paths: ['M14.4 6L14 4H5v17h2v-7h5.6l.4 2h7V6h-5.6z'] },
    weapon: { bg: '#facc15', fg: '#0f172a', shape: 'square', paths: ['M12 2a10 10 0 100 20 10 10 0 000-20zm1 17.93V18h-2v1.93A8.01 8.01 0 014.07 13H6v-2H4.07A8.01 8.01 0 0111 4.07V6h2V4.07A8.01 8.01 0 0119.93 11H18v2h1.93A8.01 8.01 0 0113 19.93zM12 9a3 3 0 100 6 3 3 0 000-6z'] },
    car: { bg: '#3b82f6', fg: '#ffffff', shape: 'circle', paths: ['M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z'] },
    boat: { bg: '#0ea5e9', fg: '#ffffff', shape: 'circle', paths: ['M17 15l1.55 1.55c-.96 1.69-3.33 3.04-5.55 3.37V11h3V9h-3V7.82C14.16 7.4 15 6.3 15 5c0-1.65-1.35-3-3-3S9 3.35 9 5c0 1.3.84 2.4 2 2.82V9H8v2h3v8.92c-2.22-.33-4.59-1.68-5.55-3.37L7 15l-4-3v3c0 3.88 4.92 7 9 7s9-3.12 9-7v-3l-4 3z'] },
    stunt: { bg: '#93c5fd', fg: '#0f172a', shape: 'square', paths: ['M3 19h18v-2H3v2zm1.5-4.5L19 7v6.5H4.5z'] },
    card: { bg: '#facc15', fg: '#0f172a', shape: 'circle', paths: ['M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14l-5-5 5-5 5 5-5 5z'] },
    chest: { bg: '#fbbf24', fg: '#0f172a', shape: 'square', paths: ['M20 7h-4V5l-2-2h-4L8 5v2H4c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V9c0-1.1-.9-2-2-2zM10 5h4v2h-4V5zm3 10h-2v-2H9v-2h6v2h-2v2z'] },
    camera: { bg: '#bfdbfe', fg: '#0f172a', shape: 'square', paths: ['M12 10.5a2.5 2.5 0 100 5 2.5 2.5 0 000-5zM9 4L7.17 6H4c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2h-3.17L15 4H9zm3 13a4 4 0 110-8 4 4 0 010 8z'] },
    easter_egg: { bg: '#a855f7', fg: '#ffffff', shape: 'circle', paths: ['M12 2l2.1 6.4L20.5 10.5l-6.4 2.1L12 19l-2.1-6.4-6.4-2.1 6.4-2.1L12 2z'] },
    restricted: { bg: '#ef4444', fg: '#ffffff', shape: 'circle', paths: ['M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z'] },
};

const CATEGORY_DEFAULT_ICON = {
    misi_rahasia: 'mission',
    toko: 'shop',
    senjata: 'weapon',
    kendaraan_langka: 'car',
    easter_egg: 'easter_egg',
    collectible: 'card',
    lokasi_penting: 'landmark',
};

function safeReadJson(key, fallback) {
    try {
        const raw = localStorage.getItem(key);
        return raw ? JSON.parse(raw) : fallback;
    } catch {
        return fallback;
    }
}

function safeWriteJson(key, value) {
    try {
        localStorage.setItem(key, JSON.stringify(value));
    } catch {
        // Ignore private browsing or storage quota errors
    }
}

function loadFoundIds() {
    const parsed = safeReadJson(STORAGE_FOUND_KEY, []);
    if (!Array.isArray(parsed)) {
        return [];
    }
    return [...new Set(parsed.map(Number).filter((n) => Number.isInteger(n) && n > 0))].slice(0, 5000);
}

function saveFoundIds(ids) {
    const clean = [...new Set(ids.map(Number).filter((n) => Number.isInteger(n) && n > 0))];
    safeWriteJson(STORAGE_FOUND_KEY, clean);
}

function loadCachedMarkers() {
    const entry = safeReadJson(STORAGE_CACHE_KEY, null);
    if (!entry || !Array.isArray(entry.markers) || typeof entry.ts !== 'number') {
        return null;
    }
    if (Date.now() - entry.ts > CACHE_TTL_MS) {
        return null;
    }
    return entry.markers;
}

function resolvePinStyle(marker) {
    const iconKey = marker?.icon && Object.prototype.hasOwnProperty.call(PIN_STYLES, marker.icon)
        ? marker.icon
        : (CATEGORY_DEFAULT_ICON[marker?.category] || 'landmark');
    return PIN_STYLES[iconKey] || PIN_STYLES.landmark;
}

function createPinIcon(marker, isFound, isSelected) {
    const style = resolvePinStyle(marker);
    const wrap = document.createElement('div');
    wrap.className = [
        'leonida-pin-badge',
        style.shape === 'square' ? 'leonida-pin-badge--square' : 'leonida-pin-badge--circle',
        isFound ? 'leonida-pin-badge--found' : '',
        isSelected ? 'leonida-pin-badge--selected' : '',
    ].filter(Boolean).join(' ');
    wrap.style.backgroundColor = isFound ? '#94a3b8' : style.bg;
    wrap.style.color = isFound ? '#1e293b' : style.fg;

    const svgNS = 'http://www.w3.org/2000/svg';
    const svg = document.createElementNS(svgNS, 'svg');
    svg.setAttribute('viewBox', '0 0 24 24');
    svg.setAttribute('width', '16');
    svg.setAttribute('height', '16');
    svg.setAttribute('fill', 'currentColor');
    svg.setAttribute('aria-hidden', 'true');

    for (const d of style.paths) {
        const path = document.createElementNS(svgNS, 'path');
        path.setAttribute('d', d);
        svg.appendChild(path);
    }
    wrap.appendChild(svg);

    if (isFound) {
        const check = document.createElement('span');
        check.className = 'leonida-pin-check';
        check.textContent = '✓';
        wrap.appendChild(check);
    }

    return L.divIcon({
        className: 'leonida-pin-wrapper',
        html: wrap.outerHTML,
        iconSize: [30, 30],
        iconAnchor: [15, 15],
    });
}

function createTooltipNode(title) {
    const span = document.createElement('span');
    span.textContent = String(title || '');
    return span;
}

function createRegionLabelIcon(name, isActive) {
    const wrap = document.createElement('div');
    wrap.style.cssText = [
        'display:inline-flex',
        'align-items:center',
        'white-space:nowrap',
        'padding:3px 9px',
        'transform:translate(-50%, -50%)',
        'border-radius:9999px',
        `background:${isActive ? 'rgba(245,185,66,0.95)' : 'rgba(15,20,31,0.78)'}`,
        `color:${isActive ? '#0f172a' : 'rgba(255,255,255,0.92)'}`,
        `border:1px solid ${isActive ? '#ffffff' : 'rgba(255,255,255,0.22)'}`,
        'font-size:10px',
        'font-weight:700',
        'letter-spacing:0.06em',
        'text-transform:uppercase',
        'backdrop-filter:blur(4px)',
        'pointer-events:none',
    ].join(';');
    wrap.textContent = String(name || '');

    return L.divIcon({
        className: 'leonida-region-label',
        html: wrap.outerHTML,
        iconSize: [0, 0],
    });
}

function createGridTickIcon(text) {
    const el = document.createElement('span');
    el.style.cssText = [
        'display:inline-block',
        'padding:1px 5px',
        'border-radius:4px',
        'background:rgba(15,20,31,0.78)',
        'color:rgba(255,255,255,0.82)',
        'border:1px solid rgba(255,255,255,0.18)',
        "font-family:'IBM Plex Mono',monospace",
        'font-size:9px',
        'line-height:1.2',
        'white-space:nowrap',
        'pointer-events:none',
    ].join(';');
    el.textContent = text;

    return L.divIcon({
        className: 'leonida-region-label',
        html: el.outerHTML,
        iconSize: [0, 0],
    });
}

function clamp(value, min, max) {
    return Math.min(max, Math.max(min, value));
}

function prefersReducedMotion() {
    return typeof window !== 'undefined'
        && window.matchMedia
        && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

window.leonidaMapApp = function (config) {
    const allCategoryValues = (config.categories || []).map((c) => c.value);
    const validLayerIds = (config.layers || []).map((l) => l.id);
    const defaultLayerId = (config.layers || []).find((l) => l.default)?.id || validLayerIds[0] || 'clean';
    const savedPrefs = safeReadJson(STORAGE_PREFS_KEY, {});
    const logicalSize = Number(config.logicalSize || 1400);
    const tileMode = config.tiles?.mode === 'tiles' && typeof config.tiles?.template === 'string' && config.tiles.template !== ''
        ? 'tiles'
        : 'image';
    const tileSize = Number(config.tiles?.tileSize || 256);

    return {
        config,
        markers: [],
        categories: config.categories || [],
        regions: config.regions || [],
        layers: config.layers || [],
        quickFilters: config.quickFilters || [],

        activeCategories: [...allCategoryValues],
        activeQuickFilter: 'semua',
        activeLayer: validLayerIds.includes(savedPrefs.layer) ? savedPrefs.layer : defaultLayerId,
        activeRegionSlug: '',
        search: '',
        hideFound: Boolean(savedPrefs.hideFound),
        showZones: savedPrefs.showZones !== undefined ? Boolean(savedPrefs.showZones) : false,
        showZoneLabels: Boolean(savedPrefs.showZoneLabels),
        showGrid: Boolean(savedPrefs.showGrid),
        foundIds: loadFoundIds(),

        // Floating UI states — drawer collapsed by default so full-screen Leonida map shines immediately
        drawerOpen: false,
        activeTab: 'filter',
        layersPopoverOpen: false,
        showDeviceNotice: true,
        selectedMarker: null,
        selectedRegion: null,
        confirmResetFound: false,

        loading: true,
        loadError: '',
        toastMessage: '',
        toastTimer: null,
        cursorCoords: { x: 740, y: 720 },
        currentZoom: Number(config.defaultZoom || 2.5),
        tileMode,

        // Leaflet handles
        map: null,
        baseLayer: null,
        markersLayer: null,
        zonesLayer: null,
        gridLayer: null,
        leafletMarkers: {},
        urlSyncTimer: null,
        pendingDeepLink: null,

        /**
         * Convert logical DB coordinates [lat: 0..1400 (bottom->top), lng: 0..1400 (left->right)]
         * into Leaflet CRS.Simple coordinates. For XYZ tiles (maxNativeZoom 4 -> 4096px = 256 world units),
         * lat maps to [-256..0] and lng maps to [0..256] with exact 1:1 aspect ratio.
         */
        toMapLatLng(lat, lng) {
            if (this.tileMode === 'tiles') {
                const tileLat = ((Number(lat) / logicalSize) - 1) * tileSize;
                const tileLng = (Number(lng) / logicalSize) * tileSize;
                return [tileLat, tileLng];
            }
            return [Number(lat), Number(lng)];
        },

        fromMapLatLng(latlng) {
            if (this.tileMode === 'tiles') {
                return {
                    lat: Math.round(clamp(((latlng.lat / tileSize) + 1) * logicalSize, 0, logicalSize)),
                    lng: Math.round(clamp((latlng.lng / tileSize) * logicalSize, 0, logicalSize)),
                };
            }
            return {
                lat: Math.round(clamp(latlng.lat, 0, logicalSize)),
                lng: Math.round(clamp(latlng.lng, 0, logicalSize)),
            };
        },

        async init() {
            this.pendingDeepLink = this.parseUrlState();
            this.applyInitialStateFromUrl(this.pendingDeepLink);
            this.initLeaflet();

            const cached = loadCachedMarkers();
            if (cached && cached.length > 0) {
                this.markers = cached;
                this.loading = false;
                this.renderAllOverlays();
                this.applyDeepLinkTarget(this.pendingDeepLink);
            }

            try {
                const res = await fetch(config.markersUrl, { headers: { Accept: 'application/json' } });
                if (!res.ok) {
                    throw new Error(`HTTP ${res.status}`);
                }
                const data = await res.json();
                if (Array.isArray(data.markers)) {
                    this.markers = data.markers;
                    safeWriteJson(STORAGE_CACHE_KEY, { ts: Date.now(), markers: data.markers });
                }
                if (Array.isArray(data.categories)) {
                    this.categories = data.categories;
                }
                if (Array.isArray(data.meta?.regions)) {
                    this.regions = data.meta.regions;
                }
                this.loadError = '';
            } catch {
                if (this.markers.length === 0) {
                    this.loadError = 'Gagal memuat koordinat Leonida. Periksa koneksi lalu muat ulang.';
                }
            } finally {
                this.loading = false;
                this.renderAllOverlays();
                if (this.pendingDeepLink) {
                    this.applyDeepLinkTarget(this.pendingDeepLink);
                    this.pendingDeepLink = null;
                }
            }

            window.addEventListener('keydown', (e) => this.handleKeydown(e));
        },

        initLeaflet() {
            const isTiles = this.tileMode === 'tiles';
            const minZoom = isTiles ? 1.5 : -1;
            const maxZoom = isTiles ? 5 : 2.5;
            const maxBounds = isTiles
                ? [[-tileSize - 32, -48], [32, tileSize + 48]]
                : [[-180, -220], [logicalSize + 180, logicalSize + 220]];

            this.map = L.map(this.$refs.mapContainer, {
                crs: L.CRS.Simple,
                minZoom,
                maxZoom,
                zoomSnap: 0.25,
                zoomDelta: 0.5,
                maxBounds,
                maxBoundsViscosity: 0.75,
                preferCanvas: true,
                zoomControl: false,
                attributionControl: false,
            });

            this.mountBaseLayer();
            this.fitLeonidaOverview(false);
            this.currentZoom = Number(this.map.getZoom().toFixed(2));

            this.gridLayer = L.layerGroup().addTo(this.map);
            this.zonesLayer = L.layerGroup().addTo(this.map);
            this.markersLayer = L.layerGroup().addTo(this.map);

            this.map.on('mousemove', (e) => {
                const pt = this.fromMapLatLng(e.latlng);
                this.cursorCoords = { x: pt.lng, y: pt.lat };
            });

            this.map.on('zoomend moveend', () => {
                this.currentZoom = Number(this.map.getZoom().toFixed(2));
                this.scheduleUrlSync();
            });

            this.map.on('click', () => {
                this.layersPopoverOpen = false;
            });
        },

        fitLeonidaOverview(animate = true) {
            if (!this.map) {
                return;
            }
            // Frame the core Leonida landmass nicely (Vice City, VCIA, Vice Beach, Kelly, Gellhorn, Keys)
            const sw = this.toMapLatLng(110, 310);
            const ne = this.toMapLatLng(1285, 1125);
            this.map.fitBounds([sw, ne], {
                padding: [16, 16],
                animate: animate && !prefersReducedMotion(),
            });
        },

        mountBaseLayer() {
            if (!this.map) {
                return;
            }
            if (this.baseLayer) {
                this.map.removeLayer(this.baseLayer);
                this.baseLayer = null;
            }

            if (this.tileMode === 'tiles') {
                const tiles = config.tiles || {};
                const tileUrl = tiles.template.replace('{layer}', 'clean');
                this.baseLayer = L.tileLayer(tileUrl, {
                    tileSize,
                    minZoom: Number(tiles.minZoom ?? 0),
                    maxZoom: 5,
                    maxNativeZoom: Number(tiles.maxZoom ?? 4),
                    noWrap: true,
                    bounds: [[-tileSize, 0], [0, tileSize]],
                });
                this.baseLayer.addTo(this.map);
                return;
            }

            this.baseLayer = L.imageOverlay(config.mapImageUrl, [[0, 0], [logicalSize, logicalSize]]);
            this.baseLayer.addTo(this.map);
        },

        isMobileViewport() {
            return typeof window !== 'undefined' && window.innerWidth < 1024;
        },

        get activeLayerCssClass() {
            const found = this.layers.find((l) => l.id === this.activeLayer);
            return found?.css_class || 'leonida-layer--clean';
        },

        pinColorFor(markerOrCategory) {
            if (markerOrCategory && typeof markerOrCategory === 'object') {
                return resolvePinStyle(markerOrCategory).bg;
            }
            const iconKey = CATEGORY_DEFAULT_ICON[markerOrCategory] || 'landmark';
            return (PIN_STYLES[iconKey] || PIN_STYLES.landmark).bg;
        },

        parseUrlState() {
            const params = new URLSearchParams(window.location.search);
            const state = {};

            const rawMarker = params.get('marker') || params.get('locations');
            if (rawMarker && /^\d+$/.test(rawMarker)) {
                state.markerId = Number(rawMarker);
            }

            const rawAt = params.get('at');
            if (rawAt) {
                const parts = rawAt.split(',').map(Number);
                if (parts.length >= 2 && parts.every((n) => Number.isFinite(n))) {
                    state.at = {
                        lat: clamp(parts[0], 0, logicalSize),
                        lng: clamp(parts[1], 0, logicalSize),
                        zoom: parts.length >= 3 ? clamp(parts[2], 1, 5) : (this.tileMode === 'tiles' ? 3.5 : 0.75),
                    };
                }
            }

            const rawLayer = params.get('layer');
            if (rawLayer && validLayerIds.includes(rawLayer)) {
                state.layer = rawLayer;
            }

            const rawCats = params.get('categories') || params.get('category');
            if (rawCats) {
                const valid = rawCats
                    .split(',')
                    .map((s) => s.trim())
                    .filter((s) => allCategoryValues.includes(s));
                if (valid.length > 0) {
                    state.categories = [...new Set(valid)];
                }
            }

            const rawRegion = params.get('region');
            if (rawRegion) {
                const needle = rawRegion.trim().toLowerCase();
                const matched = this.regions.find(
                    (r) => r.slug === needle
                        || r.name.toLowerCase() === needle
                        || (r.aliases || []).some((a) => a.toLowerCase() === needle),
                );
                if (matched) {
                    state.regionSlug = matched.slug;
                }
            }

            const rawQ = params.get('q');
            if (rawQ) {
                state.q = rawQ.trim().slice(0, 80);
            }

            if (params.get('hide_found') === '1') {
                state.hideFound = true;
            }

            return state;
        },

        applyInitialStateFromUrl(state) {
            if (!state) {
                return;
            }
            if (state.layer) {
                this.activeLayer = state.layer;
            }
            if (state.categories) {
                this.activeCategories = state.categories;
                this.syncQuickFilterSelection();
            }
            if (state.q) {
                this.search = state.q;
            }
            if (state.hideFound) {
                this.hideFound = true;
            }
            if (state.regionSlug) {
                this.activeRegionSlug = state.regionSlug;
            }
        },

        applyDeepLinkTarget(state) {
            if (!state || !this.map) {
                return;
            }
            if (state.markerId) {
                const target = this.markers.find((m) => Number(m.id) === state.markerId);
                if (target) {
                    if (!this.activeCategories.includes(target.category)) {
                        this.activeCategories = [...this.activeCategories, target.category];
                        this.renderMarkers();
                    }
                    const defaultFocusZoom = this.tileMode === 'tiles' ? 3.5 : 1;
                    this.selectMarker(target, { zoom: state.at?.zoom ?? defaultFocusZoom, animate: false });
                    return;
                }
            }
            if (state.at) {
                this.map.setView(this.toMapLatLng(state.at.lat, state.at.lng), state.at.zoom, { animate: false });
                return;
            }
            if (state.regionSlug) {
                const reg = this.regions.find((r) => r.slug === state.regionSlug);
                if (reg) {
                    this.focusRegion(reg, { animate: false });
                }
            }
        },

        persistPrefs() {
            safeWriteJson(STORAGE_PREFS_KEY, {
                layer: this.activeLayer,
                showZones: this.showZones,
                showZoneLabels: this.showZoneLabels,
                showGrid: this.showGrid,
                hideFound: this.hideFound,
            });
        },

        buildShareUrl(overrideMarker = null) {
            const url = new URL(config.pageUrl || window.location.origin + '/peta', window.location.origin);
            const marker = overrideMarker || this.selectedMarker;

            if (marker) {
                url.searchParams.set('marker', String(marker.id));
                url.searchParams.set('at', `${Math.round(marker.lat)},${Math.round(marker.lng)},${Number(this.currentZoom || 3.5).toFixed(2)}`);
            } else if (this.map) {
                const pt = this.fromMapLatLng(this.map.getCenter());
                url.searchParams.set('at', `${pt.lat},${pt.lng},${this.map.getZoom().toFixed(2)}`);
            }

            if (this.activeLayer !== defaultLayerId) {
                url.searchParams.set('layer', this.activeLayer);
            }
            if (this.activeCategories.length > 0 && this.activeCategories.length < allCategoryValues.length) {
                url.searchParams.set('categories', this.activeCategories.join(','));
            }
            if (this.activeRegionSlug) {
                url.searchParams.set('region', this.activeRegionSlug);
            }
            if (this.search.trim() !== '') {
                url.searchParams.set('q', this.search.trim().slice(0, 80));
            }
            if (this.hideFound) {
                url.searchParams.set('hide_found', '1');
            }

            return url.toString();
        },

        scheduleUrlSync() {
            clearTimeout(this.urlSyncTimer);
            this.urlSyncTimer = setTimeout(() => this.syncUrlNow(), 220);
        },

        syncUrlNow() {
            if (!window.history || !window.history.replaceState) {
                return;
            }
            const url = new URL(window.location.href);
            url.search = '';

            if (this.selectedMarker) {
                url.searchParams.set('marker', String(this.selectedMarker.id));
            }
            if (this.activeLayer !== defaultLayerId) {
                url.searchParams.set('layer', this.activeLayer);
            }
            if (this.activeCategories.length > 0 && this.activeCategories.length < allCategoryValues.length) {
                url.searchParams.set('categories', this.activeCategories.join(','));
            }
            if (this.activeRegionSlug) {
                url.searchParams.set('region', this.activeRegionSlug);
            }
            if (this.search.trim() !== '') {
                url.searchParams.set('q', this.search.trim().slice(0, 80));
            }
            if (this.hideFound) {
                url.searchParams.set('hide_found', '1');
            }

            window.history.replaceState(null, '', url.pathname + (url.search ? url.search : ''));
        },

        async copyShareLink(marker = null) {
            const shareUrl = this.buildShareUrl(marker);
            try {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    await navigator.clipboard.writeText(shareUrl);
                    this.showToast(marker ? `Tautan "${marker.title}" disalin.` : 'Tautan koordinat peta disalin.');
                    return;
                }
            } catch {
                // Fallback below
            }

            try {
                const ta = document.createElement('textarea');
                ta.value = shareUrl;
                ta.setAttribute('readonly', 'true');
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                document.body.removeChild(ta);
                this.showToast('Tautan peta berhasil disalin.');
            } catch {
                this.showToast('Salin tautan dari bilah alamat browser.');
            }
        },

        showToast(message) {
            this.toastMessage = message;
            clearTimeout(this.toastTimer);
            this.toastTimer = setTimeout(() => {
                this.toastMessage = '';
            }, 2600);
        },

        openDrawer(tab = 'filter') {
            this.activeTab = tab;
            this.drawerOpen = true;
            this.layersPopoverOpen = false;
            if (this.isMobileViewport()) {
                this.selectedMarker = null;
            }
        },

        toggleDrawer() {
            this.drawerOpen = !this.drawerOpen;
            this.layersPopoverOpen = false;
            if (this.drawerOpen) {
                this.$nextTick(() => this.$refs.drawerSearch?.focus());
            }
        },

        setLayer(layerId) {
            if (!validLayerIds.includes(layerId)) {
                return;
            }
            this.activeLayer = layerId;
            this.persistPrefs();
            this.renderAllOverlays();
            this.syncUrlNow();
        },

        toggleZones() {
            this.showZones = !this.showZones;
            this.persistPrefs();
            this.renderZones();
        },

        toggleZoneLabels() {
            this.showZoneLabels = !this.showZoneLabels;
            this.persistPrefs();
            this.renderZones();
        },

        toggleGrid() {
            this.showGrid = !this.showGrid;
            this.persistPrefs();
            this.renderGrid();
        },

        toggleHideFound() {
            this.hideFound = !this.hideFound;
            this.persistPrefs();
            this.renderMarkers();
            this.syncUrlNow();
        },

        applyQuickFilter(filterId) {
            const preset = this.quickFilters.find((f) => f.id === filterId);
            if (!preset) {
                return;
            }
            if (this.activeQuickFilter === filterId && filterId !== 'semua') {
                this.activeQuickFilter = 'semua';
                this.activeCategories = [...allCategoryValues];
            } else {
                this.activeQuickFilter = filterId;
                if (!Array.isArray(preset.categories) || preset.categories.length === 0) {
                    this.activeCategories = [...allCategoryValues];
                } else {
                    this.activeCategories = preset.categories.filter((c) => allCategoryValues.includes(c));
                }
            }
            this.renderMarkers();
            this.syncUrlNow();
        },

        syncQuickFilterSelection() {
            if (this.activeCategories.length === allCategoryValues.length) {
                this.activeQuickFilter = 'semua';
                return;
            }
            const sortedActive = [...this.activeCategories].sort().join(',');
            const matched = this.quickFilters.find(
                (f) => Array.isArray(f.categories)
                    && f.categories.length > 0
                    && [...f.categories].sort().join(',') === sortedActive,
            );
            this.activeQuickFilter = matched ? matched.id : '';
        },

        toggleCategory(cat) {
            if (this.activeCategories.includes(cat)) {
                this.activeCategories = this.activeCategories.filter((c) => c !== cat);
            } else {
                this.activeCategories = [...this.activeCategories, cat];
            }
            this.syncQuickFilterSelection();
            this.renderMarkers();
            this.syncUrlNow();
        },

        selectAllCategories() {
            this.activeCategories = [...allCategoryValues];
            this.activeQuickFilter = 'semua';
            this.activeRegionSlug = '';
            this.selectedRegion = null;
            this.renderAllOverlays();
            this.syncUrlNow();
        },

        clearAllCategories() {
            this.activeCategories = [];
            this.activeQuickFilter = '';
            this.renderMarkers();
            this.syncUrlNow();
        },

        isFound(id) {
            return this.foundIds.includes(Number(id));
        },

        toggleFound(id) {
            const numericId = Number(id);
            if (this.isFound(numericId)) {
                this.foundIds = this.foundIds.filter((i) => i !== numericId);
                this.showToast('Status penemuan dibatalkan.');
            } else {
                this.foundIds = [...this.foundIds, numericId];
                this.showToast('Titik ditandai sudah ditemukan ✓');
            }
            saveFoundIds(this.foundIds);
            this.renderMarkers();
        },

        resetAllFound() {
            if (!this.confirmResetFound) {
                this.confirmResetFound = true;
                return;
            }
            this.foundIds = [];
            saveFoundIds([]);
            this.confirmResetFound = false;
            this.renderMarkers();
            this.showToast('Checklist lokal telah direset.');
        },

        categoryTotalCount(catValue) {
            return this.markers.filter((m) => m.category === catValue).length;
        },

        categoryFoundCount(catValue) {
            return this.markers.filter((m) => m.category === catValue && this.isFound(m.id)).length;
        },

        get foundCount() {
            return this.markers.filter((m) => this.isFound(m.id)).length;
        },

        get foundPercentage() {
            if (this.markers.length === 0) {
                return 0;
            }
            return Math.round((this.foundCount / this.markers.length) * 100);
        },

        get matchingRegions() {
            const q = this.search.trim().toLowerCase();
            if (q === '') {
                return [];
            }
            return this.regions.filter((r) => {
                const hay = [r.name, r.description, ...(r.aliases || [])].join(' ').toLowerCase();
                return hay.includes(q);
            });
        },

        get filteredMarkers() {
            const q = this.search.trim().toLowerCase();
            const activeRegion = this.activeRegionSlug;

            return this.markers.filter((m) => {
                if (!this.activeCategories.includes(m.category)) {
                    return false;
                }
                if (this.hideFound && this.isFound(m.id)) {
                    return false;
                }
                if (activeRegion !== '' && (m.region_slug || '') !== activeRegion) {
                    return false;
                }
                if (q !== '') {
                    const regionObj = this.regions.find((r) => r.slug === m.region_slug);
                    const aliasText = regionObj ? (regionObj.aliases || []).join(' ') : '';
                    const hay = `${m.title} ${m.description} ${m.region || ''} ${aliasText} ${m.category_label} ${m.reward || ''}`.toLowerCase();
                    if (!hay.includes(q)) {
                        return false;
                    }
                }
                return true;
            });
        },

        selectMarker(marker, options = {}) {
            if (!marker) {
                return;
            }
            this.selectedMarker = marker;
            this.selectedRegion = null;
            this.layersPopoverOpen = false;

            if (this.isMobileViewport()) {
                this.drawerOpen = false;
            }

            if (this.map) {
                const minFocusZoom = this.tileMode === 'tiles' ? 3.5 : 0.75;
                const targetZoom = options.zoom ?? Math.max(this.map.getZoom(), minFocusZoom);
                const animate = options.animate !== undefined ? options.animate : !prefersReducedMotion();
                const latOffset = this.isMobileViewport() ? -55 : 0;
                const target = this.toMapLatLng(clamp(marker.lat + latOffset, 0, logicalSize), marker.lng);
                this.map.setView(target, targetZoom, { animate });
            }

            this.renderMarkers();
            this.syncUrlNow();
        },

        clearSelectedMarker() {
            this.selectedMarker = null;
            this.renderMarkers();
            this.syncUrlNow();
        },

        focusRegion(region, options = {}) {
            if (!region) {
                return;
            }
            this.selectedRegion = region;
            this.selectedMarker = null;
            this.activeRegionSlug = this.activeRegionSlug === region.slug && options.toggle ? '' : region.slug;

            if (this.activeRegionSlug === '') {
                this.selectedRegion = null;
            } else if (this.map && Array.isArray(region.center)) {
                const animate = options.animate !== undefined ? options.animate : !prefersReducedMotion();
                const target = this.toMapLatLng(region.center[0], region.center[1]);
                const zoom = this.tileMode === 'tiles' ? Number(region.zoom ?? 3.25) : 0.5;
                this.map.setView(target, zoom, { animate });
            }

            if (this.isMobileViewport()) {
                this.drawerOpen = false;
            }

            this.renderAllOverlays();
            this.syncUrlNow();
        },

        clearRegionFilter() {
            this.activeRegionSlug = '';
            this.selectedRegion = null;
            this.renderAllOverlays();
            this.syncUrlNow();
        },

        zoomIn() {
            if (this.map) {
                this.map.zoomIn(0.5);
            }
        },

        zoomOut() {
            if (this.map) {
                this.map.zoomOut(0.5);
            }
        },

        resetView() {
            if (!this.map) {
                return;
            }
            this.selectedMarker = null;
            this.selectedRegion = null;
            this.activeRegionSlug = '';
            this.layersPopoverOpen = false;
            this.fitLeonidaOverview(true);
            this.renderAllOverlays();
            this.syncUrlNow();
        },

        handleSearchInput() {
            this.renderMarkers();
            this.scheduleUrlSync();
        },

        clearSearch() {
            this.search = '';
            this.renderMarkers();
            this.syncUrlNow();
        },

        handleKeydown(e) {
            const tag = (e.target?.tagName || '').toLowerCase();
            const isTyping = tag === 'input' || tag === 'textarea' || tag === 'select' || e.target?.isContentEditable;

            if (e.key === '/' && !isTyping) {
                e.preventDefault();
                this.drawerOpen = true;
                this.$nextTick(() => this.$refs.drawerSearch?.focus());
                return;
            }

            if (e.key === 'Escape') {
                if (this.layersPopoverOpen) {
                    this.layersPopoverOpen = false;
                } else if (this.selectedMarker) {
                    this.clearSelectedMarker();
                } else if (this.drawerOpen) {
                    this.drawerOpen = false;
                }
            }
        },

        renderAllOverlays() {
            this.renderGrid();
            this.renderZones();
            this.renderMarkers();
        },

        renderGrid() {
            if (!this.gridLayer) {
                return;
            }
            this.gridLayer.clearLayers();
            if (!this.showGrid) {
                return;
            }

            for (let x = 200; x <= 1200; x += 200) {
                L.polyline([this.toMapLatLng(0, x), this.toMapLatLng(logicalSize, x)], {
                    color: 'rgba(15,23,42,0.28)',
                    weight: 1,
                    dashArray: '3 6',
                    interactive: false,
                }).addTo(this.gridLayer);

                L.marker(this.toMapLatLng(45, x + 8), {
                    icon: createGridTickIcon(`X:${x}`),
                    interactive: false,
                }).addTo(this.gridLayer);
            }

            for (let y = 200; y <= 1200; y += 200) {
                L.polyline([this.toMapLatLng(y, 0), this.toMapLatLng(y, logicalSize)], {
                    color: 'rgba(15,23,42,0.28)',
                    weight: 1,
                    dashArray: '3 6',
                    interactive: false,
                }).addTo(this.gridLayer);

                L.marker(this.toMapLatLng(y + 10, 215), {
                    icon: createGridTickIcon(`Y:${y}`),
                    interactive: false,
                }).addTo(this.gridLayer);
            }
        },

        renderZones() {
            if (!this.zonesLayer) {
                return;
            }
            this.zonesLayer.clearLayers();
            if (!this.showZones && !this.showZoneLabels) {
                return;
            }

            for (const region of this.regions) {
                const isActive = this.activeRegionSlug === region.slug;

                if (this.showZones && Array.isArray(region.polygon) && region.polygon.length >= 3) {
                    const projectedPoly = region.polygon.map(([lat, lng]) => this.toMapLatLng(lat, lng));
                    const poly = L.polygon(projectedPoly, {
                        color: isActive ? '#f5b942' : 'rgba(15,23,42,0.45)',
                        weight: isActive ? 2 : 1.2,
                        opacity: isActive ? 0.95 : 0.6,
                        fillColor: isActive ? '#f5b942' : '#ffffff',
                        fillOpacity: isActive ? 0.16 : 0.04,
                    });

                    poly.bindTooltip(() => createTooltipNode(region.name), {
                        sticky: true,
                        direction: 'top',
                        offset: [0, -8],
                        className: 'leonida-pin-tooltip',
                        opacity: 1,
                    });

                    poly.on('mouseover', () => {
                        if (!isActive) {
                            poly.setStyle({ opacity: 0.9, fillOpacity: 0.12 });
                        }
                    });
                    poly.on('mouseout', () => {
                        if (!isActive) {
                            poly.setStyle({ opacity: 0.6, fillOpacity: 0.04 });
                        }
                    });
                    poly.on('click', (ev) => {
                        L.DomEvent.stopPropagation(ev);
                        this.focusRegion(region, { toggle: true });
                    });
                    poly.addTo(this.zonesLayer);
                }

                if ((this.showZoneLabels || isActive) && Array.isArray(region.center)) {
                    L.marker(this.toMapLatLng(region.center[0], region.center[1]), {
                        icon: createRegionLabelIcon(region.name, isActive),
                        interactive: false,
                        zIndexOffset: 20,
                    }).addTo(this.zonesLayer);
                }
            }
        },

        renderMarkers() {
            if (!this.markersLayer) {
                return;
            }
            this.markersLayer.clearLayers();
            this.leafletMarkers = {};

            const selectedId = this.selectedMarker ? Number(this.selectedMarker.id) : null;

            for (const marker of this.filteredMarkers) {
                const found = this.isFound(marker.id);
                const isSelected = selectedId === Number(marker.id);

                const pin = L.marker(this.toMapLatLng(marker.lat, marker.lng), {
                    icon: createPinIcon(marker, found, isSelected),
                    title: marker.title,
                    zIndexOffset: isSelected ? 1000 : ((marker.priority || 0) * 100 + (found ? 0 : 150)),
                });

                pin.bindTooltip(() => createTooltipNode(marker.title), {
                    direction: 'top',
                    offset: [0, -16],
                    className: 'leonida-pin-tooltip',
                    opacity: 1,
                });

                pin.on('click', (ev) => {
                    L.DomEvent.stopPropagation(ev);
                    this.selectMarker(marker);
                });

                pin.addTo(this.markersLayer);
                this.leafletMarkers[marker.id] = pin;
            }
        },
    };
};
