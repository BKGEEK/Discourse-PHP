@extends('layouts.app')

@section('title', $user->username . ' - ' . __('Activity'))

@section('content')
    <div class="page-header">
        <div class="page-header-info">
            <div class="breadcrumb">
                <a href="{{ route('users.show', $user->username) }}" class="breadcrumb-link">{{ $user->username }}</a>
                <span class="breadcrumb-sep">/</span>
                <span class="breadcrumb-current">{{ __('Activity') }}</span>
            </div>
            <h1 class="page-title">{{ $user->username }}'s {{ __('Activity') }}</h1>
        </div>
    </div>

    <nav class="user-nav" style="display:flex;gap:4px;margin-bottom:20px;padding:4px;background:var(--color-bg-card);border:1px solid var(--color-border);border-radius:var(--radius);">
        <a href="{{ route('users.show', $user->username) }}" class="btn btn--ghost" style="flex:1;text-align:center;">{{ __('Profile') }}</a>
        <a href="{{ route('users.activity', $user->username) }}" class="btn btn--primary" style="flex:1;text-align:center;">{{ __('Activity') }}</a>
        <a href="{{ route('users.notifications', $user->username) }}" class="btn btn--ghost" style="flex:1;text-align:center;">{{ __('Notifications') }}</a>
    </nav>

    <div class="admin-section">
        <h2 class="section-title">{{ __('Topics started') }}</h2>
        @if($topics->isNotEmpty())
            <div class="topics-list">
                @foreach($topics as $topic)
                    @include('categories._topic_row', ['topic' => $topic])
                @endforeach
            </div>
            <div class="pagination">{{ $topics->links() }}</div>
        @else
            <div class="empty-state">
                <h3 class="empty-state-title">{{ __('No topics yet') }}</h3>
            </div>
        @endif
    </div>
@endsection