<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $categories = Category::with('children')
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->get()
            ->filter(fn ($cat) => $cat->canView($user) && ($cat->children->isNotEmpty() || $cat->is_active));

        $stats = [
            'categories_count' => Category::count(),
            'topics_count' => Category::sum('topics_count'),
            'posts_count' => Category::sum('posts_count'),
        ];

        return view('categories.index', compact('categories', 'stats'));
    }

    public function show(string $slug): View
    {
        $user = Auth::user();

        $category = Category::where('slug', $slug)
            ->with('children')
            ->firstOrFail();

        if (!$category->canView($user)) {
            abort(403);
        }

        $topics = $category->topics()
            ->with('user', 'lastPostUser', 'category')
            ->where('is_visible', true)
            ->orderBy('is_pinned', 'desc')
            ->latest('last_posted_at')
            ->paginate(30);

        $canPost = $category->canPost($user);

        return view('categories.show', compact('category', 'topics', 'canPost'));
    }

    public function topicsJson(Request $request, string $slug): JsonResponse
    {
        $user = Auth::user();

        $category = Category::where('slug', $slug)->firstOrFail();

        if (!$category->canView($user)) {
            abort(403);
        }

        $page = $request->integer('page', 1);

        $topics = $category->topics()
            ->with('user', 'lastPostUser', 'category')
            ->where('is_visible', true)
            ->orderBy('is_pinned', 'desc')
            ->latest('last_posted_at')
            ->paginate(30, ['*'], 'page', $page);

        $html = '';
        foreach ($topics as $topic) {
            $html .= view('categories._topic_row', compact('topic'))->render();
        }

        return response()->json([
            'html' => $html,
            'hasMore' => $topics->hasMorePages(),
            'nextPage' => $topics->currentPage() + 1,
        ]);
    }
}