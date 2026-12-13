<?php

namespace Tests\Feature;

use App\Enums\MapMarkerCategory;
use App\Enums\UserRole;
use App\Models\MapMarker;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class InteractiveMapTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_map_page_renders_seo_schema_canonical_single_h1_viewport_lock_and_safe_lscache(): void
    {
        $response = $this->get('/peta?marker=1&at=780,1450,1&layer=tactical&categories=senjata');

        $response->assertOk()
            ->assertHeader('X-LiteSpeed-Cache-Control', 'public, max-age=600')
            ->assertHeader('X-LiteSpeed-Tag', 'page,module_map')
            ->assertSee('<link rel="canonical" href="'.route('map.index').'">', false)
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee('"@type":"WebApplication"', false)
            ->assertSee('Peta Interaktif Negara Bagian Leonida')
            ->assertSee('h-dvh flex-col overflow-hidden', false)
            ->assertSee('Unofficial fan site', false)
            ->assertDontSee('<footer', false)
            ->assertDontSee('Indeks Wilayah Leonida')
            ->assertDontSee('<meta name="csrf-token"', false);

        $html = $response->getContent();
        $this->assertSame(1, preg_match_all('/<h1\b/i', (string) $html));
    }

    public function test_authenticated_user_never_receives_public_cache_header_on_map(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/peta')
            ->assertOk()
            ->assertHeader('X-LiteSpeed-Cache-Control', 'no-cache');

        $this->actingAs($user)
            ->getJson('/peta/markers.json')
            ->assertOk()
            ->assertHeader('X-LiteSpeed-Cache-Control', 'no-cache');
    }

    public function test_markers_endpoint_returns_enriched_schema_excludes_inactive_and_supports_filters(): void
    {
        $admin = User::query()->where('role', UserRole::Admin)->firstOrFail();

        MapMarker::query()->create([
            'created_by' => $admin->id,
            'category' => MapMarkerCategory::Senjata,
            'title' => 'Pin Nonaktif Rahasia',
            'description' => 'Pin ini tidak boleh muncul di endpoint publik.',
            'lat_coord' => 500.0,
            'lng_coord' => 500.0,
            'is_active' => false,
        ]);

        Cache::forget('map.active_markers_json');

        $all = $this->getJson('/peta/markers.json')
            ->assertOk()
            ->assertHeader('X-LiteSpeed-Tag', 'page,module_map')
            ->assertJsonStructure([
                'meta' => ['total', 'filtered', 'bounds', 'tile_mode', 'layers', 'quick_filters', 'regions'],
                'categories' => [['value', 'label', 'code', 'group', 'priority', 'completion_verb', 'count']],
                'markers' => [['id', 'category', 'category_label', 'group', 'code', 'icon', 'title', 'description', 'lat', 'lng', 'region_slug']],
            ]);

        $allMarkers = $all->json('markers');
        $this->assertGreaterThanOrEqual(50, count($allMarkers));
        $this->assertSame(count($allMarkers), $all->json('meta.total'));
        $this->assertFalse(collect($allMarkers)->contains('title', 'Pin Nonaktif Rahasia'));
        $this->assertArrayNotHasKey('created_by', $allMarkers[0]);

        // Multi-category filter + invalid category safely ignored
        $byCat = $this->getJson('/peta/markers.json?categories=senjata,toko,invalid_hack')
            ->assertOk();
        $catValues = collect($byCat->json('markers'))->pluck('category')->unique()->values()->all();
        $this->assertNotEmpty($catValues);
        foreach ($catValues as $val) {
            $this->assertContains($val, ['senjata', 'toko']);
        }

        // Region filter supports aliases ("grass-rivers" -> "Grassrivers")
        $byRegion = $this->getJson('/peta/markers.json?region=grass-rivers')
            ->assertOk();
        $regionMarkers = $byRegion->json('markers');
        $this->assertNotEmpty($regionMarkers);
        foreach ($regionMarkers as $marker) {
            $this->assertSame('grassrivers', $marker['region_slug']);
        }

        // Instant search query filter
        $bySearch = $this->getJson('/peta/markers.json?q=Hotel+Art+Deco')
            ->assertOk();
        $this->assertNotEmpty($bySearch->json('markers'));
        $this->assertStringContainsString('Art Deco', $bySearch->json('markers.0.title'));
    }

    public function test_malicious_marker_metadata_cannot_produce_unsafe_related_article_url(): void
    {
        $admin = User::query()->where('role', UserRole::Admin)->firstOrFail();

        $unsafe = MapMarker::query()->create([
            'created_by' => $admin->id,
            'category' => MapMarkerCategory::EasterEgg,
            'title' => 'Pin Uji Sanitasi <script>alert(1)</script>',
            'description' => 'Deskripsi uji keamanan dengan payload <b>HTML</b>.',
            'lat_coord' => 650.0,
            'lng_coord' => 1100.0,
            'metadata_json' => [
                'region' => 'Vice City',
                'related_article_section' => 'javascript',
                'related_article_slug' => '../evil/xss',
            ],
            'is_active' => true,
        ]);

        Cache::forget('map.active_markers_json');

        $response = $this->getJson('/peta/markers.json')->assertOk();
        $found = collect($response->json('markers'))->firstWhere('id', $unsafe->id);

        $this->assertNotNull($found);
        $this->assertNull($found['related_article_url']);
    }

    public function test_tile_pyramid_auto_detection_works_and_blocks_unsafe_manifest_templates(): void
    {
        $tempPublic = storage_path('framework/testing/map-tiles-public');
        $tilesDir = $tempPublic.'/images/map-tiles';
        @mkdir($tilesDir, 0775, true);

        try {
            config()->set('app.public_path', $tempPublic);

            // Safe relative template enables tile mode
            file_put_contents($tilesDir.'/manifest.json', json_encode([
                'template' => '{layer}/{z}/{x}/{y}.webp',
                'tileSize' => 256,
                'minZoom' => 0,
                'maxZoom' => 4,
            ]));

            $this->getJson('/peta/markers.json')
                ->assertOk()
                ->assertJsonPath('meta.tile_mode', 'tiles');

            // Path traversal or external URL must fall back safely to single WebP image mode
            file_put_contents($tilesDir.'/manifest.json', json_encode([
                'template' => 'https://evil.example/{z}/{x}/{y}.webp',
            ]));

            $this->getJson('/peta/markers.json')
                ->assertOk()
                ->assertJsonPath('meta.tile_mode', 'image');
        } finally {
            @unlink($tilesDir.'/manifest.json');
            @rmdir($tilesDir);
            @rmdir($tempPublic.'/images');
            @rmdir($tempPublic);
        }
    }

    public function test_admin_marker_creation_purges_map_cache_and_homepage_teaser_reflects_new_features(): void
    {
        $admin = User::query()->where('role', UserRole::Admin)->firstOrFail();

        // Warm caches first
        $this->getJson('/peta/markers.json')->assertOk();
        $this->get('/')->assertOk();
        $this->assertTrue(Cache::has('map.active_markers_json'));
        $this->assertTrue(Cache::has('home.stats'));

        $this->actingAs($admin)
            ->post(route('admin.map-markers.store'), [
                'category' => MapMarkerCategory::LokasiPenting->value,
                'title' => 'Menara Mercusuar Baru Leonida',
                'description' => 'Titik pantau pesisir selatan Leonida untuk uji purge cache.',
                'lat_coord' => 300.5,
                'lng_coord' => 1150.25,
                'region' => 'Leonida Keys',
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.map-markers.index'));

        $this->assertFalse(Cache::has('map.active_markers_json'));
        $this->assertFalse(Cache::has('home.stats'));

        $this->getJson('/peta/markers.json')
            ->assertOk()
            ->assertJsonFragment(['title' => 'Menara Mercusuar Baru Leonida']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Buka peta Leonida')
            ->assertSee('pencarian instan', false)
            ->assertSee('filter multi-kategori', false)
            ->assertSee('checklist progres lokal', false)
            ->assertSee('8 WILAYAH');
    }
}
