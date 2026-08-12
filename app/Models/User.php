<?php

namespace App\Models;

use App\Models\Notification as AppNotification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, SoftDeletes, Notifiable;

    protected $fillable = [
        'username',
        'email',
        'password',
        'name',
        'bio',
        'location',
        'website',
        'avatar',
        'admin',
        'moderator',
        'trust_level',
        'days_visited',
        'trust_level_updated_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'admin' => 'boolean',
            'moderator' => 'boolean',
            'trust_level_updated_at' => 'datetime',
        ];
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class)->withTimestamps();
    }

    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(AppNotification::class);
    }

    public function conversations(): BelongsToMany
    {
        return $this->belongsToMany(Conversation::class, 'conversation_participants')
            ->withPivot('last_read_at')
            ->withTimestamps();
    }

    public function getInitialsAttribute(): string
    {
        return strtoupper(substr($this->username, 0, 1));
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return $this->avatar;
        }

        return 'https://www.gravatar.com/avatar/'.md5(strtolower(trim($this->email))).'?d=identicon&s=100';
    }

    public function getTrustLevelNameAttribute(): string
    {
        return match ($this->trust_level) {
            0 => 'New',
            1 => 'Basic',
            2 => 'Member',
            3 => 'Regular',
            4 => 'Leader',
            default => 'Unknown',
        };
    }

    public function isStaff(): bool
    {
        return $this->admin || $this->moderator;
    }

    public function isAdmin(): bool
    {
        return $this->admin;
    }

    public function canEditTopic(Topic $topic): bool
    {
        return $this->isStaff() || $this->id === $topic->user_id;
    }

    public function canEditPost(Post $post): bool
    {
        return $this->isStaff() || $this->id === $post->user_id;
    }
}