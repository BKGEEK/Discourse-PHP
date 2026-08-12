@extends('layouts.admin')

@section('admin-content')
    <div class="admin-header">
        <h2 class="section-title">{{ __('Site settings') }}</h2>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf @method('PUT')

        @foreach($byGroup as $group => $settings)
            <div class="admin-form--card">
                <h3 class="admin-form-title">{{ ucfirst($group) }}</h3>
                @foreach($settings as $setting)
                    <div class="admin-setting-row">
                        <div class="admin-setting-label">
                            <label for="setting_{{ $setting->key }}" class="form-label">{{ $setting->label ?? $setting->key }}</label>
                            @if($setting->description)
                                <p class="admin-setting-desc">{{ $setting->description }}</p>
                            @endif
                        </div>
                        <div class="admin-setting-input">
                            @switch($setting->type)
                                @case('boolean')
                                    <label class="form-checkbox">
                                        <input type="hidden" name="settings[{{ $setting->key }}]" value="0">
                                        <input type="checkbox" name="settings[{{ $setting->key }}]" value="1" @checked((bool)$setting->value)>
                                        <span>{{ __('Enabled') }}</span>
                                    </label>
                                    @break
                                @case('text')
                                    <textarea name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}" class="form-input" rows="3">{{ $setting->value }}</textarea>
                                    @break
                                @default
                                    <input type="{{ $setting->type === 'integer' ? 'number' : 'text' }}"
                                           name="settings[{{ $setting->key }}]" id="setting_{{ $setting->key }}"
                                           value="{{ $setting->value }}" class="form-input">
                            @endswitch
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach

        <div class="form-actions">
            <button type="submit" class="btn btn--primary">{{ __('Save settings') }}</button>
        </div>
    </form>
@endsection