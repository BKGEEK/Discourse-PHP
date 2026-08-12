<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Topic;
use App\Services\ActivityLogger;
use App\Services\MarkdownService;
use App\Services\NotificationService;
use App\Services\TrustLevelService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PostController extends Controller
{
    public function __construct(
        protected NotificationService $notifications,
        protected ActivityLogger $logger
    ) {}

    public function store(Request $request, string $topicSlug): RedirectResponse
    {
        $topic = Topic::where('slug', $topicSlug)->firstOrFail();

        if (!$topic->category->canPost(Auth::user())) {
            abort(403);
        }

        if ($topic->is_closed || $topic->is_archived) {
            return back()->with('error', 'This topic is closed for new replies.');
        }

        $data = $request->validate([
            'body' => 'required|string',
        ]);

        $post = Post::create([
            'topic_id' => $topic->id,
            'user_id' => Auth::id(),
            'body' => $data['body'],
        ]);

        $topic->increment('posts_count');
        $topic->update([
            'last_posted_at' => now(),
            'last_post_user_id' => Auth::id(),
        ]);
        $topic->category()->increment('posts_count');

        app(TrustLevelService::class)->syncTrustLevel(Auth::user());
        $this->notifications->notifyReply($topic, $post);
        $this->notifications->processMentions($data['body'], Auth::user(), $post);
        $this->logger->createPost($post->id, $topic->id);

        return redirect()->route('topics.show', $topic->slug)
            ->with('status', 'Reply posted successfully!');
    }

    public function shortLink(string $postId): RedirectResponse
    {
        $post = Post::findOrFail($postId);
        return redirect($post->url);
    }

    public function raw(string $topicId, ?int $postNumber = null): \Illuminate\Http\Response
    {
        $topic = Topic::findOrFail($topicId);

        if ($postNumber !== null) {
            $post = $topic->posts()->skip($postNumber - 1)->first();
            if (!$post) {
                abort(404);
            }
            return response($post->body, 200)->header('Content-Type', 'text/plain');
        }

        return response($topic->body ?? '', 200)->header('Content-Type', 'text/plain');
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $post = Post::findOrFail($id);
        $this->authorizeEdit($post);

        $data = $request->validate([
            'body' => 'required|string',
        ]);

        $post->update($data);

        return redirect()->route('topics.show', $post->topic->slug)
            ->with('status', 'Post updated successfully!');
    }

    public function destroy(string $id): RedirectResponse
    {
        $post = Post::findOrFail($id);
        $this->authorizeEdit($post);

        $topic = $post->topic;
        $post->delete();

        $topic->decrement('posts_count');
        $topic->category()->decrement('posts_count');

        return redirect()->route('topics.show', $topic->slug)
            ->with('status', 'Post deleted successfully!');
    }

    protected function authorizeEdit(Post $post): void
    {
        $user = auth()->user();

        if (!$user->canEditPost($post)) {
            abort(403);
        }

        if ($post->topic->is_archived && !$user->isAdmin()) {
            abort(403);
        }
    }
}