<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_and_profile_edit_pages_are_displayed(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')->assertOk()->assertSee($user->name);
        $this->actingAs($user)->get('/profil/edit')->assertOk()->assertSee('Pengaturan Profil Komunitas');
    }

    public function test_profile_information_and_webp_avatar_can_be_updated(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->patch('/profil/edit', [
            'name' => 'Leonida Explorer',
            'username' => 'leonida_explorer_99',
            'bio' => 'Penggemar lore Vice City.',
            'avatar' => UploadedFile::fake()->image('avatar.png', 300, 300),
            'social_x' => 'https://x.com/leonidaexplorer',
            'social_discord' => 'leonida.exp',
            'gamertag_platform' => 'psn',
            'gamertag_id' => 'LeonidaExp_ID',
        ]);

        $response->assertSessionHasNoErrors()->assertRedirect('/profil/edit');

        $user->refresh();
        $this->assertSame('Leonida Explorer', $user->name);
        $this->assertSame('leonida_explorer_99', $user->username);
        $this->assertStringEndsWith('.webp', (string) $user->avatar);
        $this->assertSame('psn', $user->social_links_json['gamertag']['platform']);
        Storage::disk('public')->assertExists((string) $user->avatar);
    }

    public function test_profile_rejects_reserved_slug_username(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->patch('/profil/edit', [
            'name' => 'Valid Name',
            'username' => 'rockstar',
        ]);

        $response->assertSessionHasErrors('username');
    }

    public function test_google_oauth_user_without_password_can_set_password(): void
    {
        $user = User::factory()->create(['password' => null]);

        $response = $this->actingAs($user)->put('/profil/password', [
            'password' => 'SecretLeonida2026!',
            'password_confirmation' => 'SecretLeonida2026!',
        ]);

        $response->assertSessionHasNoErrors()->assertRedirect('/profil/edit');
        $this->assertTrue(Hash::check('SecretLeonida2026!', (string) $user->refresh()->password));
    }
}
