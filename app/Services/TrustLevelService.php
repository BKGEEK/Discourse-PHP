<?php

namespace App\Services;

use App\Models\Post;
use App\Models\Topic;
use App\Models\User;

class TrustLevelService
{
    public const LEVELS = [
        0 => [
            'name' => 'New',
            'days_visited' => 0,
            'topics' => 0,
            'likes_received' => 0,
        ],
        1 => [
            'name' => 'Basic',
            'days_visited' => 3,
            'topics' => 0,
            'likes_received' => 0,
        ],
        2 => [
            'name' => 'Member',
            'days_visited' => 15,
            'topics' => 5,
            'likes_received' => 10,
        ],
        3 => [
            'name' => 'Regular',
            'days_visited' => 50,
            'topics' => 30,
            'likes_received' => 50,
        ],
        4 => [
            'name' => 'Leader',
            'days_visited' => 100,
            'topics' => 100,
            'likes_received' => 100,
        ],
    ];

    public function calculateLevel(User $user): int
    {
        if ($user->isStaff()) {
            return 4;
        }

        $topicsCount = $user->topics()->count();
        $postsCount = $user->posts()->count();
        $likesReceived = $this->countLikesReceived($user);

        $level = 0;
        foreach (self::LEVELS as $lv => $requirements) {
            if (
                $user->days_visited >= $requirements['days_visited']
                && ($topicsCount + $postsCount) >= $requirements['topics']
                && $likesReceived >= $requirements['likes_received']
            ) {
                $level = $lv;
            }
        }

        return $level;
    }

    public function syncTrustLevel(User $user): int
    {
        $newLevel = $this->calculateLevel($user);

        if ($newLevel > $user->trust_level) {
            $user->forceFill([
                'trust_level' => $newLevel,
                'trust_level_updated_at' => now(),
            ])->save();
        }

        return $newLevel;
    }

    protected function countLikesReceived(User $user): int
    {
        $topicLikes = Topic::where('user_id', $user->id)->sum('likes_count');
        $postLikes = Post::where('user_id', $user->id)->sum('likes_count');

        return $topicLikes + $postLikes;
    }

    public function getLevelLabel(User $user): string
    {
        return self::LEVELS[$user->trust_level]['name'] ?? 'New';
    }
}