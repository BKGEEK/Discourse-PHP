@extends('layouts.app')

@section('title', $group->name)

@section('content')
    <div class="page-header">
        <div class="page-header-info">
            <h1 class="page-title">{{ $group->name }}</h1>
            @if($group->description)
                <p class="page-description">{{ $group->description }}</p>
            @endif
            <div class="profile-meta" style="margin-top: 8px;">
                <span class="profile-meta-item">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                    </svg>
                    {{ $group->users_count }} {{ __('members') }}
                </span>
            </div>
        </div>
        <div class="page-header-stats">
            <a href="{{ route('groups.members', $group->slug ?? $group->name) }}" class="btn btn--ghost">{{ __('View all members') }}</a>
        </div>
    </div>

    @if($members->isNotEmpty())
        <div class="admin-section">
            <h2 class="section-title">{{ __('Members') }}</h2>
            <div class="topics-list">
                @foreach($members as $member)
                    <div class="topic-row" style="cursor: pointer;" onclick="window.location='{{ route('users.show', $member->username) }}'">
                        <div class="topic-row-main">
                            <div class="topic-row-title" style="font-size:0.9rem;">
                                <img src="{{ $member->avatar_url }}" alt="" class="user-avatar user-avatar--sm" width="24" height="24" style="vertical-align:middle;margin-right:8px;">
                                <a href="{{ route('users.show', $member->username) }}">{{ $member->username }}</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if($topics->isNotEmpty())
        <div class="admin-section">
            <h2 class="section-title">{{ __('Recent topics by members') }}</h2>
            <div class="topics-list">
                @foreach($topics as $topic)
                    @include('categories._topic_row', ['topic' => $topic])
                @endforeach
            </div>
        </div>
    @endif
@endsection