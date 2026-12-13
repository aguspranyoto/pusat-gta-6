<?php

namespace App\Http\Controllers;

use App\Enums\MapMarkerCategory;
use App\Models\MapMarker;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MapController extends Controller
{
    private const ALLOWED_ARTICLE_SECTIONS = ['berita', 'lore', 'guides', 'cheats'];

    private const ALLOWED_ICONS = [
        'landmark', 'airport', 'safehouse', 'shop', 'mission', 'race',
        'weapon', 'car', 'boat', 'stunt', 'card', 'chest', 'camera',
        'easter_egg', 'restricted',
    ];

    public function index(): View
    {
        $cachedMarkers = $this->getCachedMarkers();
        $categories = $this->buildCategoriesPayload($cachedMarkers);
        $groupedCategories = $this->groupCategories($categories);
        $regions = $this->buildRegionsPayload($cachedMarkers);
        $tileConfig = $this->resolveTileConfig();

        $mapConfig = [
            'markersUrl' => route('map.markers'),
            'pageUrl' => route('map.index'),
            'mapImageUrl' => asset((string) config('map.fallback_image', 'images/leonida-map.webp')),
            'oceanColor' => (string) config('map.ocean_color', '#43f6d5'),
            'logicalSize' => (int) config('map.logical_size', 1400),
            'bounds' => config('map.bounds', [[0, 0], [1400, 1400]]),
            'maxBounds' => config('map.max_bounds', [[-120, -160], [1520, 1560]]),
            'defaultCenter' => config('map.default_center', [720, 740]),
            'defaultZoom' => (float) config('map.default_zoom', 2.5),
            'minZoom' => (float) config('map.min_zoom', 1),
            'maxZoom' => (float) config('map.max_zoom', 5),
            'zoomSnap' => (float) config('map.zoom_snap', 0.25),
            'tiles' => $tileConfig,
            'layers' => config('map.layers', []),
            'quickFilters' => config('map.quick_filters', []),
            'categories' => $categories,
            'regions' => $regions,
        ];

        $jsonLd = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Peta Interaktif Leonida', 'item' => route('map.index')],
                ],
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'WebApplication',
                'name' => 'Peta Interaktif Negara Bagian Leonida — PusatGTA6.id',
                'description' => 'Peta interaktif GTA 6 Leonida berbahasa Indonesia dengan pencarian instan, filter multi-kategori, batas wilayah, tautan deep-link koordinat, dan checklist progres lokal.',
                'url' => route('map.index'),
                'applicationCategory' => 'GameApplication',
                'operatingSystem' => 'Any',
                'inLanguage' => 'id-ID',
                'isAccessibleForFree' => true,
                'offers' => [
                    '@type' => 'Offer',
                    'price' => '0',
                    'priceCurrency' => 'IDR',
                ],
            ],
        ];

        return view('map.index', [
            'categories' => $categories,
            'groupedCategories' => $groupedCategories,
            'quickFilters' => config('map.quick_filters', []),
            'regions' => $regions,
            'layers' => config('map.layers', []),
            'totalMarkers' => count($cachedMarkers),
            'tileMode' => $tileConfig['mode'],
            'mapConfig' => $mapConfig,
            'jsonLd' => $jsonLd,
        ]);
    }

    public function markers(Request $request): JsonResponse
    {
        $allMarkers = $this->getCachedMarkers();
        $filtered = $this->applyQueryFilters($allMarkers, $request);
        $tileConfig = $this->resolveTileConfig();

        return response()->json([
            'meta' => [
                'total' => count($allMarkers),
                'filtered' => count($filtered),
                'bounds' => config('map.bounds', [[0, 0], [1400, 2000]]),
                'tile_mode' => $tileConfig['mode'],
                'layers' => config('map.layers', []),
                'quick_filters' => config('map.quick_filters', []),
                'regions' => $this->buildRegionsPayload($allMarkers),
            ],
            'categories' => $this->buildCategoriesPayload($allMarkers),
            'markers' => $filtered,
        ]);
    }

    /**
     * Only caches primitive arrays (compliant with Laravel 13 serializable_classes = false).
     *
     * @return list<array<string, mixed>>
     */
    private function getCachedMarkers(): array
    {
        /** @var list<array<string, mixed>> */
        return Cache::remember('map.active_markers_json', 3600, function (): array {
            return MapMarker::query()
                ->active()
                ->orderBy('category')
                ->orderBy('title')
                ->get()
                ->map(function (MapMarker $marker): array {
                    $meta = is_array($marker->metadata_json) ? $marker->metadata_json : [];
                    $region = isset($meta['region']) && is_string($meta['region']) ? trim($meta['region']) : null;
                    $region = $region !== '' ? $region : null;

                    return [
                        'id' => $marker->id,
                        'category' => $marker->category->value,
                        'category_label' => $marker->category->label(),
                        'group' => $marker->category->group(),
                        'group_label' => $marker->category->groupLabel(),
                        'color' => $marker->category->color(),
                        'code' => $marker->category->code(),
                        'icon' => $this->resolveIconType($marker->category, $meta),
                        'priority' => $marker->category->priority(),
                        'completion_verb' => $marker->category->completionVerb(),
                        'title' => $marker->title,
                        'description' => $marker->description,
                        'lat' => (float) $marker->lat_coord,
                        'lng' => (float) $marker->lng_coord,
                        'image_url' => $this->sanitizeAssetUrl($marker->imageUrl()),
                        'region' => $region,
                        'region_slug' => $region !== null ? Str::slug($region) : null,
                        'reward' => isset($meta['reward']) && is_string($meta['reward']) ? trim($meta['reward']) : null,
                        'unlock_requirement' => isset($meta['unlock_requirement']) && is_string($meta['unlock_requirement']) ? trim($meta['unlock_requirement']) : null,
                        'related_article_url' => $this->buildSafeArticleUrl(
                            isset($meta['related_article_section']) && is_string($meta['related_article_section']) ? $meta['related_article_section'] : null,
                            isset($meta['related_article_slug']) && is_string($meta['related_article_slug']) ? $meta['related_article_slug'] : null,
                        ),
                    ];
                })
                ->values()
                ->all();
        });
    }

    /**
     * @param  list<array<string, mixed>>  $markers
     * @return list<array<string, mixed>>
     */
    private function applyQueryFilters(array $markers, Request $request): array
    {
        $rawCategories = $request->query('categories', $request->query('category'));
        $allowedCategories = [];

        if (is_string($rawCategories) && trim($rawCategories) !== '') {
            foreach (explode(',', $rawCategories) as $part) {
                $enum = MapMarkerCategory::tryFrom(trim($part));
                if ($enum !== null) {
                    $allowedCategories[] = $enum->value;
                }
            }
            $allowedCategories = array_values(array_unique($allowedCategories));
        } elseif (is_array($rawCategories)) {
            foreach ($rawCategories as $part) {
                if (! is_string($part)) {
                    continue;
                }
                $enum = MapMarkerCategory::tryFrom(trim($part));
                if ($enum !== null) {
                    $allowedCategories[] = $enum->value;
                }
            }
            $allowedCategories = array_values(array_unique($allowedCategories));
        }

        $regionFilter = is_string($request->query('region'))
            ? Str::slug(mb_substr(trim($request->query('region')), 0, 80))
            : '';

        $resolvedRegionNames = $this->resolveRegionAliases($regionFilter);

        $search = is_string($request->query('q'))
            ? mb_strtolower(mb_substr(trim($request->query('q')), 0, 80))
            : '';

        if ($allowedCategories === [] && $regionFilter === '' && $search === '') {
            return $markers;
        }

        return array_values(array_filter($markers, function (array $marker) use ($allowedCategories, $regionFilter, $resolvedRegionNames, $search): bool {
            if ($allowedCategories !== [] && ! in_array($marker['category'], $allowedCategories, true)) {
                return false;
            }

            if ($regionFilter !== '') {
                $markerRegionSlug = (string) ($marker['region_slug'] ?? '');
                if ($markerRegionSlug !== $regionFilter && ! in_array($markerRegionSlug, $resolvedRegionNames, true)) {
                    return false;
                }
            }

            if ($search !== '') {
                $haystack = mb_strtolower(implode(' ', array_filter([
                    (string) $marker['title'],
                    (string) $marker['description'],
                    (string) ($marker['region'] ?? ''),
                    (string) $marker['category_label'],
                    (string) ($marker['reward'] ?? ''),
                ])));

                if (! str_contains($haystack, $search)) {
                    return false;
                }
            }

            return true;
        }));
    }

    /**
     * @param  list<array<string, mixed>>  $markers
     * @return list<array<string, mixed>>
     */
    private function buildCategoriesPayload(array $markers): array
    {
        $counts = [];
        foreach ($markers as $marker) {
            $cat = (string) $marker['category'];
            $counts[$cat] = ($counts[$cat] ?? 0) + 1;
        }

        return array_map(static fn (MapMarkerCategory $cat): array => [
            'value' => $cat->value,
            'label' => $cat->label(),
            'color' => $cat->color(),
            'code' => $cat->code(),
            'group' => $cat->group(),
            'group_label' => $cat->groupLabel(),
            'priority' => $cat->priority(),
            'completion_verb' => $cat->completionVerb(),
            'count' => $counts[$cat->value] ?? 0,
        ], MapMarkerCategory::cases());
    }

    /**
     * @param  list<array<string, mixed>>  $categories
     * @return list<array{id: string, label: string, items: list<array<string, mixed>>}>
     */
    private function groupCategories(array $categories): array
    {
        $grouped = [];

        foreach ($categories as $cat) {
            $groupId = (string) $cat['group'];
            if (! isset($grouped[$groupId])) {
                $grouped[$groupId] = [
                    'id' => $groupId,
                    'label' => (string) $cat['group_label'],
                    'items' => [],
                ];
            }
            $grouped[$groupId]['items'][] = $cat;
        }

        return array_values($grouped);
    }

    /**
     * @param  list<array<string, mixed>>  $markers
     * @return list<array<string, mixed>>
     */
    private function buildRegionsPayload(array $markers): array
    {
        $counts = [];
        foreach ($markers as $marker) {
            $slug = (string) ($marker['region_slug'] ?? '');
            if ($slug !== '') {
                $counts[$slug] = ($counts[$slug] ?? 0) + 1;
            }
        }

        /** @var list<array<string, mixed>> $regions */
        $regions = config('map.regions', []);

        return array_map(function (array $region) use ($counts): array {
            $slug = (string) $region['slug'];

            return [
                'slug' => $slug,
                'name' => (string) $region['name'],
                'center' => $region['center'],
                'zoom' => (float) ($region['zoom'] ?? 0.5),
                'description' => (string) ($region['description'] ?? ''),
                'aliases' => array_values(array_map('strval', (array) ($region['aliases'] ?? []))),
                'polygon' => $region['polygon'],
                'marker_count' => $counts[$slug] ?? 0,
                'related_article_url' => $this->buildSafeArticleUrl(
                    isset($region['related_article_section']) && is_string($region['related_article_section']) ? $region['related_article_section'] : null,
                    isset($region['related_article_slug']) && is_string($region['related_article_slug']) ? $region['related_article_slug'] : null,
                ),
            ];
        }, $regions);
    }

    /**
     * Detect static XYZ tile pyramid under public/images/map-tiles/ (compatible with Hostinger APP_PUBLIC_PATH).
     * Falls back automatically to single WebP imageOverlay when no tile pyramid is deployed yet.
     *
     * @return array<string, mixed>
     */
    private function resolveTileConfig(): array
    {
        $publicRoot = rtrim((string) (config('app.public_path') ?: public_path()), '/');
        $tileDirRel = trim((string) config('map.tiles.directory', 'images/map-tiles'), '/');
        $tileDirAbs = $publicRoot.'/'.$tileDirRel;
        $manifestPath = $tileDirAbs.'/'.config('map.tiles.manifest_file', 'manifest.json');

        if (is_file($manifestPath)) {
            $decoded = json_decode((string) file_get_contents($manifestPath), true);
            if (is_array($decoded) && ! empty($decoded['template']) && is_string($decoded['template'])) {
                $template = ltrim($decoded['template'], '/');
                // Guard against external/protocol-relative tile URLs or path traversal
                if (! str_contains($template, '..') && ! preg_match('#^(?:https?:)?//#i', $template)) {
                    return [
                        'mode' => 'tiles',
                        'template' => asset($tileDirRel.'/'.$template),
                        'tileSize' => max(128, min(512, (int) ($decoded['tileSize'] ?? config('map.tiles.tile_size', 256)))),
                        'minZoom' => (int) ($decoded['minZoom'] ?? config('map.tiles.min_zoom', 0)),
                        'maxZoom' => (int) ($decoded['maxZoom'] ?? config('map.tiles.max_zoom', 4)),
                    ];
                }
            }
        }

        $ext = (string) config('map.tiles.extension', 'webp');
        if (is_file($tileDirAbs."/clean/0/0/0.{$ext}")) {
            return [
                'mode' => 'tiles',
                'template' => asset($tileDirRel)."/{layer}/{z}/{x}/{y}.{$ext}",
                'tileSize' => (int) config('map.tiles.tile_size', 256),
                'minZoom' => (int) config('map.tiles.min_zoom', 0),
                'maxZoom' => (int) config('map.tiles.max_zoom', 4),
            ];
        }

        return [
            'mode' => 'image',
            'template' => null,
            'tileSize' => (int) config('map.tiles.tile_size', 256),
            'minZoom' => (int) config('map.tiles.min_zoom', 0),
            'maxZoom' => (int) config('map.tiles.max_zoom', 4),
        ];
    }

    /**
     * @return list<string>
     */
    private function resolveRegionAliases(string $slug): array
    {
        if ($slug === '') {
            return [];
        }

        $matched = [$slug];
        /** @var list<array<string, mixed>> $regions */
        $regions = config('map.regions', []);

        foreach ($regions as $region) {
            $regionSlug = (string) ($region['slug'] ?? '');
            $aliasSlugs = array_map(static fn (string $a): string => Str::slug($a), (array) ($region['aliases'] ?? []));

            if ($regionSlug === $slug || in_array($slug, $aliasSlugs, true)) {
                $matched[] = $regionSlug;
                foreach ($aliasSlugs as $aliasSlug) {
                    $matched[] = $aliasSlug;
                }
            }
        }

        return array_values(array_unique(array_filter($matched)));
    }

    private function buildSafeArticleUrl(?string $section, ?string $slug): ?string
    {
        if ($section === null || $slug === null) {
            return null;
        }

        $section = trim($section);
        $slug = trim($slug);

        if (! in_array($section, self::ALLOWED_ARTICLE_SECTIONS, true)) {
            return null;
        }

        if (preg_match('/^[a-z0-9-]+$/', $slug) !== 1) {
            return null;
        }

        return route('articles.show', [
            'section' => $section,
            'slug' => $slug,
        ]);
    }

    private function sanitizeAssetUrl(?string $url): ?string
    {
        if ($url === null || trim($url) === '') {
            return null;
        }

        $trimmed = trim($url);
        if (str_starts_with($trimmed, '/') || str_starts_with($trimmed, 'https://') || str_starts_with($trimmed, 'http://')) {
            return $trimmed;
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $meta
     */
    private function resolveIconType(MapMarkerCategory $category, array $meta): string
    {
        $raw = isset($meta['icon']) && is_string($meta['icon']) ? trim(strtolower($meta['icon'])) : '';
        if ($raw !== '' && in_array($raw, self::ALLOWED_ICONS, true)) {
            return $raw;
        }

        return match ($category) {
            MapMarkerCategory::MisiRahasia => 'mission',
            MapMarkerCategory::Toko => 'shop',
            MapMarkerCategory::Senjata => 'weapon',
            MapMarkerCategory::KendaraanLangka => 'car',
            MapMarkerCategory::EasterEgg => 'easter_egg',
            MapMarkerCategory::Collectible => 'card',
            MapMarkerCategory::LokasiPenting => 'landmark',
        };
    }
}
