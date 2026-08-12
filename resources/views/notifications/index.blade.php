@extends('layouts.app')

@section('title', __('Notifications'))

@section('content')
    <div class="page-header">
        <div class="page-header-info">
            <h1 class="page-title">{{ __('Notifications') }}</h1>
        </div>
        <form method="POST" action="{{ route('notifications.mark-all-read') }}" class="inline-form">
            @csrf
            <button type="submit" class="btn btn--ghost">{{ __('Mark all as read') }}</button>
        </form>
    </div>

    <div class="notifications-list">
        @forelse($notifications as $notification)
            <a href="{{ route('notifications.read', $notification->id) }}" class="notification-item @if(!$notification->read_at) notification-item--unread @endif">
                <div class="notification-icon">
                    @switch($notification->type)
                        @case('reply')
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                            @break
                        @case('like')
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--color-danger)" stroke-width="2"><path d="M7 22V11M2 13v7a2 2 0 0 0 2 2h12.6a2 2 0 0 0 1.92-1.42l2.35-8a2 2 0 0 0-1.92-2.58H15V5a3 3 0 0 0-3-3h-.64a1 1 0 0 0-.89.55L7 11"/></svg>
                            @break
                        @case('mention')
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--color-success)" stroke-width="2"><path d="M12 16a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/></svg>
                            @break
                        @case('message')
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--color-warning)" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            @break
                        @default
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--color-text-muted)" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    @endswitch
                </div>
                <div class="notification-content">
                    <span class="notification-message">{{ $notification->message }}</span>
                    @if($notification->excerpt)
                        <span class="notification-excerpt">{{ $notification->excerpt }}</span>
                    @endif
                    <span class="notification-time">{{ $notification->created_at->diffForHumans() }}</span>
                </div>
                @if(!$notification->read_at)
                    <span class="notification-unread-dot"></span>
                @endif
            </a>
        @empty
            <div class="empty-state">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--color-text-muted)">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
                <h3 class="empty-state-title">{{ __('No notifications yet') }}</h3>
                <p class="empty-state-text">{{ __('You will be notified...') }}</p>
            </div>
        @endforelse
    </div>

    <div class="pagination">{{ $notifications->links() }}</div>
@endsection