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
        // Ignore storage quota errors in private mode
    }
}

function createPinIcon(color, isFound) {
    const opacity = isFound ? 0.45 : 1;
    const ring = isFound ? '#10b981' : '#ffffff';
    return L.divIcon({
        className: 'leonida-pin-wrapper',
        html: `<span style="display:flex;align-items:center;justify-content:center;width:26px;height:26px;border-radius:9999px;background:${color};border:2px solid ${ring};box-shadow:0 0 12px ${color}88;opacity:${opacity};transition:transform .15s ease;">
            <span style="width:8px;height:8px;border-radius:9999px;background:#090a14;"></span>
        </span>`,
        iconSize: [26, 26],
        iconAnchor: [13, 13],
        popupAnchor: [0, -14],
    });
}

function buildPopupNode(marker, isFound, onToggleFound) {
    const root = document.createElement('div');
    root.className = 'min-w-[230px] max-w-[280px] space-y-2 p-1 text-slate-100';

    const header = document.createElement('div');
    header.className = 'flex items-center justify-between gap-2';

    const catBadge = document.createElement('span');
    catBadge.className = 'rounded px-2 py-0.5 text-[11px] font-semibold text-slate-950';
    catBadge.style.backgroundColor = marker.color;
    catBadge.textContent = marker.category_label;
    header.appendChild(catBadge);

    if (marker.region) {
        const region = document.createElement('span');
        region.className = 'text-[11px] text-slate-400';
        region.textContent = marker.region;
        header.appendChild(region);
    }
    root.appendChild(header);

    const title = document.createElement('h3');
    title.className = 'text-sm font-bold text-white';
    title.textContent = marker.title;
    root.appendChild(title);

    if (marker.image_url) {
        const img = document.createElement('img');
        img.src = marker.image_url;
        img.alt = marker.title;
        img.className = 'aspect-video w-full rounded-lg border border-slate-700 object-cover';
        root.appendChild(img);
    }

    const desc = document.createElement('p');
    desc.className = 'text-xs leading-relaxed text-slate-300';
    desc.textContent = marker.description;
    root.appendChild(desc);

    if (marker.reward) {
        const reward = document.createElement('p');
        reward.className = 'text-xs font-medium text-amber-300';
        reward.textContent = `Hadiah: ${marker.reward}`;
        root.appendChild(reward);
    }

    if (marker.unlock_requirement) {
        const req = document.createElement('p');
        req.className = 'text-[11px] text-slate-400';
        req.textContent = `Syarat: ${marker.unlock_requirement}`;
        root.appendChild(req);
    }

    const actions = document.createElement('div');
    actions.className = 'flex flex-wrap items-center gap-2 pt-2 border-t border-slate-700/80';

    const foundBtn = document.createElement('button');
    foundBtn.type = 'button';
    foundBtn.className = isFound
        ? 'rounded-md bg-emerald-500/20 border border-emerald-400/50 px-2.5 py-1 text-xs font-semibold text-emerald-300'
        : 'rounded-md bg-slate-800 border border-slate-600 px-2.5 py-1 text-xs font-semibold text-slate-200 hover:border-cyan-400';
    foundBtn.textContent = isFound ? '✓ Sudah Ditemukan' : 'Tandai Ditemukan';
    foundBtn.addEventListener('click', () => onToggleFound(marker.id));
    actions.appendChild(foundBtn);

    if (marker.related_article_url) {
        const link = document.createElement('a');
        link.href = marker.related_article_url;
        link.className = 'rounded-md bg-cyan-400 px-2.5 py-1 text-xs font-bold text-slate-950';
        link.textContent = 'Baca Panduan →';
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
                    icon: createPinIcon(marker.color, found),
                    title: marker.title,
                });

                pin.bindPopup(() => buildPopupNode(marker, this.isFound(marker.id), (id) => this.toggleFound(id)));
                pin.addTo(this.layerGroup);
                this.leafletMarkers[marker.id] = pin;
            }
        },
    };
};
