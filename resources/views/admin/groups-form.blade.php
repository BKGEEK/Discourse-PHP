@extends('layouts.admin')

@section('admin-content')
    <div class="admin-header">
        <h2 class="section-title">{{ $group ? __('Edit group') : __('New group') }}</h2>
        <a href="{{ route('admin.groups') }}" class="btn btn--ghost">{{ __('Back') }}</a>
    </div>

    <form method="POST" action="{{ $group ? route('admin.groups.update', $group->id) : route('admin.groups.store') }}" class="admin-form">
        @csrf
        @if($group) @method('PUT') @endif

        <div class="form-group">
            <label for="name" class="form-label">{{ __('Name') }}</label>
            <input id="name" type="text" name="name" value="{{ old('name', $group->name ?? '') }}"
                   class="form-input @error('name') form-input--error @enderror" required>
            @error('name')<p class="form-error">{{ $message }}</p>@enderror
        </div>

        <div class="form-group">
            <label for="description" class="form-label">{{ __('Description') }}</label>
            <textarea id="description" name="description" class="form-input" rows="3">{{ old('description', $group->description ?? '') }}</textarea>
        </div>

        <div class="form-group form-group--inline">
            <label class="form-checkbox">
                <input type="checkbox" name="is_default" value="1" @checked(old('is_default', $group->is_default ?? false))>
                <span>{{ __('Default group (new users auto-join)') }}</span>
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">{{ $group ? __('Update') : __('Create') }}</button>
        </div>
    </form>
@endsection