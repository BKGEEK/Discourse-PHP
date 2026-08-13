<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserSession;
use App\Models\UserVisit;
use Illuminate\Support\Facades\Cache;

class StatsService
{
    public function getOnlineUserCount(): int
    {
        return Cache::store('file')->remember('online_users_count', 60, function () {
            $fiveMinutesAgo = now()->subMinutes(5);
            return UserSession::where('last_activity', '>=', $fiveMinutesAgo)
                ->distinct('user_id')
                ->count('user_id');
        });
    }

    public function trackVisit(int $userId): void
    {
        $today = now()->format('Y-m-d');
        $created = UserVisit::firstOrCreate(
            ['user_id' => $userId, 'visited_at' => $today]
        )->wasRecentlyCreated;

        UserSession::updateOrCreate(
            ['user_id' => $userId, 'session_id' => session()->getId()],
            ['last_activity' => now()]
        );

        if ($created) {
            $daysVisited = UserVisit::where('user_id', $userId)->count();
            User::where('id', $userId)->increment('days_visited', 1);
        }
    }
}