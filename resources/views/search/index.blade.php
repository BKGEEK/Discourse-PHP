@extends('layouts.app')

@section('title', __('Search'))

@section('content')
    <div class="page-header">
        <div class="page-header-info">
            <h1 class="page-title">{{ __('Search') }}</h1>
        </div>
    </div>

    <form method="GET" action="{{ route('search') }}" class="search-form">
        <div class="search-form-input">
            <input type="search" name="q" value="{{ $query }}" class="form-input" placeholder="{{ __('Search topics, posts, users...') }}" autofocus>
            <button type="submit" class="btn btn--primary">{{ __('Search') }}</button>
        </div>
        <div class="search-form-filters">
            <label class="form-checkbox"><input type="radio" name="type" value="" @checked(!$type)> {{ __('All') }}</label>
            <label class="form-checkbox"><input type="radio" name="type" value="topics" @checked($type === 'topics')> {{ __('Topics') }}</label>
            <label class="form-checkbox"><input type="radio" name="type" value="posts" @checked($type === 'posts')> {{ __('Posts') }}</label>
            <label class="form-checkbox"><input type="radio" name="type" value="users" @checked($type === 'users')> {{ __('Users') }}</label>
            <label class="form-checkbox"><input type="radio" name="type" value="categories" @checked($type === 'categories')> {{ __('Categories') }}</label>
        </div>
    </form>

    @if($query)
        <div class="search-results">
            @if($topics->isNotEmpty())
                <section class="search-section">
                    <h2 class="section-title">{{ __('Topics') }} ({{ $topics->count() }})</h2>
                    @foreach($topics as $topic)
                        <div class="search-result">
                            <div class="search-result-category" style="color: #{{ $topic->category->color }}">{{ $topic->category->name }}</div>
                            <h3 class="search-result-title"><a href="{{ $topic->url }}">{{ $topic->title }}</a></h3>
                            <p class="search-result-excerpt">{{ $topic->excerpt }}</p>
                            <div class="search-result-meta">
                                <a href="{{ route('users.show', $topic->user->username) }}">{{ $topic->user->username }}</a>
                                · {{ $topic->created_at->diffForHumans() }}
                            </div>
                        </div>
                    @endforeach
                </section>
            @endif

            @if($posts->isNotEmpty())
                <section class="search-section">
                    <h2 class="section-title">{{ __('Posts') }} ({{ $posts->count() }})</h2>
                    @foreach($posts as $post)
                        <div class="search-result">
                            <div class="search-result-category" style="color: #{{ $post->topic->category->color }}">{{ $post->topic->category->name }}</div>
                            <h3 class="search-result-title"><a href="{{ $post->url }}">{{ __('Re:') }} {{ $post->topic->title }}</a></h3>
                            <p class="search-result-excerpt">{{ Str::limit(strip_tags($post->body), 200) }}</p>
                            <div class="search-result-meta">
                                <a href="{{ route('users.show', $post->user->username) }}">{{ $post->user->username }}</a>
                                · {{ $post->created_at->diffForHumans() }}
                            </div>
                        </div>
                    @endforeach
                </section>
            @endif

            @if($users->isNotEmpty())
                <section class="search-section">
                    <h2 class="section-title">{{ __('Users') }} ({{ $users->count() }})</h2>
                    @foreach($users as $user)
                        <a href="{{ route('users.show', $user->username) }}" class="search-result search-result--user">
                            <img src="{{ $user->avatar_url }}" alt="" class="user-avatar" width="32" height="32">
                            <div>
                                <strong>{{ $user->username }}</strong>
                                @if($user->name) <span class="search-result-name">{{ $user->name }}</span> @endif
                            </div>
                        </a>
                    @endforeach
                </section>
            @endif

            @if($categories->isNotEmpty())
                <section class="search-section">
                    <h2 class="section-title">{{ __('Categories') }} ({{ $categories->count() }})</h2>
                    @foreach($categories as $cat)
                        <a href="{{ $cat->url }}" class="search-result search-result--user">
                            <span class="search-result-cat-badge" style="background-color: #{{ $cat->color }}; color: #{{ $cat->text_color }}">{{ $cat->name[0] }}</span>
                            <div>
                                <strong>{{ $cat->name }}</strong>
                                @if($cat->plain_text_description) <span class="search-result-name">{{ $cat->plain_text_description }}</span> @endif
                            </div>
                        </a>
                    @endforeach
                </section>
            @endif

            @if($topics->isEmpty() && $posts->isEmpty() && $users->isEmpty() && $categories->isEmpty())
                <div class="empty-state">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--color-text-muted)">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                    </svg>
                    <h3 class="empty-state-title">{{ __('No results') }}</h3>
                    <p class="empty-state-text">{{ __('No results found') }} for "{{ $query }}". {{ __('Try different keywords.') }}</p>
                </div>
            @endif
        </div>
    @else
        <div class="empty-state">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--color-text-muted)">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
            </svg>
            <h3 class="empty-state-title">{{ __('Search the forum') }}</h3>
            <p class="empty-state-text">{{ __('Enter keywords to find...') }}</p>
        </div>
    @endif
@endsection