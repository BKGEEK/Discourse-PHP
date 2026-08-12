<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Group;
use App\Models\Post;
use App\Models\Report;
use App\Models\SiteSetting;
use App\Models\Topic;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\SiteSettingsService;
use App\Services\StatsService;
use App\Services\TrustLevelService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function __construct(
        protected SiteSettingsService $settings,
        protected ActivityLogger $logger
    ) {}

    public function index(): View
    {
        $this->authorizeAdmin();

        $stats = [
            'users_count' => User::count(),
            'topics_count' => Topic::count(),
            'posts_count' => Post::count(),
            'categories_count' => Category::count(),
            'groups_count' => Group::count(),
            'pending_reports' => Report::pending()->count(),
        ];

        $recentUsers = User::latest()->limit(5)->get();
        $recentTopics = Topic::with('user')->latest()->limit(5)->get();
        $recentLogs = ActivityLog::with('user')->latest()->limit(10)->get();
        $onlineUsers = app(StatsService::class)->getOnlineUserCount();

        return view('admin.index', compact('stats', 'recentUsers', 'recentTopics', 'recentLogs', 'onlineUsers'));
    }

    public function manageCategories(): View
    {
        $this->authorizeAccess();
        $categories = Category::with('groups')->orderBy('sort_order')->get();
        $groups = Group::all();
        return view('admin.categories', compact('categories', 'groups'));
    }

    public function updateCategoryPermission(Request $request, int $id): RedirectResponse
    {
        $this->authorizeAccess();
        $category = Category::findOrFail($id);

        $data = $request->validate([
            'visibility_level' => 'required|in:0,1,2',
            'post_permission_level' => 'required|in:0,1,2',
        ]);

        $category->update($data);

        if ($request->has('group_permissions')) {
            $category->groups()->detach();
            foreach ($request->group_permissions as $perm) {
                if (isset($perm['group_id'], $perm['type'])) {
                    $category->groups()->attach($perm['group_id'], ['permission_type' => $perm['type']]);
                }
            }
        }

        return redirect()->route('admin.categories')
            ->with('status', 'Category permissions updated.');
    }

    public function manageUsers(Request $request): View
    {
        $this->authorizeAccess();
        $query = $request->input('q');

        $users = User::with('groups')
            ->when($query, fn ($q) => $q->where('username', 'LIKE', "%{$query}%")
                ->orWhere('email', 'LIKE', "%{$query}%"))
            ->latest()
            ->paginate(30);

        $groups = Group::all();
        return view('admin.users', compact('users', 'groups', 'query'));
    }

    public function updateUserGroups(Request $request, int $id): RedirectResponse
    {
        $this->authorizeAccess();
        $user = User::findOrFail($id);
        $user->groups()->sync($request->groups ?? []);
        $this->logger->updateUser($id);
        return redirect()->route('admin.users')
            ->with('status', 'User groups updated.');
    }

    public function updateUserTrustLevel(Request $request, int $id): RedirectResponse
    {
        $this->authorizeAdmin();
        $user = User::findOrFail($id);
        $request->validate(['trust_level' => 'required|integer|between:0,4']);
        $user->forceFill(['trust_level' => $request->trust_level])->save();
        $this->logger->updateUser($id);
        return redirect()->route('admin.users')
            ->with('status', 'Trust level updated.');
    }

    public function manageSettings(): View
    {
        $this->authorizeAdmin();
        $this->settings->ensureDefaults();
        $settings = SiteSetting::orderBy('group')->orderBy('key')->get();
        $byGroup = $settings->groupBy('group');
        return view('admin.settings', compact('byGroup'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();
        $this->settings->ensureDefaults();

        $settings = SiteSetting::get();
        foreach ($settings as $setting) {
            $value = $request->input('settings.' . $setting->key);
            if ($value !== null) {
                $this->settings->set($setting->key, $value);
            }
        }

        $this->logger->updateSettings();
        return redirect()->route('admin.settings')
            ->with('status', 'Settings saved.');
    }

    public function manageLogs(Request $request): View
    {
        $this->authorizeAccess();
        $action = $request->input('action');

        $logs = ActivityLog::with('user')
            ->when($action, fn ($q) => $q->where('action', $action))
            ->latest()
            ->paginate(30);

        $actions = ActivityLog::distinct()->pluck('action');

        return view('admin.logs', compact('logs', 'actions', 'action'));
    }

    public function recalculateTrust(): RedirectResponse
    {
        $this->authorizeAccess();
        $service = app(TrustLevelService::class);
        $users = User::withCount(['topics', 'posts'])->get();
        foreach ($users as $user) {
            $service->syncTrustLevel($user);
        }
        return redirect()->route('admin.users')
            ->with('status', "Recalculated trust levels for {$users->count()} users.");
    }

    public function reorderCategories(Request $request): RedirectResponse
    {
        $this->authorizeAdmin();

        $data = $request->validate([
            'order' => 'required|array',
            'order.*.id' => 'required|exists:categories,id',
            'order.*.sort_order' => 'required|integer|min:1',
        ]);

        foreach ($data['order'] as $item) {
            Category::where('id', $item['id'])->update(['sort_order' => $item['sort_order']]);
        }

        $this->logger->updateSettings('categories reordered');

        return back()->with('status', 'Categories reordered successfully.');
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