<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Setting;

class MaintenanceMode
{
    public function handle(Request $request, Closure $next)
    {
        // استثناء Admin
        if (auth()->check() && auth()->user()->is_admin) {
            return $next($request);
        }

        // استثناء بعض Routes (زي login, register)
        $excludedRoutes = ['login', 'register', 'admin/login'];
        if (in_array($request->route()->getName(), $excludedRoutes)) {
            return $next($request);
        }

        // التحقق من حالة الصيانة
        $setting = Setting::where('key', 'maintenance_mode')->first();
        $isMaintenance = $setting && $setting->value == 'true';

        if ($isMaintenance) {
            return response()->view('errors.maintenance', [
                'message' => $setting->notes ?? 'الموقع في وضع الصيانة، سيتم العودة قريباً'
            ], 503);
        }

        return $next($request);
    }
}