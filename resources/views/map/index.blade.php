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
        {{-- TACTICAL SIDEBAR DOCK --}}
        <aside class="flex w-full shrink-0 flex-col border-b border-[var(--color-border-subtle)] bg-[#0b0e1c] lg:w-96 lg:border-b-0 lg:border-r">
            <div class="border-b border-[var(--color-border-subtle)] p-5">
                <p class="font-[family-name:var(--font-hud)] text-[11px] font-semibold tracking-wider text-[var(--color-cyan)] uppercase">
                    Tactical Atlas • State of Leonida
                </p>
                <h1 class="mt-1 text-xl font-bold text-white">Peta Interaktif Leonida</h1>

                {{-- Discovery Progress Bar (localStorage) --}}
                <div class="mt-4 rounded-xl border border-[var(--color-border-subtle)] bg-[var(--color-surface)] p-3">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-[var(--color-ink-secondary)]">Progres Penemuan Lokal</span>
                        <span class="font-[family-name:var(--font-hud)] font-bold text-emerald-300 tabular-nums" x-text="foundPercentage + '%'">0%</span>
                    </div>
                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-[var(--color-canvas)]">
                        <div class="h-full rounded-full bg-gradient-to-r from-[var(--color-cyan)] to-emerald-400 transition-all" :style="'width:' + foundPercentage + '%'"></div>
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
                        class="min-h-10 w-full rounded-lg border border-[var(--color-border-subtle)] bg-[var(--color-canvas)] px-3 text-sm text-white placeholder-[var(--color-ink-muted)]"
                    >
                </div>
            </div>

            {{-- Category Toggles --}}
            <div class="border-b border-[var(--color-border-subtle)] p-4">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-[family-name:var(--font-hud)] font-semibold text-[var(--color-ink-muted)] uppercase">Filter Pin</span>
                    <div class="flex gap-2">
                        <button type="button" @click="selectAllCategories()" class="text-[var(--color-cyan)] hover:underline">Semua</button>
                        <button type="button" @click="clearAllCategories()" class="text-[var(--color-ink-muted)] hover:text-white">Reset</button>
                    </div>
                </div>

                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ($categories as $cat)
                        <button
                            type="button"
                            @click="toggleCategory('{{ $cat['value'] }}')"
                            :class="activeCategories.includes('{{ $cat['value'] }}') ? 'border-white/30 bg-[var(--color-surface-elevated)] text-white' : 'border-[var(--color-border-subtle)] bg-transparent text-[var(--color-ink-muted)] opacity-60'"
                            class="inline-flex min-h-9 items-center gap-2 rounded-lg border px-2.5 text-xs font-medium transition"
                        >
                            <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $cat['color'] }}"></span>
                            <span>{{ $cat['label'] }}</span>
                        </button>
                    @endforeach
                </div>

                <label class="mt-3 inline-flex items-center gap-2 text-xs text-[var(--color-ink-secondary)]">
                    <input type="checkbox" x-model="hideFound" @change="renderMarkers()" class="h-4 w-4 rounded border-[var(--color-border-subtle)] bg-[var(--color-canvas)]">
                    <span>Sembunyikan titik yang sudah ditemukan</span>
                </label>
            </div>

            {{-- Filtered Marker Quick List --}}
            <div class="max-h-64 flex-1 overflow-y-auto p-3 lg:max-h-none">
                <p class="px-2 pb-2 text-xs text-[var(--color-ink-muted)]">
                    Menampilkan <strong class="text-white" x-text="filteredMarkers.length">0</strong> titik lokasi
                </p>
                <div class="space-y-1.5">
                    <template x-for="m in filteredMarkers" :key="m.id">
                        <button
                            type="button"
                            @click="focusMarker(m)"
                            class="flex w-full items-start gap-2.5 rounded-lg border border-transparent bg-[var(--color-surface)]/70 p-2.5 text-left transition hover:border-[var(--color-cyan)]/50 hover:bg-[var(--color-surface-elevated)]"
                        >
                            <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full" :style="'background-color:' + m.color"></span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-semibold text-white" :class="isFound(m.id) ? 'line-through opacity-60' : ''" x-text="m.title"></p>
                                <p class="text-[11px] text-[var(--color-ink-muted)]" x-text="(m.region ? m.region + ' • ' : '') + m.category_label"></p>
                            </div>
                        </button>
                    </template>
                </div>
            </div>
        </aside>

        {{-- LEAFLET MAP CANVAS --}}
        <div class="relative h-[62vh] flex-1 bg-[#071120] lg:h-full">
            <div x-ref="mapContainer" class="h-full w-full"></div>
            <div x-show="loading" class="absolute inset-0 z-10 flex items-center justify-center bg-[#071120]/80 text-sm text-[var(--color-cyan)]">
                Memuat peta dan koordinat Leonida...
            </div>
        </div>
    </section>
</x-app-layout>
