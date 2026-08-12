<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Topic;
use App\Services\ActivityLogger;
use App\Services\MarkdownService;
use App\Services\NotificationService;
use App\Services\TrustLevelService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TopicController extends Controller
{
    public function __construct(
        protected MarkdownService $markdown,
        protected NotificationService $notifications,
        protected ActivityLogger $logger,
    ) {}

    public function show(Request $request, string $slug, ?int $id = null, ?int $postNumber = null): View|RedirectResponse
    {
        $user = Auth::user();

        $topic = Topic::where('slug', $slug)
            ->with(['category', 'user', 'posts.user', 'posts.likes'])
            ->firstOrFail();

        if ($id !== null && $topic->id !== $id) {
            return redirect()->route('topics.show', ['slug' => $topic->slug, 'id' => $topic->id])
                ->withInput($request->all());
        }

        if (!$topic->category->canView($user)) {
            abort(403);
        }

        $topic->increment('views_count');

        $topic->body_html = $this->markdown->parse($topic->body ?? '');

        foreach ($topic->posts as $post) {
            $post->body_html = $this->markdown->parse($post->body);
        }

        return view('topics.show', compact('topic', 'postNumber'));
    }

    public function create(string $categorySlug): View
    {
        $category = Category::where('slug', $categorySlug)->firstOrFail();

        if (!$category->canPost(Auth::user())) {
            abort(403, 'You do not have permission to post in this category.');
        }

        return view('topics.create', compact('category'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $category = Category::findOrFail($data['category_id']);
        if (!$category->canPost(Auth::user())) {
            abort(403);
        }

        $slug = Str::slug($data['title']);
        $baseSlug = $slug;
        $counter = 1;
        while (Topic::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $topic = Topic::create([
            'category_id' => $data['category_id'],
            'user_id' => auth()->id(),
            'title' => $data['title'],
            'slug' => $slug,
            'body' => $data['body'],
            'last_posted_at' => now(),
            'last_post_user_id' => auth()->id(),
        ]);

        $topic->category()->increment('topics_count');

        app(TrustLevelService::class)->syncTrustLevel(Auth::user());
        $this->notifications->processMentions($data['body'], Auth::user(), $topic);
        $this->logger->createTopic($topic->id, $topic->title);

        return redirect()->route('topics.show', $topic->slug)
            ->with('status', 'Topic created successfully!');
    }

    public function edit(string $slug): View
    {
        $topic = Topic::where('slug', $slug)->firstOrFail();
        $this->authorizeEdit($topic);
        $categories = Category::orderBy('sort_order')->get();
        return view('topics.edit', compact('topic', 'categories'));
    }

    public function update(Request $request, string $slug): RedirectResponse
    {
        $topic = Topic::where('slug', $slug)->firstOrFail();
        $this->authorizeEdit($topic);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $topic->update($data);

        return redirect()->route('topics.show', $topic->slug)
            ->with('status', 'Topic updated successfully!');
    }

    public function destroy(string $slug): RedirectResponse
    {
        $topic = Topic::where('slug', $slug)->firstOrFail();
        $this->authorizeEdit($topic);

        $category = $topic->category;
        $topic->delete();

        $category->decrement('topics_count');

        return redirect()->route('categories.show', $category->slug)
            ->with('status', 'Topic deleted successfully!');
    }

    protected function authorizeEdit(Topic $topic): void
    {
        $user = auth()->user();

        if (!$user->canEditTopic($topic)) {
            abort(403);
        }

        if ($topic->is_archived && !$user->isAdmin()) {
            abort(403, 'Archived topics cannot be edited.');
        }
    }
}