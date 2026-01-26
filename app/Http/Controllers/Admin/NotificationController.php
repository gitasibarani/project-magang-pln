<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Product;

class NotificationController extends Controller
{
    // HALAMAN UTAMA NOTIFIKASI
    public function index()
    {
        $notifications = AppNotification::orderBy('id', 'desc')->get();
        return view('admin.notifications.index', compact('notifications'));
    }

    // AMBIL NOTIFIKASI (AJAX)
    public function fetch()
    {
        // return unread count and latest notifications (limit 10)
        $notifications = AppNotification::orderBy('id', 'desc')
            ->limit(10)
            ->get();

        $unreadCount = AppNotification::where('is_read', false)->count();

        return response()->json([
            'count' => $unreadCount,
            'data'  => $notifications,
        ]);
    }


    // TANDAI SEBAGAI DIBACA
    public function markAsRead($id)
    {
        $notif = AppNotification::findOrFail($id);
        $notif->is_read = true;
        $notif->save();

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Notifikasi ditandai dibaca.');
    }

    // Mark all unread notifications as read
    public function markAllAsRead()
    {
        AppNotification::where('is_read', false)->update(['is_read' => true]);

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Semua notifikasi ditandai dibaca.');
    }
}
