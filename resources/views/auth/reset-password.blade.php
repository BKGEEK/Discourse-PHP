@extends('layouts.auth')

@section('title', __('Reset password'))
@section('body-class', 'password-reset-page')

@section('content')
    <div class="login-left-side">
        <div class="login-welcome-header">
            <a href="{{ route('categories.index') }}" class="auth-logo">
                <svg width="40" height="40" viewBox="0 0 28 28" fill="none">
                    <rect width="28" height="28" rx="6" fill="var(--color-primary)"/>
                    <text x="14" y="19" text-anchor="middle" fill="white" font-size="16" font-weight="700">D</text>
                </svg>
                <span>Discourse PHP</span>
            </a>
            <h1 class="auth-title">{{ __('Reset password') }}</h1>
        </div>

        <form method="POST" action="{{ route('password.update') }}" class="auth-form">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="floating-group">
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="floating-input @error('email') floating-input--error @enderror"
                       placeholder=" " required autocomplete="email" autofocus>
                <label for="email" class="floating-label">{{ __('Email') }}</label>
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="floating-group">
                <input id="password" type="password" name="password"
                       class="floating-input @error('password') floating-input--error @enderror"
                       placeholder=" " required autocomplete="new-password">
                <label for="password" class="floating-label">{{ __('New password') }}</label>
                @error('password')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="floating-group">
                <input id="password_confirmation" type="password" name="password_confirmation"
                       class="floating-input" placeholder=" " required autocomplete="new-password">
                <label for="password_confirmation" class="floating-label">{{ __('Confirm password') }}</label>
            </div>

            <button type="submit" class="btn btn--primary btn--block">{{ __('Reset password') }}</button>
        </form>
    </div>

    <div class="login-right-side">
        <div class="auth-page-cta">
            <p class="auth-cta-message">{{ __('Remember your password?') }}</p>
            <a href="{{ route('login') }}" class="btn btn--primary">{{ __('Log in') }}</a>
        </div>
    </div>
@endsection