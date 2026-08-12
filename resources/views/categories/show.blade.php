@extends('layouts.app')

@section('title', $category->name)

@section('content')
    <div class="page-header">
        <div class="page-header-info">
            <div class="breadcrumb">
                @if($category->parent)
                    <a href="{{ $category->parent->url }}" class="breadcrumb-link">{{ $category->parent->name }}</a>
                    <span class="breadcrumb-sep">/</span>
                @endif
                <span class="breadcrumb-current">{{ $category->name }}</span>
            </div>
            <h1 class="page-title">{{ $category->name }}</h1>
            @if($category->description)
                <p class="page-description">{{ $category->plain_text_description }}</p>
            @endif
        </div>
        <div class="page-header-stats">
            <div class="stat-badge">
                <span class="stat-badge-value">{{ $category->topics_count }}</span>
                <span class="stat-badge-label">{{ __('topics') }}</span>
            </div>
            <div class="stat-badge">
                <span class="stat-badge-value">{{ $category->posts_count }}</span>
                <span class="stat-badge-label">{{ __('posts') }}</span>
            </div>
        </div>
    </div>

    @if($category->children->isNotEmpty())
        <div class="subcategories-section">
            <h2 class="section-title">{{ __('Subcategories') }}</h2>
            <div class="category-boxes">
                @foreach($category->children as $child)
                    <x-category-card :category="$child" />
                @endforeach
            </div>
        </div>
    @endif

    <div class="topics-section">
        <div class="topics-toolbar">
            <h2 class="section-title">{{ __('Topics') }}</h2>
            @auth
                @if($canPost)
                    <a href="{{ route('topics.create', $category->slug) }}" class="btn btn--primary">{{ __('New topic') }}</a>
                @endif
            @endauth
        </div>

        @if($topics->isNotEmpty())
            <div class="topics-list" id="topicsList" data-category-slug="{{ $category->slug }}" data-next-page="2" data-has-more="{{ $topics->hasMorePages() ? 'true' : 'false' }}">
                @foreach($topics as $topic)
                    @include('categories._topic_row', ['topic' => $topic])
                @endforeach
            </div>

            <div class="infinite-scroll-loader" id="infiniteScrollLoader" hidden>
                <div class="spinner"></div>
                <span>{{ __('Loading more topics...') }}</span>
            </div>

            <div class="infinite-scroll-end" id="infiniteScrollEnd" hidden>
                <span>{{ __('You\'ve reached the end of the list') }}</span>
            </div>
        @else
            <div class="empty-state">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--color-text-muted)">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
                </svg>
                <h3 class="empty-state-title">{{ __('No topics yet') }}</h3>
                <p class="empty-state-text">{{ __('This category doesn\'t have any topics yet. Be the first to start a discussion!') }}</p>
                @auth
                        @if($canPost)
                            <a href="{{ route('topics.create', $category->slug) }}" class="btn btn--primary">{{ __('Create first topic') }}</a>
                        @else
                            <p class="empty-state-text" style="margin-top: 8px;">{{ __('You do not have permission to post in this category.') }}</p>
                        @endif
                    @endauth
            </div>
        @endif
    </div>
@endsection