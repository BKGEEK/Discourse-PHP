@extends('layouts.admin')

@section('admin-content')
    <div class="admin-header">
        <h2 class="section-title">{{ __('Users') }}</h2>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>{{ __('User') }}</th>
                    <th>{{ __('Email') }}</th>
                    <th>{{ __('Role') }}</th>
                    <th>{{ __('Trust level') }}</th>
                    <th>{{ __('Groups') }}</th>
                    <th>{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td class="admin-user-cell">
                            <img src="{{ $user->avatar_url }}" alt="" width="24" height="24" class="user-avatar">
                            <a href="{{ route('users.show', $user->username) }}">{{ $user->username }}</a>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->admin) <span class="badge badge--danger">{{ __('Admin') }}</span>
                            @elseif($user->moderator) <span class="badge badge--warning">{{ __('Mod') }}</span>
                            @else <span class="badge">{{ __('User') }}</span>
                            @endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.users.trust-level.update', $user->id) }}" class="inline-form">
                                @csrf @method('PUT')
                                <select name="trust_level" class="form-input form-input--sm" onchange="this.form.submit()">
                                    @for($i = 0; $i <= 4; $i++)
                                        <option value="{{ $i }}" @selected($user->trust_level === $i)>{{ $i }} - {{ $user->trust_level_name }}</option>
                                    @endfor
                                </select>
                            </form>
                        </td>
                        <td>
                            @foreach($user->groups as $g)
                                <span class="badge">{{ $g->name }}</span>
                            @endforeach
                        </td>
                        <td class="admin-actions">
                            <form method="POST" action="{{ route('admin.users.groups.update', $user->id) }}" class="inline-form">
                                @csrf @method('PUT')
                                <select name="groups[]" class="form-input form-input--sm" multiple>
                                    @foreach($groups as $g)
                                        <option value="{{ $g->id }}" @selected($user->groups->contains($g->id))>{{ $g->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn--ghost btn--sm">{{ __('Save') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="admin-empty">{{ __('No users.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">{{ $users->links() }}</div>
@endsection