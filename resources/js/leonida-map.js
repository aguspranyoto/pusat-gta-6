import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

// Exposed globally so Admin map coordinate picker reuses the exact Leaflet instance.
window.L = L;

const STORAGE_FOUND_KEY = 'pusatgta6_found_markers_v1';
const STORAGE_PREFS_KEY = 'pusatgta6_map_prefs_v1';
const STORAGE_CACHE_KEY = 'pusatgta6_markers_cache_v1';
const CACHE_TTL_MS = 6 * 60 * 60 * 1000;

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

function sanitizeCode(code) {
    const clean = String(code || 'PI').toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 3);
    return clean || 'PI';
}

function createPinIcon(code, isFound, isSelected, isTactical) {
    const safeCode = sanitizeCode(code);
    const el = document.createElement('span');

    let bg = '#111110';
    let fg = '#ffffff';
    let border = '1px solid #111110';
    let shadow = '2px 2px 0 rgba(17,17,16,0.28)';
    let width = 30;
    let height = 24;

    if (isTactical) {
        bg = isFound ? '#1c1c1a' : '#ffffff';
        fg = isFound ? '#a8a8a3' : '#111110';
        border = isFound ? '1px dashed #ffffff' : '1px solid #111110';
        shadow = '2px 2px 0 rgba(255,255,255,0.35)';
    } else if (isFound) {
        bg = '#ffffff';
        fg = '#656561';
        border = '1px dashed #111110';
        shadow = '1px 1px 0 rgba(17,17,16,0.18)';
    }

    if (isSelected) {
        bg = isTactical ? '#ffffff' : '#111110';
        fg = isTactical ? '#111110' : '#ffffff';
        border = isTactical ? '2px solid #111110' : '2px solid #ffffff';
        shadow = isTactical
            ? '0 0 0 2px #ffffff, 4px 4px 0 rgba(255,255,255,0.45)'
            : '0 0 0 2px #111110, 4px 4px 0 rgba(17,17,16,0.45)';
        width = 36;
        height = 28;
    }

    el.style.cssText = [
        'display:flex',
        'align-items:center',
        'justify-content:center',
        `width:${width}px`,
        `height:${height}px`,
        `background:${bg}`,
        `color:${fg}`,
        `border:${border}`,
        `box-shadow:${shadow}`,
        "font-family:'IBM Plex Mono',monospace",
        `font-size:${isSelected ? '11px' : '10px'}`,
        'font-weight:700',
        'letter-spacing:0.04em',
        'line-height:1',
        'transition:transform 0.12s ease',
    ].join(';');
    el.textContent = isFound && !isSelected ? `${safeCode}✓` : safeCode;

    return L.divIcon({
        className: 'leonida-pin-wrapper',
        html: el.outerHTML,
        iconSize: [width, height],
        iconAnchor: [Math.round(width / 2), Math.round(height / 2)],
    });
}

function createRegionLabelIcon(name, count, isActive, isTactical) {
    const wrap = document.createElement('div');
    const bg = isActive
        ? (isTactical ? '#ffffff' : '#111110')
        : (isTactical ? 'rgba(17,17,16,0.88)' : 'rgba(255,255,255,0.92)');
    const fg = isActive
        ? (isTactical ? '#111110' : '#ffffff')
        : (isTactical ? '#ffffff' : '#111110');
    const border = isTactical ? '1px solid rgba(255,255,255,0.55)' : '1px solid rgba(17,17,16,0.55)';

    wrap.style.cssText = [
        'display:inline-flex',
        'align-items:center',
        'gap:5px',
        'white-space:nowrap',
        'padding:2px 6px',
        'transform:translate(-50%, 18px)',
        `background:${bg}`,
        `color:${fg}`,
        `border:${border}`,
        "font-family:'IBM Plex Mono',monospace",
        'font-size:10px',
        'font-weight:600',
        'letter-spacing:0.05em',
        'text-transform:uppercase',
        'cursor:pointer',
    ].join(';');

    const titleSpan = document.createElement('span');
    titleSpan.textContent = String(name || '');
    wrap.appendChild(titleSpan);

    if (typeof count === 'number' && count > 0) {
        const badge = document.createElement('span');
        badge.style.opacity = '0.68';
        badge.textContent = `[${count}]`;
        wrap.appendChild(badge);
    }

    return L.divIcon({
        className: 'leonida-region-label',
        html: wrap.outerHTML,
        iconSize: [0, 0],
        iconAnchor: [0, 0],
    });
}

function createGridTickIcon(text, isTactical) {
    const el = document.createElement('span');
    el.style.cssText = [
        'display:inline-block',
        'padding:1px 4px',
        `background:${isTactical ? 'rgba(17,17,16,0.85)' : 'rgba(255,255,255,0.88)'}`,
        `color:${isTactical ? 'rgba(255,255,255,0.7)' : '#656561'}`,
        `border:1px solid ${isTactical ? 'rgba(255,255,255,0.25)' : 'rgba(17,17,16,0.2)'}`,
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
        showZones: savedPrefs.showZones !== undefined ? Boolean(savedPrefs.showZones) : true,
        showGrid: Boolean(savedPrefs.showGrid),
        foundIds: loadFoundIds(),

        // Responsive & UI sheet states
        desktopPanelOpen: true,
        desktopTab: 'filter', // filter | list | progress
        layersPopoverOpen: false,
        mobileSheet: null, // null | 'panel' | 'layers' | 'marker'
        selectedMarker: null,
        selectedRegion: null,
        confirmResetFound: false,

        loading: true,
        loadError: '',
        toastMessage: '',
        toastTimer: null,
        cursorCoords: { x: 1000, y: 700 },
        currentZoom: Number(config.defaultZoom || 0),
        tileMode: config.tiles?.mode || 'image',

        // Internal Leaflet handles
        map: null,
        baseLayer: null,
        markersLayer: null,
        zonesLayer: null,
        gridLayer: null,
        leafletMarkers: {},
        urlSyncTimer: null,
        pendingDeepLink: null,

        async init() {
            this.pendingDeepLink = this.parseUrlState();
            this.applyInitialStateFromUrl(this.pendingDeepLink);
            this.initLeaflet();

            // Instant paint from local offline cache when available (fast on Indonesian mobile connections)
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
            const bounds = config.bounds || [[0, 0], [1400, 2000]];
            const maxBounds = config.maxBounds || [[-220, -240], [1620, 2240]];

            this.map = L.map(this.$refs.mapContainer, {
                crs: L.CRS.Simple,
                minZoom: Number(config.minZoom ?? -1.5),
                maxZoom: Number(config.maxZoom ?? 2.5),
                zoomSnap: Number(config.zoomSnap ?? 0.25),
                zoomDelta: 0.5,
                maxBounds,
                maxBoundsViscosity: 0.8,
                preferCanvas: true,
                zoomControl: false,
                attributionControl: false,
            });

            this.mountBaseLayer();
            this.map.fitBounds(bounds, { padding: [18, 18] });
            this.currentZoom = Number(this.map.getZoom().toFixed(2));

            this.gridLayer = L.layerGroup().addTo(this.map);
            this.zonesLayer = L.layerGroup().addTo(this.map);
            this.markersLayer = L.layerGroup().addTo(this.map);

            this.map.on('mousemove', (e) => {
                this.cursorCoords = {
                    x: Math.round(clamp(e.latlng.lng, 0, 2000)),
                    y: Math.round(clamp(e.latlng.lat, 0, 1400)),
                };
            });

            this.map.on('zoomend moveend', () => {
                this.currentZoom = Number(this.map.getZoom().toFixed(2));
                this.scheduleUrlSync();
            });

            this.map.on('click', () => {
                this.layersPopoverOpen = false;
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

            const bounds = config.bounds || [[0, 0], [1400, 2000]];
            const tiles = config.tiles || {};

            if (tiles.mode === 'tiles' && typeof tiles.template === 'string' && tiles.template !== '') {
                const safeLayer = validLayerIds.includes(this.activeLayer) ? this.activeLayer : defaultLayerId;
                const tileUrl = tiles.template.replace('{layer}', safeLayer);

                this.baseLayer = L.tileLayer(tileUrl, {
                    tileSize: Number(tiles.tileSize || 256),
                    minZoom: Number(tiles.minZoom ?? 0),
                    maxZoom: Number(tiles.maxZoom ?? 4),
                    noWrap: true,
                    bounds,
                });
                this.baseLayer.addTo(this.map);
                this.tileMode = 'tiles';
                return;
            }

            this.baseLayer = L.imageOverlay(config.mapImageUrl, bounds);
            this.baseLayer.addTo(this.map);
            this.tileMode = 'image';
        },

        isMobileViewport() {
            return typeof window !== 'undefined' && window.innerWidth < 1024;
        },

        get activeLayerCssClass() {
            const found = this.layers.find((l) => l.id === this.activeLayer);
            return found?.css_class || 'leonida-layer--clean';
        },

        get isTacticalLayer() {
            return this.activeLayer === 'tactical';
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
                        lat: clamp(parts[0], 0, 1400),
                        lng: clamp(parts[1], 0, 2000),
                        zoom: parts.length >= 3 ? clamp(parts[2], -1.5, 2.5) : 0.75,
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
                    this.selectMarker(target, { zoom: state.at?.zoom ?? 1, animate: false });
                    return;
                }
            }
            if (state.at) {
                this.map.setView([state.at.lat, state.at.lng], state.at.zoom, { animate: false });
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
                showGrid: this.showGrid,
                hideFound: this.hideFound,
            });
        },

        buildShareUrl(overrideMarker = null) {
            const url = new URL(config.pageUrl || window.location.origin + '/peta', window.location.origin);
            const marker = overrideMarker || this.selectedMarker;

            if (marker) {
                url.searchParams.set('marker', String(marker.id));
                url.searchParams.set('at', `${Math.round(marker.lat)},${Math.round(marker.lng)},${Number(this.currentZoom || 1).toFixed(2)}`);
            } else if (this.map) {
                const c = this.map.getCenter();
                const z = this.map.getZoom();
                url.searchParams.set('at', `${Math.round(clamp(c.lat, 0, 1400))},${Math.round(clamp(c.lng, 0, 2000))},${z.toFixed(2)}`);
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

        setLayer(layerId) {
            if (!validLayerIds.includes(layerId)) {
                return;
            }
            this.activeLayer = layerId;
            this.persistPrefs();
            if (this.tileMode === 'tiles') {
                this.mountBaseLayer();
            }
            this.renderAllOverlays();
            this.syncUrlNow();
        },

        toggleZones() {
            this.showZones = !this.showZones;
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
            this.activeQuickFilter = filterId;
            if (!Array.isArray(preset.categories) || preset.categories.length === 0) {
                this.activeCategories = [...allCategoryValues];
            } else {
                this.activeCategories = preset.categories.filter((c) => allCategoryValues.includes(c));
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
                this.showToast('Titik ditandai sudah ditemukan.');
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
                this.mobileSheet = 'marker';
            }

            if (this.map) {
                const targetZoom = options.zoom ?? Math.max(this.map.getZoom(), 0.75);
                const animate = options.animate !== undefined ? options.animate : !prefersReducedMotion();
                // Slight vertical offset on mobile so pin stays clearly visible above bottom sheet
                const latOffset = this.isMobileViewport() ? -95 : 0;
                this.map.setView([clamp(marker.lat + latOffset, 0, 1400), marker.lng], targetZoom, { animate });
            }

            this.renderMarkers();
            this.syncUrlNow();
        },

        clearSelectedMarker() {
            this.selectedMarker = null;
            if (this.mobileSheet === 'marker') {
                this.mobileSheet = null;
            }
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
                this.map.setView(region.center, Number(region.zoom ?? 0.5), { animate });
            }

            if (this.isMobileViewport() && this.mobileSheet === 'panel') {
                this.mobileSheet = null;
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
            this.mobileSheet = null;
            this.layersPopoverOpen = false;
            this.map.fitBounds(config.bounds || [[0, 0], [1400, 2000]], {
                padding: [18, 18],
                animate: !prefersReducedMotion(),
            });
            this.renderAllOverlays();
            this.syncUrlNow();
        },

        openMobileSheet(name) {
            this.mobileSheet = this.mobileSheet === name ? null : name;
            this.layersPopoverOpen = false;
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
                if (this.isMobileViewport()) {
                    this.$refs.mobileSearch?.focus();
                } else {
                    this.desktopPanelOpen = true;
                    this.$nextTick(() => this.$refs.desktopSearch?.focus());
                }
                return;
            }

            if (e.key === 'Escape') {
                if (this.layersPopoverOpen) {
                    this.layersPopoverOpen = false;
                } else if (this.mobileSheet) {
                    this.mobileSheet = null;
                } else if (this.selectedMarker) {
                    this.clearSelectedMarker();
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

            const stroke = this.isTacticalLayer ? 'rgba(255,255,255,0.22)' : 'rgba(17,17,16,0.18)';

            for (let x = 0; x <= 2000; x += 400) {
                L.polyline([[0, x], [1400, x]], {
                    color: stroke,
                    weight: 1,
                    dashArray: '3 5',
                    interactive: false,
                }).addTo(this.gridLayer);

                if (x > 0 && x < 2000) {
                    L.marker([30, x + 8], {
                        icon: createGridTickIcon(`X:${x}`, this.isTacticalLayer),
                        interactive: false,
                    }).addTo(this.gridLayer);
                }
            }

            for (let y = 0; y <= 1400; y += 350) {
                L.polyline([[y, 0], [y, 2000]], {
                    color: stroke,
                    weight: 1,
                    dashArray: '3 5',
                    interactive: false,
                }).addTo(this.gridLayer);

                if (y > 0 && y < 1400) {
                    L.marker([y + 12, 24], {
                        icon: createGridTickIcon(`Y:${y}`, this.isTacticalLayer),
                        interactive: false,
                    }).addTo(this.gridLayer);
                }
            }
        },

        renderZones() {
            if (!this.zonesLayer) {
                return;
            }
            this.zonesLayer.clearLayers();
            if (!this.showZones) {
                return;
            }

            const baseStroke = this.isTacticalLayer ? '#ffffff' : '#111110';

            for (const region of this.regions) {
                const isActive = this.activeRegionSlug === region.slug;
                const count = this.markers.filter((m) => m.region_slug === region.slug).length;

                if (Array.isArray(region.polygon) && region.polygon.length >= 3) {
                    const poly = L.polygon(region.polygon, {
                        color: baseStroke,
                        weight: isActive ? 2 : 1,
                        opacity: isActive ? 0.9 : 0.32,
                        dashArray: isActive ? null : '5 5',
                        fillColor: baseStroke,
                        fillOpacity: isActive ? 0.1 : 0.025,
                    });

                    poly.on('mouseover', () => {
                        if (!isActive) {
                            poly.setStyle({ opacity: 0.7, fillOpacity: 0.07 });
                        }
                    });
                    poly.on('mouseout', () => {
                        if (!isActive) {
                            poly.setStyle({ opacity: 0.32, fillOpacity: 0.025 });
                        }
                    });
                    poly.on('click', (ev) => {
                        L.DomEvent.stopPropagation(ev);
                        this.focusRegion(region, { toggle: true });
                    });
                    poly.addTo(this.zonesLayer);
                }

                if (Array.isArray(region.center)) {
                    const labelPin = L.marker(region.center, {
                        icon: createRegionLabelIcon(region.name, count, isActive, this.isTacticalLayer),
                        zIndexOffset: isActive ? 350 : 50,
                    });
                    labelPin.on('click', (ev) => {
                        L.DomEvent.stopPropagation(ev);
                        this.focusRegion(region, { toggle: true });
                    });
                    labelPin.addTo(this.zonesLayer);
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

                const pin = L.marker([marker.lat, marker.lng], {
                    icon: createPinIcon(marker.code, found, isSelected, this.isTacticalLayer),
                    title: marker.title,
                    zIndexOffset: isSelected ? 1000 : ((marker.priority || 0) * 100 + (found ? 0 : 150)),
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
