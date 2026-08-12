<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GroupController extends Controller
{
    public function showPublic(string $name): View
    {
        $group = Group::where(function ($q) use ($name) {
            $q->where('slug', $name)->orWhere('name', $name);
        })->withCount('users')->firstOrFail();

        $members = $group->users()->orderBy('users.created_at')->limit(100)->get();
        $topics = \App\Models\Topic::where('is_visible', true)
            ->whereHas('user', fn ($q) => $q->whereIn('id', $members->pluck('id')))
            ->latest('last_posted_at')
            ->limit(20)
            ->get();

        return view('groups.show', compact('group', 'members', 'topics'));
    }

    public function members(string $name): View
    {
        $group = Group::where(function ($q) use ($name) {
            $q->where('slug', $name)->orWhere('name', $name);
        })->withCount('users')->firstOrFail();

        $members = $group->users()->orderBy('users.created_at')->paginate(50);

        return view('groups.members', compact('group', 'members'));
    }

    public function index(): View
    {
        $this->authorizeAccess();

        $groups = Group::withCount('users')->orderBy('name')->get();
        return view('admin.groups', compact('groups'));
    }

    public function create(): View
    {
        $this->authorizeAdmin();

        return view('admin.groups-form', ['group' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'name' => 'required|string|max:100|unique:groups',
            'description' => 'nullable|string|max:500',
            'is_default' => 'boolean',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['is_default'] = $request->boolean('is_default');

        if ($data['is_default']) {
            Group::where('is_default', true)->update(['is_default' => false]);
        }

        Group::create($data);

        return redirect()->route('admin.groups')
            ->with('status', 'Group created successfully.');
    }

    public function edit(int $id): View
    {
        $this->authorizeAdmin();

        $group = Group::findOrFail($id);
        return view('admin.groups-form', compact('group'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $this->authorizeAdmin();

        $group = Group::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:100|unique:groups,name,' . $id,
            'description' => 'nullable|string|max:500',
            'is_default' => 'boolean',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['is_default'] = $request->boolean('is_default');

        if ($data['is_default']) {
            Group::where('is_default', true)->where('id', '!=', $id)->update(['is_default' => false]);
        }

        $group->update($data);

        return redirect()->route('admin.groups')
            ->with('status', 'Group updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->authorizeAdmin();

        $group = Group::findOrFail($id);
        $group->delete();

        return redirect()->route('admin.groups')
            ->with('status', 'Group deleted.');
    }

    protected function authorizeAccess(): void
    {
        if (!auth()->user()?->isStaff()) {
            abort(403);
        }
    }

    protected function authorizeAdmin(): void
    {
        if (!auth()->user()?->isAdmin()) {
            abort(403);
        }
    }
}