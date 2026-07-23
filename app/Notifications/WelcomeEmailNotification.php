<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeEmailNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $user;

    public function __construct($user)
    {
        $this->user = $user;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('🎉 مرحباً بك في CyberHub!')
            ->greeting('مرحباً ' . $this->user->name . '،')
            ->line('شكراً لانضمامك إلى منصة CyberHub للأمن السيبراني.')
            ->line('نحن سعداء بوجودك معنا!')
            ->line('🔐 يمكنك الآن استخدام جميع خدماتنا:')
            ->line('• 📤 SecureShare - مشاركة الملفات بأمان')
            ->line('• 🔍 VaultCheck - كشف تسريب البيانات')
            ->line('• 🛡️ PhishGuard - كشف روابط التصيد')
            ->line('• 🔐 VaultPass - مدير كلمات المرور')
            ->line('• 📧 AnonMail - بريد مؤقت')
            ->line('• 🔑 PassGuard - فحص قوة كلمة المرور')
            ->line('• 🧹 PrivacyCleaner - حذف البيانات الرقمية')
            ->line('• 🔗 Shortener - اختصار الروابط')
            ->line('• 🛡️ Scanner - فحص المواقع')
            ->action('🚀 ابدأ الآن', url('/'))
            ->line('نتمنى لك تجربة ممتعة وآمنة!')
            ->line('فريق CyberHub 🛡️');
    }
}
