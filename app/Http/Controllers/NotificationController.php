<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::latest()->paginate(20);
        $unreadCount = Notification::unread()->count();
        return view('notifications.index', compact('notifications', 'unreadCount'));
    }

    public function create()
    {
        return view('notifications.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:info,warning,success,danger',
        ]);

        $notification = Notification::create($validated);

        ActivityLog::log('Created notification: ' . $notification->title, 'Notification');

        return redirect()->route('notifications.index')
            ->with('success', 'Notification created successfully.');
    }

    public function markAsRead(Notification $notification)
    {
        $notification->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }

    public function markAllRead()
    {
        Notification::unread()->update(['is_read' => true]);
        return redirect()->back()->with('success', 'All notifications marked as read.');
    }

    public function unreadCount()
    {
        $count = Notification::unread()->count();
        return response()->json(['count' => $count]);
    }

    public function latest()
    {
        $notifications = Notification::latest()->take(5)->get();
        return response()->json($notifications);
    }

    public function destroy(Notification $notification)
    {
        $notification->delete();
        return redirect()->route('notifications.index')
            ->with('success', 'Notification deleted.');
    }
}
