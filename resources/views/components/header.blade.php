<header class="header">
    <div class="header-inner">
        <div class="header-left">
            <button class="btn btn--icon sidebar-toggle" id="sidebarToggle" aria-label="{{ __('Toggle sidebar') }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <a href="{{ route('categories.index') }}" class="header-logo">
                <svg class="header-logo-icon" width="28" height="28" viewBox="0 0 28 28" fill="none">
                    <rect width="28" height="28" rx="6" fill="var(--color-primary)"/>
                    <text x="14" y="19" text-anchor="middle" fill="white" font-size="16" font-weight="700">D</text>
                </svg>
                <span class="header-logo-text">Discourse PHP</span>
            </a>
        </div>

        <div class="header-right">
            <form class="header-search" action="{{ route('search') }}" method="GET">
                <svg class="search-box-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                </svg>
                <input type="search" name="q" class="search-box-input" placeholder="{{ __('Search...') }}" aria-label="{{ __('Search') }}">
            </form>
            @auth
                <div class="header-nav">
                    <a href="{{ route('categories.index') }}" class="header-nav-link">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
                        </svg>
                    </a>
                    <a href="{{ route('notifications.index') }}" class="header-nav-link header-notification" id="notificationBell" aria-label="{{ __('Notifications') }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                        </svg>
                        <span class="header-notification-badge" id="notificationCount" hidden></span>
                    </a>
                    <a href="{{ route('conversations.index') }}" class="header-nav-link" aria-label="{{ __('Messages') }}">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </a>
                </div>
                <div class="user-menu">
                    <button class="user-menu-trigger" id="userMenuTrigger" aria-label="{{ __('User menu') }}">
                        <img src="{{ auth()->user()->avatar_url }}" alt="" class="user-avatar user-avatar--sm" width="32" height="32">
                        <span class="user-menu-name">{{ auth()->user()->username }}</span>
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>
                    <div class="user-menu-dropdown" id="userMenuDropdown" hidden>
                        <a href="{{ route('users.show', auth()->user()->username) }}" class="user-menu-item">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                            </svg>
                            {{ __('Profile') }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="user-menu-form">
                            @csrf
                            <button type="submit" class="user-menu-item">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                                </svg>
                                {{ __('Log out') }}
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="header-auth">
                    <a href="{{ route('login') }}" class="btn btn--ghost">{{ __('Log in') }}</a>
                    <a href="{{ route('register') }}" class="btn btn--primary">{{ __('Sign up') }}</a>
                </div>
            @endauth
        </div>
    </div>
</header>