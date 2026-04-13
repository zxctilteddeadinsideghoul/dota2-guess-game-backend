<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LeaderboardEntry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    public function index(): JsonResponse
    {
        $rows = LeaderboardEntry::query()
            ->join('users', 'users.id', '=', 'leaderboard_entries.user_id')
            ->orderByDesc('leaderboard_entries.best_score')
            ->orderBy('users.name')
            ->limit(10)
            ->get([
                'leaderboard_entries.user_id',
                'leaderboard_entries.best_score',
                'users.name',
            ])
            ->values()
            ->map(function (LeaderboardEntry $entry, int $index): array {
                return [
                    'rank' => $index + 1,
                    'user_id' => $entry->user_id,
                    'name' => $entry->name,
                    'best_score' => $entry->best_score,
                ];
            });

        return response()->json([
            'leaderboard' => $rows,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'score' => ['required', 'integer', 'min:0'],
        ]);

        $user = $request->user();

        if ($user->score_updates_blocked) {
            return response()->json([
                'message' => 'Score updates are blocked for this user.',
            ], 403);
        }

        $entry = LeaderboardEntry::firstOrCreate(
            ['user_id' => $user->id],
            ['best_score' => 0],
        );

        if ($validated['score'] > $entry->best_score) {
            $entry->best_score = $validated['score'];
            $entry->save();
        }

        return response()->json([
            'message' => 'Score saved.',
            'user' => $user->fresh()->load('leaderboardEntry'),
        ]);
    }
}
