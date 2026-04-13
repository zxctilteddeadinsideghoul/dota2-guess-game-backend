<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserAdminController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->with('leaderboardEntry')
            ->orderBy('name')
            ->orderBy('id')
            ->get();

        return view('admin.users.index', [
            'users' => $users,
        ]);
    }

    public function toggleScoreLock(User $user): RedirectResponse
    {
        $user->forceFill([
            'score_updates_blocked' => ! $user->score_updates_blocked,
        ])->save();

        $message = $user->score_updates_blocked
            ? 'Score updates blocked.'
            : 'Score updates enabled.';

        return back()->with('status', $message);
    }
}
