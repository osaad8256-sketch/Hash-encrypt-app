<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'feedbacks'; // تأكد من اسم الجدول

    protected $fillable = [
        'user_id',
        'rating',
        'message',
        'page_url',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ===== الحصول على نص التقييم =====
    public function getRatingTextAttribute()
    {
        $texts = [
            1 => 'ضعيف جداً',
            2 => 'ضعيف',
            3 => 'جيد',
            4 => 'جيد جداً',
            5 => 'ممتاز',
        ];
        return $texts[$this->rating] ?? 'غير معروف';
    }
}
