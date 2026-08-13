<?php

use Illuminate\Support\Facades\Route;

Route::get('/locale/{locale}', function (string $locale) {
    $supported = ['en', 'zh_CN'];
    if (!in_array($locale, $supported)) {
        $locale = 'en';
    }
    session(['locale' => $locale]);
    return redirect()->back();
})->name('locale.switch');

Route::get('/', [App\Http\Controllers\CategoryController::class, 'index'])
    ->name('home');

Route::get('/latest', [App\Http\Controllers\ListController::class, 'latest'])
    ->name('latest');

Route::get('/top', [App\Http\Controllers\ListController::class, 'top'])
    ->name('top');

Route::get('/hot', [App\Http\Controllers\ListController::class, 'hot'])
    ->name('hot');

Route::get('/new', [App\Http\Controllers\ListController::class, 'newTopics'])
    ->name('new');

Route::get('/unread', [App\Http\Controllers\ListController::class, 'unread'])
    ->name('unread');

Route::get('/categories', [App\Http\Controllers\CategoryController::class, 'index'])
    ->name('categories.index');

Route::get('/c/{slug}', [App\Http\Controllers\CategoryController::class, 'show'])
    ->name('categories.show');

Route::get('/c/{slug}/topics.json', [App\Http\Controllers\CategoryController::class, 'topicsJson'])
    ->name('categories.topics.json');

Route::get('/t/{slug}/{id?}/{postNumber?}', [App\Http\Controllers\TopicController::class, 'show'])
    ->name('topics.show')
    ->where(['id' => '\d+', 'postNumber' => '\d+']);

Route::get('/p/{postId}', [App\Http\Controllers\PostController::class, 'shortLink'])
    ->name('posts.short-link')
    ->where('postId', '\d+');

Route::get('/raw/{topicId}/{postNumber?}', [App\Http\Controllers\PostController::class, 'raw'])
    ->name('posts.raw')
    ->where(['topicId' => '\d+', 'postNumber' => '\d+']);

Route::get('/g/{name}', [App\Http\Controllers\GroupController::class, 'showPublic'])
    ->name('groups.show');

Route::get('/g/{name}/members', [App\Http\Controllers\GroupController::class, 'members'])
    ->name('groups.members');

Route::get('/search', [App\Http\Controllers\SearchController::class, 'index'])
    ->name('search');

Route::middleware('guest')->group(function () {
    Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])
        ->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);

    Route::get('/signup', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])
        ->name('register');
    Route::post('/signup', [App\Http\Controllers\Auth\RegisterController::class, 'register']);

    Route::get('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])
        ->name('password.request');
    Route::post('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])
        ->name('password.reset');
    Route::post('/reset-password', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])
        ->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])
        ->name('logout');

    Route::get('/u/{username}', [App\Http\Controllers\UserController::class, 'show'])
        ->name('users.show');

    Route::get('/u/{username}/activity', [App\Http\Controllers\UserController::class, 'activity'])
        ->name('users.activity');

    Route::get('/u/{username}/activity/{filter}', [App\Http\Controllers\UserController::class, 'activity'])
        ->name('users.activity.filter');

    Route::get('/u/{username}/notifications', [App\Http\Controllers\UserController::class, 'notifications'])
        ->name('users.notifications');

    Route::get('/c/{categorySlug}/new', [App\Http\Controllers\TopicController::class, 'create'])
        ->name('topics.create');
    Route::post('/topics', [App\Http\Controllers\TopicController::class, 'store'])
        ->name('topics.store');

    Route::get('/t/{slug}/edit', [App\Http\Controllers\TopicController::class, 'edit'])
        ->name('topics.edit');
    Route::put('/t/{slug}', [App\Http\Controllers\TopicController::class, 'update'])
        ->name('topics.update');
    Route::delete('/t/{slug}', [App\Http\Controllers\TopicController::class, 'destroy'])
        ->name('topics.destroy');

    Route::post('/t/{topicSlug}/posts', [App\Http\Controllers\PostController::class, 'store'])
        ->name('posts.store');
    Route::put('/posts/{id}', [App\Http\Controllers\PostController::class, 'update'])
        ->name('posts.update');
    Route::delete('/posts/{id}', [App\Http\Controllers\PostController::class, 'destroy'])
        ->name('posts.destroy');

    Route::post('/likes/toggle', [App\Http\Controllers\LikeController::class, 'toggle'])
        ->name('likes.toggle');
    Route::post('/bookmarks/toggle', [App\Http\Controllers\BookmarkController::class, 'toggle'])
        ->name('bookmarks.toggle');

    Route::post('/reports', [App\Http\Controllers\ReportController::class, 'store'])
        ->name('reports.store');

    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::get('/notifications/unread-count', [App\Http\Controllers\NotificationController::class, 'unreadCount'])
        ->name('notifications.unread-count');
    Route::post('/notifications/mark-all-read', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])
        ->name('notifications.mark-all-read');
    Route::post('/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    Route::get('/conversations', [App\Http\Controllers\ConversationController::class, 'index'])
        ->name('conversations.index');
    Route::get('/conversations/new', [App\Http\Controllers\ConversationController::class, 'create'])
        ->name('conversations.create');
    Route::get('/conversations/new/{username}', [App\Http\Controllers\ConversationController::class, 'create'])
        ->name('conversations.create-with');
    Route::post('/conversations', [App\Http\Controllers\ConversationController::class, 'store'])
        ->name('conversations.store');
    Route::get('/conversations/{id}', [App\Http\Controllers\ConversationController::class, 'show'])
        ->name('conversations.show');
    Route::post('/conversations/{id}/messages', [App\Http\Controllers\MessageController::class, 'store'])
        ->name('messages.store');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [App\Http\Controllers\AdminController::class, 'index'])
        ->name('index');
    Route::get('/categories', [App\Http\Controllers\AdminController::class, 'manageCategories'])
        ->name('categories');
    Route::put('/categories/{id}/permissions', [App\Http\Controllers\AdminController::class, 'updateCategoryPermission'])
        ->name('categories.permissions.update');
    Route::get('/users', [App\Http\Controllers\AdminController::class, 'manageUsers'])
        ->name('users');
    Route::put('/users/{id}/groups', [App\Http\Controllers\AdminController::class, 'updateUserGroups'])
        ->name('users.groups.update');
    Route::put('/users/{id}/trust-level', [App\Http\Controllers\AdminController::class, 'updateUserTrustLevel'])
        ->name('users.trust-level.update');

    Route::get('/groups', [App\Http\Controllers\GroupController::class, 'index'])
        ->name('groups');
    Route::get('/groups/create', [App\Http\Controllers\GroupController::class, 'create'])
        ->name('groups.create');
    Route::post('/groups', [App\Http\Controllers\GroupController::class, 'store'])
        ->name('groups.store');
    Route::get('/groups/{id}/edit', [App\Http\Controllers\GroupController::class, 'edit'])
        ->name('groups.edit');
    Route::put('/groups/{id}', [App\Http\Controllers\GroupController::class, 'update'])
        ->name('groups.update');
    Route::delete('/groups/{id}', [App\Http\Controllers\GroupController::class, 'destroy'])
        ->name('groups.destroy');

    Route::get('/reports', [App\Http\Controllers\ReportController::class, 'index'])
        ->name('reports');
    Route::get('/reports/{id}', [App\Http\Controllers\ReportController::class, 'show'])
        ->name('reports.show');
    Route::post('/reports/{id}/resolve', [App\Http\Controllers\ReportController::class, 'resolve'])
        ->name('reports.resolve');
    Route::post('/reports/{id}/dismiss', [App\Http\Controllers\ReportController::class, 'dismiss'])
        ->name('reports.dismiss');

    Route::post('/categories/reorder', [App\Http\Controllers\AdminController::class, 'reorderCategories'])
        ->name('categories.reorder');

    Route::get('/settings', [App\Http\Controllers\AdminController::class, 'manageSettings'])
        ->name('settings');
    Route::put('/settings', [App\Http\Controllers\AdminController::class, 'updateSettings'])
        ->name('settings.update');

    Route::get('/logs', [App\Http\Controllers\AdminController::class, 'manageLogs'])
        ->name('logs');
    Route::post('/recalculate-trust', [App\Http\Controllers\AdminController::class, 'recalculateTrust'])
        ->name('recalculate-trust');
});