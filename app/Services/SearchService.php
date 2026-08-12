<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Post;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class SearchService
{
    public function search(string $query, array $filters = []): array
    {
        $query = trim($query);
        if (empty($query)) {
            return [
                'topics' => collect(),
                'posts' => collect(),
                'users' => collect(),
                'categories' => collect(),
            ];
        }

        $user = Auth::user();
        $visibleCategoryIds = Category::all()->filter(fn ($c) => $c->canView($user))->pluck('id');

        $topics = collect();
        $posts = collect();
        $users = collect();
        $categories = collect();

        if (!isset($filters['type']) || $filters['type'] === 'topics') {
            $topics = Topic::with('user', 'category')
                ->whereIn('category_id', $visibleCategoryIds)
                ->where('is_visible', true)
                ->where(function ($q) use ($query) {
                    $q->where('title', 'LIKE', "%{$query}%")
                        ->orWhere('body', 'LIKE', "%{$query}%");
                })
                ->latest('last_posted_at')
                ->limit(20)
                ->get();
        }

        if (!isset($filters['type']) || $filters['type'] === 'posts') {
            $posts = Post::with('user', 'topic.category')
                ->whereHas('topic', fn ($q) => $q->whereIn('category_id', $visibleCategoryIds))
                ->where('body', 'LIKE', "%{$query}%")
                ->latest()
                ->limit(20)
                ->get();
        }

        if (!isset($filters['type']) || $filters['type'] === 'users') {
            $users = User::where('username', 'LIKE', "%{$query}%")
                ->orWhere('name', 'LIKE', "%{$query}%")
                ->limit(10)
                ->get();
        }

        if (!isset($filters['type']) || $filters['type'] === 'categories') {
            $categories = Category::whereIn('id', $visibleCategoryIds)
                ->where('name', 'LIKE', "%{$query}%")
                ->limit(10)
                ->get();
        }

        return compact('topics', 'posts', 'users', 'categories');
    }
}