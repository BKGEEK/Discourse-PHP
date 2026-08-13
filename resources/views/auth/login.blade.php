@extends('layouts.auth')

@section('title', __('Log in'))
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
            <h1 class="auth-title">{{ __('Log in') }}</h1>
        </div>

        <form method="POST" action="{{ route('login') }}" class="auth-form">
            @csrf

            <div class="floating-group">
                <input id="email" type="text" name="email" value="{{ old('email') }}"
                       class="floating-input @error('email') floating-input--error @enderror"
                       placeholder=" " required autocomplete="username" autofocus>
                <label for="email" class="floating-label">{{ __('Email or username') }}</label>
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="floating-group">
                <input id="password" type="password" name="password"
                       class="floating-input @error('password') floating-input--error @enderror"
                       placeholder=" " required autocomplete="current-password">
                <label for="password" class="floating-label">{{ __('Password') }}</label>
                @error('password')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="auth-form-footer">
                <label class="form-checkbox">
                    <input type="checkbox" name="remember" value="1">
                    <span>{{ __('Remember me') }}</span>
                </label>
                <a href="{{ route('password.request') }}" class="form-link">{{ __('Forgot password?') }}</a>
            </div>

            <button type="submit" class="btn btn--primary btn--block">{{ __('Log in') }}</button>
        </form>
    </div>

    <div class="login-right-side">
        <div class="auth-page-cta">
            <p class="auth-cta-message">{{ __('Not a member yet?') }}</p>
            <a href="{{ route('register') }}" class="btn btn--primary">{{ __('Sign up') }}</a>
            <p class="auth-cta-disclaimer">{{ __('By signing up, you agree to our terms of service.') }}</p>
        </div>
    </div>
@endsection