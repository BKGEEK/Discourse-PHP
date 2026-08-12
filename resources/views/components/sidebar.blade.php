<aside class="sidebar" id="sidebar">
    <nav class="sidebar-nav">
        <div class="sidebar-section">
            <h3 class="sidebar-section-title">{{ __('Navigation') }}</h3>
            <ul class="sidebar-links">
                <li>
                    <a href="{{ route('categories.index') }}" class="sidebar-link @if(request()->routeIs('categories.index')) sidebar-link--active @endif">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
                        </svg>
                        <span>{{ __('Categories') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('latest') }}" class="sidebar-link @if(request()->routeIs('latest')) sidebar-link--active @endif">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
                        </svg>
                        <span>{{ __('Latest') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('top') }}" class="sidebar-link @if(request()->routeIs('top')) sidebar-link--active @endif">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="m5 12 7-7 7 7"/><path d="M12 19V5"/>
                        </svg>
                        <span>{{ __('Top') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('hot') }}" class="sidebar-link @if(request()->routeIs('hot')) sidebar-link--active @endif">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>
                        </svg>
                        <span>{{ __('Hot') }}</span>
                    </a>
                </li>
                @auth
                    <li>
                        <a href="{{ route('new') }}" class="sidebar-link @if(request()->routeIs('new')) sidebar-link--active @endif">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                            </svg>
                            <span>{{ __('New') }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('unread') }}" class="sidebar-link @if(request()->routeIs('unread')) sidebar-link--active @endif">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 12h-6l-4 4-4-4H2"/><path d="M5.5 5.1A10 10 0 0 1 21 12"/>
                            </svg>
                            <span>{{ __('Unread') }}</span>
                        </a>
                    </li>
                @endauth
                @auth
                    @if(auth()->user()->isStaff())
                        <li>
                            <a href="{{ route('admin.index') }}" class="sidebar-link @if(request()->routeIs('admin.*')) sidebar-link--active @endif">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 15a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33h0a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51h0a1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82v0a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                                </svg>
                                <span>{{ __('Admin') }}</span>
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>
        </div>

        <div class="sidebar-section">
            <h3 class="sidebar-section-title">{{ __('Categories') }}</h3>
            <ul class="sidebar-categories">
                @php
                    $cats = \App\Models\Category::with('children')->whereNull('parent_id')->orderBy('sort_order')->get()->filter(fn ($c) => $c->canView(auth()->user()));
                @endphp
                @foreach($cats as $cat)
                    <li>
                        <a href="{{ $cat->url }}" class="sidebar-category-link @if(request()->route('slug') === $cat->slug) sidebar-category-link--active @endif">
                            <span class="sidebar-category-badge" style="background-color: #{{ $cat->color }}"></span>
                            <span class="sidebar-category-name">{{ $cat->name }}</span>
                        </a>
                        @if($cat->children->isNotEmpty())
                            <ul class="sidebar-subcategories">
                                @foreach($cat->children as $child)
                                    <li>
                                        <a href="{{ $child->url }}" class="sidebar-category-link sidebar-category-link--sub @if(request()->route('slug') === $child->slug) sidebar-category-link--active @endif">
                                            <span class="sidebar-category-badge" style="background-color: #{{ $child->color }}"></span>
                                            <span class="sidebar-category-name">{{ $child->name }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="sidebar-section">
            <h3 class="sidebar-section-title">{{ __('Language') }}</h3>
            <ul class="sidebar-links">
                <li>
                    <a href="{{ url('/locale/zh_CN') }}" class="sidebar-link @if(App::getLocale() === 'zh_CN') sidebar-link--active @endif">
                        <span>{{ __('Chinese') }}</span>
                    </a>
                </li>
                <li>
                    <a href="{{ url('/locale/en') }}" class="sidebar-link @if(App::getLocale() === 'en') sidebar-link--active @endif">
                        <span>{{ __('English') }}</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
</aside>