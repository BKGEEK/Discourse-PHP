<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    public const VISIBILITY_PUBLIC = 0;
    public const VISIBILITY_LOGGED_IN = 1;
    public const VISIBILITY_GROUP = 2;

    public const POST_PERMISSION_EVERYONE = 0;
    public const POST_PERMISSION_LOGGED_IN = 1;
    public const POST_PERMISSION_GROUP = 2;

    public const VISIBILITY_LABELS = [
        0 => 'Public',
        1 => 'Logged in users',
        2 => 'Specific groups',
    ];

    public const POST_PERMISSION_LABELS = [
        0 => 'Everyone',
        1 => 'Logged in users',
        2 => 'Specific groups',
    ];

    protected $fillable = [
        'name',
        'slug',
        'description',
        'parent_id',
        'color',
        'text_color',
        'sort_order',
        'topics_count',
        'posts_count',
        'is_active',
        'visibility_level',
        'post_permission_level',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class);
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('sort_order');
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'category_group')
            ->withPivot('permission_type')
            ->withTimestamps();
    }

    public function getUrlAttribute(): string
    {
        return route('categories.show', ['slug' => $this->slug]);
    }

    public function getPlainTextDescriptionAttribute(): string
    {
        return strip_tags($this->description ?? '');
    }

    public function canView(?User $user): bool
    {
        if ($this->visibility_level === self::VISIBILITY_PUBLIC) {
            return true;
        }

        if (!$user) {
            return false;
        }

        if ($user->isStaff()) {
            return true;
        }

        if ($this->visibility_level === self::VISIBILITY_LOGGED_IN) {
            return true;
        }

        return $this->userHasGroupPermission($user, 'view');
    }

    public function canPost(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        if ($user->isStaff()) {
            return true;
        }

        if ($this->post_permission_level === self::POST_PERMISSION_EVERYONE) {
            return true;
        }

        if ($this->post_permission_level === self::POST_PERMISSION_LOGGED_IN) {
            return true;
        }

        return $this->userHasGroupPermission($user, 'post');
    }

    private function userHasGroupPermission(User $user, string $permissionType): bool
    {
        return $this->groups()
            ->where('permission_type', $permissionType)
            ->whereIn('group_id', $user->groups()->pluck('groups.id'))
            ->exists();
    }
}