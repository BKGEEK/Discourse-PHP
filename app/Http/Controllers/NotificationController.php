<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View
    {
        $notifications = auth()->user()->notifications()
            ->with('actor', 'notifiable')
            ->latest()
            ->paginate(30);

        return view('notifications.index', compact('notifications'));
    }

    public function unreadCount(Request $request)
    {
        $count = auth()->user()->notifications()->unread()->count();
        return response()->json(['count' => $count]);
    }

    public function markAllAsRead(): RedirectResponse
    {
        auth()->user()->notifications()->unread()->update(['read_at' => now()]);
        return back()->with('status', 'All notifications marked as read.');
    }

    public function markAsRead(int $id): RedirectResponse
    {
        $notification = Notification::where('user_id', auth()->id())->findOrFail($id);
        $url = $notification->url;
        $notification->update(['read_at' => now()]);
        return redirect($url ?: route('notifications.index'));
    }
}