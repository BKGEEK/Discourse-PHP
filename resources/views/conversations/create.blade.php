@extends('layouts.app')

@section('title', __('New message'))

@section('content')
    <div class="page-header">
        <h1 class="page-title">{{ __('New message') }}</h1>
        <a href="{{ route('conversations.index') }}" class="btn btn--ghost">{{ __('Back') }}</a>
    </div>

    <form method="POST" action="{{ route('conversations.store') }}" class="topic-form">
        @csrf

        <div class="form-group">
            <label for="recipient_username" class="form-label">{{ __('Recipient') }}</label>
            <input id="recipient_username" type="text" name="recipient_username"
                   value="{{ old('recipient_username', $recipient->username ?? '') }}"
                   class="form-input @error('recipient_username') form-input--error @enderror"
                   placeholder="{{ __('Enter username') }}" required>
            @error('recipient_username')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="body" class="form-label">{{ __('Message') }}</label>
            <textarea name="body" id="body" class="form-input" rows="6" required placeholder="{{ __('Write your message...') }}">{{ old('body') }}</textarea>
            @error('body')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">{{ __('Send') }}</button>
        </div>
    </form>
@endsection