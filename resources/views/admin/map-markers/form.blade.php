<x-admin-layout :title="$marker ? 'Edit Pin Peta Leonida' : 'Tambah Pin Peta Leonida'">
    @push('head')
        @vite(['resources/js/leonida-map.js'])
    @endpush

    @php
        $meta = $marker?->metadata_json ?? [];
    @endphp

    <form
        method="POST"
        action="{{ $marker ? route('admin.map-markers.update', $marker) : route('admin.map-markers.store') }}"
        enctype="multipart/form-data"
        x-data="{
            lat: {{ (float) old('lat_coord', $marker?->lat_coord ?? 700) }},
            lng: {{ (float) old('lng_coord', $marker?->lng_coord ?? 1000) }},
            init() {
                const waitL = () => {
                    if (!window.L) { setTimeout(waitL, 50); return; }
                    const bounds = [[0, 0], [1400, 2000]];
                    const map = window.L.map(this.$refs.pickerMap, { crs: window.L.CRS.Simple, minZoom: -2, maxZoom: 1, attributionControl: false });
                    window.L.imageOverlay(@js(asset('images/leonida-map.webp')), bounds).addTo(map);
                    map.fitBounds(bounds);
                    const pinIcon = window.L.divIcon({
                        className: 'leonida-pin-wrap',
                        html: '<div style=&quot;width:24px;height:24px;background:#111110;color:#ffffff;border:2px solid #ffffff;box-shadow:2px 2px 0 #111110;display:flex;align-items:center;justify-content:center;font-family:IBM Plex Mono,monospace;font-size:10px;font-weight:700;&quot;>+</div>',
                        iconSize: [24, 24],
                        iconAnchor: [12, 12]
                    });
                    const pin = window.L.marker([this.lat, this.lng], { icon: pinIcon }).addTo(map);
                    map.on('click', (e) => {
                        this.lat = Math.max(0, Math.min(1400, Number(e.latlng.lat.toFixed(2))));
                        this.lng = Math.max(0, Math.min(2000, Number(e.latlng.lng.toFixed(2))));
                        pin.setLatLng([this.lat, this.lng]);
                    });
                };
                waitL();
            }
        }"
        class="koval-sheet mx-auto max-w-4xl space-y-5 p-6"
    >
        @csrf
        @if ($marker) @method('PUT') @endif

        <div>
            <p class="koval-label mb-2">Klik pada peta Leonida untuk memilih koordinat Y (Lat) &amp; X (Lng) secara visual:</p>
            <div x-ref="pickerMap" class="h-72 w-full overflow-hidden border border-[var(--border)] bg-[var(--light)]"></div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label for="category" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Kategori Pin</label>
                <select id="category" name="category" required class="koval-input mt-1">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->value }}" @selected(old('category', $marker?->category?->value) === $cat->value)>{{ $cat->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="lat_coord" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Koordinat Y (0–1400)</label>
                <input id="lat_coord" type="number" step="0.01" name="lat_coord" x-model="lat" required class="koval-input mt-1 font-mono">
            </div>
            <div>
                <label for="lng_coord" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Koordinat X (0–2000)</label>
                <input id="lng_coord" type="number" step="0.01" name="lng_coord" x-model="lng" required class="koval-input mt-1 font-mono">
            </div>
        </div>

        <div>
            <label for="title" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Nama Lokasi</label>
            <input id="title" type="text" name="title" value="{{ old('title', $marker?->title) }}" required class="koval-input mt-1">
            @error('title') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description" class="block font-mono text-xs font-medium text-[var(--ink)] uppercase">Deskripsi Popup</label>
            <textarea id="description" name="description" rows="3" required class="koval-input mt-1">{{ old('description', $marker?->description) }}</textarea>
            @error('description') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label for="region" class="block font-mono text-[11px] text-[var(--quiet)] uppercase">Wilayah (mis. Vice Beach)</label>
                <input id="region" type="text" name="region" value="{{ old('region', $meta['region'] ?? '') }}" class="koval-input mt-1 !min-h-10">
            </div>
            <div>
                <label for="reward" class="block font-mono text-[11px] text-[var(--quiet)] uppercase">Hadiah / Item (opsional)</label>
                <input id="reward" type="text" name="reward" value="{{ old('reward', $meta['reward'] ?? '') }}" class="koval-input mt-1 !min-h-10">
            </div>
            <div>
                <label for="unlock_requirement" class="block font-mono text-[11px] text-[var(--quiet)] uppercase">Syarat Buka (opsional)</label>
                <input id="unlock_requirement" type="text" name="unlock_requirement" value="{{ old('unlock_requirement', $meta['unlock_requirement'] ?? '') }}" class="koval-input mt-1 !min-h-10">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="related_article_section" class="block font-mono text-[11px] text-[var(--quiet)] uppercase">Seksi Artikel Panduan Terkait (opsional)</label>
                <select id="related_article_section" name="related_article_section" class="koval-input mt-1 !min-h-10">
                    <option value="">-- Tidak Ada --</option>
                    @foreach (['berita', 'lore', 'guides', 'cheats'] as $sec)
                        <option value="{{ $sec }}" @selected(old('related_article_section', $meta['related_article_section'] ?? '') === $sec)>{{ $sec }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="related_article_slug" class="block font-mono text-[11px] text-[var(--quiet)] uppercase">Slug Artikel Terkait (opsional)</label>
                <input id="related_article_slug" type="text" name="related_article_slug" value="{{ old('related_article_slug', $meta['related_article_slug'] ?? '') }}" class="koval-input mt-1 !min-h-10">
                @error('related_article_slug') <p class="mt-1 font-mono text-xs font-semibold text-[var(--ink)]">{{ $message }}</p> @enderror
            </div>
        </div>

        <label class="inline-flex items-center gap-2 font-mono text-xs text-[var(--ink)]">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $marker?->is_active ?? true)) class="h-4 w-4 border border-[var(--ink)] accent-[#111110]">
            <span>Tampilkan pin pada peta publik</span>
        </label>

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.map-markers.index') }}" class="cut-button cut-button--ghost !min-h-10 !text-xs">Batal</a>
            <button type="submit" class="cut-button !min-h-10 !text-xs">Simpan Pin &#8599;</button>
        </div>
    </form>
</x-admin-layout>
