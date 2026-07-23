<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'nullable|string|max:255',
            'site_description' => 'nullable|string|max:500',
            'maintenance_mode' => 'nullable|boolean',
            'maintenance_message' => 'nullable|string|max:500',
        ]);

        // تحديث أو إنشاء الإعدادات
        $this->updateSetting('site_name', $request->site_name ?? 'CyberHub');
        $this->updateSetting('site_description', $request->site_description ?? 'منصة الأمن السيبراني المتكاملة');
        $this->updateSetting('maintenance_mode', $request->has('maintenance_mode') ? 'true' : 'false');
        $this->updateSetting('maintenance_message', $request->maintenance_message ?? 'الموقع في وضع الصيانة، سيتم العودة قريباً');

        return redirect()->route('admin.settings')
            ->with('success', '✅ تم تحديث الإعدادات بنجاح!');
    }

    private function updateSetting($key, $value)
    {
        $setting = Setting::where('key', $key)->first();
        if ($setting) {
            $setting->update(['value' => $value]);
        } else {
            Setting::create(['key' => $key, 'value' => $value]);
        }
    }
}