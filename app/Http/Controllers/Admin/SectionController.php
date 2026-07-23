<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Section;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function index()
    {
        // منع المستخدمين العاديين
        if (!auth()->user()->is_admin) {
            abort(403);
        }

        $sections = Section::orderBy('order')->get();
        
        // لو مفيش بيانات، نضيفها مرة واحدة
        if ($sections->count() == 0) {
            $this->seedSections();
            $sections = Section::orderBy('order')->get();
        }
        
        return view('admin.sections.index', compact('sections'));
    }

    public function toggle($id)
    {
        // منع المستخدمين العاديين
        if (!auth()->user()->is_admin) {
            abort(403);
        }

        try {
            $section = Section::findOrFail($id);
            $section->update(['is_active' => !$section->is_active]);
            
            $status = $section->is_active ? '✅ تم تفعيل' : '❌ تم إيقاف';
            return back()->with('success', $status . ' القسم: ' . $section->name);
        } catch (\Exception $e) {
            return back()->with('error', '❌ حدث خطأ: ' . $e->getMessage());
        }
    }

    public function updateOrder(Request $request)
    {
        if (!auth()->user()->is_admin) {
            abort(403);
        }

        foreach ($request->orders as $order) {
            Section::where('id', $order['id'])->update(['order' => $order['order']]);
        }
        return response()->json(['success' => true]);
    }

    private function seedSections()
    {
        $sections = [
            ['name' => 'VaultPass', 'route' => 'vaultpass.index', 'icon' => 'fa-key', 'is_active' => true, 'order' => 1],
            ['name' => 'SecureShare', 'route' => 'secureshare.index', 'icon' => 'fa-share-alt', 'is_active' => true, 'order' => 2],
            ['name' => 'VaultCheck', 'route' => 'vaultcheck.index', 'icon' => 'fa-search', 'is_active' => true, 'order' => 3],
            ['name' => 'PhishGuard', 'route' => 'phishguard.index', 'icon' => 'fa-shield-alt', 'is_active' => true, 'order' => 4],
            ['name' => 'AnonMail', 'route' => 'anonmail.index', 'icon' => 'fa-envelope', 'is_active' => true, 'order' => 5],
            ['name' => 'PassGuard', 'route' => 'passguard.index', 'icon' => 'fa-lock', 'is_active' => true, 'order' => 6],
            ['name' => 'PrivacyCleaner', 'route' => 'privacy.index', 'icon' => 'fa-trash-alt', 'is_active' => true, 'order' => 7],
        ];

        foreach ($sections as $section) {
            Section::firstOrCreate(
                ['name' => $section['name']],
                $section
            );
        }
    }
}