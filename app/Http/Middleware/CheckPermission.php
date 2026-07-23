<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckPermission
{
    public function handle(Request $request, Closure $next, $permission)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Admin لديه كل الصلاحيات
        if ($user->is_admin) {
            return $next($request);
        }

        // التحقق من الصلاحية
        $hasPermission = $user->roles()->whereHas('permissions', function($query) use ($permission) {
            $query->where('name', $permission);
        })->exists();

        if (!$hasPermission) {
            abort(403, 'ليس لديك صلاحية للدخول إلى هذه الصفحة');
        }

        return $next($request);
    }
}
