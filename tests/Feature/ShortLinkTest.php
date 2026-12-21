<?php

namespace Tests\Feature;

use App\Models\ShortLink;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShortLinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_new_user_can_register_and_open_their_dashboard(): void
    {
        $this->post('/register', [
            'name' => 'Morgan Lee',
            'email' => 'morgan@example.com',
            'password' => 'a-secure-password',
            'password_confirmation' => 'a-secure-password',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'morgan@example.com',
            'is_admin' => false,
        ]);
        $this->get('/dashboard')->assertOk()->assertSee('Create a short link');
    }

    public function test_a_user_can_create_a_custom_alias_and_redirects_are_counted(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/links', [
            'destination_url' => 'https://example.com/campaign',
            'custom_alias' => 'Spring-Launch',
        ])->assertRedirect('/dashboard');

        $link = ShortLink::where('code', 'spring-launch')->firstOrFail();

        $this->get('/spring-launch')
            ->assertRedirect('https://example.com/campaign');

        $this->assertDatabaseHas('short_links', [
            'id' => $link->id,
            'click_count' => 1,
        ]);
        $this->assertDatabaseHas('link_clicks', [
            'short_link_id' => $link->id,
        ]);
    }

    public function test_short_links_get_unique_aliases_when_none_are_provided(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        foreach (['first', 'second'] as $destination) {
            $this->post('/links', [
                'destination_url' => "https://example.com/{$destination}",
            ])->assertRedirect('/dashboard');
        }

        $codes = $user->shortLinks()->pluck('code');

        $this->assertCount(2, $codes->unique());
        foreach ($codes as $code) {
            $this->assertMatchesRegularExpression('/\A[a-z0-9]{7}\z/', $code);
        }
    }

    public function test_aliases_must_be_unique_and_cannot_override_reserved_routes(): void
    {
        $user = User::factory()->create();
        $user->shortLinks()->create([
            'destination_url' => 'https://example.com/first',
            'code' => 'campaign',
        ]);

        $this->actingAs($user)->from('/dashboard')->post('/links', [
            'destination_url' => 'https://example.com/second',
            'custom_alias' => 'campaign',
        ])->assertSessionHasErrors('custom_alias');

        $this->from('/dashboard')->post('/links', [
            'destination_url' => 'https://example.com/admin',
            'custom_alias' => 'admin',
        ])->assertSessionHasErrors('custom_alias');

        $this->assertDatabaseCount('short_links', 1);
    }

    public function test_users_only_see_and_delete_their_own_links(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $link = $owner->shortLinks()->create([
            'destination_url' => 'https://example.com/private',
            'code' => 'private-link',
        ]);

        $this->actingAs($otherUser)
            ->get('/dashboard')
            ->assertOk()
            ->assertDontSee('private-link');

        $this->delete("/links/{$link->id}")->assertNotFound();
        $this->assertDatabaseHas('short_links', ['id' => $link->id]);
    }

    public function test_expired_links_return_gone_without_recording_a_click(): void
    {
        $user = User::factory()->create();
        $link = $user->shortLinks()->create([
            'destination_url' => 'https://example.com/expired',
            'code' => 'expired-link',
            'expires_at' => now()->subMinute(),
        ]);

        $this->get('/expired-link')
            ->assertStatus(410)
            ->assertSee('This link has expired.');

        $this->assertDatabaseHas('short_links', [
            'id' => $link->id,
            'click_count' => 0,
        ]);
        $this->assertDatabaseCount('link_clicks', 0);
    }

    public function test_only_administrators_can_open_the_admin_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/dashboard')
            ->assertForbidden();

        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Admin workspace.');
    }
}
