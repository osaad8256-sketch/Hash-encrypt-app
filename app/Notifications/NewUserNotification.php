<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class NewUserNotification extends Notification
{
    use Queueable;

    protected $user;

    public function __construct($user)
    {
        $this->user = $user;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => '📝 مستخدم جديد',
            'message' => 'المستخدم ' . $this->user->name . ' سجل في الموقع',
            'user_id' => $this->user->id,
            'url' => route('admin.users.edit', $this->user->id),
        ];
    }
}