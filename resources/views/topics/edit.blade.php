@extends('layouts.app')

@section('title', __('Edit topic'))

@section('content')
    <div class="page-header">
        <h1 class="page-title">{{ __('Edit topic') }}</h1>
    </div>

    <form method="POST" action="{{ route('topics.update', $topic->slug) }}" class="topic-form">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title" class="form-label">{{ __('Title') }}</label>
            <input id="title" type="text" name="title" value="{{ old('title', $topic->title) }}"
                   class="form-input @error('title') form-input--error @enderror" required maxlength="255">
            @error('title')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="body" class="form-label">{{ __('Body') }}</label>
            <div class="editor-toolbar">
                <button type="button" class="editor-btn" data-md="**" title="{{ __('Bold') }}"><strong>B</strong></button>
                <button type="button" class="editor-btn" data-md="*" title="{{ __('Italic') }}"><em>I</em></button>
                <button type="button" class="editor-btn" data-md="~~" title="{{ __('Strikethrough') }}"><del>S</del></button>
                <button type="button" class="editor-btn" data-md="`" title="{{ __('Code') }}"><code>&lt;/&gt;</code></button>
                <button type="button" class="editor-btn" data-md="link" title="{{ __('Link') }}">🔗</button>
                <button type="button" class="editor-btn" data-md="ul" title="{{ __('Bullet list') }}">•</button>
                <button type="button" class="editor-btn" data-md="ol" title="{{ __('Numbered list') }}">1.</button>
                <button type="button" class="editor-btn" data-md="quote" title="{{ __('Quote') }}">"</button>
                <button type="button" class="editor-btn" data-md="h2" title="{{ __('Heading') }}">H</button>
                <span class="editor-spacer"></span>
                <button type="button" class="editor-btn editor-btn--preview" id="editorPreviewBtn">{{ __('Preview') }}</button>
            </div>
            <div class="editor-container">
                <textarea name="body" id="topicBody" class="editor-textarea @error('body') editor-textarea--error @enderror"
                          rows="12" required>{{ old('body', $topic->body) }}</textarea>
                <div class="editor-preview" id="editorPreview" hidden></div>
            </div>
            @error('body')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-actions">
            <a href="{{ $topic->url }}" class="btn btn--ghost">{{ __('Cancel') }}</a>
            <button type="submit" class="btn btn--primary">{{ __('Save changes') }}</button>
        </div>
    </form>
@endsection