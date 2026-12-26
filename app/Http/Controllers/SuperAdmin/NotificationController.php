<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Get recent notifications for the popup.
     */
    public function index()
    {
        $admin = auth('super_admin')->user();

        $notifications = $admin->notifications()
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'title' => $notification->data['title'] ?? 'Notification',
                    'message' => $notification->data['message'] ?? '',
                    'created_at' => $notification->created_at?->diffForHumans(),
                    'is_read' => $notification->read_at !== null,
                ];
            });

        return response()->json([
            'unread_count' => $admin->unreadNotifications()->count(),
            'notifications' => $notifications,
        ]);
    }

    /**
     * Mark one notification as read.
     */
    public function markAsRead(string $id)
    {
        $notification = auth('super_admin')->user()
            ->notifications()
            ->whereKey($id)
            ->firstOrFail();

        $notification->markAsRead();

        return response()->json([
            'success' => true,
            'unread_count' => auth('super_admin')->user()
                ->unreadNotifications()->count(),
        ]);
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead()
    {
        auth('super_admin')->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return response()->json([
            'success' => true,
            'unread_count' => 0,
        ]);
    }
}
