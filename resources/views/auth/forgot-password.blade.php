@extends('layouts.auth')

@section('title', __('Forgot password'))
@section('body-class', 'login-page')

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
            <h1 class="auth-title">{{ __('Forgot password') }}</h1>
        </div>

        <form method="POST" action="{{ route('password.email') }}" class="auth-form">
            @csrf

            <div class="floating-group">
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="floating-input @error('email') floating-input--error @enderror"
                       placeholder=" " required autocomplete="email" autofocus>
                <label for="email" class="floating-label">{{ __('Email') }}</label>
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn btn--primary btn--block">{{ __('Send reset link') }}</button>
        </form>
    </div>

    <div class="login-right-side">
        <div class="auth-page-cta">
            <p class="auth-cta-message">{{ __('Remember your password?') }}</p>
            <a href="{{ route('login') }}" class="btn btn--primary">{{ __('Log in') }}</a>
        </div>
    </div>
@endsection