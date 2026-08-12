@extends('layouts.app')

@section('title', $conversation->title ?? __('Conversation'))

@section('content')
    <div class="page-header">
        <div class="page-header-info">
            <div class="breadcrumb">
                <a href="{{ route('conversations.index') }}" class="breadcrumb-link">{{ __('Conversations') }}</a>
                <span class="breadcrumb-sep">/</span>
                <span class="breadcrumb-current">{{ $conversation->title ?? __('Conversation') }}</span>
            </div>
            <h1 class="page-title">
                @foreach($conversation->otherParticipants(auth()->user()) as $p)
                    {{ $p->username }}
                @endforeach
            </h1>
        </div>
    </div>

    <div class="messages-list">
        @foreach($conversation->messages as $message)
            <div class="message-item @if($message->user_id === auth()->id()) message-item--own @endif">
                <div class="message-avatar">
                    <img src="{{ $message->user->avatar_url }}" alt="" class="user-avatar" width="32" height="32">
                </div>
                <div class="message-body">
                    <div class="message-header">
                        <span class="message-username">{{ $message->user->username }}</span>
                        <span class="message-time">{{ $message->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="message-text">{{ $message->body }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <form method="POST" action="{{ route('messages.store', $conversation->id) }}" class="message-form">
        @csrf
        <div class="message-form-input">
            <textarea name="body" class="form-input" rows="3" placeholder="{{ __('Type your message...') }}" required></textarea>
            <button type="submit" class="btn btn--primary">{{ __('Send') }}</button>
        </div>
    </form>
@endsection