<x-app-layout
    title="Peta Interaktif Negara Bagian Leonida"
    description="Peta interaktif GTA 6 Leonida dengan filter lokasi misi rahasia, senjata, toko, kendaraan langka, collectibles, dan easter egg beserta checklist lokal."
    :canonical="route('map.index')"
    :json-ld="$jsonLd"
    :full-bleed="true"
>
    @push('head')
        @vite(['resources/js/leonida-map.js'])
    @endpush

    <section
        x-data="leonidaMapApp({
            mapImageUrl: @js(asset('images/leonida-map.webp')),
            markersUrl: @js(route('map.markers')),
            categories: @js($categories)
        })"
        class="relative flex flex-col lg:h-[calc(100vh-4rem)] lg:flex-row"
    >
        {{-- MONOCHROME TACTICAL SIDEBAR DOCK --}}
        <aside class="flex w-full shrink-0 flex-col border-b border-[var(--border)] bg-[var(--ground)] lg:w-96 lg:border-b-0 lg:border-r">
            <div class="border-b border-[var(--hairline)] p-5">
                <p class="koval-label">/peta &bull; State of Leonida</p>
                <h1 class="mt-1 text-xl font-bold tracking-tight text-[var(--ink)]">Peta Interaktif Leonida</h1>

                {{-- Discovery Progress Bar (localStorage) --}}
                <div class="koval-sheet--dashed mt-4 p-3">
                    <div class="flex items-center justify-between font-mono text-xs">
                        <span class="text-[var(--quiet)]">Progres Penemuan Lokal</span>
                        <span class="font-bold text-[var(--ink)] tabular-nums" x-text="foundPercentage + '%'">0%</span>
                    </div>
                    <div class="mt-2 h-2 overflow-hidden border border-[var(--border)] bg-[var(--light)]">
                        <div class="h-full bg-[var(--ink)] transition-all" :style="'width:' + foundPercentage + '%'"></div>
                    </div>
                </div>

                {{-- Search Input --}}
                <div class="mt-3">
                    <label for="map-search" class="sr-only">Cari lokasi di peta Leonida</label>
                    <input
                        id="map-search"
                        type="search"
                        x-model="search"
                        @input="renderMarkers()"
                        placeholder="Cari Vice Beach, Grassrivers, senjata..."
                        class="koval-input !min-h-10"
                    >
                </div>
            </div>

            {{-- Category Toggles --}}
            <div class="border-b border-[var(--hairline)] p-4">
                <div class="flex items-center justify-between font-mono text-xs">
                    <span class="koval-label">Filter Pin</span>
                    <div class="flex gap-3">
                        <button type="button" @click="selectAllCategories()" class="koval-link text-[var(--ink)]">Semua</button>
                        <button type="button" @click="clearAllCategories()" class="text-[var(--quiet)] hover:text-[var(--ink)]">Reset</button>
                    </div>
                </div>

                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ($categories as $cat)
                        <button
                            type="button"
                            @click="toggleCategory('{{ $cat['value'] }}')"
                            :class="activeCategories.includes('{{ $cat['value'] }}') ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--border)] bg-[var(--ground)] text-[var(--quiet)]'"
                            class="inline-flex min-h-9 items-center gap-2 border px-2.5 font-mono text-xs font-medium transition-colors"
                        >
                            <span class="border border-current px-1 text-[10px] font-bold">{{ $cat['code'] }}</span>
                            <span>{{ $cat['label'] }}</span>
                        </button>
                    @endforeach
                </div>

                <label class="mt-3 inline-flex items-center gap-2 font-mono text-xs text-[var(--body)]">
                    <input type="checkbox" x-model="hideFound" @change="renderMarkers()" class="h-4 w-4 border border-[var(--ink)] accent-[#111110]">
                    <span>Sembunyikan titik yang sudah ditemukan</span>
                </label>
            </div>

            {{-- Filtered Marker Quick List --}}
            <div class="max-h-64 flex-1 overflow-y-auto p-3 lg:max-h-none">
                <p class="px-2 pb-2 font-mono text-xs text-[var(--quiet)]">
                    Menampilkan <strong class="text-[var(--ink)]" x-text="filteredMarkers.length">0</strong> titik lokasi
                </p>
                <div class="divide-y divide-[var(--hairline)] border border-[var(--hairline)] bg-[var(--ground)]">
                    <template x-for="m in filteredMarkers" :key="m.id">
                        <button
                            type="button"
                            @click="focusMarker(m)"
                            class="group flex w-full items-start justify-between gap-2.5 p-2.5 text-left transition-colors hover:bg-[var(--light)]"
                        >
                            <div class="flex min-w-0 items-start gap-2.5">
                                <span class="mt-0.5 inline-flex h-5 w-6 shrink-0 items-center justify-center border border-[var(--ink)] bg-[var(--ink)] font-mono text-[10px] font-bold text-[var(--ground)]" x-text="m.code"></span>
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-semibold text-[var(--ink)]" :class="isFound(m.id) ? 'line-through opacity-50' : ''" x-text="m.title"></p>
                                    <p class="font-mono text-[11px] text-[var(--quiet)]" x-text="(m.region ? m.region + ' • ' : '') + m.category_label"></p>
                                </div>
                            </div>
                            <span class="shrink-0 font-mono text-xs text-[var(--ink)]" aria-hidden="true">&#8599;</span>
                        </button>
                    </template>
                </div>
            </div>
        </aside>

        {{-- LEAFLET MAP CANVAS --}}
        <div class="relative h-[62vh] flex-1 bg-[var(--light)] lg:h-full">
            <div x-ref="mapContainer" class="h-full w-full"></div>
            <div x-show="loading" class="absolute inset-0 z-10 flex items-center justify-center bg-[var(--ground)]/85 font-mono text-xs uppercase tracking-wider text-[var(--ink)]">
                Memuat peta dan koordinat Leonida...
            </div>
        </div>
    </section>
</x-app-layout>
