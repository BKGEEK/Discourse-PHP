@extends('layouts.admin')

@section('admin-content')
    <div class="admin-header">
        <h2 class="section-title">{{ __('Activity logs') }}</h2>
        <form method="GET" action="{{ route('admin.logs') }}" class="inline-form">
            <select name="action" class="form-input form-input--sm" onchange="this.form.submit()">
                <option value="">{{ __('All actions') }}</option>
                @foreach($actions as $a)
                    <option value="{{ $a }}" @selected($action === $a)>{{ $a }}</option>
                @endforeach
            </select>
            <noscript><button type="submit" class="btn btn--ghost btn--sm">{{ __('Filter') }}</button></noscript>
        </form>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>{{ __('Time') }}</th>
                    <th>{{ __('User') }}</th>
                    <th>{{ __('Action') }}</th>
                    <th>{{ __('Description') }}</th>
                    <th>{{ __('IP') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->created_at->diffForHumans() }}</td>
                        <td>{{ $log->user?->username ?? __('System') }}</td>
                        <td><code>{{ $log->action }}</code></td>
                        <td>{{ $log->description }}</td>
                        <td>{{ $log->ip_address ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-empty">{{ __('No logs.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">{{ $logs->links() }}</div>
@endsection