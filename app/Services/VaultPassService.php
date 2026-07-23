<?php

namespace App\Services;

use App\Models\Password;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class VaultPassService
{
    protected $cryptoService;

    public function __construct(CryptoService $cryptoService)
    {
        $this->cryptoService = $cryptoService;
    }

    // ===== إضافة كلمة مرور جديدة =====
    public function store(array $data): Password
    {
        $userKey = $this->getUserKey();
        $encryptedPassword = $this->cryptoService->encrypt($data['password'], $userKey);
        
        $passGuard = new PassGuardService();
        $strength = $passGuard->check($data['password']);

        return Password::create([
            'user_id' => Auth::id(),
            'website_name' => $data['website_name'],
            'website_url' => $data['website_url'] ?? null,
            'username' => $data['username'],
            'password' => $encryptedPassword,
            'notes' => $data['notes'] ?? null,
            'category' => $data['category'] ?? 'أخرى',
            'strength_score' => $strength['score'],
            'last_updated' => now(),
        ]);
    }

    // ===== جلب كل كلمات المرور =====
    public function getAll()
    {
        return Password::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
    }

    // ===== جلب كلمة مرور واحدة (مع فك التشفير) =====
    public function getOne(int $id): ?Password
    {
        $password = Password::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();

        if ($password) {
            $userKey = $this->getUserKey();
            $password->decrypted_password = $this->cryptoService->decrypt($password->password, $userKey);
        }

        return $password;
    }

    // ===== تحديث كلمة مرور =====
    public function update(int $id, array $data): ?Password
    {
        $password = Password::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();

        if (!$password) {
            return null;
        }

        $userKey = $this->getUserKey();

        if (isset($data['password'])) {
            $data['password'] = $this->cryptoService->encrypt($data['password'], $userKey);
            $passGuard = new PassGuardService();
            $strength = $passGuard->check($data['password']);
            $data['strength_score'] = $strength['score'];
            $data['last_updated'] = now();
        }

        $password->update($data);
        return $password;
    }

    // ===== حذف كلمة مرور =====
    public function delete(int $id): bool
    {
        $password = Password::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();

        if ($password) {
            return $password->delete();
        }

        return false;
    }

    // ===== جلب التصنيفات المتاحة =====
    public function getCategories(): array
    {
        return [
            'سوشيال ميديا',
            'بنوك وبطاقات',
            'إيميلات',
            'حسابات عمل',
            'اشتراكات',
            'ألعاب',
            'أخرى'
        ];
    }

    // ===== توليد كلمة مرور قوية =====
    public function generatePassword(int $length = 16, bool $uppercase = true, bool $numbers = true, bool $symbols = true): string
    {
        $chars = 'abcdefghijklmnopqrstuvwxyz';
        if ($uppercase) $chars .= 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        if ($numbers) $chars .= '0123456789';
        if ($symbols) $chars .= '!@#$%^&*()_+-=';
        
        $password = '';
        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $password;
    }

    // ===== تصدير كلمات المرور (CSV) =====
    public function exportCSV(): string
    {
        $passwords = $this->getAll();
        $userKey = $this->getUserKey();
        
        $filename = 'passwords_export_' . date('Y-m-d') . '.csv';
        $handle = fopen('php://temp', 'w');
        
        // UTF-8 BOM for Arabic support
        fputs($handle, "\xEF\xBB\xBF");
        
        // رأس الملف
        fputcsv($handle, ['الموقع', 'اسم المستخدم', 'كلمة المرور', 'الملاحظات', 'التصنيف', 'آخر تحديث']);
        
        foreach ($passwords as $item) {
            $decrypted = $this->cryptoService->decrypt($item->password, $userKey);
            fputcsv($handle, [
                $item->website_name,
                $item->username,
                $decrypted,
                $item->notes,
                $item->category,
                $item->updated_at->format('Y-m-d')
            ]);
        }
        
        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);
        
        return $content;
    }

    // ===== مفتاح المستخدم =====
    protected function getUserKey(): string
    {
        $user = Auth::user();
        return hash('sha256', $user->email . $user->id . config('app.key'));
    }

    // ===== إحصائيات =====
    public function getStats(): array
    {
        $total = Password::where('user_id', Auth::id())->count();
        $weak = Password::where('user_id', Auth::id())
            ->where('strength_score', '<', 40)
            ->count();
        $strong = Password::where('user_id', Auth::id())
            ->where('strength_score', '>=', 80)
            ->count();

        $categories = Password::where('user_id', Auth::id())
            ->select('category')
            ->selectRaw('count(*) as count')
            ->groupBy('category')
            ->pluck('count', 'category')
            ->toArray();

        return [
            'total' => $total,
            'weak' => $weak,
            'strong' => $strong,
            'categories' => $categories,
        ];
    }
}