<?php

namespace Tests\Feature;

use App\Enums\ModCategory;
use App\Enums\ModerationStatus;
use App\Enums\UserRole;
use App\Models\Article;
use App\Models\FanArt;
use App\Models\Mod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/admin/articles')->assertForbidden();
        $this->actingAs($user)->get('/admin/users')->assertForbidden();
    }

    public function test_moderator_can_moderate_content_but_cannot_access_admin_only_actions(): void
    {
        $moderator = User::factory()->moderator()->create();
        $member = User::factory()->create(['reputation_points' => 0]);

        $this->actingAs($moderator)->get('/admin')->assertOk();

        // Moderator can create article and XSS script is stripped
        $this->actingAs($moderator)->post('/admin/articles', [
            'title' => 'Panduan Rahasia Vice City Baru',
            'category' => 'guide',
            'excerpt' => 'Ringkasan panduan rahasia lengkap untuk pemain pemula di Vice City.',
            'content_html' => '<h2>Langkah Awal</h2><script>alert("xss")</script><p>Ikuti panduan aman ini.</p>',
            'status' => 'published',
        ])->assertRedirect('/admin/articles');

        $article = Article::query()->where('title', 'Panduan Rahasia Vice City Baru')->firstOrFail();
        $this->assertStringNotContainsString('<script>', $article->content_html);
        $this->assertStringContainsString('<h2>Langkah Awal</h2>', $article->content_html);

        // Moderator approves pending Mod -> awards +25 pts to submitter
        $mod = new Mod([
            'submitted_by' => $member->id,
            'slug' => 'mod-uji-moderasi',
            'title' => 'Mod Uji Moderasi',
            'creator_name' => 'CreatorX',
            'category' => ModCategory::Qol,
            'game_version' => 'v1.0',
            'summary' => 'Ringkasan mod untuk uji alur moderasi.',
            'install_guide' => 'Salin ke folder scripts.',
            'external_download_url' => 'https://github.com/example/mod',
            'external_host' => 'GitHub',
            'screenshots_json' => [['path' => '/images/samples/mod-script.webp', 'alt' => 'SS', 'width' => 1280, 'height' => 720, 'size_kb' => 10, 'is_cover' => true]],
        ]);
        $mod->forceFill(['status' => ModerationStatus::Pending])->save();

        $this->actingAs($moderator)->post("/admin/mods/{$mod->id}/approve")->assertRedirect();
        $this->assertSame(ModerationStatus::Approved, $mod->refresh()->status);
        $this->assertSame(25, $member->refresh()->reputation_points);

        // Moderator rejects pending FanArt with reason
        $art = new FanArt([
            'user_id' => $member->id,
            'title' => 'Karya Uji Tolak',
            'slug' => 'karya-uji-tolak',
            'style_category' => 'poster',
            'image_path' => '/images/samples/fanart-1.webp',
        ]);
        $art->forceFill(['status' => ModerationStatus::Pending])->save();

        $this->actingAs($moderator)->post("/admin/fan-arts/{$art->id}/reject", [
            'rejection_reason' => 'Resolusi gambar kurang tajam dan buram.',
        ])->assertRedirect();
        $this->assertSame(ModerationStatus::Rejected, $art->refresh()->status);
        $this->assertSame('Resolusi gambar kurang tajam dan buram.', $art->rejection_reason);

        // Moderator CANNOT access admin-only role change, sponsored slots, or sitemap trigger
        $this->actingAs($moderator)->post("/admin/users/{$member->id}/role", ['role' => 'moderator'])->assertForbidden();
        $this->actingAs($moderator)->get('/admin/sponsored-slots')->assertForbidden();
        $this->actingAs($moderator)->post('/admin/sitemap-generate')->assertForbidden();
    }

    public function test_admin_can_manage_roles_sponsored_slots_map_markers_and_maintenance(): void
    {
        $admin = User::factory()->admin()->create();
        $member = User::factory()->create();

        // Promote member to moderator
        $this->actingAs($admin)->post("/admin/users/{$member->id}/role", [
            'role' => 'moderator',
        ])->assertRedirect();
        $this->assertSame(UserRole::Moderator, $member->refresh()->role);

        // Create sponsored slot
        $this->actingAs($admin)->post('/admin/sponsored-slots', [
            'placement' => 'home_banner',
            'slot_type' => 'sponsored',
            'title' => 'Turnamen Balap Vice City Indonesia',
            'description' => 'Daftar turnamen balap mingguan komunitas.',
            'target_url' => 'https://pusatgta6.id/iklan',
            'badge_label' => 'Sponsor',
            'is_active' => 1,
        ])->assertRedirect('/admin/sponsored-slots');

        $this->assertDatabaseHas('sponsored_slots', [
            'title' => 'Turnamen Balap Vice City Indonesia',
        ]);

        // Create map marker
        $this->actingAs($admin)->post('/admin/map-markers', [
            'category' => 'easter_egg',
            'title' => 'Menara Mercusuar Rahasia Keys',
            'description' => 'Lokasi rahasia di ujung timur Leonida Keys.',
            'lat_coord' => 310.5,
            'lng_coord' => 1420.25,
            'region' => 'Leonida Keys',
            'is_active' => 1,
        ])->assertRedirect('/admin/map-markers');

        $this->assertDatabaseHas('map_markers', [
            'title' => 'Menara Mercusuar Rahasia Keys',
        ]);

        // Cache clear & sitemap generate
        $this->actingAs($admin)->post('/admin/cache-clear')
            ->assertRedirect()
            ->assertHeader('X-LiteSpeed-Purge');
        $this->actingAs($admin)->post('/admin/sitemap-generate')->assertRedirect();
    }
}
