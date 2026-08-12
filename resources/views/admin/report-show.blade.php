@extends('layouts.admin')

@section('admin-content')
    <div class="admin-header">
        <h2 class="section-title">{{ __('Report') }} #{{ $report->id }}</h2>
        <a href="{{ route('admin.reports') }}" class="btn btn--ghost">{{ __('Back') }}</a>
    </div>

    <div class="admin-form admin-form--card">
        <div class="admin-report-detail">
            <div class="admin-report-field">
                <span class="form-label">{{ __('Type') }}</span>
                <p>{{ class_basename($report->reportable_type) }}</p>
            </div>

            <div class="admin-report-field">
                <span class="form-label">{{ __('Reported by') }}</span>
                <p>{{ $report->user->username }}</p>
            </div>

            <div class="admin-report-field">
                <span class="form-label">{{ __('Reason') }}</span>
                <p>{{ $report->reason }}</p>
            </div>

            <div class="admin-report-field">
                <span class="form-label">{{ __('Status') }}</span>
                <p>
                    @if($report->status === 'pending') <span class="badge badge--danger">{{ __('Pending') }}</span>
                    @elseif($report->status === 'resolved') <span class="badge badge--success">{{ __('Resolved') }}</span>
                    @else <span class="badge">{{ __('Dismissed') }}</span>
                    @endif
                </p>
            </div>

            @if($report->reportable)
                <div class="admin-report-field">
                    <span class="form-label">{{ __('Content preview') }}</span>
                    <div class="admin-report-preview">
                        {{ Str::limit($report->reportable->body ?? $report->reportable->title ?? __('No content'), 500) }}
                    </div>
                    @if($report->reportable instanceof \App\Models\Topic)
                        <a href="{{ route('topics.show', $report->reportable->slug) }}" target="_blank" class="btn btn--ghost btn--sm">{{ __('View topic') }}</a>
                    @endif
                </div>
            @endif
        </div>

        @if($report->status === 'pending')
            <div class="admin-report-actions">
                <form method="POST" action="{{ route('admin.reports.resolve', $report->id) }}" class="inline-form">
                    @csrf
                    <input type="text" name="note" placeholder="{{ __('Resolution note (optional)') }}" class="form-input form-input--sm" style="width: 300px;">
                    <button type="submit" name="action" value="keep" class="btn btn--primary">{{ __('Resolve') }}</button>
                    <button type="submit" name="action" value="delete_content" class="btn btn--ghost">{{ __('Resolve & delete content') }}</button>
                </form>
                <form method="POST" action="{{ route('admin.reports.dismiss', $report->id) }}" class="inline-form">
                    @csrf
                    <button type="submit" class="btn btn--ghost">{{ __('Dismiss') }}</button>
                </form>
            </div>
        @endif
    </div>
@endsection