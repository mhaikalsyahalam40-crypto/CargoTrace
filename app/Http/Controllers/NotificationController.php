<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Display user notifications (role-agnostic).
     */
    public function index(): View
    {
        $user = auth()->user();

        $notifications = $user->notifications()
            ->latest()
            ->paginate(10);

        $stats = [
            'total' => $user->notifications()->count(),
            'unread' => $user->unreadNotifications()->count(),
            'read' => $user->readNotifications()->count(),
        ];

        return view('notifications.index', compact('notifications', 'stats'));
    }

    /**
     * Display notification details and mark as read.
     */
    public function show(string $notification): View
    {
        $notification = auth()->user()
            ->notifications()
            ->findOrFail($notification);

        $notification->markAsRead();

        return view('notifications.show', compact('notification'));
    }

    /**
     * Mark individual notification as read.
     */
    public function markAsRead(string $notification): RedirectResponse
    {
        $notification = auth()->user()
            ->notifications()
            ->findOrFail($notification);

        $notification->markAsRead();

        return redirect()
            ->route($this->routePrefix() . '.notifications.index')
            ->with('success', 'Notification marked as read.');
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead(): RedirectResponse
    {
        auth()->user()
            ->unreadNotifications
            ->markAsRead();

        return redirect()
            ->route($this->routePrefix() . '.notifications.index')
            ->with('success', 'All notifications marked as read.');
    }

    private function routePrefix(): string
    {
        return match (auth()->user()->role) {
            'admin' => 'admin',
            'logistics_operator' => 'operator',
            'customer' => 'customer',
            default => abort(403),
        };
    }
}
