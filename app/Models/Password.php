<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Password extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'website_name',
        'website_url',
        'username',
        'password',
        'notes',
        'category',
        'strength_score',
        'last_updated',
    ];

    protected $casts = [
        'last_updated' => 'datetime',
    ];

    // ===== العلاقات =====
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
