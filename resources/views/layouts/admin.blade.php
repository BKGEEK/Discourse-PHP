@extends('layouts.app')

@section('title', __('Admin'))

@section('content')
    <div class="page-header">
        <div class="page-header-info">
            <div class="breadcrumb">
                <span class="breadcrumb-current">{{ __('Admin') }}</span>
            </div>
            <h1 class="page-title">{{ __('Administration') }}</h1>
        </div>
    </div>

    <div class="admin-layout">
        <nav class="admin-nav">
            <a href="{{ route('admin.index') }}" class="admin-nav-link @if(request()->routeIs('admin.index')) admin-nav-link--active @endif">
                {{ __('Dashboard') }}
            </a>
            <a href="{{ route('admin.users') }}" class="admin-nav-link @if(request()->routeIs('admin.users')) admin-nav-link--active @endif">
                {{ __('Users') }}
            </a>
            <a href="{{ route('admin.categories') }}" class="admin-nav-link @if(request()->routeIs('admin.categories')) admin-nav-link--active @endif">
                {{ __('Categories') }}
            </a>
            <a href="{{ route('admin.groups') }}" class="admin-nav-link @if(request()->routeIs('admin.groups')) admin-nav-link--active @endif">
                {{ __('Groups') }}
            </a>
            <a href="{{ route('admin.reports') }}" class="admin-nav-link @if(request()->routeIs('admin.reports')) admin-nav-link--active @endif">
                {{ __('Reports') }}
                @php $pending = \App\Models\Report::pending()->count(); @endphp
                @if($pending > 0)
                    <span class="admin-nav-badge">{{ $pending }}</span>
                @endif
            </a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.settings') }}" class="admin-nav-link @if(request()->routeIs('admin.settings')) admin-nav-link--active @endif">
                    {{ __('Settings') }}
                </a>
            @endif
            <a href="{{ route('admin.logs') }}" class="admin-nav-link @if(request()->routeIs('admin.logs')) admin-nav-link--active @endif">
                {{ __('Logs') }}
            </a>
        </nav>

        <div class="admin-content">
            @yield('admin-content')
        </div>
    </div>
@endsection