<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\FanArt;
use App\Models\Mod;
use App\Models\SponsoredSlot;
use App\Models\Thread;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicRoutesAndSeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_homepage_renders_seo_json_ld_disclaimer_and_safe_lscache_for_guests(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertHeader('X-LiteSpeed-Cache-Control', 'public, max-age=300')
            ->assertSee('PusatGTA6.id')
            ->assertSee('unofficial fan site', false)
            ->assertSee('"@type":"WebSite"', false)
            ->assertSee('"@type":"Organization"', false)
            ->assertDontSee('<meta name="csrf-token"', false);
    }

    public function test_authenticated_user_never_receives_public_lscache_header(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');

        $response->assertOk()
            ->assertHeader('X-LiteSpeed-Cache-Control', 'no-cache');
    }

    public function test_all_article_sections_and_detail_pages_include_json_ld_and_infobox(): void
    {
        foreach (['berita', 'lore', 'guides', 'cheats'] as $section) {
            $this->get("/{$section}")
                ->assertOk()
                ->assertSee('"@type":"BreadcrumbList"', false);
        }

        $loreArticle = Article::query()->where('slug', 'profil-lengkap-lucia-protagonis-gta-6')->firstOrFail();

        $this->get($loreArticle->publicUrl())
            ->assertOk()
            ->assertSee('Dossier Ensiklopedia')
            ->assertSee('Daftar Isi')
            ->assertSee('"@type":"Article"', false)
            ->assertSee('og:image', false);
    }

    public function test_forum_routes_canonical_redirect_and_qa_page_schema(): void
    {
        $this->get('/forum')->assertOk();
        $this->get('/forum/tanya-jawab-panduan')->assertOk();

        $qaThread = Thread::query()
            ->whereNotNull('best_answer_reply_id')
            ->with('category')
            ->firstOrFail();

        // Wrong slug must 301 redirect to canonical URL
        $this->get("/forum/{$qaThread->category->slug}/{$qaThread->id}-slug-lama-salah")
            ->assertRedirect($qaThread->canonicalUrl())
            ->assertStatus(301);

        // Canonical Q&A thread must output QAPage + acceptedAnswer JSON-LD
        $this->get($qaThread->canonicalUrl())
            ->assertOk()
            ->assertSee('"@type":"QAPage"', false)
            ->assertSee('"acceptedAnswer"', false)
            ->assertSee('BEST ANSWER');
    }

    public function test_mods_gallery_map_search_and_legal_pages_load_cleanly(): void
    {
        $this->get('/mods')->assertOk();

        $approvedMod = Mod::query()->approved()->firstOrFail();
        $initialDownloads = $approvedMod->downloads_count;

        $this->get(route('mods.show', $approvedMod))
            ->assertOk()
            ->assertSee('"@type":"SoftwareApplication"', false);

        $this->get(route('mods.download', $approvedMod))
            ->assertStatus(302)
            ->assertRedirect($approvedMod->external_download_url);

        $this->assertSame($initialDownloads + 1, $approvedMod->refresh()->downloads_count);

        // Pending mod must return 404 to guest
        $pendingMod = Mod::query()->where('status', 'pending')->firstOrFail();
        $this->get(route('mods.show', $pendingMod))->assertNotFound();

        $this->get('/galeri')->assertOk();
        $approvedArt = FanArt::query()->approved()->firstOrFail();
        $this->get(route('gallery.show', $approvedArt))
            ->assertOk()
            ->assertSee('"@type":"VisualArtwork"', false);

        $this->get('/peta')->assertOk();
        $this->getJson('/peta/markers.json')
            ->assertOk()
            ->assertJsonStructure(['markers' => [['id', 'category', 'title', 'lat', 'lng']]]);

        $this->get('/cari?q=Lucia')
            ->assertOk()
            ->assertSee('noindex, follow', false)
            ->assertSee('Lucia');

        foreach (['/tentang', '/disclaimer', '/kebijakan-privasi', '/ketentuan-layanan', '/kontak', '/iklan'] as $legalUrl) {
            $this->get($legalUrl)->assertOk();
        }

        // Sponsored slot click tracking increments clicks_count and redirects 302
        $slot = SponsoredSlot::query()->firstOrFail();
        $initialClicks = $slot->clicks_count;
        $this->get(route('sponsored.click', $slot))
            ->assertStatus(302)
            ->assertRedirect($slot->target_url);
        $this->assertSame($initialClicks + 1, $slot->refresh()->clicks_count);

        $this->get('/halaman-tidak-ada-sama-sekali')
            ->assertNotFound()
            ->assertDontSee('Google AdSense');
    }

    public function test_sitemap_generate_command_builds_valid_xml_without_pending_ugc(): void
    {
        $this->artisan('sitemap:generate')->assertExitCode(0);

        $sitemapPath = public_path('sitemap.xml');
        $this->assertFileExists($sitemapPath);

        $xml = (string) file_get_contents($sitemapPath);
        $this->assertStringContainsString('<urlset', $xml);
        $this->assertStringContainsString('profil-lengkap-lucia-protagonis-gta-6', $xml);
        $this->assertStringContainsString('paket-livery-angkot-dan-ojol-vice-city', $xml);
        // Pending mod and pending fan art MUST NOT appear in sitemap
        $this->assertStringNotContainsString('warung-nusantara-vice-beach-map-addon', $xml);
        $this->assertStringNotContainsString('vice-city-skyline-2026-blender-cycles', $xml);
    }

    public function test_database_cache_driver_handles_repeated_home_and_forum_requests_safely(): void
    {
        config()->set('cache.default', 'database');

        $this->get('/')->assertOk();
        $this->get('/')->assertOk();
        $this->get('/forum')->assertOk();
        $this->get('/forum')->assertOk();
        $this->getJson('/peta/markers.json')->assertOk();
        $this->getJson('/peta/markers.json')->assertOk();
    }
}
