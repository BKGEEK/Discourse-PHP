<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function __construct(
        protected NotificationService $notifications
    ) {}

    public function store(Request $request, int $conversationId): RedirectResponse
    {
        $conversation = Conversation::findOrFail($conversationId);

        if (!$conversation->isParticipant(auth()->user())) {
            abort(403);
        }

        $data = $request->validate([
            'body' => 'required|string',
        ]);

        $conversation->messages()->create([
            'user_id' => auth()->id(),
            'body' => $data['body'],
        ]);
        $conversation->touch();

        foreach ($conversation->participants as $participant) {
            if ($participant->id !== auth()->id()) {
                $this->notifications->notifyMessage($conversation, auth()->user(), $participant, $data['body']);
            }
        }

        return back()->with('status', 'Message sent.');
    }
}