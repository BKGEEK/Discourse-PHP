@extends('layouts.app')

@section('title', __('Categories'))

@section('content')
    <div class="page-header">
        <div class="page-header-info">
            <h1 class="page-title">{{ __('Categories') }}</h1>
            <p class="page-description">{{ $stats['topics_count'] }} topics · {{ $stats['posts_count'] }} posts across {{ $stats['categories_count'] }} categories</p>
        </div>
    </div>

    <div class="category-boxes">
        @forelse($categories as $category)
            <x-category-card :category="$category" :showSubcategories="true" />
            @if($category->children->isNotEmpty())
                @foreach($category->children as $child)
                    <x-category-card :category="$child" />
                @endforeach
            @endif
        @empty
            <div class="empty-state" style="grid-column: 1 / -1">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--color-text-muted)">
                    <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
                </svg>
                <h3 class="empty-state-title">{{ __('No categories yet') }}</h3>
                <p class="empty-state-text">{{ __('Categories will appear here once they are created.') }}</p>
            </div>
        @endforelse
    </div>
@endsection