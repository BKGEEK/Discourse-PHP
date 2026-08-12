<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\Notification;
use App\Models\Post;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Support\Str;

class NotificationService
{
    public function notifyReply(Topic $topic, Post $post): void
    {
        if ($topic->user_id === $post->user_id) return;

        $this->create(
            $topic->user_id,
            $post->user_id,
            Notification::TYPE_REPLY,
            $post,
            ['topic_title' => $topic->title],
            Str::limit($post->body, 200)
        );
    }

    public function notifyLike(User $target, User $actor, $likeable): void
    {
        if ($target->id === $actor->id) return;

        $this->create(
            $target->id,
            $actor->id,
            Notification::TYPE_LIKE,
            $likeable,
            ['type' => class_basename($likeable)],
            null
        );
    }

    public function notifyMention(User $mentioned, User $actor, $notifiable, string $body): void
    {
        $this->create(
            $mentioned->id,
            $actor->id,
            Notification::TYPE_MENTION,
            $notifiable,
            ['username' => $actor->username],
            Str::limit($body, 200)
        );
    }

    public function notifyMessage(Conversation $conversation, User $sender, User $recipient, string $body): void
    {
        $this->create(
            $recipient->id,
            $sender->id,
            Notification::TYPE_MESSAGE,
            $conversation,
            ['conversation_title' => $conversation->title],
            Str::limit($body, 200)
        );
    }

    public function notifySystem(User $user, string $message, array $data = []): void
    {
        $this->create(
            $user->id,
            null,
            Notification::TYPE_SYSTEM,
            null,
            array_merge($data, ['message' => $message]),
            $message
        );
    }

    public function create(int $userId, ?int $actorId, string $type, $notifiable, array $data = [], ?string $excerpt = null): Notification
    {
        $notification = Notification::create([
            'user_id' => $userId,
            'actor_id' => $actorId,
            'type' => $type,
            'notifiable_type' => $notifiable ? get_class($notifiable) : null,
            'notifiable_id' => $notifiable ? $notifiable->id : null,
            'data' => $data,
            'excerpt' => $excerpt,
        ]);

        return $notification;
    }

    public function extractMentions(string $body): array
    {
        preg_match_all('/@(\w{3,50})/', $body, $matches);
        $usernames = array_unique($matches[1]);

        $users = User::whereIn('username', $usernames)->get();
        return $users->keyBy(fn ($u) => strtolower($u->username))->all();
    }

    public function processMentions(string $body, User $actor, $notifiable): void
    {
        $mentioned = $this->extractMentions($body);

        foreach ($mentioned as $user) {
            if ($user->id !== $actor->id) {
                $this->notifyMention($user, $actor, $notifiable, $body);
            }
        }
    }
}