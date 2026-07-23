<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BreachCheck extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'email',
        'breaches_found',
        'breach_details',
        'checked_at',
    ];

    protected $casts = [
        'breach_details' => 'array',
        'checked_at' => 'datetime',
        'breaches_found' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
