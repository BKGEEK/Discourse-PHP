@extends('layouts.admin')

@section('admin-content')
    <div class="admin-header">
        <h2 class="section-title">{{ __('Reorder categories') }}</h2>
        <button type="button" class="btn btn--primary" id="saveSortOrder" data-action="{{ route('admin.categories.reorder') }}" hidden>{{ __('Save Order') }}</button>
    </div>

    <div class="sortable-list admin-form--card" id="categorySortable">
        @foreach($categories as $category)
            <div class="sortable-item admin-form--card" data-id="{{ $category->id }}" draggable="true">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <span class="sortable-grip" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="9" cy="6" r="1.5"/><circle cx="15" cy="6" r="1.5"/>
                            <circle cx="9" cy="12" r="1.5"/><circle cx="15" cy="12" r="1.5"/>
                            <circle cx="9" cy="18" r="1.5"/><circle cx="15" cy="18" r="1.5"/>
                        </svg>
                    </span>
                    <span class="category-box-icon" style="background: #{{ $category->color }}; color: #{{ $category->text_color }}; width: 28px; height: 28px; font-size: 0.8rem;">
                        {{ mb_substr($category->name, 0, 1) }}
                    </span>
                    <span style="font-weight: 500;">{{ $category->name }}</span>
                    <span class="admin-dash-muted">{{ __('sort:') }} {{ $category->sort_order }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <div class="admin-header" style="margin-top: 28px;">
        <h2 class="section-title">{{ __('Category permissions') }}</h2>
    </div>

    @foreach($categories as $category)
        <form method="POST" action="{{ route('admin.categories.permissions.update', $category->id) }}" class="admin-form admin-form--card">
            @csrf @method('PUT')

            <h3 class="admin-form-title" style="border-left: 4px solid #{{ $category->color }}; padding-left: 10px;">
                {{ $category->name }}
            </h3>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">{{ __('Visibility') }}</label>
                    <select name="visibility_level" class="form-input">
                        @foreach(\App\Models\Category::VISIBILITY_LABELS as $k => $label)
                            <option value="{{ $k }}" @selected($category->visibility_level === $k)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">{{ __('Post permission') }}</label>
                    <select name="post_permission_level" class="form-input">
                        @foreach(\App\Models\Category::POST_PERMISSION_LABELS as $k => $label)
                            <option value="{{ $k }}" @selected($category->post_permission_level === $k)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            @if($category->visibility_level === 2 || $category->post_permission_level === 2)
                <div class="form-group">
                    <label class="form-label">{{ __('Authorized groups') }}</label>
                    <div class="checkbox-group">
                        @foreach($groups as $group)
                            <label class="form-checkbox">
                                @php
                                    $hasView = $category->groups()->wherePivot('permission_type', 'view')->where('group_id', $group->id)->exists();
                                    $hasPost = $category->groups()->wherePivot('permission_type', 'post')->where('group_id', $group->id)->exists();
                                @endphp
                                <input type="checkbox" name="group_permissions[{{ $group->id }}][group_id]" value="{{ $group->id }}" @checked($hasView || $hasPost)>
                                <span>{{ $group->name }}</span>
                                @if($category->visibility_level === 2)
                                    <select name="group_permissions[{{ $group->id }}][type]" class="form-input form-input--sm">
                                        <option value="view" @selected($hasView)>{{ __('View') }}</option>
                                        <option value="post" @selected($hasPost)>{{ __('Post') }}</option>
                                    </select>
                                @endif
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            <button type="submit" class="btn btn--primary">{{ __('Save') }}</button>
        </form>
    @endforeach
@endsection