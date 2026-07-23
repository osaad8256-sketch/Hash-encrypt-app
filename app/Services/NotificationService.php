<?php

namespace App\Services;

use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Notification;

class NotificationService
{
    public function notifyNewUser($user)
    {
        // إشعار للمشرفين
        $admins = User::where('is_admin', true)->get();

        Notification::send($admins, new \App\Notifications\NewUserNotification($user));
    }

    public function notifyBreachDetected($user, $breachData)
    {
        Notification::send($user, new \App\Notifications\BreachDetectedNotification($breachData));
    }

    public function notifyFileShared($user, $file)
    {
        Notification::send($user, new \App\Notifications\FileSharedNotification($file));
    }
}
