<x-app-layout
    title="Peta Interaktif Negara Bagian Leonida"
    description="Peta interaktif GTA 6 Leonida dengan pencarian instan, filter multi-kategori, batas wilayah, tautan deep-link koordinat, dan checklist progres lokal."
    :canonical="route('map.index')"
    :json-ld="$jsonLd"
    :full-bleed="true"
>
    @push('head')
        @vite(['resources/js/leonida-map.js'])
    @endpush

    <section
        x-data="leonidaMapApp(@js($mapConfig))"
        class="relative bg-[var(--ground)]"
    >
        {{-- SLIM ARCHITECTURAL PAGE HEADER BAR (SINGLE VISIBLE H1 ACROSS MOBILE, TABLET & DESKTOP) --}}
        <div class="border-b border-[var(--border)] bg-[var(--ground)]">
            <div class="site-container flex flex-nowrap items-center justify-between gap-2 py-2">
                <div class="flex min-w-0 items-center gap-2">
                    <span class="koval-tag koval-tag--solid shrink-0">/peta</span>
                    <h1 class="truncate text-xs font-bold tracking-tight text-[var(--ink)] sm:text-base">
                        Peta Interaktif Negara Bagian Leonida
                    </h1>
                </div>

                <div class="flex shrink-0 items-center gap-2 font-mono text-xs">
                    <span class="koval-tag shrink-0 tabular-nums" aria-live="polite">
                        <span x-text="foundCount">0</span>/<span x-text="markers.length || {{ $totalMarkers }}">{{ $totalMarkers }}</span>
                        <span class="hidden sm:inline">ditemukan</span>
                        (<span x-text="foundPercentage + '%'">0%</span>)
                    </span>
                    <button
                        type="button"
                        @click="copyShareLink()"
                        class="hidden min-h-8 items-center gap-1.5 border border-[var(--border)] bg-[var(--ground)] px-2.5 text-[11px] font-medium text-[var(--ink)] transition-colors hover:border-[var(--ink)] hover:bg-[var(--light)] sm:inline-flex"
                    >
                        <span>Salin tautan</span>
                        <span aria-hidden="true">&#8599;</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- FULL-BLEED INTERACTIVE MAP STAGE (CARTOGRAPHER FLOATING LAYOUT IN KOVAL MONOCHROME) --}}
        <div
            :class="activeLayerCssClass"
            class="relative h-[calc(100dvh-6.75rem)] min-h-[540px] w-full overflow-hidden border-b border-[var(--border)] bg-[var(--light)] lg:h-[calc(100vh-6.75rem)] lg:min-h-[620px]"
        >
            {{-- LEAFLET CANVAS --}}
            <div
                x-ref="mapContainer"
                role="region"
                aria-label="Kanvas Peta Interaktif Negara Bagian Leonida"
                class="h-full w-full"
            ></div>

            {{-- LOADING OVERLAY --}}
            <div
                x-show="loading"
                class="pointer-events-none absolute inset-0 z-[500] flex items-center justify-center bg-[var(--ground)]/85 font-mono text-xs uppercase tracking-wider text-[var(--ink)]"
            >
                Memuat peta &amp; koordinat Leonida...
            </div>

            {{-- LOAD ERROR BANNER --}}
            <div
                x-show="loadError"
                x-cloak
                role="alert"
                class="leonida-shadow absolute left-1/2 top-4 z-[650] -translate-x-1/2 border border-[var(--ink)] bg-[var(--ground)] px-4 py-2 font-mono text-xs text-[var(--ink)]"
                x-text="loadError"
            ></div>

            {{-- LIVE FEEDBACK TOAST (CLIPBOARD / CHECKLIST) --}}
            <div
                x-show="toastMessage"
                x-cloak
                x-transition.opacity.duration.150ms
                role="status"
                aria-live="polite"
                class="leonida-shadow pointer-events-none absolute bottom-20 left-1/2 z-[700] -translate-x-1/2 border border-[var(--ink)] bg-[var(--ink)] px-3.5 py-2 font-mono text-xs text-[var(--ground)] lg:bottom-5"
                x-text="toastMessage"
            ></div>

            {{-- =================================================================
                 DESKTOP FLOATING LEFT SIDEBAR PANEL (>= 1024px, COLLAPSIBLE)
                 ================================================================= --}}
            <div class="pointer-events-none absolute inset-y-3 left-3 z-[550] hidden lg:flex lg:items-start lg:gap-2.5">
                {{-- Collapsed Reopen Trigger --}}
                <button
                    x-show="!desktopPanelOpen"
                    x-cloak
                    type="button"
                    @click="desktopPanelOpen = true"
                    aria-label="Buka panel filter peta"
                    class="leonida-shadow pointer-events-auto inline-flex min-h-11 items-center gap-2 border border-[var(--ink)] bg-[var(--ground)] px-3.5 font-mono text-xs font-semibold text-[var(--ink)] transition-colors hover:bg-[var(--ink)] hover:text-[var(--ground)]"
                >
                    <span>[+] Filter &amp; Pencarian</span>
                    <span class="border border-current px-1 text-[10px] tabular-nums" x-text="filteredMarkers.length">0</span>
                </button>

                {{-- Expanded Floating Panel --}}
                <aside
                    x-show="desktopPanelOpen"
                    class="leonida-shadow pointer-events-auto flex max-h-full w-[348px] flex-col border border-[var(--ink)] bg-[var(--ground)]"
                >
                    {{-- Search + Collapse Header --}}
                    <div class="border-b border-[var(--hairline)] p-3.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="koval-label">Kontrol Peta Leonida</span>
                            <button
                                type="button"
                                @click="desktopPanelOpen = false"
                                aria-label="Sembunyikan panel peta"
                                class="koval-mono inline-flex h-7 items-center border border-[var(--border)] px-2 text-[11px] text-[var(--ink)] hover:border-[var(--ink)] hover:bg-[var(--light)]"
                            >
                                Lipat &larr;
                            </button>
                        </div>

                        <div class="relative mt-2.5">
                            <label for="map-search-desktop" class="sr-only">Cari lokasi, wilayah, atau hadiah di Leonida</label>
                            <input
                                id="map-search-desktop"
                                x-ref="desktopSearch"
                                type="search"
                                x-model="search"
                                @input="handleSearchInput()"
                                placeholder="Cari Vice Beach, senjata... (/)"
                                class="koval-input !min-h-10 !pr-9 text-xs"
                            >
                            <button
                                x-show="search !== ''"
                                x-cloak
                                type="button"
                                @click="clearSearch()"
                                aria-label="Hapus pencarian"
                                class="koval-mono absolute right-2 top-1/2 -translate-y-1/2 px-1.5 py-0.5 text-xs text-[var(--quiet)] hover:text-[var(--ink)]"
                            >
                                &times;
                            </button>
                        </div>

                        {{-- Active Region Pill --}}
                        <div x-show="activeRegionSlug !== ''" x-cloak class="mt-2 flex items-center justify-between border border-dashed border-[var(--ink)] bg-[var(--light)] px-2.5 py-1.5 font-mono text-[11px]">
                            <span class="truncate text-[var(--ink)]">
                                Wilayah: <strong x-text="selectedRegion?.name || activeRegionSlug"></strong>
                            </span>
                            <button type="button" @click="clearRegionFilter()" class="ml-2 shrink-0 underline hover:no-underline">Reset</button>
                        </div>

                        {{-- Segmented Tabs: Filter / Daftar / Progres --}}
                        <div role="tablist" aria-label="Tab panel peta" class="mt-3 grid grid-cols-3 border border-[var(--ink)] font-mono text-[11px]">
                            <button
                                type="button"
                                role="tab"
                                :aria-selected="desktopTab === 'filter'"
                                @click="desktopTab = 'filter'"
                                :class="desktopTab === 'filter' ? 'bg-[var(--ink)] text-[var(--ground)] font-semibold' : 'bg-[var(--ground)] text-[var(--body)] hover:bg-[var(--light)]'"
                                class="min-h-9 border-r border-[var(--ink)] px-2 transition-colors"
                            >
                                Filter
                            </button>
                            <button
                                type="button"
                                role="tab"
                                :aria-selected="desktopTab === 'list'"
                                @click="desktopTab = 'list'"
                                :class="desktopTab === 'list' ? 'bg-[var(--ink)] text-[var(--ground)] font-semibold' : 'bg-[var(--ground)] text-[var(--body)] hover:bg-[var(--light)]'"
                                class="min-h-9 border-r border-[var(--ink)] px-2 tabular-nums transition-colors"
                            >
                                Daftar (<span x-text="filteredMarkers.length">0</span>)
                            </button>
                            <button
                                type="button"
                                role="tab"
                                :aria-selected="desktopTab === 'progress'"
                                @click="desktopTab = 'progress'"
                                :class="desktopTab === 'progress' ? 'bg-[var(--ink)] text-[var(--ground)] font-semibold' : 'bg-[var(--ground)] text-[var(--body)] hover:bg-[var(--light)]'"
                                class="min-h-9 px-2 tabular-nums transition-colors"
                            >
                                Progres
                            </button>
                        </div>
                    </div>

                    {{-- TAB 1: FILTER KATEGORI TERGRUP & WILAYAH --}}
                    <div x-show="desktopTab === 'filter'" class="min-h-0 flex-1 overflow-y-auto p-3.5 space-y-4">
                        <div class="flex items-center justify-between font-mono text-[11px]">
                            <span class="text-[var(--quiet)]">
                                Tampil <strong class="text-[var(--ink)] tabular-nums" x-text="filteredMarkers.length">0</strong>/<span class="tabular-nums" x-text="markers.length">0</span> pin
                            </span>
                            <div class="flex gap-3">
                                <button type="button" @click="selectAllCategories()" class="koval-link text-[var(--ink)]">Semua</button>
                                <button type="button" @click="clearAllCategories()" class="text-[var(--quiet)] hover:text-[var(--ink)]">Kosongkan</button>
                            </div>
                        </div>

                        @foreach ($groupedCategories as $group)
                            <div class="space-y-1.5">
                                <p class="koval-label !text-[10px]">{{ $group['label'] }}</p>
                                <div class="space-y-1">
                                    @foreach ($group['items'] as $cat)
                                        <button
                                            type="button"
                                            @click="toggleCategory('{{ $cat['value'] }}')"
                                            :aria-pressed="activeCategories.includes('{{ $cat['value'] }}')"
                                            :class="activeCategories.includes('{{ $cat['value'] }}') ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--hairline)] bg-[var(--ground)] text-[var(--body)] hover:border-[var(--ink)]'"
                                            class="flex min-h-9 w-full items-center justify-between gap-2 border px-2.5 py-1.5 text-left font-mono text-xs transition-colors"
                                        >
                                            <span class="flex min-w-0 items-center gap-2">
                                                <span class="inline-flex h-5 w-6 shrink-0 items-center justify-center border border-current text-[10px] font-bold">
                                                    {{ $cat['code'] }}
                                                </span>
                                                <span class="truncate">{{ $cat['label'] }}</span>
                                            </span>
                                            <span class="shrink-0 text-[11px] tabular-nums opacity-80">
                                                <span x-text="categoryFoundCount('{{ $cat['value'] }}')">0</span>/<span x-text="categoryTotalCount('{{ $cat['value'] }}')">{{ $cat['count'] }}</span>
                                            </span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        <div class="border-t border-[var(--hairline)] pt-3">
                            <label class="flex cursor-pointer items-center gap-2.5 font-mono text-xs text-[var(--body)]">
                                <input
                                    type="checkbox"
                                    :checked="hideFound"
                                    @change="toggleHideFound()"
                                    class="h-4 w-4 border border-[var(--ink)] accent-[#111110]"
                                >
                                <span>Sembunyikan titik sudah ditemukan</span>
                            </label>
                        </div>

                        {{-- Quick Region Jump --}}
                        <div class="border-t border-[var(--hairline)] pt-3">
                            <p class="koval-label !text-[10px]">Lompat ke Wilayah Leonida</p>
                            <div class="mt-2 flex flex-wrap gap-1.5">
                                @foreach ($regions as $reg)
                                    <button
                                        type="button"
                                        @click="focusRegion(regions.find(r => r.slug === '{{ $reg['slug'] }}'), { toggle: true })"
                                        :class="activeRegionSlug === '{{ $reg['slug'] }}' ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--border)] bg-[var(--ground)] text-[var(--body)] hover:border-[var(--ink)]'"
                                        class="border px-2 py-1 font-mono text-[11px] transition-colors"
                                    >
                                        {{ $reg['name'] }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- TAB 2: DAFTAR PIN & HASIL PENCARIAN --}}
                    <div x-show="desktopTab === 'list'" x-cloak class="min-h-0 flex-1 overflow-y-auto p-3 space-y-3">
                        {{-- Matching Regions when searching --}}
                        <template x-if="matchingRegions.length > 0">
                            <div class="space-y-1">
                                <p class="koval-label px-1 !text-[10px]">Wilayah Cocok</p>
                                <template x-for="reg in matchingRegions" :key="reg.slug">
                                    <button
                                        type="button"
                                        @click="focusRegion(reg)"
                                        class="flex w-full items-center justify-between border border-dashed border-[var(--border)] bg-[var(--light)] px-2.5 py-2 text-left font-mono text-xs text-[var(--ink)] hover:border-[var(--ink)]"
                                    >
                                        <span x-text="reg.name"></span>
                                        <span class="text-[10px] text-[var(--quiet)]">Lompat &#8599;</span>
                                    </button>
                                </template>
                            </div>
                        </template>

                        <div x-show="filteredMarkers.length === 0" class="koval-sheet--dashed p-4 text-center font-mono text-xs text-[var(--quiet)]">
                            Tidak ada titik yang cocok dengan filter saat ini.
                        </div>

                        <div x-show="filteredMarkers.length > 0" class="divide-y divide-[var(--hairline)] border border-[var(--hairline)]">
                            <template x-for="m in filteredMarkers" :key="m.id">
                                <button
                                    type="button"
                                    @click="selectMarker(m)"
                                    :class="selectedMarker && selectedMarker.id === m.id ? 'bg-[var(--light)]' : 'bg-[var(--ground)] hover:bg-[var(--light)]'"
                                    class="group flex w-full items-start justify-between gap-2.5 p-2.5 text-left transition-colors"
                                >
                                    <div class="flex min-w-0 items-start gap-2.5">
                                        <span
                                            :class="isFound(m.id) ? 'border-dashed border-[var(--ink)] bg-[var(--ground)] text-[var(--quiet)]' : 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]'"
                                            class="mt-0.5 inline-flex h-5 w-7 shrink-0 items-center justify-center border font-mono text-[10px] font-bold"
                                            x-text="m.code"
                                        ></span>
                                        <div class="min-w-0">
                                            <p class="truncate text-xs font-semibold text-[var(--ink)]" :class="isFound(m.id) ? 'line-through opacity-55' : ''" x-text="m.title"></p>
                                            <p class="font-mono text-[10px] text-[var(--quiet)]" x-text="(m.region ? m.region + ' / ' : '') + m.category_label"></p>
                                        </div>
                                    </div>
                                    <span class="shrink-0 font-mono text-xs text-[var(--ink)]" aria-hidden="true">&#8599;</span>
                                </button>
                            </template>
                        </div>
                    </div>

                    {{-- TAB 3: CHECKLIST PROGRES LOKAL --}}
                    <div x-show="desktopTab === 'progress'" x-cloak class="min-h-0 flex-1 overflow-y-auto p-3.5 space-y-4">
                        <div class="koval-sheet--tinted p-3.5">
                            <div class="flex items-baseline justify-between font-mono">
                                <span class="text-xs text-[var(--quiet)]">Total Eksplorasi</span>
                                <span class="text-xl font-bold text-[var(--ink)] tabular-nums" x-text="foundPercentage + '%'">0%</span>
                            </div>
                            <div class="mt-2 h-2.5 border border-[var(--ink)] bg-[var(--ground)]">
                                <div class="h-full bg-[var(--ink)] transition-all duration-200" :style="'width:' + foundPercentage + '%'"></div>
                            </div>
                            <p class="mt-2 font-mono text-[11px] text-[var(--quiet)] tabular-nums">
                                <strong class="text-[var(--ink)]" x-text="foundCount">0</strong> dari <strong class="text-[var(--ink)]" x-text="markers.length">0</strong> lokasi tersimpan lokal di browser ini.
                            </p>
                        </div>

                        <div class="space-y-2.5">
                            @foreach ($categories as $cat)
                                <div>
                                    <div class="flex items-center justify-between font-mono text-[11px]">
                                        <span class="text-[var(--ink)]">{{ $cat['label'] }}</span>
                                        <span class="text-[var(--quiet)] tabular-nums">
                                            <span x-text="categoryFoundCount('{{ $cat['value'] }}')">0</span>/<span x-text="categoryTotalCount('{{ $cat['value'] }}')">{{ $cat['count'] }}</span>
                                        </span>
                                    </div>
                                    <div class="mt-1 h-1.5 border border-[var(--hairline)] bg-[var(--light)]">
                                        <div
                                            class="h-full bg-[var(--ink)] transition-all"
                                            :style="'width:' + (categoryTotalCount('{{ $cat['value'] }}') ? Math.round((categoryFoundCount('{{ $cat['value'] }}') / categoryTotalCount('{{ $cat['value'] }}')) * 100) : 0) + '%'"
                                        ></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="border-t border-[var(--hairline)] pt-3">
                            <button
                                type="button"
                                @click="resetAllFound()"
                                @click.outside="confirmResetFound = false"
                                :class="confirmResetFound ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--border)] bg-[var(--ground)] text-[var(--body)] hover:border-[var(--ink)]'"
                                class="w-full min-h-9 border px-3 font-mono text-xs transition-colors"
                                x-text="confirmResetFound ? 'Klik sekali lagi untuk konfirmasi reset' : 'Reset seluruh checklist lokal'"
                            ></button>
                        </div>
                    </div>
                </aside>
            </div>

            {{-- =================================================================
                 DESKTOP FLOATING TOP QUICK-FILTER CHIPS (SINGLE ROW BESIDE PANEL)
                 ================================================================= --}}
            <div
                :class="desktopPanelOpen ? 'lg:left-[372px]' : 'lg:left-[210px]'"
                class="pointer-events-none absolute right-44 top-3 z-[540] hidden transition-all lg:block"
            >
                <div class="leonida-no-scrollbar pointer-events-auto flex items-center gap-1.5 overflow-x-auto pb-1">
                    @foreach ($quickFilters as $qf)
                        <button
                            type="button"
                            @click="applyQuickFilter('{{ $qf['id'] }}')"
                            :aria-pressed="activeQuickFilter === '{{ $qf['id'] }}'"
                            :class="activeQuickFilter === '{{ $qf['id'] }}' ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--ink)] bg-[var(--ground)] text-[var(--ink)] hover:bg-[var(--light)]'"
                            class="leonida-shadow shrink-0 min-h-9 border px-3 font-mono text-xs font-medium transition-colors"
                        >
                            {{ $qf['label'] }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- =================================================================
                 DESKTOP FLOATING RIGHT CONTROLS (LAYERS POPOVER, ZOOM, RESET)
                 ================================================================= --}}
            <div class="pointer-events-none absolute right-3 top-3 z-[560] hidden flex-col items-end gap-2 lg:flex">
                <div class="pointer-events-auto relative flex items-center gap-1.5">
                    <button
                        type="button"
                        @click="layersPopoverOpen = !layersPopoverOpen"
                        :aria-expanded="layersPopoverOpen"
                        class="leonida-shadow inline-flex min-h-9 items-center gap-1.5 border border-[var(--ink)] bg-[var(--ground)] px-3 font-mono text-xs font-medium text-[var(--ink)] hover:bg-[var(--light)]"
                    >
                        <span>Layer</span>
                        <span class="text-[10px] text-[var(--quiet)]" x-text="layersPopoverOpen ? '[-]' : '[+]'"></span>
                    </button>

                    <button
                        type="button"
                        @click="resetView()"
                        title="Reset posisi peta Leonida"
                        class="leonida-shadow inline-flex min-h-9 items-center border border-[var(--ink)] bg-[var(--ground)] px-2.5 font-mono text-xs font-medium text-[var(--ink)] hover:bg-[var(--light)]"
                    >
                        Reset
                    </button>

                    {{-- Layers & Overlays Popover --}}
                    <div
                        x-show="layersPopoverOpen"
                        x-cloak
                        @click.outside="layersPopoverOpen = false"
                        class="leonida-shadow absolute right-0 top-full mt-2 w-72 border border-[var(--ink)] bg-[var(--ground)] p-3.5"
                    >
                        <p class="koval-label !text-[10px]">Gaya Lapisan Peta</p>
                        <div class="mt-2 grid grid-cols-3 gap-1.5">
                            @foreach ($layers as $layer)
                                <button
                                    type="button"
                                    @click="setLayer('{{ $layer['id'] }}')"
                                    :class="activeLayer === '{{ $layer['id'] }}' ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)] font-semibold' : 'border-[var(--border)] bg-[var(--ground)] text-[var(--body)] hover:border-[var(--ink)]'"
                                    class="min-h-9 border px-2 font-mono text-[11px] transition-colors"
                                >
                                    {{ $layer['short_label'] }}
                                </button>
                            @endforeach
                        </div>

                        <div class="mt-3.5 space-y-2 border-t border-[var(--hairline)] pt-3">
                            <p class="koval-label !text-[10px]">Overlay &amp; Tampilan</p>
                            <label class="flex cursor-pointer items-center justify-between font-mono text-xs text-[var(--ink)]">
                                <span>Batas &amp; Label Wilayah</span>
                                <input type="checkbox" :checked="showZones" @change="toggleZones()" class="h-4 w-4 border border-[var(--ink)] accent-[#111110]">
                            </label>
                            <label class="flex cursor-pointer items-center justify-between font-mono text-xs text-[var(--ink)]">
                                <span>Grid Koordinat X/Y</span>
                                <input type="checkbox" :checked="showGrid" @change="toggleGrid()" class="h-4 w-4 border border-[var(--ink)] accent-[#111110]">
                            </label>
                            <label class="flex cursor-pointer items-center justify-between font-mono text-xs text-[var(--ink)]">
                                <span>Sembunyikan Ditemukan</span>
                                <input type="checkbox" :checked="hideFound" @change="toggleHideFound()" class="h-4 w-4 border border-[var(--ink)] accent-[#111110]">
                            </label>
                        </div>

                        <p class="mt-3 border-t border-[var(--hairline)] pt-2 font-mono text-[10px] text-[var(--quiet)]">
                            Mode aset: <span class="uppercase text-[var(--ink)]" x-text="tileMode === 'tiles' ? 'XYZ Tile Pyramid' : 'WebP Tunggal Ringan'"></span>
                        </p>
                    </div>
                </div>
            </div>

            {{-- DESKTOP ZOOM & LIVE COORDINATES HUD (BOTTOM-RIGHT) --}}
            <div class="pointer-events-none absolute bottom-3 right-3 z-[540] hidden flex-col items-end gap-2 lg:flex">
                <div class="leonida-shadow pointer-events-auto flex flex-col border border-[var(--ink)] bg-[var(--ground)]">
                    <button
                        type="button"
                        @click="zoomIn()"
                        aria-label="Perbesar peta"
                        class="flex h-9 w-9 items-center justify-center border-b border-[var(--hairline)] font-mono text-sm font-bold text-[var(--ink)] hover:bg-[var(--ink)] hover:text-[var(--ground)]"
                    >
                        +
                    </button>
                    <button
                        type="button"
                        @click="zoomOut()"
                        aria-label="Perkecil peta"
                        class="flex h-9 w-9 items-center justify-center font-mono text-sm font-bold text-[var(--ink)] hover:bg-[var(--ink)] hover:text-[var(--ground)]"
                    >
                        &minus;
                    </button>
                </div>

                <div class="pointer-events-auto border border-[var(--ink)] bg-[var(--ground)]/95 px-2.5 py-1 font-mono text-[11px] text-[var(--ink)] tabular-nums">
                    X:<span x-text="cursorCoords.x">1000</span>
                    Y:<span x-text="cursorCoords.y">700</span>
                    &bull; Z:<span x-text="currentZoom.toFixed(2)">0.00</span>
                </div>
            </div>

            {{-- =================================================================
                 DESKTOP FLOATING MARKER DETAIL CARD (NON-OBSTRUCTIVE BOTTOM-LEFT)
                 ================================================================= --}}
            <article
                x-show="selectedMarker"
                x-cloak
                :class="desktopPanelOpen ? 'lg:left-[372px]' : 'lg:left-3'"
                aria-label="Detail titik lokasi terpilih"
                class="leonida-shadow pointer-events-auto absolute bottom-3 z-[570] hidden w-[360px] max-w-[calc(100vw-26rem)] border border-[var(--ink)] bg-[var(--ground)] p-4 lg:block"
            >
                <template x-if="selectedMarker">
                    <div class="space-y-3">
                        <div class="flex items-start justify-between gap-2 border-b border-[var(--hairline)] pb-2.5">
                            <div class="flex flex-wrap items-center gap-1.5 font-mono text-[10px]">
                                <span class="koval-tag koval-tag--solid" x-text="selectedMarker.code + ' / ' + selectedMarker.category_label"></span>
                                <template x-if="selectedMarker.region">
                                    <span class="koval-tag" x-text="selectedMarker.region"></span>
                                </template>
                            </div>
                            <button
                                type="button"
                                @click="clearSelectedMarker()"
                                aria-label="Tutup detail lokasi"
                                class="koval-mono inline-flex h-7 w-7 shrink-0 items-center justify-center border border-[var(--border)] text-xs text-[var(--ink)] hover:border-[var(--ink)] hover:bg-[var(--light)]"
                            >
                                &times;
                            </button>
                        </div>

                        <div>
                            <h2 class="text-base font-bold leading-snug text-[var(--ink)]" x-text="selectedMarker.title"></h2>
                            <p class="mt-1 font-mono text-[10px] text-[var(--quiet)] tabular-nums" x-text="'Koordinat X:' + Math.round(selectedMarker.lng) + ' / Y:' + Math.round(selectedMarker.lat)"></p>
                        </div>

                        <template x-if="selectedMarker.image_url">
                            <img
                                :src="selectedMarker.image_url"
                                :alt="selectedMarker.title"
                                loading="lazy"
                                class="aspect-video w-full border border-[var(--border)] object-cover"
                            >
                        </template>

                        <p class="text-xs leading-relaxed text-[var(--body)]" x-text="selectedMarker.description"></p>

                        <div x-show="selectedMarker.reward || selectedMarker.unlock_requirement" class="koval-sheet--tinted space-y-1 p-2.5 font-mono text-[11px]">
                            <template x-if="selectedMarker.reward">
                                <p class="text-[var(--ink)]"><strong>HADIAH:</strong> <span x-text="selectedMarker.reward"></span></p>
                            </template>
                            <template x-if="selectedMarker.unlock_requirement">
                                <p class="text-[var(--quiet)]"><strong>SYARAT:</strong> <span x-text="selectedMarker.unlock_requirement"></span></p>
                            </template>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 border-t border-[var(--hairline)] pt-3">
                            <button
                                type="button"
                                @click="toggleFound(selectedMarker.id)"
                                :class="isFound(selectedMarker.id) ? 'border-dashed border-[var(--ink)] bg-[var(--light)] text-[var(--ink)]' : 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]'"
                                class="min-h-9 flex-1 border px-3 font-mono text-[11px] font-semibold transition-colors"
                                x-text="isFound(selectedMarker.id) ? '[✓] Sudah ' + (selectedMarker.completion_verb || 'ditemukan') : 'Tandai ditemukan'"
                            ></button>

                            <button
                                type="button"
                                @click="copyShareLink(selectedMarker)"
                                class="min-h-9 border border-[var(--border)] bg-[var(--ground)] px-2.5 font-mono text-[11px] font-medium text-[var(--ink)] hover:border-[var(--ink)] hover:bg-[var(--light)]"
                            >
                                Salin link
                            </button>

                            <template x-if="selectedMarker.related_article_url">
                                <a
                                    :href="selectedMarker.related_article_url"
                                    class="min-h-9 inline-flex items-center border border-[var(--ink)] bg-[var(--ground)] px-2.5 font-mono text-[11px] font-semibold text-[var(--ink)] hover:bg-[var(--ink)] hover:text-[var(--ground)]"
                                >
                                    Panduan &#8599;
                                </a>
                            </template>
                        </div>
                    </div>
                </template>
            </article>

            {{-- =================================================================
                 MOBILE FLOATING TOP SEARCH + SINGLE-ROW QUICK CHIPS (< 1024px)
                 (NEVER COVERS THE MAP CANVAS — LEAVES ~75%+ OPEN FOR PAN/TAP)
                 ================================================================= --}}
            <div class="pointer-events-none absolute inset-x-2.5 top-2.5 z-[550] space-y-1.5 lg:hidden">
                <div class="pointer-events-auto flex items-center gap-1.5">
                    <div class="relative flex-1">
                        <label for="map-search-mobile" class="sr-only">Cari lokasi di peta Leonida</label>
                        <input
                            id="map-search-mobile"
                            x-ref="mobileSearch"
                            type="search"
                            x-model="search"
                            @input="handleSearchInput()"
                            placeholder="Cari lokasi, wilayah, senjata..."
                            class="leonida-shadow koval-input !min-h-11 !border-[var(--ink)] !bg-[var(--ground)] !pr-9 text-xs"
                        >
                        <button
                            x-show="search !== ''"
                            x-cloak
                            type="button"
                            @click="clearSearch()"
                            aria-label="Hapus pencarian"
                            class="koval-mono absolute right-2 top-1/2 -translate-y-1/2 px-2 py-1 text-sm text-[var(--quiet)]"
                        >
                            &times;
                        </button>
                    </div>
                    <button
                        type="button"
                        @click="openMobileSheet('panel')"
                        :aria-expanded="mobileSheet === 'panel'"
                        class="leonida-shadow inline-flex min-h-11 shrink-0 items-center gap-1.5 border border-[var(--ink)] bg-[var(--ink)] px-3 font-mono text-xs font-semibold text-[var(--ground)]"
                    >
                        <span>Filter</span>
                        <span class="border border-white/40 px-1 text-[10px] tabular-nums" x-text="filteredMarkers.length">0</span>
                    </button>
                </div>

                {{-- Single-Row Horizontally Scrollable Quick Filter Chips --}}
                <div class="leonida-no-scrollbar pointer-events-auto flex items-center gap-1.5 overflow-x-auto pb-0.5">
                    @foreach ($quickFilters as $qf)
                        <button
                            type="button"
                            @click="applyQuickFilter('{{ $qf['id'] }}')"
                            :aria-pressed="activeQuickFilter === '{{ $qf['id'] }}'"
                            :class="activeQuickFilter === '{{ $qf['id'] }}' ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--ink)] bg-[var(--ground)]/95 text-[var(--ink)]'"
                            class="shrink-0 min-h-8 border px-2.5 font-mono text-[11px] font-medium"
                        >
                            {{ $qf['label'] }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- MOBILE RIGHT FLOATING ZOOM BUTTONS --}}
            <div class="pointer-events-auto absolute bottom-20 right-2.5 z-[540] flex flex-col border border-[var(--ink)] bg-[var(--ground)] lg:hidden">
                <button
                    type="button"
                    @click="zoomIn()"
                    aria-label="Perbesar peta"
                    class="flex h-10 w-10 items-center justify-center border-b border-[var(--hairline)] font-mono text-base font-bold text-[var(--ink)]"
                >
                    +
                </button>
                <button
                    type="button"
                    @click="zoomOut()"
                    aria-label="Perkecil peta"
                    class="flex h-10 w-10 items-center justify-center font-mono text-base font-bold text-[var(--ink)]"
                >
                    &minus;
                </button>
            </div>

            {{-- MOBILE BOTTOM THUMB-FRIENDLY DOCK (44px+ TARGETS) --}}
            <div class="pointer-events-none absolute inset-x-2.5 bottom-2.5 z-[550] lg:hidden">
                <div class="leonida-shadow pointer-events-auto grid grid-cols-4 border border-[var(--ink)] bg-[var(--ground)] font-mono text-[11px]">
                    <button
                        type="button"
                        @click="openMobileSheet('panel')"
                        :class="mobileSheet === 'panel' ? 'bg-[var(--ink)] text-[var(--ground)]' : 'text-[var(--ink)]'"
                        class="min-h-11 border-r border-[var(--hairline)] px-2 font-medium"
                    >
                        Pin (<span x-text="filteredMarkers.length">0</span>)
                    </button>
                    <button
                        type="button"
                        @click="openMobileSheet('layers')"
                        :class="mobileSheet === 'layers' ? 'bg-[var(--ink)] text-[var(--ground)]' : 'text-[var(--ink)]'"
                        class="min-h-11 border-r border-[var(--hairline)] px-2 font-medium"
                    >
                        Layer
                    </button>
                    <button
                        type="button"
                        @click="copyShareLink()"
                        class="min-h-11 border-r border-[var(--hairline)] px-2 font-medium text-[var(--ink)]"
                    >
                        Tautan
                    </button>
                    <button
                        type="button"
                        @click="resetView()"
                        class="min-h-11 px-2 font-medium text-[var(--ink)]"
                    >
                        Reset
                    </button>
                </div>
            </div>

            {{-- =================================================================
                 MOBILE SLIDE-UP BOTTOM SHEETS (FILTER / LAYER / MARKER DETAIL)
                 ================================================================= --}}
            <div
                x-show="mobileSheet !== null"
                x-cloak
                @click="mobileSheet = null"
                class="absolute inset-0 z-[580] bg-black/25 lg:hidden"
                aria-hidden="true"
            ></div>

            {{-- Mobile Sheet 1: Filter, Daftar & Progres --}}
            <div
                x-show="mobileSheet === 'panel'"
                x-cloak
                role="dialog"
                aria-modal="true"
                aria-label="Filter dan daftar lokasi Leonida"
                class="absolute inset-x-0 bottom-0 z-[590] flex max-h-[68dvh] flex-col border-t-2 border-[var(--ink)] bg-[var(--ground)] lg:hidden"
            >
                <div class="flex items-center justify-between border-b border-[var(--hairline)] px-4 py-3">
                    <div class="flex items-center gap-2 font-mono text-xs">
                        <strong class="text-[var(--ink)]">Filter &amp; Progres</strong>
                        <span class="koval-tag tabular-nums" x-text="foundPercentage + '%'">0%</span>
                    </div>
                    <button
                        type="button"
                        @click="mobileSheet = null"
                        class="koval-mono inline-flex min-h-9 items-center border border-[var(--ink)] px-3 text-xs font-medium text-[var(--ink)]"
                    >
                        Tutup &times;
                    </button>
                </div>

                <div class="grid grid-cols-3 border-b border-[var(--hairline)] font-mono text-xs">
                    <button
                        type="button"
                        @click="desktopTab = 'filter'"
                        :class="desktopTab === 'filter' ? 'bg-[var(--ink)] text-[var(--ground)] font-semibold' : 'bg-[var(--ground)] text-[var(--body)]'"
                        class="min-h-10 border-r border-[var(--hairline)]"
                    >
                        Kategori
                    </button>
                    <button
                        type="button"
                        @click="desktopTab = 'list'"
                        :class="desktopTab === 'list' ? 'bg-[var(--ink)] text-[var(--ground)] font-semibold' : 'bg-[var(--ground)] text-[var(--body)]'"
                        class="min-h-10 border-r border-[var(--hairline)] tabular-nums"
                    >
                        Daftar (<span x-text="filteredMarkers.length">0</span>)
                    </button>
                    <button
                        type="button"
                        @click="desktopTab = 'progress'"
                        :class="desktopTab === 'progress' ? 'bg-[var(--ink)] text-[var(--ground)] font-semibold' : 'bg-[var(--ground)] text-[var(--body)]'"
                        class="min-h-10"
                    >
                        Progres
                    </button>
                </div>

                <div class="min-h-0 flex-1 overflow-y-auto p-4">
                    <div x-show="desktopTab === 'filter'" class="space-y-3">
                        <div class="flex items-center justify-between font-mono text-xs">
                            <span class="text-[var(--quiet)]">Pilih kategori pin</span>
                            <div class="flex gap-3">
                                <button type="button" @click="selectAllCategories()" class="underline text-[var(--ink)]">Semua</button>
                                <button type="button" @click="clearAllCategories()" class="text-[var(--quiet)]">Kosongkan</button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-1.5 sm:grid-cols-2">
                            @foreach ($categories as $cat)
                                <button
                                    type="button"
                                    @click="toggleCategory('{{ $cat['value'] }}')"
                                    :class="activeCategories.includes('{{ $cat['value'] }}') ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]' : 'border-[var(--border)] bg-[var(--ground)] text-[var(--body)]'"
                                    class="flex min-h-11 items-center justify-between border px-3 font-mono text-xs"
                                >
                                    <span class="flex items-center gap-2">
                                        <span class="border border-current px-1 text-[10px] font-bold">{{ $cat['code'] }}</span>
                                        <span>{{ $cat['label'] }}</span>
                                    </span>
                                    <span class="tabular-nums opacity-80">
                                        <span x-text="categoryFoundCount('{{ $cat['value'] }}')">0</span>/<span x-text="categoryTotalCount('{{ $cat['value'] }}')">{{ $cat['count'] }}</span>
                                    </span>
                                </button>
                            @endforeach
                        </div>

                        <label class="flex min-h-11 items-center gap-2.5 border-t border-[var(--hairline)] pt-2 font-mono text-xs text-[var(--ink)]">
                            <input type="checkbox" :checked="hideFound" @change="toggleHideFound()" class="h-4 w-4 border border-[var(--ink)] accent-[#111110]">
                            <span>Sembunyikan titik sudah ditemukan</span>
                        </label>
                    </div>

                    <div x-show="desktopTab === 'list'" class="space-y-2">
                        <div x-show="filteredMarkers.length === 0" class="koval-sheet--dashed p-4 text-center font-mono text-xs text-[var(--quiet)]">
                            Tidak ada titik lokasi yang cocok.
                        </div>
                        <div x-show="filteredMarkers.length > 0" class="divide-y divide-[var(--hairline)] border border-[var(--hairline)]">
                            <template x-for="m in filteredMarkers" :key="m.id">
                                <button
                                    type="button"
                                    @click="selectMarker(m)"
                                    class="flex min-h-12 w-full items-center justify-between gap-2.5 p-3 text-left active:bg-[var(--light)]"
                                >
                                    <div class="flex min-w-0 items-center gap-2.5">
                                        <span class="inline-flex h-6 w-7 shrink-0 items-center justify-center border border-[var(--ink)] bg-[var(--ink)] font-mono text-[10px] font-bold text-[var(--ground)]" x-text="m.code"></span>
                                        <div class="min-w-0">
                                            <p class="truncate text-xs font-semibold text-[var(--ink)]" :class="isFound(m.id) ? 'line-through opacity-55' : ''" x-text="m.title"></p>
                                            <p class="font-mono text-[10px] text-[var(--quiet)]" x-text="(m.region ? m.region + ' / ' : '') + m.category_label"></p>
                                        </div>
                                    </div>
                                    <span class="font-mono text-xs text-[var(--ink)]" aria-hidden="true">&#8599;</span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <div x-show="desktopTab === 'progress'" class="space-y-3">
                        <div class="koval-sheet--tinted p-3.5">
                            <div class="flex items-center justify-between font-mono text-xs">
                                <span class="text-[var(--quiet)]">Progres Eksplorasi Lokal</span>
                                <strong class="text-base text-[var(--ink)] tabular-nums" x-text="foundPercentage + '%'">0%</strong>
                            </div>
                            <div class="mt-2 h-2.5 border border-[var(--ink)] bg-[var(--ground)]">
                                <div class="h-full bg-[var(--ink)]" :style="'width:' + foundPercentage + '%'"></div>
                            </div>
                        </div>
                        <button
                            type="button"
                            @click="resetAllFound()"
                            class="min-h-11 w-full border border-[var(--border)] font-mono text-xs text-[var(--ink)]"
                            x-text="confirmResetFound ? 'Ketuk lagi untuk konfirmasi reset' : 'Reset checklist lokal'"
                        ></button>
                    </div>
                </div>
            </div>

            {{-- Mobile Sheet 2: Layer & Overlay Options --}}
            <div
                x-show="mobileSheet === 'layers'"
                x-cloak
                role="dialog"
                aria-modal="true"
                aria-label="Pengaturan lapisan peta Leonida"
                class="absolute inset-x-0 bottom-0 z-[590] border-t-2 border-[var(--ink)] bg-[var(--ground)] p-4 lg:hidden"
            >
                <div class="flex items-center justify-between border-b border-[var(--hairline)] pb-3">
                    <strong class="font-mono text-xs uppercase text-[var(--ink)]">Layer &amp; Tampilan Peta</strong>
                    <button type="button" @click="mobileSheet = null" class="koval-mono min-h-9 border border-[var(--ink)] px-3 text-xs">Tutup &times;</button>
                </div>

                <div class="mt-3 grid grid-cols-3 gap-2">
                    @foreach ($layers as $layer)
                        <button
                            type="button"
                            @click="setLayer('{{ $layer['id'] }}')"
                            :class="activeLayer === '{{ $layer['id'] }}' ? 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)] font-semibold' : 'border-[var(--border)] bg-[var(--ground)] text-[var(--ink)]'"
                            class="min-h-11 border px-2 font-mono text-xs"
                        >
                            {{ $layer['short_label'] }}
                        </button>
                    @endforeach
                </div>

                <div class="mt-4 space-y-2 border-t border-[var(--hairline)] pt-3 font-mono text-xs">
                    <label class="flex min-h-10 items-center justify-between">
                        <span>Batas &amp; Label Wilayah</span>
                        <input type="checkbox" :checked="showZones" @change="toggleZones()" class="h-4 w-4 border border-[var(--ink)] accent-[#111110]">
                    </label>
                    <label class="flex min-h-10 items-center justify-between">
                        <span>Grid Koordinat X/Y</span>
                        <input type="checkbox" :checked="showGrid" @change="toggleGrid()" class="h-4 w-4 border border-[var(--ink)] accent-[#111110]">
                    </label>
                    <label class="flex min-h-10 items-center justify-between">
                        <span>Sembunyikan Ditemukan</span>
                        <input type="checkbox" :checked="hideFound" @change="toggleHideFound()" class="h-4 w-4 border border-[var(--ink)] accent-[#111110]">
                    </label>
                </div>
            </div>

            {{-- Mobile Sheet 3: Thumb-Friendly Marker Detail --}}
            <div
                x-show="mobileSheet === 'marker' && selectedMarker"
                x-cloak
                role="dialog"
                aria-modal="true"
                aria-label="Detail titik lokasi Leonida"
                class="absolute inset-x-0 bottom-0 z-[590] max-h-[68dvh] overflow-y-auto border-t-2 border-[var(--ink)] bg-[var(--ground)] p-4 lg:hidden"
            >
                <template x-if="selectedMarker">
                    <div class="space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="koval-tag koval-tag--solid" x-text="selectedMarker.code + ' / ' + selectedMarker.category_label"></span>
                                <template x-if="selectedMarker.region">
                                    <span class="koval-tag" x-text="selectedMarker.region"></span>
                                </template>
                            </div>
                            <button
                                type="button"
                                @click="clearSelectedMarker()"
                                aria-label="Tutup detail"
                                class="koval-mono inline-flex h-9 w-9 shrink-0 items-center justify-center border border-[var(--ink)] text-sm"
                            >
                                &times;
                            </button>
                        </div>

                        <div>
                            <h2 class="text-base font-bold text-[var(--ink)]" x-text="selectedMarker.title"></h2>
                            <p class="mt-0.5 font-mono text-[11px] text-[var(--quiet)] tabular-nums" x-text="'X:' + Math.round(selectedMarker.lng) + ' / Y:' + Math.round(selectedMarker.lat)"></p>
                        </div>

                        <template x-if="selectedMarker.image_url">
                            <img :src="selectedMarker.image_url" :alt="selectedMarker.title" loading="lazy" class="aspect-video w-full border border-[var(--border)] object-cover">
                        </template>

                        <p class="text-sm leading-relaxed text-[var(--body)]" x-text="selectedMarker.description"></p>

                        <div x-show="selectedMarker.reward || selectedMarker.unlock_requirement" class="koval-sheet--tinted space-y-1 p-3 font-mono text-xs">
                            <template x-if="selectedMarker.reward">
                                <p class="text-[var(--ink)]"><strong>HADIAH:</strong> <span x-text="selectedMarker.reward"></span></p>
                            </template>
                            <template x-if="selectedMarker.unlock_requirement">
                                <p class="text-[var(--quiet)]"><strong>SYARAT:</strong> <span x-text="selectedMarker.unlock_requirement"></span></p>
                            </template>
                        </div>

                        <div class="grid grid-cols-2 gap-2 pt-1">
                            <button
                                type="button"
                                @click="toggleFound(selectedMarker.id)"
                                :class="isFound(selectedMarker.id) ? 'border-dashed border-[var(--ink)] bg-[var(--light)] text-[var(--ink)]' : 'border-[var(--ink)] bg-[var(--ink)] text-[var(--ground)]'"
                                class="col-span-2 min-h-11 border px-3 font-mono text-xs font-semibold"
                                x-text="isFound(selectedMarker.id) ? '[✓] Sudah ' + (selectedMarker.completion_verb || 'ditemukan') : 'Tandai sudah ditemukan'"
                            ></button>

                            <button
                                type="button"
                                @click="copyShareLink(selectedMarker)"
                                :class="selectedMarker.related_article_url ? '' : 'col-span-2'"
                                class="min-h-11 border border-[var(--ink)] bg-[var(--ground)] px-3 font-mono text-xs font-medium text-[var(--ink)]"
                            >
                                Salin tautan
                            </button>

                            <template x-if="selectedMarker.related_article_url">
                                <a
                                    :href="selectedMarker.related_article_url"
                                    class="min-h-11 inline-flex items-center justify-center border border-[var(--ink)] bg-[var(--ground)] px-3 font-mono text-xs font-semibold text-[var(--ink)]"
                                >
                                    Panduan &#8599;
                                </a>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- BELOW-MAP SEO INDEX WILAYAH & SLOT IKLAN CLS-SAFE (TIDAK MENUTUPI KANVAS PETA) --}}
        <div class="site-container space-y-8 py-8">
            <div class="grid gap-6 lg:grid-cols-12">
                <div class="koval-sheet p-5 lg:col-span-8">
                    <p class="koval-label">Indeks Wilayah Leonida</p>
                    <h2 class="mt-1.5 text-lg font-bold tracking-tight text-[var(--ink)]">
                        Jelajahi 7 Kawasan Utama Negara Bagian Leonida
                    </h2>
                    <p class="mt-1.5 text-sm leading-relaxed text-[var(--body)]">
                        Pilih kawasan di bawah untuk melompat langsung ke koordinat peta, aktifkan filter multi-kategori, dan bagikan tautan lokasi spesifik ke rekan mabar Anda.
                    </p>

                    <div class="mt-4 grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($regions as $reg)
                            <a
                                href="{{ route('map.index', ['region' => $reg['slug']]) }}"
                                @click.prevent="focusRegion(regions.find(r => r.slug === '{{ $reg['slug'] }}')); window.scrollTo({ top: 0, behavior: 'smooth' })"
                                class="group flex items-center justify-between border border-[var(--hairline)] bg-[var(--light)] px-3 py-2.5 transition-colors hover:border-[var(--ink)] hover:bg-[var(--ground)]"
                            >
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-semibold text-[var(--ink)]">{{ $reg['name'] }}</p>
                                    <p class="font-mono text-[10px] text-[var(--quiet)] tabular-nums">{{ $reg['marker_count'] }} titik terdata</p>
                                </div>
                                <span class="font-mono text-xs text-[var(--ink)]" aria-hidden="true">&#8599;</span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <aside class="koval-sheet--dashed flex flex-col justify-between p-5 lg:col-span-4">
                    <div>
                        <p class="koval-label">Pintasan &amp; Fitur Peta</p>
                        <h2 class="mt-1.5 text-base font-bold text-[var(--ink)]">Panduan Singkat Navigasi</h2>
                        <ul class="mt-3 space-y-2 text-xs leading-relaxed text-[var(--body)]">
                            <li><strong class="font-mono text-[var(--ink)]">[/]</strong> Fokus cepat ke kolom pencarian lokasi atau nama wilayah.</li>
                            <li><strong class="font-mono text-[var(--ink)]">[Layer]</strong> Ganti mode peta Standar, Kontras Tinggi, atau Taktis Gelap serta batas wilayah &amp; grid koordinat.</li>
                            <li><strong class="font-mono text-[var(--ink)]">[Tautan]</strong> Salin URL <em>deep-link</em> koordinat atau pin tertentu untuk dibagikan ke forum &amp; Discord.</li>
                            <li><strong class="font-mono text-[var(--ink)]">[Progres]</strong> Checklist penemuan tersimpan otomatis di perangkat tanpa perlu akun.</li>
                        </ul>
                    </div>

                    <div class="mt-4 border-t border-[var(--hairline)] pt-3">
                        <a href="{{ route('articles.index', 'guides') }}" class="koval-link font-mono text-xs text-[var(--ink)]">
                            Lihat semua panduan misi &amp; lokasi &rarr;
                        </a>
                    </div>
                </aside>
            </div>

            <x-ad-slot format="horizontal" label="Iklan Peta Interaktif Leonida" />
        </div>
    </section>
</x-app-layout>
