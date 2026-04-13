<?php

namespace Tests\Feature;

use App\Models\LeaderboardEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaderboardApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_score_updates_only_when_it_is_higher(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson('/api/leaderboard/score', ['score' => 3])
            ->assertOk()
            ->assertJsonPath('user.best_score', 3);

        $this->actingAs($user)
            ->postJson('/api/leaderboard/score', ['score' => 1])
            ->assertOk()
            ->assertJsonPath('user.best_score', 3);
    }

    public function test_blocked_user_cannot_update_score(): void
    {
        $user = User::factory()->scoreUpdatesBlocked()->create();

        LeaderboardEntry::create([
            'user_id' => $user->id,
            'best_score' => 5,
        ]);

        $this->actingAs($user)
            ->postJson('/api/leaderboard/score', ['score' => 9])
            ->assertForbidden()
            ->assertJsonPath('message', 'Score updates are blocked for this user.');

        $this->assertSame(5, $user->fresh()->leaderboardEntry->best_score);
    }

    public function test_leaderboard_returns_sorted_scores(): void
    {
        $first = User::factory()->create(['name' => 'Crystal Maiden']);
        $second = User::factory()->create(['name' => 'Axe']);

        LeaderboardEntry::create([
            'user_id' => $first->id,
            'best_score' => 7,
        ]);

        LeaderboardEntry::create([
            'user_id' => $second->id,
            'best_score' => 12,
        ]);

        $response = $this->getJson('/api/leaderboard');

        $response
            ->assertOk()
            ->assertJsonPath('leaderboard.0.name', 'Axe')
            ->assertJsonPath('leaderboard.0.best_score', 12)
            ->assertJsonPath('leaderboard.1.name', 'Crystal Maiden')
            ->assertJsonPath('leaderboard.1.best_score', 7);
    }
}
