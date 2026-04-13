<?php

namespace Tests\Feature;

use App\Models\LeaderboardEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_admin_can_log_in_and_view_users_page(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $player = User::factory()->create([
            'name' => 'Shadow Fiend',
            'email' => 'sf@example.com',
        ]);

        LeaderboardEntry::create([
            'user_id' => $player->id,
            'best_score' => 14,
        ]);

        $this->post('/admin/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ])->assertRedirect('/admin');

        $this->get('/admin')
            ->assertOk()
            ->assertSeeText('Admin Panel')
            ->assertSeeText('Shadow Fiend')
            ->assertSeeText('14');
    }

    public function test_non_admin_cannot_access_admin_routes(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_can_toggle_score_update_lock(): void
    {
        $admin = User::factory()->admin()->create();
        $player = User::factory()->create([
            'score_updates_blocked' => false,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.users.toggle-score-lock', $player))
            ->assertRedirect();

        $this->assertTrue($player->fresh()->score_updates_blocked);

        $this->actingAs($admin)
            ->patch(route('admin.users.toggle-score-lock', $player))
            ->assertRedirect();

        $this->assertFalse($player->fresh()->score_updates_blocked);
    }
}
