<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ListController extends Controller
{
    public function latest(): View
    {
        $topics = Topic::query()
            ->with('user', 'lastPostUser', 'category')
            ->whereHas('category', fn ($q) => $q->where('is_active', true))
            ->where('is_visible', true)
            ->orderBy('is_pinned', 'desc')
            ->latest('last_posted_at')
            ->paginate(30);

        return view('lists.index', [
            'topics' => $topics,
            'title' => 'Latest',
            'description' => 'The most recent discussions across all categories.',
        ]);
    }

    public function top(): View
    {
        $topics = Topic::query()
            ->with('user', 'lastPostUser', 'category')
            ->where('is_visible', true)
            ->orderBy('is_pinned', 'desc')
            ->orderBy('likes_count', 'desc')
            ->latest('last_posted_at')
            ->paginate(30);

        return view('lists.index', [
            'topics' => $topics,
            'title' => 'Top',
            'description' => 'The most liked discussions across all categories.',
        ]);
    }

    public function hot(): View
    {
        $topics = Topic::query()
            ->with('user', 'lastPostUser', 'category')
            ->where('is_visible', true)
            ->orderBy('is_pinned', 'desc')
            ->orderBy('posts_count', 'desc')
            ->latest('last_posted_at')
            ->paginate(30);

        return view('lists.index', [
            'topics' => $topics,
            'title' => 'Hot',
            'description' => 'The most active discussions right now.',
        ]);
    }

    public function newTopics(): View
    {
        $topics = Topic::query()
            ->with('user', 'lastPostUser', 'category')
            ->where('is_visible', true)
            ->where('created_at', '>=', now()->subDays(3))
            ->orderBy('is_pinned', 'desc')
            ->latest('created_at')
            ->paginate(30);

        return view('lists.index', [
            'topics' => $topics,
            'title' => 'New',
            'description' => 'Discussions created in the last 3 days.',
        ]);
    }

    public function unread(): View
    {
        $user = Auth::user();

        if (!$user) {
            return view('lists.index', [
                'topics' => collect(),
                'title' => 'Unread',
                'description' => 'Please log in to see your unread discussions.',
            ]);
        }

        $topics = Topic::query()
            ->with('user', 'lastPostUser', 'category')
            ->where('is_visible', true)
            ->where('last_posted_at', '>', $user->last_seen_at ?? now()->subDay())
            ->orderBy('is_pinned', 'desc')
            ->latest('last_posted_at')
            ->paginate(30);

        return view('lists.index', [
            'topics' => $topics,
            'title' => 'Unread',
            'description' => 'Discussions with activity since your last visit.',
        ]);
    }
}