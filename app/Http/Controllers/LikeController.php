<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function __construct(
        protected NotificationService $notifications
    ) {}

    public function toggle(Request $request): JsonResponse
    {
        $data = $request->validate([
            'likeable_type' => 'required|in:App\Models\Topic,App\Models\Post',
            'likeable_id' => 'required|integer',
        ]);

        $model = $data['likeable_type']::findOrFail($data['likeable_id']);
        $existing = Like::where('user_id', auth()->id())
            ->where('likeable_type', $data['likeable_type'])
            ->where('likeable_id', $data['likeable_id'])
            ->first();

        if ($existing) {
            $existing->delete();
            $model->decrement('likes_count');
            $liked = false;
        } else {
            Like::create([
                'user_id' => auth()->id(),
                'likeable_type' => $data['likeable_type'],
                'likeable_id' => $data['likeable_id'],
            ]);
            $model->increment('likes_count');
            $liked = true;

            $target = $model->user ?? null;
            if ($target) {
                $this->notifications->notifyLike($target, auth()->user(), $model);
            }
        }

        return response()->json([
            'liked' => $liked,
            'likes_count' => $model->fresh()->likes_count,
        ]);
    }
}