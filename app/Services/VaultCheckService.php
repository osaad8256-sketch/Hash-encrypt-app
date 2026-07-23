<?php

namespace App\Services;

use App\Models\BreachCheck;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Notifications\BreachDetectedNotification;
use App\Models\User;

class VaultCheckService
{
    public function checkEmail(string $email): array
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['error' => 'صيغة الإيميل غير صحيحة', 'breaches' => [], 'count' => 0];
        }

        try {
            // استخدام API XposedOrNot (مجاني)
            $response = Http::timeout(30)
                ->get('https://api.xposedornot.com/v1/check-email/' . urlencode($email));

            if ($response->successful()) {
                $data = $response->json();
                
                $breaches = [];
                if (isset($data['breaches']) && is_array($data['breaches'])) {
                    foreach ($data['breaches'] as $breach) {
                        $breaches[] = [
                            'Name' => $breach[0] ?? 'غير معروف',
                            'Title' => $breach[0] ?? 'غير معروف',
                            'BreachDate' => $breach[1] ?? 'غير معروف',
                        ];
                    }
                }

                $this->saveCheckResult($email, $breaches);

                // 🔔 إرسال إشعار إذا كان هناك تسريبات
                if (count($breaches) > 0) {
                    $admins = User::where('is_admin', true)->get();
                    foreach ($admins as $admin) {
                        $admin->notify(new BreachDetectedNotification($email, count($breaches)));
                    }
                }
                
                return [
                    'error' => null,
                    'breaches' => $breaches,
                    'count' => count($breaches),
                    'breached' => count($breaches) > 0
                ];
            }

            if ($response->status() === 404) {
                $this->saveCheckResult($email, []);
                return ['error' => null, 'breaches' => [], 'count' => 0, 'breached' => false];
            }

            return ['error' => 'HTTP ' . $response->status(), 'breaches' => [], 'count' => 0];

        } catch (\Exception $e) {
            return ['error' => 'حدث خطأ: ' . $e->getMessage(), 'breaches' => [], 'count' => 0];
        }
    }

    protected function saveCheckResult(string $email, array $breaches): void
    {
        BreachCheck::create([
            'user_id' => Auth::id(),
            'email' => $email,
            'breaches_found' => count($breaches),
            'breach_details' => $breaches,
            'checked_at' => now(),
        ]);
    }

    public function getHistory()
    {
        return BreachCheck::where('user_id', Auth::id())
            ->orderBy('checked_at', 'desc')
            ->get();
    }

    public function getStats(): array
    {
        $total = BreachCheck::where('user_id', Auth::id())->count();
        $breached = BreachCheck::where('user_id', Auth::id())
            ->where('breaches_found', '>', 0)
            ->count();
        $safe = BreachCheck::where('user_id', Auth::id())
            ->where('breaches_found', 0)
            ->count();

        return [
            'total' => $total,
            'breached' => $breached,
            'safe' => $safe,
        ];
    }
}