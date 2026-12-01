<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class SocialiteLoginTest extends TestCase
{
    use RefreshDatabase;

    private function fakeGoogleUser(string $email = 'google@example.com'): SocialiteUser
    {
        return (new SocialiteUser)->map([
            'id' => 'google-123',
            'name' => 'Google User',
            'email' => $email,
            'avatar' => 'https://example.com/avatar.png',
        ]);
    }

    public function test_unsupported_provider_returns_not_found(): void
    {
        $this->get('/auth/twitter/redirect')->assertNotFound();
    }

    public function test_callback_creates_new_user_and_logs_in(): void
    {
        Socialite::fake('google', $this->fakeGoogleUser());

        $this->get(route('socialite.callback', 'google'))->assertRedirect('/');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'google@example.com',
            'provider' => 'google',
            'provider_id' => 'google-123',
            'password' => null,
        ]);
    }

    public function test_callback_links_existing_user_with_same_email(): void
    {
        $user = User::factory()->create(['email' => 'google@example.com']);
        Socialite::fake('google', $this->fakeGoogleUser());

        $this->get(route('socialite.callback', 'google'));

        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseCount('users', 1);
        $this->assertSame('google-123', $user->fresh()->provider_id);
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::factory()->create(['email' => 'google@example.com', 'is_active' => false]);
        Socialite::fake('google', $this->fakeGoogleUser());

        $this->get(route('socialite.callback', 'google'))->assertRedirect('/');

        $this->assertGuest();
    }
}
