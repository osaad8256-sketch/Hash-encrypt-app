<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DeletionRequest;
use Illuminate\Support\Facades\Auth;

class PrivacyCleanerController extends Controller
{
    public function index()
    {
        $requests = DeletionRequest::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        $platforms = $this->getPlatforms();

        return view('privacy.index', compact('requests', 'platforms'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'platform' => 'required|string',
                'email' => 'required|email',
            ]);

            $platforms = $this->getPlatforms();
            $platformName = $platforms[$request->platform]['name'] ?? $request->platform;

            DeletionRequest::create([
                'user_id' => Auth::id(),
                'platform_name' => $platformName,
                'status' => 'pending',
                'notes' => $request->notes ?? null,
            ]);

            return redirect()->route('privacy.index')
                ->with('success', '✅ تم تقديم طلب حذف البيانات بنجاح!');

        } catch (\Exception $e) {
            return redirect()->route('privacy.index')
                ->with('error', '❌ حدث خطأ: ' . $e->getMessage());
        }
    }

    public function guide($platform)
    {
        $platforms = $this->getPlatforms();
        
        if (!isset($platforms[$platform])) {
            return redirect()->route('privacy.index')
                ->with('error', '❌ المنصة غير موجودة');
        }
        
        return view('privacy.guide', [
            'platform' => $platform,
            'data' => $platforms[$platform]
        ]);
    }

    private function getPlatforms()
    {
        return [
            'facebook' => [
                'name' => 'فيسبوك (Facebook)',
                'url' => 'https://www.facebook.com/help/delete_account',
                'steps' => [
                    'اذهب إلى إعدادات الحساب',
                    'اختر "حذف الحساب"',
                    'اتبع التعليمات',
                    'انتظر 30 يوم للتأكيد النهائي'
                ],
                'time' => '30 يوم',
            ],
            'twitter' => [
                'name' => 'تويتر (Twitter/X)',
                'url' => 'https://twitter.com/settings/deactivate',
                'steps' => [
                    'اذهب إلى إعدادات الحساب',
                    'اختر "إلغاء تنشيط الحساب"',
                    'اتبع التعليمات',
                    'انتظر 30 يوم للحذف النهائي'
                ],
                'time' => '30 يوم',
            ],
            'instagram' => [
                'name' => 'إنستغرام (Instagram)',
                'url' => 'https://www.instagram.com/accounts/remove/request/permanent/',
                'steps' => [
                    'اذهب إلى صفحة حذف الحساب',
                    'اختر سبب الحذف',
                    'أدخل كلمة المرور',
                    'اضغط على "حذف الحساب"'
                ],
                'time' => '30 يوم',
            ],
            'linkedin' => [
                'name' => 'لينكد إن (LinkedIn)',
                'url' => 'https://www.linkedin.com/psettings/account',
                'steps' => [
                    'اذهب إلى إعدادات الحساب',
                    'اختر "إغلاق الحساب"',
                    'اتبع التعليمات',
                    'انتظر 30 يوم للحذف النهائي'
                ],
                'time' => '30 يوم',
            ],
            'tiktok' => [
                'name' => 'تيك توك (TikTok)',
                'url' => 'https://www.tiktok.com/setting/delete-account',
                'steps' => [
                    'اذهب إلى إعدادات الحساب',
                    'اختر "حذف الحساب"',
                    'اتبع التعليمات',
                    'انتظر 30 يوم للحذف النهائي'
                ],
                'time' => '30 يوم',
            ],
            'snapchat' => [
                'name' => 'سناب شات (Snapchat)',
                'url' => 'https://accounts.snapchat.com/accounts/delete_account',
                'steps' => [
                    'اذهب إلى صفحة حذف الحساب',
                    'أدخل اسم المستخدم وكلمة المرور',
                    'اتبع التعليمات',
                    'انتظر 30 يوم للحذف النهائي'
                ],
                'time' => '30 يوم',
            ],
            'apple' => [
                'name' => 'آبل (Apple)',
                'url' => 'https://privacy.apple.com/account/delete',
                'steps' => [
                    'اذهب إلى صفحة الخصوصية',
                    'اختر "طلب حذف الحساب"',
                    'اتبع التعليمات',
                    'انتظر تأكيد الحذف'
                ],
                'time' => '7 يوم',
            ],
        ];
    }
}