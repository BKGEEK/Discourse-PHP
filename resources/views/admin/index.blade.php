@extends('layouts.admin')

@section('admin-content')
    <div class="admin-stats-grid">
        <div class="admin-stat-card">
            <span class="admin-stat-value">{{ $stats['users_count'] }}</span>
            <span class="admin-stat-label">{{ __('Users') }}</span>
        </div>
        <div class="admin-stat-card">
            <span class="admin-stat-value">{{ $stats['topics_count'] }}</span>
            <span class="admin-stat-label">{{ __('Topics') }}</span>
        </div>
        <div class="admin-stat-card">
            <span class="admin-stat-value">{{ $stats['posts_count'] }}</span>
            <span class="admin-stat-label">{{ __('Posts') }}</span>
        </div>
        <div class="admin-stat-card">
            <span class="admin-stat-value">{{ $stats['categories_count'] }}</span>
            <span class="admin-stat-label">{{ __('Categories') }}</span>
        </div>
        <div class="admin-stat-card">
            <span class="admin-stat-value">{{ $stats['groups_count'] }}</span>
            <span class="admin-stat-label">{{ __('Groups') }}</span>
        </div>
        <div class="admin-stat-card">
            <span class="admin-stat-value">{{ $stats['pending_reports'] }}</span>
            <span class="admin-stat-label">{{ __('Pending reports') }}</span>
        </div>
        <div class="admin-stat-card">
            <span class="admin-stat-value">{{ $onlineUsers }}</span>
            <span class="admin-stat-label">{{ __('Users online') }}</span>
        </div>
    </div>

    <div class="admin-dashboard-grid">
        <div class="admin-section">
            <div class="admin-header">
                <h2 class="section-title">{{ __('Recent users') }}</h2>
                <a href="{{ route('admin.users') }}" class="btn btn--ghost btn--sm">{{ __('View all') }}</a>
            </div>
            <div class="admin-dash-list">
                @foreach($recentUsers as $user)
                    <div class="admin-dash-item">
                        <img src="{{ $user->avatar_url }}" alt="" class="user-avatar" width="28" height="28">
                        <span>{{ $user->username }}</span>
                        <span class="admin-dash-muted">{{ $user->created_at->diffForHumans() }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="admin-section">
            <div class="admin-header">
                <h2 class="section-title">{{ __('Recent topics') }}</h2>
                <a href="{{ route('categories.index') }}" class="btn btn--ghost btn--sm">{{ __('View') }}</a>
            </div>
            <div class="admin-dash-list">
                @foreach($recentTopics as $topic)
                    <a href="{{ $topic->url }}" class="admin-dash-item">
                        <span class="admin-dash-title">{{ Str::limit($topic->title, 40) }}</span>
                        <span class="admin-dash-muted">{{ $topic->user->username }} · {{ $topic->created_at->diffForHumans() }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="admin-section admin-section--full">
            <div class="admin-header">
                <h2 class="section-title">{{ __('Recent activity') }}</h2>
                <a href="{{ route('admin.logs') }}" class="btn btn--ghost btn--sm">{{ __('View logs') }}</a>
            </div>
            <div class="admin-dash-list">
                @foreach($recentLogs as $log)
                    <div class="admin-dash-item">
                        <span class="admin-dash-action">{{ $log->action }}</span>
                        <span class="admin-dash-title">{{ $log->description }}</span>
                        <span class="admin-dash-muted">{{ $log->user?->username ?? __('System') }} · {{ $log->created_at->diffForHumans() }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="admin-section">
        <h2 class="section-title">{{ __('Quick links') }}</h2>
        <div class="admin-quick-links">
            <a href="{{ route('admin.groups') }}" class="btn btn--ghost">{{ __('Manage groups') }}</a>
            <a href="{{ route('admin.categories') }}" class="btn btn--ghost">{{ __('Category permissions') }}</a>
            <a href="{{ route('admin.reports') }}" class="btn btn--ghost">{{ __('View reports') }}</a>
            <a href="{{ route('admin.users') }}" class="btn btn--ghost">{{ __('Manage users') }}</a>
            <a href="{{ route('admin.settings') }}" class="btn btn--ghost">{{ __('Site settings') }}</a>
            <a href="{{ route('admin.logs') }}" class="btn btn--ghost">{{ __('Activity logs') }}</a>
            <form method="POST" action="{{ route('admin.recalculate-trust') }}" class="inline-form">
                @csrf
                <button type="submit" class="btn btn--ghost">{{ __('Recalculate trust levels') }}</button>
            </form>
        </div>
    </div>
@endsection