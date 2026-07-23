<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Section;

class CheckSectionActive
{
    public function handle(Request $request, Closure $next, $sectionName)
    {
        // 1. إحضار القسم من قاعدة البيانات
        $section = Section::where('name', $sectionName)->first();

        // 2. لو القسم مش موجود → نسمح بالدخول
        if (!$section) {
            return $next($request);
        }

        // 3. لو القسم غير مفعل (is_active = 0)
        if (!$section->is_active) {

            // 3.1 لو المستخدم Admin → يروح لصفحة الأقسام مع رسالة تحذير
            if (auth()->check() && auth()->user()->is_admin) {
                return redirect()->route('admin.sections')
                    ->with('warning', '⚠️ قسم "' . $section->name . '" مغلق حالياً. يمكنك تفعيله من هنا.');
            }

            // 3.2 لو مستخدم عادي → يظهر له صفحة "القسم تحت الصيانة"
            return response()->view('errors.section-closed', [
                'section_name' => $section->name,
                'section_icon' => $section->icon,
            ], 403);
        }

        // 4. لو كل حاجة تمام → نسمح بالدخول
        return $next($request);
    }
}
