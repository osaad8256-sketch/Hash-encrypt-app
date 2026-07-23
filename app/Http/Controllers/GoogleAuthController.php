<?php

namespace App\Http\Controllers;

use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            Log::error('Google Login Error: ' . $e->getMessage());
            return redirect('/login')->with('error', '❌ فشل تسجيل الدخول بجوجل');
        }

        // البحث عن المستخدم
        $user = User::where('email', $googleUser->email)->first();

        if ($user) {
            // ✅ تسجيل الدخول
            Auth::login($user);
            Log::info('Google Login Success: ' . $user->email);
        } else {
            // ✅ إنشاء مستخدم جديد
            $user = User::create([
                'name' => $googleUser->name,
                'email' => $googleUser->email,
                'password' => bcrypt(Str::random(16)),
                'email_verified_at' => now(),
                'is_active' => true,
            ]);
            // ✅ تسجيل الدخول
            Auth::login($user);
            Log::info('New User Created via Google: ' . $user->email);
        }

        // ✅ هنا التعديل: استخدام route بدلاً من /dashboard
        return redirect()->route('dashboard')->with('success', '✅ تم تسجيل الدخول بنجاح');
    }
}
