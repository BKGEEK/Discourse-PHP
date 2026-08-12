<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConversationController extends Controller
{
    public function __construct(
        protected NotificationService $notifications
    ) {}

    public function index(): View
    {
        $conversations = auth()->user()->conversations()
            ->with('participants', 'lastMessage.user')
            ->withCount('messages')
            ->latest('updated_at')
            ->paginate(20);

        return view('conversations.index', compact('conversations'));
    }

    public function create(?string $username = null): View
    {
        if ($username) {
            $recipient = User::where('username', $username)->firstOrFail();
            return view('conversations.create', compact('recipient'));
        }
        return view('conversations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'recipient_username' => 'required|string|exists:users,username',
            'body' => 'required|string',
        ]);

        $recipient = User::where('username', $data['recipient_username'])->firstOrFail();

        if ($recipient->id === auth()->id()) {
            return back()->with('error', 'You cannot start a conversation with yourself.');
        }

        $existing = auth()->user()->conversations()
            ->whereHas('participants', fn ($q) => $q->where('users.id', $recipient->id))
            ->whereDoesntHave('participants', function ($q) {
                $q->whereNotIn('users.id', [auth()->id()]);
            })
            ->first();

        if ($existing) {
            $conversation = $existing;
        } else {
            $conversation = Conversation::create([
                'title' => $recipient->username,
            ]);
            $conversation->participants()->attach([auth()->id(), $recipient->id]);
        }

        $conversation->messages()->create([
            'user_id' => auth()->id(),
            'body' => $data['body'],
        ]);
        $conversation->touch();

        $this->notifications->notifyMessage($conversation, auth()->user(), $recipient, $data['body']);

        return redirect()->route('conversations.show', $conversation->id)
            ->with('status', 'Message sent.');
    }

    public function show(int $id): View
    {
        $conversation = Conversation::with('participants', 'messages.user')->findOrFail($id);

        if (!$conversation->isParticipant(auth()->user())) {
            abort(403);
        }

        $conversation->markAsRead(auth()->user());
        auth()->user()->notifications()
            ->where('notifiable_type', Conversation::class)
            ->where('notifiable_id', $id)
            ->unread()
            ->update(['read_at' => now()]);

        return view('conversations.show', compact('conversation'));
    }
}