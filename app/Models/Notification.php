<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Notification extends Model
{
    use HasFactory;

    public const TYPE_REPLY = 'reply';
    public const TYPE_LIKE = 'like';
    public const TYPE_MENTION = 'mention';
    public const TYPE_MESSAGE = 'message';
    public const TYPE_SYSTEM = 'system';

    protected $fillable = [
        'user_id',
        'actor_id',
        'type',
        'notifiable_type',
        'notifiable_id',
        'data',
        'excerpt',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'read_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function notifiable(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    public function getUrlAttribute(): ?string
    {
        if ($this->notifiable) {
            if ($this->notifiable instanceof Topic) {
                return $this->notifiable->url;
            }
            if ($this->notifiable instanceof Post) {
                return $this->notifiable->url;
            }
            if ($this->notifiable instanceof Conversation) {
                return route('conversations.show', $this->notifiable->id);
            }
        }
        return null;
    }

    public function getActorNameAttribute(): string
    {
        return $this->actor?->username ?? 'System';
    }

    public function getMessageAttribute(): string
    {
        return match ($this->type) {
            self::TYPE_REPLY => "{$this->actor_name} replied to your topic",
            self::TYPE_LIKE => "{$this->actor_name} liked your post",
            self::TYPE_MENTION => "{$this->actor_name} mentioned you",
            self::TYPE_MESSAGE => "{$this->actor_name} sent you a message",
            self::TYPE_SYSTEM => $this->data['message'] ?? 'System notification',
            default => 'New notification',
        };
    }
}