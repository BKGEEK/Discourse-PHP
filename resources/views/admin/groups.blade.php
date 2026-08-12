@extends('layouts.admin')

@section('admin-content')
    <div class="admin-header">
        <h2 class="section-title">{{ __('Groups') }}</h2>
        <a href="{{ route('admin.groups.create') }}" class="btn btn--primary">{{ __('New group') }}</a>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Slug') }}</th>
                    <th>{{ __('Members') }}</th>
                    <th>{{ __('Default') }}</th>
                    <th>{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($groups as $group)
                    <tr>
                        <td>{{ $group->name }}</td>
                        <td><code>{{ $group->slug }}</code></td>
                        <td>{{ $group->users_count }}</td>
                        <td>@if($group->is_default) <span class="badge badge--success">{{ __('Yes') }}</span> @endif</td>
                        <td class="admin-actions">
                            <a href="{{ route('admin.groups.edit', $group->id) }}" class="btn btn--ghost btn--sm">{{ __('Edit') }}</a>
                            <form method="POST" action="{{ route('admin.groups.destroy', $group->id) }}" class="inline-form" onsubmit="return confirm('Delete this group?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn--ghost btn--sm">{{ __('Delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="admin-empty">{{ __('No groups yet.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection