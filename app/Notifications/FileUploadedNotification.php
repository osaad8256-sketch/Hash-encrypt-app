<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class FileUploadedNotification extends Notification
{
    use Queueable;

    protected $file;

    public function __construct($file)
    {
        $this->file = $file;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => '📤 ملف جديد',
            'message' => 'تم رفع ملف: ' . $this->file->file_name,
            'file_id' => $this->file->id,
            'url' => route('secureshare.download', $this->file->share_token),
        ];
    }
}