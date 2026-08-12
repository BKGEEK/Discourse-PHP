@extends('layouts.app')

@section('title', $user->username)

@section('content')
    <div class="profile-header">
        <div class="profile-avatar-section">
            <img src="{{ $user->avatar_url }}" alt="{{ $user->username }}" class="profile-avatar" width="120" height="120">
        </div>
        <div class="profile-info">
            <h1 class="profile-username">{{ $user->username }}</h1>
            @if($user->name)
                <p class="profile-name">{{ $user->name }}</p>
            @endif
            @if($user->bio)
                <p class="profile-bio">{{ $user->bio }}</p>
            @endif
            <div class="profile-meta">
                <span class="profile-meta-item">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 15a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h0a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51h0a1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v0a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                    </svg>
                    {{ $user->trust_level_name }}
                </span>
                @if($user->location)
                    <span class="profile-meta-item">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>
                        </svg>
                        {{ $user->location }}
                    </span>
                @endif
                @if($user->website)
                    <a href="{{ $user->website }}" class="profile-meta-item" target="_blank" rel="noopener">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                        </svg>
                        {{ $user->website }}
                    </a>
                @endif
                <span class="profile-meta-item">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                    </svg>
                    Joined {{ $user->created_at->format('M Y') }}
                </span>
            </div>
        </div>
    </div>

    <div class="profile-stats">
        <div class="profile-stat">
            <span class="profile-stat-value">{{ $user->trust_level }}</span>
            <span class="profile-stat-label">{{ __('Trust level') }}</span>
        </div>
        <div class="profile-stat">
            <span class="profile-stat-value">{{ $user->topics_count ?? $user->topics()->count() }}</span>
            <span class="profile-stat-label">{{ __('Topics') }}</span>
        </div>
        <div class="profile-stat">
            <span class="profile-stat-value">{{ $user->posts_count ?? $user->posts()->count() }}</span>
            <span class="profile-stat-label">{{ __('Posts') }}</span>
        </div>
        <div class="profile-stat">
            <span class="profile-stat-value">{{ $user->days_visited }}</span>
            <span class="profile-stat-label">{{ __('Days visited') }}</span>
        </div>
    </div>

    <nav class="user-nav" style="display:flex;gap:4px;margin:20px 0;padding:4px;background:var(--color-bg-card);border:1px solid var(--color-border);border-radius:var(--radius);">
        <a href="{{ route('users.show', $user->username) }}" class="btn btn--ghost @if(request()->routeIs('users.show')) btn--primary @endif" style="flex:1;text-align:center;">{{ __('Profile') }}</a>
        <a href="{{ route('users.activity', $user->username) }}" class="btn btn--ghost @if(request()->routeIs('users.activity*')) btn--primary @endif" style="flex:1;text-align:center;">{{ __('Activity') }}</a>
        <a href="{{ route('users.notifications', $user->username) }}" class="btn btn--ghost @if(request()->routeIs('users.notifications')) btn--primary @endif" style="flex:1;text-align:center;">{{ __('Notifications') }}</a>
    </nav>

    @if(isset($topics) && $topics->isNotEmpty())
        <div class="admin-section">
            <h2 class="section-title">{{ __('Recent topics') }}</h2>
            <div class="topics-list">
                @foreach($topics as $topic)
                    @include('categories._topic_row', ['topic' => $topic])
                @endforeach
            </div>
        </div>
    @endif

    @if(isset($posts) && $posts->isNotEmpty())
        <div class="admin-section">
            <h2 class="section-title">{{ __('Recent posts') }}</h2>
            <div class="topics-list">
                @foreach($posts as $post)
                    <div class="topic-row" style="cursor:pointer;" onclick="window.location='{{ $post->url }}'">
                        <div class="topic-row-main">
                            <div class="topic-row-meta">
                                {{ __('replied to') }} <a href="{{ $post->topic->url }}">{{ $post->topic->title }}</a>
                                <span class="topic-row-sep">·</span>
                                <span class="topic-row-date">{{ $post->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="topic-row-title" style="font-size:0.85rem;font-weight:400;margin-top:4px;">
                                {{ \Illuminate\Support\Str::limit(strip_tags(app(\App\Services\MarkdownService::class)->parse($post->body ?? '')), 200) }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
@endsection