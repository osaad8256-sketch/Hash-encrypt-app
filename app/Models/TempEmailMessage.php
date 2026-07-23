<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TempEmailMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'temp_email_id',
        'message_id',
        'sender',
        'subject',
        'content',
        'received_at',
    ];

    protected $casts = [
        'received_at' => 'datetime',
    ];

    // ===== العلاقات =====
    public function tempEmail()
    {
        return $this->belongsTo(TempEmail::class);
    }
}