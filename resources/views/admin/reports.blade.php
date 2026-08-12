@extends('layouts.admin')

@section('admin-content')
    <div class="admin-header">
        <h2 class="section-title">{{ __('Reports') }}</h2>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>{{ __('Type') }}</th>
                    <th>{{ __('Content') }}</th>
                    <th>{{ __('Reported by') }}</th>
                    <th>{{ __('Reason') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Date') }}</th>
                    <th>{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
                    <tr>
                        <td>{{ class_basename($report->reportable_type) }}</td>
                        <td>
                            @if($report->reportable)
                                <a href="{{ $report->reportable instanceof \App\Models\Topic ? route('topics.show', $report->reportable->slug) : $report->reportable->url }}">
                                    {{ Str::limit($report->reportable->title ?? $report->reportable->body ?? __('View'), 40) }}
                                </a>
                            @else
                                <em>{{ __('Deleted') }}</em>
                            @endif
                        </td>
                        <td>{{ $report->user->username }}</td>
                        <td>{{ Str::limit($report->reason, 60) }}</td>
                        <td>
                            @if($report->status === 'pending') <span class="badge badge--danger">{{ __('Pending') }}</span>
                            @elseif($report->status === 'resolved') <span class="badge badge--success">{{ __('Resolved') }}</span>
                            @else <span class="badge">{{ __('Dismissed') }}</span>
                            @endif
                        </td>
                        <td>{{ $report->created_at->diffForHumans() }}</td>
                        <td class="admin-actions">
                            <a href="{{ route('admin.reports.show', $report->id) }}" class="btn btn--ghost btn--sm">{{ __('View') }}</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="admin-empty">{{ __('No reports.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">{{ $reports->links() }}</div>
@endsection