<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\VaultPassService;

class VaultPassController extends Controller
{
    protected $vaultPassService;

    public function __construct(VaultPassService $vaultPassService)
    {
        $this->vaultPassService = $vaultPassService;
    }

    // ===== عرض كل كلمات المرور =====
    public function index()
    {
        $passwords = $this->vaultPassService->getAll();
        $stats = $this->vaultPassService->getStats();
        $categories = $this->vaultPassService->getCategories();
        
        return view('vaultpass.index', compact('passwords', 'stats', 'categories'));
    }

    // ===== صفحة إضافة جديدة =====
    public function create()
    {
        $categories = $this->vaultPassService->getCategories();
        return view('vaultpass.create', compact('categories'));
    }

    // ===== حفظ كلمة مرور جديدة =====
    public function store(Request $request)
    {
        $request->validate([
            'website_name' => 'required|string|max:255',
            'website_url' => 'nullable|url|max:255',
            'username' => 'required|string|max:255',
            'password' => 'required|string|min:1',
            'notes' => 'nullable|string',
            'category' => 'nullable|string|max:100',
        ]);

        try {
            $password = $this->vaultPassService->store($request->all());
            
            return redirect()->route('vaultpass.index')
                ->with('success', '✅ تم إضافة كلمة المرور بنجاح!');
        } catch (\Exception $e) {
            return back()
                ->with('error', '❌ حدث خطأ أثناء الإضافة: ' . $e->getMessage())
                ->withInput();
        }
    }

    // ===== عرض كلمة مرور واحدة =====
    public function show($id)
    {
        $password = $this->vaultPassService->getOne($id);
        
        if (!$password) {
            return redirect()->route('vaultpass.index')
                ->with('error', '❌ كلمة المرور غير موجودة');
        }

        return view('vaultpass.show', compact('password'));
    }

    // ===== حذف كلمة مرور =====
    public function destroy($id)
    {
        $deleted = $this->vaultPassService->delete($id);
        
        if ($deleted) {
            return redirect()->route('vaultpass.index')
                ->with('success', '✅ تم حذف كلمة المرور بنجاح');
        }

        return redirect()->route('vaultpass.index')
            ->with('error', '❌ حدث خطأ أثناء الحذف');
    }

    // ===== توليد كلمة مرور عشوائية =====
    public function generatePassword(Request $request)
    {
        $length = $request->input('length', 16);
        $password = $this->vaultPassService->generatePassword($length);
        
        return response()->json([
            'password' => $password
        ]);
    }

    // ===== تصدير كلمات المرور =====
    public function exportCSV()
    {
        try {
            $content = $this->vaultPassService->exportCSV();
            return response($content)
                ->withHeaders([
                    'Content-Type' => 'text/csv; charset=utf-8',
                    'Content-Disposition' => 'attachment; filename="passwords_export_' . date('Y-m-d') . '.csv"',
                ]);
        } catch (\Exception $e) {
            return back()->with('error', '❌ حدث خطأ أثناء التصدير: ' . $e->getMessage());
        }
    }
}