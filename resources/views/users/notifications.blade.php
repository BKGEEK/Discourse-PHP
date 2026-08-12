@extends('layouts.app')

@section('title', $user->username . ' - ' . __('Notifications'))

@section('content')
    <div class="page-header">
        <div class="page-header-info">
            <div class="breadcrumb">
                <a href="{{ route('users.show', $user->username) }}" class="breadcrumb-link">{{ $user->username }}</a>
                <span class="breadcrumb-sep">/</span>
                <span class="breadcrumb-current">{{ __('Notifications') }}</span>
            </div>
            <h1 class="page-title">{{ $user->username }}'s {{ __('Notifications') }}</h1>
        </div>
    </div>

    <nav class="user-nav" style="display:flex;gap:4px;margin-bottom:20px;padding:4px;background:var(--color-bg-card);border:1px solid var(--color-border);border-radius:var(--radius);">
        <a href="{{ route('users.show', $user->username) }}" class="btn btn--ghost" style="flex:1;text-align:center;">{{ __('Profile') }}</a>
        <a href="{{ route('users.activity', $user->username) }}" class="btn btn--ghost" style="flex:1;text-align:center;">{{ __('Activity') }}</a>
        <a href="{{ route('users.notifications', $user->username) }}" class="btn btn--primary" style="flex:1;text-align:center;">{{ __('Notifications') }}</a>
    </nav>

    @if($notifications->isNotEmpty())
        <div class="notifications-list">
            @foreach($notifications as $notification)
                <a href="{{ $notification->url ?? '#' }}" class="notification-item @if(!$notification->read_at) notification-item--unread @endif">
                    <div class="notification-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            @switch($notification->type)
                                @case('reply')
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                    @break
                                @case('like')
                                    <path d="M7 22V11M2 13v7a2 2 0 0 0 2 2h12.6a2 2 0 0 0 1.92-1.42l2.35-8a2 2 0 0 0-1.92-2.58H15V5a3 3 0 0 0-3-3h-.64a1 1 0 0 0-.89.55L7 11"/>
                                    @break
                                @case('mention')
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                                    @break
                                @default
                                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                            @endswitch
                        </svg>
                    </div>
                    <div class="notification-content">
                        <div class="notification-message">{{ $notification->message }}</div>
                        @if($notification->excerpt)
                            <div class="notification-excerpt">{{ $notification->excerpt }}</div>
                        @endif
                        <span class="notification-time">{{ $notification->created_at->diffForHumans() }}</span>
                    </div>
                    @if(!$notification->read_at)
                        <div class="notification-unread-dot"></div>
                    @endif
                </a>
            @endforeach
        </div>
        <div class="pagination">{{ $notifications->links() }}</div>
    @else
        <div class="empty-state">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color:var(--color-text-muted)">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>
            </svg>
            <h3 class="empty-state-title">{{ __('No notifications') }}</h3>
        </div>
    @endif
@endsection