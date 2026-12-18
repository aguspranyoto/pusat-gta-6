<x-app-layout
    title="Peta Interaktif Negara Bagian Leonida"
    description="Peta interaktif GTA 6 Leonida penuh warna dengan 50+ pin lokasi klikabel, pencarian instan, filter kategori, batas wilayah, tautan deep-link koordinat, dan checklist progres lokal."
    :canonical="route('map.index')"
    :json-ld="$jsonLd"
    :full-bleed="true"
    :viewport-lock="true"
    :hide-footer="true"
>
    @push('head')
        @vite(['resources/js/leonida-map.js'])
    @endpush

    <section
        x-data="leonidaMapApp(@js($mapConfig))"
        :class="activeLayerCssClass"
        class="leonida-map-app relative isolate h-full w-full overflow-hidden bg-[#15b3cd]"
    >
        {{-- Single semantic H1 for SEO & screen readers without consuming map viewport height --}}
        <h1 class="sr-only">Peta Interaktif Negara Bagian Leonida — GTA 6 Indonesia</h1>

        {{-- FULL-VIEWPORT LEAFLET ATLAS CANVAS --}}
        <div
            x-ref="mapContainer"
            role="region"
            aria-label="Kanvas Peta Interaktif Negara Bagian Leonida"
            class="h-full w-full"
        ></div>

        {{-- LOADING OVERLAY --}}
        <div
            x-show="loading"
            class="pointer-events-none absolute inset-0 z-[500] flex items-center justify-center bg-[#0f172a]/70 backdrop-blur-xs"
        >
            <span class="map-pill border border-white/20 bg-[#121722]/95 px-4 py-2 font-mono text-xs uppercase tracking-wider text-white">
                Memuat peta &amp; koordinat Leonida...
            </span>
        </div>

        {{-- ERROR BANNER --}}
        <div
            x-show="loadError"
            x-cloak
            role="alert"
            class="map-pill absolute left-1/2 top-20 z-[650] -translate-x-1/2 border border-red-400/50 bg-[#121722]/95 px-4 py-2 text-xs text-white shadow-xl"
            x-text="loadError"
        ></div>

        {{-- LIVE TOAST --}}
        <div
            x-show="toastMessage"
            x-cloak
            x-transition.opacity.duration.150ms
            role="status"
            aria-live="polite"
            class="map-pill pointer-events-none absolute bottom-16 left-1/2 z-[700] -translate-x-1/2 border border-white/20 bg-[#101520]/95 px-4 py-2 text-xs font-medium text-white shadow-2xl"
            x-text="toastMessage"
        ></div>

        {{-- =================================================================
             TOP FLOATING PILL BAR (GOLD PRIMARY CTA + DARK QUICK-FILTER PILLS)
             ================================================================= --}}
        <div class="pointer-events-none absolute inset-x-3 top-3 z-[550] flex items-center gap-2">
            <div class="leonida-no-scrollbar pointer-events-auto flex items-center gap-2 overflow-x-auto pb-1">
                {{-- Primary Gold-Bordered Drawer Trigger (like reference top-left gold pill) --}}
                <button
                    type="button"
                    @click="toggleDrawer()"
                    :aria-expanded="drawerOpen"
                    class="map-pill inline-flex min-h-10 shrink-0 items-center gap-2 border-2 border-[#f5b942] bg-[#121722]/92 px-4 text-xs font-semibold text-white shadow-lg backdrop-blur-md transition-colors hover:bg-[#1a2234] sm:text-sm"
                >
                    <svg class="h-3.5 w-3.5 text-[#f5b942]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 2l2.1 6.4L20.5 10.5l-6.4 2.1L12 19l-2.1-6.4-6.4-2.1 6.4-2.1L12 2z" />
                    </svg>
                    <span>Jelajah Leonida</span>
                    <span class="map-pill bg-white/15 px-1.5 py-0.5 font-mono text-[10px] tabular-nums text-white/95" x-text="filteredMarkers.length">{{ $totalMarkers }}</span>
                </button>

                {{-- Quick Filter Pills --}}
                @foreach ($quickFilters as $qf)
                    <button
                        type="button"
                        @click="applyQuickFilter('{{ $qf['id'] }}')"
                        :aria-pressed="activeQuickFilter === '{{ $qf['id'] }}'"
                        :class="activeQuickFilter === '{{ $qf['id'] }}'
                            ? 'border-white/90 bg-white text-[#0f172a] font-semibold'
                            : 'border-white/15 bg-[#121722]/90 text-white/95 hover:border-white/40 hover:bg-[#1a2234]'"
                        class="map-pill inline-flex min-h-10 shrink-0 items-center border px-4 text-xs font-medium shadow-lg backdrop-blur-md transition-colors sm:text-sm"
                    >
                        {{ $qf['label'] }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- =================================================================
             TOP-LEFT CIRCULAR LAYERS BUTTON + POPOVER (MATCHING REFERENCE)
             ================================================================= --}}
        <div class="pointer-events-none absolute left-3 top-[64px] z-[560] flex flex-col items-start gap-2">
            <div class="pointer-events-auto relative">
                <button
                    type="button"
                    @click="layersPopoverOpen = !layersPopoverOpen"
                    :aria-expanded="layersPopoverOpen"
                    aria-label="Pengaturan lapisan peta"
                    title="Layer & Opsi Peta"
                    :class="layersPopoverOpen ? 'border-[#f5b942] bg-[#1a2234]' : 'border-white/15 bg-[#121722]/90 hover:border-white/40'"
                    class="map-pill flex h-11 w-11 items-center justify-center border text-white shadow-xl backdrop-blur-md transition-colors"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polygon points="12 2 2 7 12 12 22 7 12 2" />
                        <polyline points="2 12 12 17 22 12" />
                        <polyline points="2 17 12 22 22 17" />
                    </svg>
                </button>

                {{-- Floating Dark Layers Popover --}}
                <div
                    x-show="layersPopoverOpen"
                    x-cloak
                    @click.outside="layersPopoverOpen = false"
                    class="map-card absolute left-0 top-13 w-72 border border-white/15 bg-[#111622]/95 p-4 text-white shadow-2xl backdrop-blur-md"
                >
                    <div class="flex items-center justify-between">
                        <p class="font-mono text-[10px] font-semibold uppercase tracking-wider text-white/60">Lapisan Peta</p>
                        <button type="button" @click="layersPopoverOpen = false" aria-label="Tutup menu layer" class="text-xs text-white/60 hover:text-white">&times;</button>
                    </div>

                    <div class="mt-2.5 grid grid-cols-3 gap-1.5">
                        @foreach ($layers as $layer)
                            <button
                                type="button"
                                @click="setLayer('{{ $layer['id'] }}')"
                                :class="activeLayer === '{{ $layer['id'] }}'
                                    ? 'border-[#f5b942] bg-[#f5b942] text-[#0f172a] font-semibold'
                                    : 'border-white/15 bg-white/5 text-white/85 hover:border-white/35'"
                                class="map-btn-sm min-h-9 border px-2 text-xs transition-colors"
                            >
                                {{ $layer['short_label'] }}
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-3.5 space-y-2.5 border-t border-white/10 pt-3 text-xs">
                        <label class="flex cursor-pointer items-center justify-between text-white/90">
                            <span>Batas Wilayah Leonida</span>
                            <input type="checkbox" :checked="showZones" @change="toggleZones()" class="h-4 w-4 accent-[#f5b942]">
                        </label>
                        <label class="flex cursor-pointer items-center justify-between text-white/90">
                            <span>Label Nama Wilayah</span>
                            <input type="checkbox" :checked="showZoneLabels" @change="toggleZoneLabels()" class="h-4 w-4 accent-[#f5b942]">
                        </label>
                        <label class="flex cursor-pointer items-center justify-between text-white/90">
                            <span>Grid Koordinat X/Y</span>
                            <input type="checkbox" :checked="showGrid" @change="toggleGrid()" class="h-4 w-4 accent-[#f5b942]">
                        </label>
                        <label class="flex cursor-pointer items-center justify-between text-white/90">
                            <span>Sembunyikan Ditemukan</span>
                            <input type="checkbox" :checked="hideFound" @change="toggleHideFound()" class="h-4 w-4 accent-[#f5b942]">
                        </label>
                    </div>

                    <p class="mt-3 border-t border-white/10 pt-2.5 font-mono text-[10px] text-white/50">
                        Aset: <span class="uppercase text-white/80" x-text="tileMode === 'tiles' ? 'XYZ Tile Pyramid' : 'Atlas WebP 2K'"></span>
                    </p>
                </div>
            </div>
        </div>

        {{-- =================================================================
             CENTER-TOP FLOATING LOCAL PROGRESS / DEVICE NOTICE PILL
             ================================================================= --}}
        <div
            x-show="showDeviceNotice && !drawerOpen"
            x-cloak
            class="pointer-events-none absolute left-1/2 top-[66px] z-[540] hidden -translate-x-1/2 md:flex"
        >
            <div class="map-pill pointer-events-auto flex items-center gap-2.5 border border-white/15 bg-[#121722]/85 px-4 py-1.5 text-xs text-white/90 shadow-xl backdrop-blur-md">
                <span>Tersimpan di perangkat ini</span>
                <span class="text-white/35">&middot;</span>
                <button
                    type="button"
                    @click="openDrawer('progress')"
                    class="font-semibold text-[#f5b942] underline-offset-2 hover:underline tabular-nums"
                >
                    <span x-text="foundCount">0</span>/<span x-text="markers.length || {{ $totalMarkers }}">{{ $totalMarkers }}</span> ditemukan (<span x-text="foundPercentage + '%'">0%</span>)
                </button>
                <template x-if="activeRegionSlug !== ''">
                    <span class="flex items-center gap-1.5 border-l border-white/15 pl-2.5">
                        <span class="text-white" x-text="selectedRegion?.name || activeRegionSlug"></span>
                        <button type="button" @click="clearRegionFilter()" class="text-white/60 hover:text-white">&times;</button>
                    </span>
                </template>
                <button type="button" @click="showDeviceNotice = false" aria-label="Tutup pemberitahuan" class="ml-1 text-white/50 hover:text-white">&times;</button>
            </div>
        </div>

        {{-- =================================================================
             COLLAPSIBLE DARK GLASS EXPLORER / FILTER / PROGRESS DRAWER
             ================================================================= --}}
        <aside
            x-show="drawerOpen"
            x-cloak
            x-transition.opacity.duration.150ms
            aria-label="Panel jelajah dan filter peta Leonida"
            class="map-card absolute bottom-3 left-3 top-[64px] z-[580] flex w-[calc(100vw-1.5rem)] max-w-[360px] flex-col border border-white/15 bg-[#101520]/95 text-white shadow-2xl backdrop-blur-md"
        >
            {{-- Search Header --}}
            <div class="border-b border-white/10 p-3.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-mono text-[11px] font-semibold uppercase tracking-wider text-[#f5b942]">
                        Atlas Leonida
                    </span>
                    <button
                        type="button"
                        @click="drawerOpen = false"
                        aria-label="Tutup panel peta"
                        class="map-btn-sm inline-flex h-7 items-center border border-white/15 px-2.5 text-xs text-white/80 hover:border-white/40 hover:text-white"
                    >
                        Tutup &times;
                    </button>
                </div>

                <div class="relative mt-2.5">
                    <label for="leonida-map-search" class="sr-only">Cari lokasi, wilayah, senjata, atau hadiah</label>
                    <input
                        id="leonida-map-search"
                        x-ref="drawerSearch"
                        type="search"
                        x-model="search"
                        @input="handleSearchInput()"
                        placeholder="Cari Vice Beach, bandara, senjata... (/)"
                        class="map-btn-sm block min-h-10 w-full border border-white/15 bg-white/8 px-3 pr-8 text-xs text-white placeholder:text-white/45 focus:border-[#f5b942] focus:outline-none"
                    >
                    <button
                        x-show="search !== ''"
                        x-cloak
                        type="button"
                        @click="clearSearch()"
                        aria-label="Hapus pencarian"
                        class="absolute right-2 top-1/2 -translate-y-1/2 px-1.5 py-0.5 text-sm text-white/60 hover:text-white"
                    >
                        &times;
                    </button>
                </div>

                <div x-show="activeRegionSlug !== ''" x-cloak class="map-btn-sm mt-2 flex items-center justify-between border border-[#f5b942]/50 bg-[#f5b942]/12 px-2.5 py-1.5 text-xs">
                    <span class="truncate text-[#f5b942]">
                        Wilayah: <strong x-text="selectedRegion?.name || activeRegionSlug"></strong>
                    </span>
                    <button type="button" @click="clearRegionFilter()" class="ml-2 shrink-0 text-white/80 underline hover:text-white">Reset</button>
                </div>

                {{-- Tabs --}}
                <div role="tablist" aria-label="Tab panel peta" class="map-btn-sm mt-3 grid grid-cols-3 gap-1 bg-white/8 p-1 text-xs">
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="activeTab === 'filter'"
                        @click="activeTab = 'filter'"
                        :class="activeTab === 'filter' ? 'bg-white text-[#0f172a] font-semibold' : 'text-white/75 hover:text-white'"
                        class="map-btn-sm min-h-8 transition-colors"
                    >
                        Filter
                    </button>
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="activeTab === 'list'"
                        @click="activeTab = 'list'"
                        :class="activeTab === 'list' ? 'bg-white text-[#0f172a] font-semibold' : 'text-white/75 hover:text-white'"
                        class="map-btn-sm min-h-8 tabular-nums transition-colors"
                    >
                        Daftar (<span x-text="filteredMarkers.length">0</span>)
                    </button>
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="activeTab === 'progress'"
                        @click="activeTab = 'progress'"
                        :class="activeTab === 'progress' ? 'bg-white text-[#0f172a] font-semibold' : 'text-white/75 hover:text-white'"
                        class="map-btn-sm min-h-8 tabular-nums transition-colors"
                    >
                        <span x-text="foundPercentage + '%'">0%</span>
                    </button>
                </div>
            </div>

            {{-- TAB 1: CATEGORIES & REGIONS --}}
            <div x-show="activeTab === 'filter'" class="min-h-0 flex-1 space-y-4 overflow-y-auto p-3.5">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-white/60">
                        Tampil <strong class="text-white tabular-nums" x-text="filteredMarkers.length">0</strong>/<span class="tabular-nums" x-text="markers.length">0</span> pin
                    </span>
                    <div class="flex gap-3">
                        <button type="button" @click="selectAllCategories()" class="text-[#f5b942] hover:underline">Semua</button>
                        <button type="button" @click="clearAllCategories()" class="text-white/60 hover:text-white">Kosongkan</button>
                    </div>
                </div>

                @foreach ($groupedCategories as $group)
                    <div class="space-y-1.5">
                        <p class="font-mono text-[10px] font-semibold uppercase tracking-wider text-white/50">{{ $group['label'] }}</p>
                        <div class="space-y-1">
                            @foreach ($group['items'] as $cat)
                                <button
                                    type="button"
                                    @click="toggleCategory('{{ $cat['value'] }}')"
                                    :aria-pressed="activeCategories.includes('{{ $cat['value'] }}')"
                                    :class="activeCategories.includes('{{ $cat['value'] }}')
                                        ? 'border-white/25 bg-white/14 text-white'
                                        : 'border-white/8 bg-white/3 text-white/50 hover:border-white/20'"
                                    class="map-btn-sm flex min-h-9 w-full items-center justify-between gap-2 border px-2.5 py-1.5 text-left text-xs transition-colors"
                                >
                                    <span class="flex min-w-0 items-center gap-2.5">
                                        <span
                                            class="map-pill inline-block h-3 w-3 shrink-0 border border-[#0f172a]"
                                            :style="'background:' + pinColorFor('{{ $cat['value'] }}')"
                                        ></span>
                                        <span class="truncate font-medium">{{ $cat['label'] }}</span>
                                    </span>
                                    <span class="shrink-0 font-mono text-[11px] tabular-nums opacity-80">
                                        <span x-text="categoryFoundCount('{{ $cat['value'] }}')">0</span>/<span x-text="categoryTotalCount('{{ $cat['value'] }}')">{{ $cat['count'] }}</span>
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="border-t border-white/10 pt-3">
                    <label class="flex cursor-pointer items-center gap-2.5 text-xs text-white/85">
                        <input type="checkbox" :checked="hideFound" @change="toggleHideFound()" class="h-4 w-4 accent-[#f5b942]">
                        <span>Sembunyikan titik sudah ditemukan</span>
                    </label>
                </div>

                <div class="border-t border-white/10 pt-3">
                    <p class="font-mono text-[10px] font-semibold uppercase tracking-wider text-white/50">Lompat ke Wilayah</p>
                    <div class="mt-2 flex flex-wrap gap-1.5">
                        @foreach ($regions as $reg)
                            <button
                                type="button"
                                @click="focusRegion(regions.find(r => r.slug === '{{ $reg['slug'] }}'), { toggle: true })"
                                :class="activeRegionSlug === '{{ $reg['slug'] }}'
                                    ? 'border-[#f5b942] bg-[#f5b942] text-[#0f172a] font-semibold'
                                    : 'border-white/15 bg-white/6 text-white/85 hover:border-white/40'"
                                class="map-pill border px-2.5 py-1 text-[11px] transition-colors"
                            >
                                {{ $reg['name'] }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- TAB 2: CLICKABLE MARKER LIST --}}
            <div x-show="activeTab === 'list'" x-cloak class="min-h-0 flex-1 space-y-2.5 overflow-y-auto p-3">
                <template x-if="matchingRegions.length > 0">
                    <div class="space-y-1">
                        <p class="px-1 font-mono text-[10px] uppercase tracking-wider text-white/50">Wilayah Cocok</p>
                        <template x-for="reg in matchingRegions" :key="reg.slug">
                            <button
                                type="button"
                                @click="focusRegion(reg)"
                                class="map-btn-sm flex w-full items-center justify-between border border-[#f5b942]/35 bg-[#f5b942]/10 px-3 py-2 text-left text-xs text-white hover:bg-[#f5b942]/20"
                            >
                                <span x-text="reg.name"></span>
                                <span class="font-mono text-[10px] text-[#f5b942]">Lompat &#8599;</span>
                            </button>
                        </template>
                    </div>
                </template>

                <div x-show="filteredMarkers.length === 0" class="map-btn-sm border border-dashed border-white/15 p-4 text-center text-xs text-white/55">
                    Tidak ada titik lokasi yang cocok.
                </div>

                <div x-show="filteredMarkers.length > 0" class="space-y-1">
                    <template x-for="m in filteredMarkers" :key="m.id">
                        <button
                            type="button"
                            @click="selectMarker(m)"
                            :class="selectedMarker && selectedMarker.id === m.id ? 'border-[#f5b942] bg-white/14' : 'border-white/8 bg-white/4 hover:border-white/25 hover:bg-white/10'"
                            class="map-btn-sm flex w-full items-center justify-between gap-2.5 border p-2.5 text-left transition-colors"
                        >
                            <div class="flex min-w-0 items-center gap-2.5">
                                <span
                                    class="map-pill inline-flex h-3 w-3 shrink-0 border border-[#0f172a]"
                                    :style="'background:' + (isFound(m.id) ? '#22c55e' : pinColorFor(m))"
                                ></span>
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-semibold text-white" :class="isFound(m.id) ? 'line-through opacity-55' : ''" x-text="m.title"></p>
                                    <p class="truncate font-mono text-[10px] text-white/55" x-text="(m.region ? m.region + ' · ' : '') + m.category_label"></p>
                                </div>
                            </div>
                            <span class="shrink-0 font-mono text-xs text-white/60" aria-hidden="true">&#8599;</span>
                        </button>
                    </template>
                </div>
            </div>

            {{-- TAB 3: PROGRESS TRACKER --}}
            <div x-show="activeTab === 'progress'" x-cloak class="min-h-0 flex-1 space-y-4 overflow-y-auto p-3.5">
                <div class="map-btn-sm border border-white/12 bg-white/6 p-3.5">
                    <div class="flex items-baseline justify-between">
                        <span class="text-xs text-white/65">Progres Eksplorasi</span>
                        <span class="font-mono text-xl font-bold text-[#f5b942] tabular-nums" x-text="foundPercentage + '%'">0%</span>
                    </div>
                    <div class="map-pill mt-2 h-2 overflow-hidden bg-white/12">
                        <div class="map-pill h-full bg-[#22c55e] transition-all duration-200" :style="'width:' + foundPercentage + '%'"></div>
                    </div>
                    <p class="mt-2 font-mono text-[11px] text-white/65 tabular-nums">
                        <strong class="text-white" x-text="foundCount">0</strong> dari <strong class="text-white" x-text="markers.length">0</strong> lokasi ditemukan.
                    </p>
                </div>

                <div class="space-y-2.5">
                    @foreach ($categories as $cat)
                        <div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-white/90">{{ $cat['label'] }}</span>
                                <span class="font-mono text-[11px] text-white/60 tabular-nums">
                                    <span x-text="categoryFoundCount('{{ $cat['value'] }}')">0</span>/<span x-text="categoryTotalCount('{{ $cat['value'] }}')">{{ $cat['count'] }}</span>
                                </span>
                            </div>
                            <div class="map-pill mt-1 h-1.5 overflow-hidden bg-white/10">
                                <div
                                    class="map-pill h-full transition-all"
                                    :style="'background:' + pinColorFor('{{ $cat['value'] }}') + ';width:' + (categoryTotalCount('{{ $cat['value'] }}') ? Math.round((categoryFoundCount('{{ $cat['value'] }}') / categoryTotalCount('{{ $cat['value'] }}')) * 100) : 0) + '%'"
                                ></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-white/10 pt-3">
                    <button
                        type="button"
                        @click="resetAllFound()"
                        @click.outside="confirmResetFound = false"
                        :class="confirmResetFound ? 'border-red-400 bg-red-500 text-white' : 'border-white/15 bg-white/6 text-white/80 hover:border-white/35'"
                        class="map-btn-sm min-h-9 w-full border px-3 text-xs font-medium transition-colors"
                        x-text="confirmResetFound ? 'Klik lagi untuk konfirmasi reset' : 'Reset seluruh checklist lokal'"
                    ></button>
                </div>
            </div>
        </aside>

        {{-- =================================================================
             CLICKABLE PIN DETAIL CARD (FLOATING CARD ON DESKTOP / BOTTOM SHEET ON MOBILE)
             ================================================================= --}}
        <article
            x-show="selectedMarker"
            x-cloak
            x-transition.opacity.duration.150ms
            aria-label="Detail titik lokasi terpilih"
            :class="drawerOpen ? 'lg:left-[384px]' : 'lg:left-3'"
            class="map-sheet-mobile lg:map-card absolute inset-x-0 bottom-0 z-[590] max-h-[62dvh] overflow-y-auto border-t border-white/20 bg-[#101520]/96 p-4 text-white shadow-2xl backdrop-blur-md lg:inset-x-auto lg:bottom-12 lg:max-h-[70vh] lg:w-[372px] lg:border"
        >
            <template x-if="selectedMarker">
                <div class="space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span
                                class="map-pill inline-flex items-center gap-1.5 px-2.5 py-0.5 text-[11px] font-semibold text-[#0f172a]"
                                :style="'background:' + pinColorFor(selectedMarker)"
                                x-text="selectedMarker.category_label"
                            ></span>
                            <template x-if="selectedMarker.region">
                                <span class="map-pill border border-white/15 bg-white/10 px-2.5 py-0.5 text-[11px] text-white/90" x-text="selectedMarker.region"></span>
                            </template>
                        </div>
                        <button
                            type="button"
                            @click="clearSelectedMarker()"
                            aria-label="Tutup detail lokasi"
                            class="map-pill inline-flex h-8 w-8 shrink-0 items-center justify-center border border-white/15 bg-white/8 text-sm text-white/80 hover:bg-white/20 hover:text-white"
                        >
                            &times;
                        </button>
                    </div>

                    <div>
                        <h2 class="text-base font-bold leading-snug text-white" x-text="selectedMarker.title"></h2>
                        <p class="mt-0.5 font-mono text-[11px] text-white/55 tabular-nums" x-text="'Koordinat X:' + Math.round(selectedMarker.lng) + ' · Y:' + Math.round(selectedMarker.lat)"></p>
                    </div>

                    <template x-if="selectedMarker.image_url">
                        <img
                            :src="selectedMarker.image_url"
                            :alt="selectedMarker.title"
                            loading="lazy"
                            class="map-btn-sm aspect-video w-full border border-white/15 object-cover"
                        >
                    </template>

                    <p class="text-xs leading-relaxed text-white/80 sm:text-sm" x-text="selectedMarker.description"></p>

                    <div x-show="selectedMarker.reward || selectedMarker.unlock_requirement" class="map-btn-sm space-y-1 border border-white/12 bg-white/6 p-2.5 text-xs">
                        <template x-if="selectedMarker.reward">
                            <p class="text-[#f5b942]"><strong class="font-mono text-[10px] uppercase tracking-wider text-white/60">Hadiah:</strong> <span x-text="selectedMarker.reward"></span></p>
                        </template>
                        <template x-if="selectedMarker.unlock_requirement">
                            <p class="text-white/80"><strong class="font-mono text-[10px] uppercase tracking-wider text-white/60">Syarat:</strong> <span x-text="selectedMarker.unlock_requirement"></span></p>
                        </template>
                    </div>

                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <button
                            type="button"
                            @click="toggleFound(selectedMarker.id)"
                            :class="isFound(selectedMarker.id)
                                ? 'border-[#22c55e] bg-[#22c55e]/20 text-[#86efac]'
                                : 'border-[#f5b942] bg-[#f5b942] text-[#0f172a]'"
                            class="map-btn-sm col-span-2 min-h-10 border px-3 text-xs font-bold transition-colors"
                            x-text="isFound(selectedMarker.id) ? '✓ Sudah ' + (selectedMarker.completion_verb || 'ditemukan') : 'Tandai ditemukan'"
                        ></button>

                        <button
                            type="button"
                            @click="copyShareLink(selectedMarker)"
                            :class="selectedMarker.related_article_url ? '' : 'col-span-2'"
                            class="map-btn-sm min-h-10 border border-white/18 bg-white/8 px-3 text-xs font-medium text-white hover:bg-white/15"
                        >
                            Salin tautan
                        </button>

                        <template x-if="selectedMarker.related_article_url">
                            <a
                                :href="selectedMarker.related_article_url"
                                class="map-btn-sm inline-flex min-h-10 items-center justify-center border border-white/18 bg-white/8 px-3 text-xs font-semibold text-white hover:bg-white/15"
                            >
                                Panduan &#8599;
                            </a>
                        </template>
                    </div>
                </div>
            </template>
        </article>

        {{-- =================================================================
             BOTTOM-RIGHT FLOATING ZOOM, SHARE & RESET CONTROLS
             ================================================================= --}}
        <div class="pointer-events-none absolute bottom-3 right-3 z-[540] flex flex-col items-end gap-2">
            <div class="pointer-events-auto flex flex-col items-center gap-1.5">
                <button
                    type="button"
                    @click="copyShareLink()"
                    title="Salin tautan koordinat peta"
                    aria-label="Salin tautan peta"
                    class="map-pill flex h-10 w-10 items-center justify-center border border-white/15 bg-[#121722]/90 text-white shadow-lg backdrop-blur-md transition-colors hover:border-white/40"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                        <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                    </svg>
                </button>

                <button
                    type="button"
                    @click="resetView()"
                    title="Reset tampilan peta"
                    aria-label="Reset tampilan peta"
                    class="map-pill flex h-10 w-10 items-center justify-center border border-white/15 bg-[#121722]/90 text-white shadow-lg backdrop-blur-md transition-colors hover:border-white/40"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="1 4 1 10 7 10" />
                        <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10" />
                    </svg>
                </button>

                <div class="map-card flex flex-col overflow-hidden border border-white/15 bg-[#121722]/90 text-white shadow-xl backdrop-blur-md">
                    <button
                        type="button"
                        @click="zoomIn()"
                        aria-label="Perbesar peta"
                        class="flex h-10 w-10 items-center justify-center border-b border-white/12 text-base font-bold hover:bg-white/15"
                    >
                        +
                    </button>
                    <button
                        type="button"
                        @click="zoomOut()"
                        aria-label="Perkecil peta"
                        class="flex h-10 w-10 items-center justify-center text-base font-bold hover:bg-white/15"
                    >
                        &minus;
                    </button>
                </div>
            </div>

            <div class="map-pill pointer-events-auto hidden border border-white/15 bg-[#121722]/85 px-2.5 py-1 font-mono text-[10px] text-white/80 backdrop-blur-md tabular-nums sm:block">
                X:<span x-text="cursorCoords.x">1080</span> Y:<span x-text="cursorCoords.y">720</span>
            </div>
        </div>

        {{-- COMPACT UNOFFICIAL FAN SITE ATTRIBUTION PILL (KEEPS LEGAL DISCLAIMER WITHOUT FOOTER) --}}
        <div class="pointer-events-none absolute bottom-3 left-3 z-[530] hidden sm:block">
            <p class="map-pill pointer-events-auto border border-white/12 bg-[#121722]/80 px-3 py-1 text-[10px] text-white/75 backdrop-blur-md">
                PusatGTA6.id &middot; <em>Unofficial fan site</em> non-afiliasi Rockstar Games
            </p>
        </div>
    </section>
</x-app-layout>
