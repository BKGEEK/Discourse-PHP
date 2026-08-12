@extends('layouts.app')

@section('title', $group->name . ' - ' . __('Members'))

@section('content')
    <div class="page-header">
        <div class="page-header-info">
            <div class="breadcrumb">
                <a href="{{ route('groups.show', $group->slug ?? $group->name) }}" class="breadcrumb-link">{{ $group->name }}</a>
                <span class="breadcrumb-sep">/</span>
                <span class="breadcrumb-current">{{ __('Members') }}</span>
            </div>
            <h1 class="page-title">{{ $group->name }} {{ __('members') }}</h1>
            <p class="page-description">{{ $group->users_count }} {{ __('total members') }}</p>
        </div>
    </div>

    <div class="topics-list">
        @forelse($members as $member)
            <div class="topic-row" style="cursor: pointer;" onclick="window.location='{{ route('users.show', $member->username) }}'">
                <div class="topic-row-main">
                    <div class="topic-row-title" style="font-size:0.9rem;">
                        <img src="{{ $member->avatar_url }}" alt="" class="user-avatar user-avatar--sm" width="24" height="24" style="vertical-align:middle;margin-right:8px;">
                        <a href="{{ route('users.show', $member->username) }}">{{ $member->username }}</a>
                        <span class="topic-row-date" style="margin-left:12px;">{{ __('Joined') }} {{ $member->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <h3 class="empty-state-title">{{ __('No members yet') }}</h3>
            </div>
        @endforelse
    </div>

    <div class="pagination">
        {{ $members->links() }}
    </div>
@endsection