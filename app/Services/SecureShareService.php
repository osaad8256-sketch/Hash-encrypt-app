<?php

namespace App\Services;

use App\Models\SharedFile;
use App\Models\FileDownload;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SecureShareService
{
    protected $cryptoService;

    public function __construct(CryptoService $cryptoService)
    {
        $this->cryptoService = $cryptoService;
    }

    public function upload($file, array $data): SharedFile
    {
        if (!$file) {
            throw new \Exception('الملف لم يصل');
        }

        $encryptionKey = $this->cryptoService->generateKey();
        $fileContent = file_get_contents($file->getRealPath());
        $encryptedContent = $this->cryptoService->encrypt($fileContent, $encryptionKey);

        $fileName = time() . '_' . Str::random(16) . '.enc';
        $filePath = 'secure_share/' . $fileName;

        if (!Storage::disk('local')->exists('secure_share')) {
            Storage::disk('local')->makeDirectory('secure_share');
        }

        $saved = Storage::disk('local')->put($filePath, $encryptedContent);

        if (!$saved) {
            throw new \Exception('فشل حفظ الملف في التخزين');
        }

        $shareToken = Str::random(32);

        return SharedFile::create([
            'user_id' => Auth::id(),
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $filePath,
            'file_size' => $this->formatSize($file->getSize()),
            'encryption_key' => $encryptionKey,
            'download_limit' => $data['download_limit'] ?? 1,
            'downloads_count' => 0,
            'views_count' => 0,
            'expiry_date' => $data['expiry_date'] ?? now()->addDays(7),
            'access_password' => isset($data['access_password']) ?
                $this->cryptoService->hash($data['access_password']) : null,
            'status' => 'active',
            'share_token' => $shareToken,
        ]);
    }

    public function download(string $token, ?string $password = null): ?array
    {
        $file = SharedFile::where('share_token', $token)->first();

        if (!$file || !$file->isActive()) {
            return null;
        }

        if ($file->access_password) {
            if (!$password || !$this->cryptoService->verifyHash($password, $file->access_password)) {
                return ['error' => 'كلمة المرور غير صحيحة'];
            }
        }

        $encryptedContent = Storage::disk('local')->get($file->file_path);
        $decryptedContent = $this->cryptoService->decrypt($encryptedContent, $file->encryption_key);

        // تسجيل التحميل
        FileDownload::create([
            'shared_file_id' => $file->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'downloaded_at' => now(),
        ]);

        // زيادة عدد التحميلات
        $file->increment('downloads_count');

        // التحقق من تجاوز عدد التحميلات
        if ($file->download_limit && $file->downloads_count >= $file->download_limit) {
            // حذف الملف من التخزين
            if (Storage::disk('local')->exists($file->file_path)) {
                Storage::disk('local')->delete($file->file_path);
            }
            // تحديث الحالة
            $file->update([
                'status' => 'expired',
                'deleted_at' => now()
            ]);
        }

        return [
            'file' => $file,
            'content' => $decryptedContent,
            'filename' => $file->file_name,
        ];
    }

    public function preview(string $token): ?array
    {
        $file = SharedFile::where('share_token', $token)->first();

        if (!$file || !$file->isActive()) {
            return null;
        }

        $encryptedContent = Storage::disk('local')->get($file->file_path);
        $decryptedContent = $this->cryptoService->decrypt($encryptedContent, $file->encryption_key);

        $extension = strtolower(pathinfo($file->file_name, PATHINFO_EXTENSION));
        $canPreview = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'txt', 'mp4', 'webm']);

        return [
            'file' => $file,
            'content' => $decryptedContent,
            'can_preview' => $canPreview,
            'extension' => $extension,
        ];
    }

    public function getAll()
    {
        // جلب الملفات النشطة فقط (اللي لسه شغالة)
        return SharedFile::where('user_id', Auth::id())
            ->active()
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getOne(int $id): ?SharedFile
    {
        return SharedFile::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();
    }

    public function delete(int $id): bool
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

            return true;
        }

        return false;
    }

    public function getStats(): array
    {
        $userId = Auth::id();

        $total = SharedFile::where('user_id', $userId)->count();
        $active = SharedFile::where('user_id', $userId)->active()->count();
        $expired = SharedFile::where('user_id', $userId)->expired()->count();

        return [
            'total' => $total,
            'active' => $active,
            'expired' => $expired,
        ];
    }

    protected function formatSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }
        return round($bytes, 2) . ' ' . $units[$i];
    }
}
