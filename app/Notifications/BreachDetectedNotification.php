<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class BreachDetectedNotification extends Notification
{
    use Queueable;

    protected $email;
    protected $count;

    public function __construct($email, $count)
    {
        $this->email = $email;
        $this->count = $count;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => '🔍 تسريب جديد',
            'message' => 'تم اكتشاف ' . $this->count . ' تسريب للبريد: ' . $this->email,
            'email' => $this->email,
            'url' => route('vaultcheck.history'),
        ];
    }
}