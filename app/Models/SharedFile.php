<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SharedFile extends Model
{
    use HasFactory;

    protected $table = 'shared_files';

    protected $fillable = [
        'user_id',
        'file_name',
        'file_path',
        'file_size',
        'encryption_key',
        'download_limit',
        'downloads_count',
        'views_count',
        'expiry_date',
        'access_password',
        'status',
        'share_token',
        'deleted_at',
    ];

    protected $casts = [
        'expiry_date' => 'datetime',
        'deleted_at' => 'datetime',
        'download_limit' => 'integer',
        'downloads_count' => 'integer',
        'views_count' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function downloads()
    {
        return $this->hasMany(FileDownload::class);
    }

    public function isActive()
    {
        return $this->status === 'active' &&
               ($this->expiry_date === null || $this->expiry_date > now()) &&
               ($this->download_limit === null || $this->downloads_count < $this->download_limit) &&
               $this->deleted_at === null;
    }

    public function isExpired()
    {
        return $this->status === 'expired' ||
               ($this->expiry_date !== null && $this->expiry_date < now()) ||
               $this->deleted_at !== null;
    }

    public function remainingDownloads()
    {
        if ($this->download_limit === null) {
            return 'غير محدود';
        }
        return max(0, $this->download_limit - $this->downloads_count);
    }

    // ===== النطاق لجلب الملفات النشطة فقط =====
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
                     ->whereNull('deleted_at')
                     ->where(function($q) {
                         $q->whereNull('expiry_date')
                           ->orWhere('expiry_date', '>', now());
                     });
    }

    // ===== النطاق لجلب الملفات المنتهية =====
    public function scopeExpired($query)
    {
        return $query->where(function($q) {
            $q->where('status', 'expired')
              ->orWhereNotNull('deleted_at')
              ->orWhere('expiry_date', '<', now());
        });
    }
}
