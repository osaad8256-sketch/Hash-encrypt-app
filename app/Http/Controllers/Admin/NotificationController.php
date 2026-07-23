<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        // منع المستخدمين العاديين
        if (!auth()->user()->is_admin) {
            abort(403);
        }

        $notifications = auth()->user()->notifications()->orderBy('created_at', 'desc')->get();

        return view('admin.notifications.index', compact('notifications'));
    }

    public function markRead($id)
    {
        if (!auth()->user()->is_admin) {
            abort(403);
        }

        $notification = auth()->user()->notifications()->find($id);
        if ($notification) {
            $notification->markAsRead();
        }

        return back()->with('success', '✅ تم وضع علامة مقروء على الإشعار');
    }

    public function destroy($id)
    {
        if (!auth()->user()->is_admin) {
            abort(403);
        }

        $notification = auth()->user()->notifications()->find($id);
        if ($notification) {
            $notification->delete();
        }

        return back()->with('success', '✅ تم حذف الإشعار');
    }
}