@extends('layouts.app')

@section('title', $topic->title)

@section('content')
    <div class="topic-header">
        <div class="topic-header-row">
            <div class="topic-category-badge" style="background-color: #{{ $topic->category->color }}; color: #{{ $topic->category->text_color }}">
                <a href="{{ $topic->category->url }}">{{ $topic->category->name }}</a>
            </div>
            @if($topic->is_pinned)
                <span class="topic-badge topic-badge--pinned">{{ __('Pinned') }}</span>
            @endif
            @if($topic->is_closed)
                <span class="topic-badge topic-badge--closed">{{ __('Closed') }}</span>
            @endif
            @if($topic->is_archived)
                <span class="topic-badge topic-badge--archived">{{ __('Archived') }}</span>
            @endif
        </div>

        <h1 class="topic-title">{{ $topic->title }}</h1>

        <div class="topic-meta">
            <a href="{{ route('users.show', $topic->user->username) }}" class="topic-meta-user">
                <img src="{{ $topic->user->avatar_url }}" alt="" class="user-avatar user-avatar--sm" width="24" height="24">
                <span>{{ $topic->user->username }}</span>
            </a>
            <span class="topic-meta-sep">·</span>
            <span class="topic-meta-date">{{ $topic->created_at->diffForHumans() }}</span>
            <span class="topic-meta-sep">·</span>
            <span class="topic-meta-views">{{ $topic->views_count }} {{ __('views') }}</span>
            <span class="topic-meta-sep">·</span>
            <span class="topic-meta-replies">{{ $topic->posts_count - 1 }} {{ __('replies') }}</span>
        </div>
    </div>

    <div class="topic-layout">
        <div class="topic-body" data-topic-id="{{ $topic->id }}" data-topic-slug="{{ $topic->slug }}" data-post-number="{{ $postNumber ?? 1 }}" data-is-closed="{{ $topic->is_closed ? 'true' : 'false' }}">
        <div class="post" id="post-0" data-post-id="0" data-post-number="1">
            <div class="post-sidebar">
                <a href="{{ route('users.show', $topic->user->username) }}" class="post-avatar-link">
                    <img src="{{ $topic->user->avatar_url }}" alt="" class="post-avatar" width="60" height="60">
                </a>
                <div class="post-username">
                    <a href="{{ route('users.show', $topic->user->username) }}">{{ $topic->user->username }}</a>
                </div>
                <div class="post-user-title">{{ $topic->user->isStaff() ? __('Staff') : __('Member') }}</div>
            </div>
            <div class="post-content">
                <div class="post-meta">
                    <span class="post-date">{{ $topic->created_at->format('MMM D, YYYY h:mm A') }}</span>
                    <div class="post-actions">
                        <a href="{{ route('topics.show', ['slug' => $topic->slug, 'id' => $topic->id, 'postNumber' => 1]) }}" class="post-action-btn post-number-link" title="{{ __('Link to this post') }}">#1</a>
                    @auth
                            @if(auth()->id() === $topic->user_id || auth()->user()->isStaff())
                                <a href="{{ route('topics.edit', $topic->slug) }}" class="post-action-btn" title="{{ __('Edit') }}">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
                                    </svg>
                                </a>
                                <form method="POST" action="{{ route('topics.destroy', $topic->slug) }}" class="inline-form" onsubmit="return confirm('Delete this topic?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="post-action-btn" title="{{ __('Delete') }}">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                        </svg>
                                    </button>
                                </form>
                            @endif
                            <button class="post-action-btn like-btn" data-type="App\Models\Topic" data-id="{{ $topic->id }}" data-liked="{{ $topic->isLikedBy(auth()->id()) ? 'true' : 'false' }}" title="{{ __('Like') }}">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M7 22V11M2 13v7a2 2 0 0 0 2 2h12.6a2 2 0 0 0 1.92-1.42l2.35-8a2 2 0 0 0-1.92-2.58H15V5a3 3 0 0 0-3-3h-.64a1 1 0 0 0-.89.55L7 11"/>
                                </svg>
                                <span class="like-count">{{ $topic->likes_count }}</span>
                            </button>
                            <button class="post-action-btn report-btn" data-type="App\Models\Topic" data-id="{{ $topic->id }}" title="{{ __('Report') }}">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/>
                                </svg>
                            </button>
                        </div>
                    @endauth
                </div>
                <div class="post-body prose">
                    {!! $topic->body_html !!}
                </div>
            </div>
        </div>

        @if($topic->posts->isNotEmpty())
            <div class="replies-section">
                <h2 class="section-title">{{ __('Replies') }}</h2>
                @foreach($topic->posts as $postIndex => $post)
                    <div class="post" id="post-{{ $post->id }}" data-post-id="{{ $post->id }}" data-post-number="{{ $postIndex + 2 }}">
                        <div class="post-sidebar">
                            <a href="{{ route('users.show', $post->user->username) }}" class="post-avatar-link">
                                <img src="{{ $post->user->avatar_url }}" alt="" class="post-avatar" width="60" height="60">
                            </a>
                            <div class="post-username">
                                <a href="{{ route('users.show', $post->user->username) }}">{{ $post->user->username }}</a>
                            </div>
                            <div class="post-user-title">{{ $post->user->isStaff() ? __('Staff') : __('Member') }}</div>
                        </div>
                        <div class="post-content">
                            <div class="post-meta">
                                <span class="post-date">{{ $post->created_at->format('MMM D, YYYY h:mm A') }}</span>
                                <div class="post-actions">
                                    <a href="{{ route('topics.show', ['slug' => $topic->slug, 'id' => $topic->id, 'postNumber' => $postIndex + 2]) }}" class="post-action-btn post-number-link" title="{{ __('Link to this post') }}">#{{ $postIndex + 2 }}</a>
                                @auth
                                        @if(auth()->id() === $post->user_id || auth()->user()->isStaff())
                                            <button class="post-action-btn edit-post-btn" data-post-id="{{ $post->id }}" title="{{ __('Edit') }}">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
                                                </svg>
                                            </button>
                                            <form method="POST" action="{{ route('posts.destroy', $post->id) }}" class="inline-form" onsubmit="return confirm('Delete this post?')">
                                                @csrf @method('DELETE')
<button type="submit" class="post-action-btn" title="{{ __('Delete') }}">
                                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                        <button class="post-action-btn like-btn" data-type="App\Models\Post" data-id="{{ $post->id }}" data-liked="{{ $post->isLikedBy(auth()->id()) ? 'true' : 'false' }}" title="{{ __('Like') }}">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M7 22V11M2 13v7a2 2 0 0 0 2 2h12.6a2 2 0 0 0 1.92-1.42l2.35-8a2 2 0 0 0-1.92-2.58H15V5a3 3 0 0 0-3-3h-.64a1 1 0 0 0-.89.55L7 11"/>
                                            </svg>
                                            <span class="like-count">{{ $post->likes_count }}</span>
                                        </button>
                                        <button class="post-action-btn report-btn" data-type="App\Models\Post" data-id="{{ $post->id }}" title="{{ __('Report') }}">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/>
                                            </svg>
                                        </button>
                                    </div>
                                @endauth
                            </div>
                            <div class="post-body prose">
                                {!! $post->body_html !!}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        @auth
            @if(!$topic->is_closed)
                <div class="reply-section">
                    <h2 class="section-title">{{ __('Reply') }}</h2>
                    <form method="POST" action="{{ route('posts.store', $topic->slug) }}" class="reply-form">
                        @csrf
                        <div class="editor-toolbar">
                            <button type="button" class="editor-btn" data-md="**" title="{{ __('Bold') }}"><strong>B</strong></button>
                            <button type="button" class="editor-btn" data-md="*" title="{{ __('Italic') }}"><em>I</em></button>
                            <button type="button" class="editor-btn" data-md="`" title="{{ __('Code') }}"><code>&lt;/&gt;</code></button>
                            <button type="button" class="editor-btn" data-md="link" title="{{ __('Link') }}">🔗</button>
                            <button type="button" class="editor-btn" data-md="ul" title="{{ __('List') }}">•</button>
                            <button type="button" class="editor-btn" data-md="quote" title="{{ __('Quote') }}">"</button>
                            <span class="editor-spacer"></span>
                            <button type="button" class="editor-btn editor-btn--preview" id="replyPreviewBtn" title="{{ __('Preview') }}">{{ __('Preview') }}</button>
                        </div>
                        <div class="editor-container">
                            <textarea name="body" id="replyBody" class="editor-textarea" rows="6" placeholder="{{ __('Write your reply in Markdown...') }}" required></textarea>
                            <div class="editor-preview" id="replyPreview" hidden></div>
                        </div>
                        @error('body')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                        <div class="reply-form-footer">
                            <button type="submit" class="btn btn--primary">{{ __('Reply') }}</button>
                        </div>
                    </form>
                </div>
            @else
                <div class="topic-closed-notice">
                    {{ __('This topic is closed. New replies are not allowed.') }}
                </div>
            @endif
        @else
            <div class="topic-login-prompt">
                <a href="{{ route('login') }}">{{ __('Log in') }}</a> {{ __('or') }} <a href="{{ route('register') }}">{{ __('sign up') }}</a> {{ __('to reply.') }}
            </div>
        @endauth
    </div>

    <aside class="topic-timeline">
        <div class="topic-timeline-header">
            <h3 class="section-title">{{ __('Topic timeline') }}</h3>
        </div>
        <div class="topic-timeline-posts" id="topicTimeline">
            <div class="timeline-post" data-target="post-0">
                <span class="timeline-dot"></span>
                <a href="#post-0" class="timeline-link">#1</a>
                <span class="timeline-username">{{ $topic->user->username }}</span>
            </div>
            @foreach($topic->posts as $postIndex => $post)
                <div class="timeline-post" data-target="post-{{ $post->id }}">
                    <span class="timeline-dot"></span>
                    <a href="#post-{{ $post->id }}" class="timeline-link">#{{ $postIndex + 2 }}</a>
                    <span class="timeline-username">{{ $post->user->username }}</span>
                </div>
            @endforeach
        </div>
        <div class="topic-timeline-stats">
            <div class="timeline-stat">
                <span class="profile-stat-value" style="font-size:1rem;">{{ $topic->posts_count }}</span>
                <span class="profile-stat-label">{{ __('posts') }}</span>
            </div>
            <div class="timeline-stat">
                <span class="profile-stat-value" style="font-size:1rem;">{{ $topic->views_count }}</span>
                <span class="profile-stat-label">{{ __('views') }}</span>
            </div>
            <div class="timeline-stat">
                <span class="profile-stat-value" style="font-size:1rem;">{{ $topic->likes_count }}</span>
                <span class="profile-stat-label">{{ __('likes') }}</span>
            </div>
        </div>
    </aside>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    document.querySelectorAll('.report-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const type = btn.dataset.type;
            const id = btn.dataset.id;
            const reason = prompt('Why are you reporting this content?');
            if (reason && reason.trim()) {
                fetch('{{ route("reports.store") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ reportable_type: type, reportable_id: parseInt(id), reason: reason.trim() })
                }).then(res => res.json()).then(data => {
                    alert(data.status || 'Report submitted.');
                }).catch(() => alert('Report submitted.'));
            }
        });
    });
});
</script>
@endpush