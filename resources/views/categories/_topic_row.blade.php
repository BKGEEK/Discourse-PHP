<div class="topic-row">
    <div class="topic-row-main">
        <div class="topic-row-title">
            @if($topic->is_pinned)
                <span class="topic-badge topic-badge--pinned-sm" title="{{ __('Pinned') }}">📌</span>
            @endif
            @if($topic->is_closed)
                <span class="topic-badge topic-badge--closed-sm" title="{{ __('Closed') }}">🔒</span>
            @endif
            <a href="{{ $topic->url }}">{{ $topic->title }}</a>
        </div>
        <div class="topic-row-meta">
            <a href="{{ route('users.show', $topic->user->username) }}" class="topic-row-author">
                <img src="{{ $topic->user->avatar_url }}" alt="" class="user-avatar user-avatar--sm" width="20" height="20">
                <span>{{ $topic->user->username }}</span>
            </a>
            <span class="topic-row-sep">·</span>
            <span class="topic-row-date">{{ $topic->created_at->diffForHumans() }}</span>
            @if($topic->posts_count > 1)
                <span class="topic-row-sep">·</span>
                <span class="topic-row-replies">{{ __('last reply by') }}
                    <a href="{{ route('users.show', $topic->lastPostUser->username) }}">{{ $topic->lastPostUser->username }}</a>
                    {{ $topic->last_posted_at->diffForHumans() }}
                </span>
            @endif
        </div>
    </div>
    <div class="topic-row-stats">
        <div class="topic-row-stat">
            <span class="topic-row-stat-value">{{ $topic->posts_count - 1 }}</span>
            <span class="topic-row-stat-label">{{ __('replies') }}</span>
        </div>
        <div class="topic-row-stat">
            <span class="topic-row-stat-value">{{ $topic->views_count }}</span>
            <span class="topic-row-stat-label">{{ __('views') }}</span>
        </div>
        <div class="topic-row-stat">
            <span class="topic-row-stat-value">{{ $topic->likes_count }}</span>
            <span class="topic-row-stat-label">{{ __('likes') }}</span>
        </div>
    </div>
</div>