<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MapMarkerCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMapMarkerRequest;
use App\Models\MapMarker;
use App\Services\ImageOptimizationService;
use App\Services\LiteSpeedPurgeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MapMarkerAdminController extends Controller
{
    public function index(): View
    {
        $markers = MapMarker::query()
            ->with('creator:id,name')
            ->latest()
            ->paginate(20);

        return view('admin.map-markers.index', [
            'markers' => $markers,
            'categories' => MapMarkerCategory::cases(),
        ]);
    }

    public function create(): View
    {
        return view('admin.map-markers.form', [
            'marker' => null,
            'categories' => MapMarkerCategory::cases(),
        ]);
    }

    public function store(
        StoreMapMarkerRequest $request,
        ImageOptimizationService $images,
        LiteSpeedPurgeService $purge,
    ): RedirectResponse {
        $validated = $request->validated();

        $imagePath = null;
        if ($request->hasFile('image')) {
            $stored = $images->storeAsWebp($request->file('image'), 'maps', maxWidth: 1000, maxBytes: 307200);
            $imagePath = $stored['path'];
        }

        MapMarker::query()->create([
            'created_by' => $request->user()->id,
            'category' => MapMarkerCategory::from($validated['category']),
            'title' => trim($validated['title']),
            'description' => trim($validated['description']),
            'lat_coord' => (float) $validated['lat_coord'],
            'lng_coord' => (float) $validated['lng_coord'],
            'image_path' => $imagePath,
            'metadata_json' => $this->buildMetadata($validated),
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ]);

        $purge->forgetAppCaches('map.active_markers_json', 'home.stats');
        $purge->purgeTags(['module_map', 'home']);

        return redirect()->route('admin.map-markers.index')->with('success', 'Pin lokasi Leonida berhasil ditambahkan.');
    }

    public function edit(MapMarker $mapMarker): View
    {
        return view('admin.map-markers.form', [
            'marker' => $mapMarker,
            'categories' => MapMarkerCategory::cases(),
        ]);
    }

    public function update(
        StoreMapMarkerRequest $request,
        MapMarker $mapMarker,
        ImageOptimizationService $images,
        LiteSpeedPurgeService $purge,
    ): RedirectResponse {
        $validated = $request->validated();

        $imagePath = $mapMarker->image_path;
        if ($request->hasFile('image')) {
            $old = $mapMarker->image_path;
            $stored = $images->storeAsWebp($request->file('image'), 'maps', maxWidth: 1000, maxBytes: 307200);
            $imagePath = $stored['path'];
            $images->deleteIfExists($old);
        }

        $mapMarker->update([
            'category' => MapMarkerCategory::from($validated['category']),
            'title' => trim($validated['title']),
            'description' => trim($validated['description']),
            'lat_coord' => (float) $validated['lat_coord'],
            'lng_coord' => (float) $validated['lng_coord'],
            'image_path' => $imagePath,
            'metadata_json' => $this->buildMetadata($validated),
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ]);

        $purge->forgetAppCaches('map.active_markers_json', 'home.stats');
        $purge->purgeTags(['module_map', 'home']);

        return redirect()->route('admin.map-markers.index')->with('success', 'Pin lokasi berhasil diperbarui.');
    }

    public function destroy(
        MapMarker $mapMarker,
        ImageOptimizationService $images,
        LiteSpeedPurgeService $purge,
    ): RedirectResponse {
        $images->deleteIfExists($mapMarker->image_path);
        $mapMarker->delete();

        $purge->forgetAppCaches('map.active_markers_json', 'home.stats');
        $purge->purgeTags(['module_map', 'home']);

        return redirect()->route('admin.map-markers.index')->with('success', 'Pin lokasi dihapus.');
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>|null
     */
    private function buildMetadata(array $validated): ?array
    {
        $meta = array_filter([
            'region' => ! empty($validated['region']) ? trim((string) $validated['region']) : null,
            'reward' => ! empty($validated['reward']) ? trim((string) $validated['reward']) : null,
            'unlock_requirement' => ! empty($validated['unlock_requirement']) ? trim((string) $validated['unlock_requirement']) : null,
            'related_article_section' => $validated['related_article_section'] ?? null,
            'related_article_slug' => $validated['related_article_slug'] ?? null,
        ], fn ($v): bool => $v !== null && $v !== '');

        return $meta !== [] ? $meta : null;
    }
}
