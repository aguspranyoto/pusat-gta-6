import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

window.L = L;

const STORAGE_KEY = 'pusatgta6_found_markers_v1';

function loadFoundIds() {
    try {
        const raw = localStorage.getItem(STORAGE_KEY);
        const parsed = raw ? JSON.parse(raw) : [];
        return Array.isArray(parsed) ? parsed.map(Number) : [];
    } catch {
        return [];
    }
}

function saveFoundIds(ids) {
    try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify([...new Set(ids)]));
    } catch {
        // Ignore private browsing quota errors
    }
}

function createPinIcon(code, isFound) {
    const bg = isFound ? '#ffffff' : '#111110';
    const fg = isFound ? '#656561' : '#ffffff';
    const border = isFound ? '1px dashed #111110' : '1px solid #111110';
    return L.divIcon({
        className: 'leonida-pin-wrapper',
        html: `<span style="display:flex;align-items:center;justify-content:center;width:28px;height:24px;background:${bg};color:${fg};border:${border};font-family:'IBM Plex Mono',monospace;font-size:10px;font-weight:600;letter-spacing:0.04em;box-shadow:2px 2px 0 rgba(17,17,16,0.25);">${code || 'PI'}</span>`,
        iconSize: [28, 24],
        iconAnchor: [14, 12],
        popupAnchor: [0, -14],
    });
}

function buildPopupNode(marker, isFound, onToggleFound) {
    const root = document.createElement('div');
    root.className = 'min-w-[230px] max-w-[280px] space-y-2 p-1 text-[#111110]';

    const header = document.createElement('div');
    header.className = 'flex items-center justify-between gap-2 border-b border-black/15 pb-1.5';

    const catBadge = document.createElement('span');
    catBadge.className = 'bg-[#111110] px-1.5 py-0.5 font-mono text-[10px] font-medium uppercase text-white';
    catBadge.textContent = marker.category_label;
    header.appendChild(catBadge);

    if (marker.region) {
        const region = document.createElement('span');
        region.className = 'font-mono text-[10px] uppercase text-[#656561]';
        region.textContent = marker.region;
        header.appendChild(region);
    }
    root.appendChild(header);

    const title = document.createElement('h3');
    title.className = 'text-sm font-semibold text-[#111110]';
    title.textContent = marker.title;
    root.appendChild(title);

    if (marker.image_url) {
        const img = document.createElement('img');
        img.src = marker.image_url;
        img.alt = marker.title;
        img.className = 'aspect-video w-full border border-black/30 object-cover grayscale';
        root.appendChild(img);
    }

    const desc = document.createElement('p');
    desc.className = 'text-xs leading-relaxed text-[#3a3a38]';
    desc.textContent = marker.description;
    root.appendChild(desc);

    if (marker.reward) {
        const reward = document.createElement('p');
        reward.className = 'font-mono text-[11px] font-medium text-[#111110]';
        reward.textContent = `HADIAH: ${marker.reward}`;
        root.appendChild(reward);
    }

    if (marker.unlock_requirement) {
        const req = document.createElement('p');
        req.className = 'font-mono text-[11px] text-[#656561]';
        req.textContent = `SYARAT: ${marker.unlock_requirement}`;
        root.appendChild(req);
    }

    const actions = document.createElement('div');
    actions.className = 'flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-black/15';

    const foundBtn = document.createElement('button');
    foundBtn.type = 'button';
    foundBtn.className = isFound
        ? 'border border-dashed border-[#111110] bg-[#f4f4f2] px-2.5 py-1 font-mono text-[11px] font-medium text-[#111110]'
        : 'border border-[#111110] bg-[#111110] px-2.5 py-1 font-mono text-[11px] font-medium text-white';
    foundBtn.textContent = isFound ? '[✓] DITEMUKAN' : 'TANDAI DITEMUKAN';
    foundBtn.addEventListener('click', () => onToggleFound(marker.id));
    actions.appendChild(foundBtn);

    if (marker.related_article_url) {
        const link = document.createElement('a');
        link.href = marker.related_article_url;
        link.className = 'font-mono text-[11px] font-medium text-[#111110] underline underline-offset-4';
        link.textContent = 'Panduan ↗';
        actions.appendChild(link);
    }

    root.appendChild(actions);
    return root;
}

window.leonidaMapApp = function (config) {
    return {
        markers: [],
        activeCategories: config.categories.map((c) => c.value),
        search: '',
        hideFound: false,
        foundIds: loadFoundIds(),
        loading: true,
        map: null,
        layerGroup: null,
        leafletMarkers: {},

        async init() {
            const bounds = [[0, 0], [1400, 2000]];
            this.map = L.map(this.$refs.mapContainer, {
                crs: L.CRS.Simple,
                minZoom: -1.5,
                maxZoom: 2,
                zoomSnap: 0.25,
                maxBounds: [[-200, -200], [1600, 2200]],
                attributionControl: false,
            });

            L.imageOverlay(config.mapImageUrl, bounds).addTo(this.map);
            this.map.fitBounds(bounds);
            this.layerGroup = L.layerGroup().addTo(this.map);

            try {
                const res = await fetch(config.markersUrl, { headers: { Accept: 'application/json' } });
                const data = await res.json();
                this.markers = Array.isArray(data.markers) ? data.markers : [];
                this.renderMarkers();
            } finally {
                this.loading = false;
            }
        },

        toggleCategory(cat) {
            if (this.activeCategories.includes(cat)) {
                this.activeCategories = this.activeCategories.filter((c) => c !== cat);
            } else {
                this.activeCategories.push(cat);
            }
            this.renderMarkers();
        },

        selectAllCategories() {
            this.activeCategories = config.categories.map((c) => c.value);
            this.renderMarkers();
        },

        clearAllCategories() {
            this.activeCategories = [];
            this.renderMarkers();
        },

        isFound(id) {
            return this.foundIds.includes(Number(id));
        },

        toggleFound(id) {
            const numericId = Number(id);
            if (this.isFound(numericId)) {
                this.foundIds = this.foundIds.filter((i) => i !== numericId);
            } else {
                this.foundIds = [...this.foundIds, numericId];
            }
            saveFoundIds(this.foundIds);
            this.renderMarkers();
        },

        get filteredMarkers() {
            const q = this.search.trim().toLowerCase();
            return this.markers.filter((m) => {
                if (!this.activeCategories.includes(m.category)) return false;
                if (this.hideFound && this.isFound(m.id)) return false;
                if (q !== '') {
                    const hay = `${m.title} ${m.description} ${m.region || ''} ${m.category_label}`.toLowerCase();
                    if (!hay.includes(q)) return false;
                }
                return true;
            });
        },

        get foundPercentage() {
            if (this.markers.length === 0) return 0;
            const validFound = this.markers.filter((m) => this.isFound(m.id)).length;
            return Math.round((validFound / this.markers.length) * 100);
        },

        focusMarker(marker) {
            if (!this.map) return;
            this.map.setView([marker.lat, marker.lng], 0.75, { animate: true });
            const pin = this.leafletMarkers[marker.id];
            if (pin) pin.openPopup();
        },

        renderMarkers() {
            if (!this.layerGroup) return;
            this.layerGroup.clearLayers();
            this.leafletMarkers = {};

            for (const marker of this.filteredMarkers) {
                const found = this.isFound(marker.id);
                const pin = L.marker([marker.lat, marker.lng], {
                    icon: createPinIcon(marker.code, found),
                    title: marker.title,
                });

                pin.bindPopup(() => buildPopupNode(marker, this.isFound(marker.id), (id) => this.toggleFound(id)));
                pin.addTo(this.layerGroup);
                this.leafletMarkers[marker.id] = pin;
            }
        },
    };
};
