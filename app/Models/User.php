<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'avatar',
        'bio',
        'password',
        'is_admin',
        'is_active',
        'banned_until',
        'two_factor_secret',
        'two_factor_enabled',
        'last_login_at',
        'ip_address',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
            'banned_until' => 'datetime',
            'two_factor_enabled' => 'boolean',
        ];
    }

    // ===== العلاقات =====
    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }

    public function passwords()
    {
        return $this->hasMany(Password::class);
    }

    public function sharedFiles()
    {
        return $this->hasMany(SharedFile::class);
    }

    public function breachChecks()
    {
        return $this->hasMany(BreachCheck::class);
    }

    public function linkAnalyses()
    {
        return $this->hasMany(LinkAnalysis::class);
    }

    public function tempEmails()
    {
        return $this->hasMany(TempEmail::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    public function deletionRequests()
    {
        return $this->hasMany(DeletionRequest::class);
    }

    // ===== الدوال المساعدة =====
    public function hasRole($role)
    {
        if ($this->is_admin) return true;
        return $this->roles()->where('name', $role)->exists();
    }

    public function hasPermission($permissionName)
    {
        if ($this->is_admin) return true;

        foreach ($this->roles as $role) {
            if ($role->permissions()->where('name', $permissionName)->exists()) {
                return true;
            }
        }

        return $this->permissions()->where('name', $permissionName)->exists();
    }

    public function isBanned()
    {
        return $this->banned_until && $this->banned_until > now();
    }

    // ===== الحصول على الحرف الأول من الاسم للـ Avatar =====
    public function getAvatarLetterAttribute()
    {
        return strtoupper(substr($this->name, 0, 2));
    }

    // ===== الحصول على رابط الصورة الشخصية =====
    public function getAvatarUrlAttribute()
    {
        if ($this->avatar) {
            return asset('storage/avatars/' . $this->avatar);
        }
        return null;
    }
}
