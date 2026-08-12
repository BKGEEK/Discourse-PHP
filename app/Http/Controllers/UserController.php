<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use App\Models\Post;
use App\Models\Notification;
use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    public function show(string $username): View
    {
        $user = User::where('username', $username)->firstOrFail();

        $topics = Topic::where('user_id', $user->id)
            ->where('is_visible', true)
            ->with('category')
            ->latest()
            ->limit(10)
            ->get();

        $posts = Post::where('user_id', $user->id)
            ->with('topic')
            ->latest()
            ->limit(10)
            ->get();

        return view('users.show', compact('user', 'topics', 'posts'));
    }

    public function activity(string $username, ?string $filter = null): View
    {
        $user = User::where('username', $username)->firstOrFail();

        $topics = Topic::where('user_id', $user->id)
            ->where('is_visible', true)
            ->with('category')
            ->latest()
            ->paginate(20);

        return view('users.activity', compact('user', 'topics', 'filter'));
    }

    public function notifications(string $username): View
    {
        $user = User::where('username', $username)->firstOrFail();

        $notifications = Notification::where('notifiable_id', $user->id)
            ->where('notifiable_type', User::class)
            ->latest()
            ->paginate(30);

        return view('users.notifications', compact('user', 'notifications'));
    }
}