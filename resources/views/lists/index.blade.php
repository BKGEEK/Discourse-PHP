@extends('layouts.app')

@section('title', $title)

@section('content')
    <div class="page-header">
        <div class="page-header-info">
            <h1 class="page-title">{{ $title }}</h1>
            <p class="page-description">{{ $description }}</p>
        </div>
    </div>

    <div class="topics-section">
        @if($topics->isNotEmpty())
            <div class="topics-list">
                @foreach($topics as $topic)
                    @include('categories._topic_row', ['topic' => $topic])
                @endforeach
            </div>

            <div class="pagination">
                {{ $topics->links() }}
            </div>
        @else
            <div class="empty-state">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--color-text-muted)">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                </svg>
                <h3 class="empty-state-title">{{ __('No discussions yet') }}</h3>
                <p class="empty-state-text">{{ __('There are no discussions to show here.') }}</p>
            </div>
        @endif
    </div>
@endsection