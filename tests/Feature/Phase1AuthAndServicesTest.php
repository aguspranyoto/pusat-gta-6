<?php

namespace Tests\Feature;

use App\Enums\UserRank;
use App\Enums\UserRole;
use App\Models\User;
use App\Services\ImageOptimizationService;
use App\Services\MarkdownSanitizerService;
use App\Services\ReputationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Mockery;
use Tests\TestCase;

class Phase1AuthAndServicesTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_rejects_reserved_slug_username(): void
    {
        $response = $this->post('/register', [
            'name' => 'Admin Palsu',
            'username' => 'admin',
            'email' => 'palsu@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertDatabaseMissing('users', ['email' => 'palsu@example.com']);
    }

    public function test_registration_generates_safe_username_and_sets_auth_cookie(): void
    {
        $response = $this->post('/register', [
            'name' => 'Rockstar',
            'email' => 'warga.baru@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect('/dashboard');
        $response->assertPlainCookie('pusatgta6_auth', '1');

        $user = User::query()->where('email', 'warga.baru@example.com')->firstOrFail();
        $this->assertNotSame('rockstar', $user->username);
        $this->assertSame(UserRole::User, $user->role);
        $this->assertSame(UserRank::WargaBaruLeonida, $user->rank);
    }

    public function test_banned_user_cannot_login(): void
    {
        $user = User::factory()->banned()->create([
            'email' => 'banned@example.com',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_google_oauth_redirect_points_to_google_accounts(): void
    {
        config()->set('services.google', [
            'client_id' => 'test-client-id.apps.googleusercontent.com',
            'client_secret' => 'test-secret',
            'redirect' => 'https://pusatgta6.id/auth/google/callback',
        ]);

        $response = $this->get('/auth/google/redirect');

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');
        $this->assertStringContainsString('accounts.google.com/o/oauth2/auth', $location);
        $this->assertStringContainsString('test-client-id.apps.googleusercontent.com', $location);
        $this->assertStringContainsString(urlencode('https://pusatgta6.id/auth/google/callback'), $location);
    }

    public function test_google_oauth_callback_creates_user_and_links_existing_email(): void
    {
        $mockGoogleUser = Mockery::mock(SocialiteUser::class);
        $mockGoogleUser->shouldReceive('getId')->andReturn('google-uid-12345');
        $mockGoogleUser->shouldReceive('getEmail')->andReturn('lucia.fan@example.com');
        $mockGoogleUser->shouldReceive('getName')->andReturn('admin');
        $mockGoogleUser->shouldReceive('getAvatar')->andReturn('https://lh3.googleusercontent.com/a/avatar123');

        $provider = Mockery::mock('Laravel\Socialite\Contracts\Provider');
        $provider->shouldReceive('user')->once()->andReturn($mockGoogleUser);

        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($provider);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect('/');
        $response->assertPlainCookie('pusatgta6_auth', '1');
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'lucia.fan@example.com')->firstOrFail();
        $this->assertSame('google-uid-12345', $user->google_id);
        $this->assertNotSame('admin', $user->username);
        $this->assertNotNull($user->email_verified_at);
    }

    public function test_image_optimization_service_converts_upload_to_webp_under_500kb(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('screenshot.png', 1920, 1080);
        $service = app(ImageOptimizationService::class);
        $result = $service->storeAsWebp($file, 'mods');

        $this->assertStringEndsWith('.webp', $result['path']);
        $this->assertStringStartsWith('mods/', $result['path']);
        $this->assertLessThanOrEqual(500, $result['size_kb']);
        $this->assertLessThanOrEqual(1600, $result['width']);
        Storage::disk('public')->assertExists($result['path']);
    }

    public function test_reputation_service_updates_points_and_rank_atomically(): void
    {
        $user = User::factory()->create(['reputation_points' => 45]);
        $service = app(ReputationService::class);

        $service->award($user, ReputationService::POINTS_CREATE_THREAD);
        $user->refresh();

        $this->assertSame(50, $user->reputation_points);
        $this->assertSame(UserRank::PengintaiViceBeach, $user->rank);

        $service->deduct($user, 999);
        $user->refresh();

        $this->assertSame(0, $user->reputation_points);
        $this->assertSame(UserRank::WargaBaruLeonida, $user->rank);
    }

    public function test_markdown_and_article_sanitizer_strip_xss_payloads(): void
    {
        $sanitizer = app(MarkdownSanitizerService::class);

        $ugcHtml = $sanitizer->toHtml('Halo <script>alert(1)</script> [Klik](javascript:alert(2)) [Resmi](https://example.com)');
        $this->assertStringNotContainsString('<script>', $ugcHtml);
        $this->assertStringNotContainsString('javascript:', $ugcHtml);
        $this->assertStringContainsString('rel="ugc nofollow noopener noreferrer"', $ugcHtml);

        $articleHtml = $sanitizer->sanitizeArticleHtml('<h2 onclick="evil()">Judul</h2><script>alert(1)</script><p><a href="javascript:alert(1)">Link</a></p>');
        $this->assertStringNotContainsString('<script>', $articleHtml);
        $this->assertStringNotContainsString('onclick', $articleHtml);
        $this->assertStringNotContainsString('javascript:', $articleHtml);
        $this->assertStringContainsString('<h2>Judul</h2>', $articleHtml);
    }
}
