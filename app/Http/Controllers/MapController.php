<?php

namespace App\Http\Controllers;

use App\Enums\MapMarkerCategory;
use App\Models\MapMarker;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class MapController extends Controller
{
    public function index(): View
    {
        $categories = collect(MapMarkerCategory::cases())->map(fn (MapMarkerCategory $cat): array => [
            'value' => $cat->value,
            'label' => $cat->label(),
            'color' => $cat->color(),
            'code' => $cat->code(),
        ])->all();

        return view('map.index', [
            'categories' => $categories,
            'jsonLd' => [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Peta Interaktif Leonida', 'item' => route('map.index')],
                ],
            ],
        ]);
    }

    public function markers(): JsonResponse
    {
        $payload = Cache::remember('map.active_markers_json', 3600, function (): array {
            return MapMarker::query()
                ->active()
                ->orderBy('category')
                ->orderBy('title')
                ->get()
                ->map(function (MapMarker $marker): array {
                    $meta = $marker->metadata_json ?? [];
                    $relatedUrl = null;

                    if (! empty($meta['related_article_section']) && ! empty($meta['related_article_slug'])) {
                        $relatedUrl = route('articles.show', [
                            'section' => $meta['related_article_section'],
                            'slug' => $meta['related_article_slug'],
                        ]);
                    }

                    return [
                        'id' => $marker->id,
                        'category' => $marker->category->value,
                        'category_label' => $marker->category->label(),
                        'color' => $marker->category->color(),
                        'code' => $marker->category->code(),
                        'title' => $marker->title,
                        'description' => $marker->description,
                        'lat' => (float) $marker->lat_coord,
                        'lng' => (float) $marker->lng_coord,
                        'image_url' => $marker->imageUrl(),
                        'region' => $meta['region'] ?? null,
                        'reward' => $meta['reward'] ?? null,
                        'unlock_requirement' => $meta['unlock_requirement'] ?? null,
                        'related_article_url' => $relatedUrl,
                    ];
                })
                ->all();
        });

        return response()->json(['markers' => $payload]);
    }
}
