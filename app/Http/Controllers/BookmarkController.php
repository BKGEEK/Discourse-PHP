<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    public function toggle(Request $request): JsonResponse
    {
        $data = $request->validate([
            'topic_id' => 'required|exists:topics,id',
        ]);

        $existing = Bookmark::where('user_id', auth()->id())
            ->where('topic_id', $data['topic_id'])
            ->first();

        if ($existing) {
            $existing->delete();
            $bookmarked = false;
        } else {
            Bookmark::create([
                'user_id' => auth()->id(),
                'topic_id' => $data['topic_id'],
            ]);
            $bookmarked = true;
        }

        return response()->json([
            'bookmarked' => $bookmarked,
        ]);
    }
}