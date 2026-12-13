<?php

namespace Tests\Feature;

use App\Enums\ModerationStatus;
use App\Models\FanArt;
use App\Models\ForumCategory;
use App\Models\Mod;
use App\Models\Thread;
use App\Models\ThreadReply;
use App\Models\User;
use Database\Seeders\ForumCategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CoreFeaturesAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ForumCategorySeeder::class);
    }

    public function test_veteran_user_can_create_thread_reply_nested_reply_and_best_answer(): void
    {
        $qaCategory = ForumCategory::query()->where('slug', 'tanya-jawab-panduan')->firstOrFail();
        $author = User::factory()->veteran()->create(['reputation_points' => 0]);
        $helper = User::factory()->veteran()->create(['reputation_points' => 0]);

        $response = $this->actingAs($author)->post('/forum/buat', [
            'category_id' => $qaCategory->id,
            'title' => 'Cara membuka kendaraan rahasia di Vice Beach?',
            'body' => 'Mohon bantuannya teman-teman, saya sudah cek https://example.com tapi belum ketemu lokasinya.',
        ]);

        $response->assertRedirect();
        $this->assertSame(5, $author->refresh()->reputation_points);

        $thread = Thread::query()->latest('id')->firstOrFail();

        // Helper posts reply (+2 pts)
        $this->actingAs($helper)->post("/forum/thread/{$thread->id}/balas", [
            'body' => 'Cek lantai paling atas parkiran Hotel Art Deco sekitar jam 17.00 waktu game.',
        ])->assertRedirect();

        $this->assertSame(2, $helper->refresh()->reputation_points);
        $reply = ThreadReply::query()->where('thread_id', $thread->id)->firstOrFail();

        // 1-level nested reply succeeds
        $this->actingAs($author)->post("/forum/thread/{$thread->id}/balas", [
            'parent_id' => $reply->id,
            'body' => 'Terima kasih infonya, langsung ketemu!',
        ])->assertRedirect();

        $childReply = ThreadReply::query()->where('parent_id', $reply->id)->firstOrFail();

        // 2-level nested reply MUST be rejected
        $this->actingAs($helper)->post("/forum/thread/{$thread->id}/balas", [
            'parent_id' => $childReply->id,
            'body' => 'Mencoba membalas level kedua harus gagal.',
        ])->assertSessionHasErrors('parent_id');

        // Author CANNOT mark own reply as Best Answer
        $this->actingAs($author)->post("/forum/balasan/{$childReply->id}/best-answer")
            ->assertForbidden();

        // Author marks helper's reply as Best Answer (+15 pts)
        $this->actingAs($author)->post("/forum/balasan/{$reply->id}/best-answer")
            ->assertRedirect();

        $this->assertTrue($reply->refresh()->is_best_answer);
        $this->assertSame($reply->id, $thread->refresh()->best_answer_reply_id);
        $this->assertSame(17, $helper->refresh()->reputation_points);
    }

    public function test_anti_spam_blocks_keywords_and_external_links_for_new_users(): void
    {
        $category = ForumCategory::query()->firstOrFail();
        $newUser = User::factory()->create(['created_at' => now()->subHours(2)]);

        // External link blocked for < 3 day user
        $this->actingAs($newUser)->post('/forum/buat', [
            'category_id' => $category->id,
            'title' => 'Cek situs baru untuk panduan cepat GTA 6',
            'body' => 'Kunjungi https://spammer-site.xyz/promo sekarang juga untuk bonus menarik!',
        ])->assertSessionHasErrors('body');

        // Internal link allowed for < 3 day user
        $this->actingAs($newUser)->post('/forum/buat', [
            'category_id' => $category->id,
            'title' => 'Diskusi mengenai artikel Lucia di portal ini',
            'body' => 'Saya baru baca https://pusatgta6.id/lore dan sangat menarik detailnya.',
        ])->assertSessionHasNoErrors();

        // Leetspeak blocked keyword rejected
        $this->actingAs($newUser)->post('/forum/buat', [
            'category_id' => $category->id,
            'title' => 'Info rahasia sl0t g4c0r m4xw1n hari ini',
            'body' => 'Daftar sekarang untuk kesempatan menang besar di situs kami.',
        ])->assertSessionHasErrors('title');
    }

    public function test_like_toggle_prevents_self_like_and_duplicates_atomically(): void
    {
        $category = ForumCategory::query()->firstOrFail();
        $owner = User::factory()->veteran()->create(['reputation_points' => 10]);
        $liker = User::factory()->veteran()->create();

        $thread = Thread::query()->create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'title' => 'Thread uji like balasan komunitas',
            'slug' => 'thread-uji-like-balasan-komunitas',
            'body' => 'Konten diskusi panjang untuk menguji fitur like balasan forum.',
            'last_activity_at' => now(),
        ]);

        $reply = ThreadReply::query()->create([
            'thread_id' => $thread->id,
            'user_id' => $owner->id,
            'body' => 'Balasan bermanfaat untuk diuji upvote.',
        ]);

        // Self-like blocked
        $this->actingAs($owner)->postJson('/interaksi/like', [
            'type' => 'thread_reply',
            'id' => $reply->id,
        ])->assertStatus(422);

        // First like increments count & awards +3 pts
        $this->actingAs($liker)->postJson('/interaksi/like', [
            'type' => 'thread_reply',
            'id' => $reply->id,
        ])->assertOk()->assertJson(['liked' => true, 'likes_count' => 1]);

        $this->assertSame(13, $owner->refresh()->reputation_points);

        // Second call toggles off (unlike) and deducts 3 pts
        $this->actingAs($liker)->postJson('/interaksi/like', [
            'type' => 'thread_reply',
            'id' => $reply->id,
        ])->assertOk()->assertJson(['liked' => false, 'likes_count' => 0]);

        $this->assertSame(10, $owner->refresh()->reputation_points);
    }

    public function test_mod_submission_enforces_trusted_host_webp_conversion_and_pending_status(): void
    {
        Storage::fake('public');
        $user = User::factory()->veteran()->create();

        // URL shortener & untrusted host rejected
        $this->actingAs($user)->post('/mods/ajukan', [
            'title' => 'Mod Mobil Nusantara',
            'creator_name' => 'KreatorID',
            'category' => 'kendaraan',
            'game_version' => 'v1.0 PC',
            'summary' => 'Mod kendaraan lokal Indonesia dengan tekstur kualitas tinggi.',
            'install_guide' => 'Ekstrak arsip ke folder mods lalu jalankan gim secara normal.',
            'external_download_url' => 'https://bit.ly/bahaya-malware',
            'screenshots' => [UploadedFile::fake()->image('ss1.jpg', 1280, 720)],
        ])->assertSessionHasErrors('external_download_url');

        // Valid trusted host succeeds, converts to WebP, ignores mass-assigned status=approved
        $this->actingAs($user)->post('/mods/ajukan', [
            'title' => 'Mod Mobil Nusantara Resmi',
            'creator_name' => 'KreatorID',
            'category' => 'kendaraan',
            'game_version' => 'v1.0 PC',
            'summary' => 'Mod kendaraan lokal Indonesia dengan tekstur kualitas tinggi.',
            'install_guide' => 'Ekstrak arsip ke folder mods lalu jalankan gim secara normal.',
            'youtube_url' => 'https://youtu.be/QdBZY2fkU-0',
            'external_download_url' => 'https://github.com/kreator-id/mod-nusantara/releases',
            'status' => 'approved',
            'screenshots' => [UploadedFile::fake()->image('ss1.png', 1600, 900)],
        ])->assertSessionHasNoErrors()->assertRedirect('/dashboard');

        $mod = Mod::query()->where('title', 'Mod Mobil Nusantara Resmi')->firstOrFail();
        $this->assertSame(ModerationStatus::Pending, $mod->status);
        $this->assertSame('GitHub', $mod->external_host);
        $this->assertStringEndsWith('.webp', $mod->screenshots_json[0]['path']);
        $this->assertLessThanOrEqual(500, $mod->screenshots_json[0]['size_kb']);
        Storage::disk('public')->assertExists($mod->screenshots_json[0]['path']);
    }

    public function test_fan_art_upload_rejects_fake_image_and_converts_valid_upload_to_webp_pending(): void
    {
        Storage::fake('public');
        $user = User::factory()->veteran()->create();

        // Fake PHP polyglot disguised as .jpg must fail MIME/image validation
        $fakePhp = UploadedFile::fake()->createWithContent('shell.jpg', '<?php echo "hacked"; ?>');
        $this->actingAs($user)->post('/galeri/unggah', [
            'title' => 'Percobaan Upload Palsu',
            'style_category' => 'ilustrasi',
            'image' => $fakePhp,
        ])->assertSessionHasErrors('image');

        // Valid upload succeeds as pending WebP
        $this->actingAs($user)->post('/galeri/unggah', [
            'title' => 'Sunset Vice Beach Neon',
            'style_category' => 'ilustrasi',
            'caption' => 'Dibuat di Procreate.',
            'social_link' => 'https://instagram.com/seniman_vice',
            'image' => UploadedFile::fake()->image('artwork.png', 1400, 900),
        ])->assertSessionHasNoErrors()->assertRedirect('/dashboard');

        $art = FanArt::query()->where('title', 'Sunset Vice Beach Neon')->firstOrFail();
        $this->assertSame(ModerationStatus::Pending, $art->status);
        $this->assertStringEndsWith('.webp', $art->image_path);
        Storage::disk('public')->assertExists($art->image_path);
    }

    public function test_content_report_endpoint_creates_open_report(): void
    {
        $category = ForumCategory::query()->firstOrFail();
        $user = User::factory()->veteran()->create();
        $thread = Thread::query()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'title' => 'Thread untuk pengujian tombol lapor',
            'slug' => 'thread-untuk-pengujian-tombol-lapor',
            'body' => 'Isi thread uji laporan moderator komunitas.',
            'last_activity_at' => now(),
        ]);

        $this->actingAs($user)->post('/interaksi/lapor', [
            'reportable_type' => 'thread',
            'reportable_id' => $thread->id,
            'reason' => 'spam',
            'notes' => 'Terindikasi spam.',
        ])->assertRedirect();

        $this->assertDatabaseHas('content_reports', [
            'reportable_type' => 'thread',
            'reportable_id' => $thread->id,
            'status' => 'open',
        ]);
    }
}
