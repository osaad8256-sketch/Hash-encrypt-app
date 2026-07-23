<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Notifications\NewUserNotification;
use App\Notifications\WelcomeEmailNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => false,
            'is_active' => true,
        ]);

        event(new Registered($user));

        Auth::login($user);

        // ===== إرسال إشعار للمشرفين =====
        try {
            $admins = User::where('is_admin', true)->get();
            foreach ($admins as $admin) {
                $admin->notify(new NewUserNotification($user));
            }
        } catch (\Exception $e) {
            Log::error('Admin notification failed: ' . $e->getMessage());
        }

        // ===== إرسال إيميل ترحيب =====
        try {
            $user->notify(new WelcomeEmailNotification($user));
            Log::info('Welcome email sent to: ' . $user->email);
        } catch (\Exception $e) {
            Log::error('Welcome email failed: ' . $e->getMessage());
        }

        // ===== ✅ رسالة ترحيب في الجلسة =====
        Session::flash('welcome_message', '🎉 Welcome ' . $user->name . '!');
        Session::flash('welcome_submessage', 'Your cybersecurity journey starts now. Explore our tools and stay secure!');
        Session::flash('show_welcome', true);

        return redirect(route('dashboard', absolute: false));
    }
}
