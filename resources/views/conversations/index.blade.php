@extends('layouts.app')

@section('title', __('Conversations'))

@section('content')
    <div class="page-header">
        <div class="page-header-info">
            <h1 class="page-title">{{ __('Conversations') }}</h1>
        </div>
        <a href="{{ route('conversations.create') }}" class="btn btn--primary">{{ __('New message') }}</a>
    </div>

    <div class="conversations-list">
        @forelse($conversations as $conversation)
            @php $unread = $conversation->unreadCountFor(auth()->user()); @endphp
            <a href="{{ route('conversations.show', $conversation->id) }}" class="conversation-item @if($unread > 0) conversation-item--unread @endif">
                <div class="conversation-avatars">
                    @foreach($conversation->otherParticipants(auth()->user()) as $p)
                        <img src="{{ $p->avatar_url }}" alt="" class="user-avatar" width="36" height="36">
                    @endforeach
                </div>
                <div class="conversation-content">
                    <span class="conversation-title">{{ $conversation->title ?? __('Conversation') }}</span>
                    @if($conversation->lastMessage)
                        <span class="conversation-preview">
                            <strong>{{ $conversation->lastMessage->user->username }}:</strong>
                            {{ Str::limit($conversation->lastMessage->body, 80) }}
                        </span>
                    @endif
                    <span class="conversation-time">{{ $conversation->updated_at->diffForHumans() }}</span>
                </div>
                @if($unread > 0)
                    <span class="conversation-unread-badge">{{ $unread }}</span>
                @endif
            </a>
        @empty
            <div class="empty-state">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--color-text-muted)">
                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>
                </svg>
                <h3 class="empty-state-title">{{ __('No conversations yet') }}</h3>
                <p class="empty-state-text">{{ __('Start a conversation...') }}</p>
                <a href="{{ route('conversations.create') }}" class="btn btn--primary">{{ __('Send a message') }}</a>
            </div>
        @endforelse
    </div>

    <div class="pagination">{{ $conversations->links() }}</div>
@endsection