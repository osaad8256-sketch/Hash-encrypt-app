<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SecureShareService;
use App\Notifications\FileUploadedNotification;
use App\Models\User;
use App\Models\SharedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class SecureShareController extends Controller
{
    protected $secureShareService;

    public function __construct(SecureShareService $secureShareService)
    {
        $this->secureShareService = $secureShareService;
    }

    public function index()
    {
        // تنظيف الملفات منتهية الصلاحية (حذف من التخزين فقط)
        $this->cleanExpiredFiles();

        // جلب الملفات النشطة فقط (اللي لسه شغالة)
        $files = SharedFile::where('user_id', Auth::id())
            ->active()
            ->orderBy('created_at', 'desc')
            ->get();

        // إحصائيات المستخدم (كل الملفات حتى المنتهية)
        $stats = [
            'total' => SharedFile::where('user_id', Auth::id())->count(),
            'active' => SharedFile::where('user_id', Auth::id())->active()->count(),
            'expired' => SharedFile::where('user_id', Auth::id())->expired()->count(),
        ];

        // إحصائيات المستخدم
        $userStats = $this->getUserStats();

        return view('secureshare.index', compact('files', 'stats', 'userStats'));
    }

    public function create()
    {
        return view('secureshare.create');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'file' => 'required|file|max:10240',
                'download_limit' => 'nullable|integer|min:1|max:100',
                'expiry_days' => 'nullable|integer|min:1|max:30',
                'access_password' => 'nullable|string|min:4|max:100',
            ]);

            $downloadLimit = (int)($request->download_limit ?? 1);
            $expiryDays = (int)($request->expiry_days ?? 7);

            $file = $this->secureShareService->upload($request->file('file'), [
                'download_limit' => $downloadLimit,
                'expiry_date' => now()->addDays($expiryDays),
                'access_password' => $request->access_password,
            ]);

            $admins = User::where('is_admin', true)->get();
            foreach ($admins as $admin) {
                $admin->notify(new FileUploadedNotification($file));
            }

            return redirect()->route('secureshare.index')
                ->with('success', '✅ تم رفع الملف بنجاح!');
        } catch (\Exception $e) {
            return back()
                ->with('error', '❌ حدث خطأ: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function download($token, Request $request)
    {
        // تنظيف الملفات منتهية الصلاحية
        $this->cleanExpiredFiles();

        $password = $request->input('password');
        $result = $this->secureShareService->download($token, $password);

        if ($result === null) {
            return redirect()->route('secureshare.index')
                ->with('error', '❌ الملف غير موجود أو منتهي الصلاحية');
        }

        if (isset($result['error'])) {
            return view('secureshare.download', [
                'token' => $token,
                'error' => $result['error']
            ]);
        }

        // ===== زيادة عدد المشاهدات =====
        if (isset($result['file']) && $result['file'] instanceof SharedFile) {
            try {
                $fileId = $result['file']->id;
                SharedFile::where('id', $fileId)->update([
                    'views_count' => DB::raw('views_count + 1')
                ]);
                Log::info('Views updated for file (download): ' . $fileId);
            } catch (\Exception $e) {
                Log::error('Error updating views (download): ' . $e->getMessage());
            }
        }

        return response($result['content'])
            ->withHeaders([
                'Content-Type' => 'application/octet-stream',
                'Content-Disposition' => 'attachment; filename="' . $result['filename'] . '"',
            ]);
    }

    public function preview($token)
    {
        // تنظيف الملفات منتهية الصلاحية
        $this->cleanExpiredFiles();

        $result = $this->secureShareService->preview($token);

        if ($result === null) {
            return redirect()->route('secureshare.index')
                ->with('error', '❌ الملف غير موجود أو منتهي الصلاحية');
        }

        // ===== زيادة عدد المشاهدات =====
        if (isset($result['file']) && $result['file'] instanceof SharedFile) {
            try {
                $fileId = $result['file']->id;
                SharedFile::where('id', $fileId)->update([
                    'views_count' => DB::raw('views_count + 1')
                ]);
                Log::info('Views updated for file (preview): ' . $fileId);
            } catch (\Exception $e) {
                Log::error('Error updating views (preview): ' . $e->getMessage());
            }
        }

        return view('secureshare.preview', [
            'file' => $result['file'],
            'content' => base64_encode($result['content']),
            'can_preview' => $result['can_preview'],
            'extension' => $result['extension'],
        ]);
    }

    public function destroy($id)
    {
        $file = SharedFile::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();

        if ($file) {
            // حذف الملف من التخزين
            if (Storage::disk('local')->exists($file->file_path)) {
                Storage::disk('local')->delete($file->file_path);
            }

            // تحديث الحالة بدل الحذف
            $file->update([
                'status' => 'deleted',
                'deleted_at' => now()
            ]);

            return redirect()->route('secureshare.index')
                ->with('success', '✅ تم حذف الملف بنجاح');
        }

        return redirect()->route('secureshare.index')
            ->with('error', '❌ حدث خطأ أثناء الحذف');
    }

    // ===== تنظيف الملفات منتهية الصلاحية (حذف من التخزين فقط) =====
    private function cleanExpiredFiles()
    {
        try {
            // الملفات منتهية الصلاحية
            $expiredFiles = SharedFile::where('expiry_date', '<', now())
                ->where('status', 'active')
                ->whereNull('deleted_at')
                ->get();

            foreach ($expiredFiles as $file) {
                // حذف الملف من التخزين
                if (Storage::disk('local')->exists($file->file_path)) {
                    Storage::disk('local')->delete($file->file_path);
                    Log::info('File deleted from storage: ' . $file->file_path);
                }

                // تحديث الحالة فقط (السجلات تفضل موجودة)
                $file->update([
                    'status' => 'expired',
                    'deleted_at' => now()
                ]);
            }

            // الملفات اللي تجاوزت عدد التحميلات
            $exceededFiles = SharedFile::whereColumn('downloads_count', '>=', 'download_limit')
                ->whereNotNull('download_limit')
                ->where('status', 'active')
                ->whereNull('deleted_at')
                ->get();

            foreach ($exceededFiles as $file) {
                // حذف الملف من التخزين
                if (Storage::disk('local')->exists($file->file_path)) {
                    Storage::disk('local')->delete($file->file_path);
                    Log::info('File deleted from storage (exceeded): ' . $file->file_path);
                }

                // تحديث الحالة فقط
                $file->update([
                    'status' => 'expired',
                    'deleted_at' => now()
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Clean expired files error: ' . $e->getMessage());
        }
    }

    // ===== إحصائيات المستخدم =====
    private function getUserStats()
    {
        $userId = Auth::id();

        $totalFiles = SharedFile::where('user_id', $userId)->count();
        $activeFiles = SharedFile::where('user_id', $userId)->active()->count();
        $expiredFiles = SharedFile::where('user_id', $userId)->expired()->count();
        $totalDownloads = SharedFile::where('user_id', $userId)->sum('downloads_count');
        $totalViews = SharedFile::where('user_id', $userId)->sum('views_count');

        return [
            'total_files' => $totalFiles,
            'active_files' => $activeFiles,
            'expired_files' => $expiredFiles,
            'total_downloads' => $totalDownloads,
            'total_views' => $totalViews,
        ];
    }
}
