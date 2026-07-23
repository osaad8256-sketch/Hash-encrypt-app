<?php

namespace App\Services;

class PassGuardService
{
    // قائمة أكثر 100 كلمة مرور ضعيفة شيوعاً
    protected $commonPasswords = [
        '123456', 'password', '123456789', '12345', '12345678',
        'qwerty', 'abc123', 'password1', '1234', 'admin',
        'letmein', 'welcome', 'monkey', 'dragon', 'master',
        'hello', 'freedom', 'whatever', '1234567', 'qwertyuiop',
        '111111', '123123', '654321', 'password123', '1234567890',
        'iloveyou', 'sunshine', 'princess', 'admin123', 'password!',
        'qwerty123', 'passw0rd', 'football', 'baseball', 'shadow',
        'superman', 'michael', 'jordan', 'hunter', 'trustno1',
        'batman', 'fuckyou', 'carlos', 'charlie', 'donald',
        'maggie', 'jessica', 'snoopy', 'buster', 'pepper',
        'george', 'andrew', 'thomas', 'daniel', 'anthony',
        'robert', 'james', 'john', 'david', 'joseph'
    ];

    public function check(string $password): array
    {
        $score = 0;
        $feedback = [];
        $length = strlen($password);

        // 1. الطول
        if ($length < 6) {
            $feedback[] = '❌ قصيرة جداً (أقل من 6 أحرف)';
        } elseif ($length >= 6 && $length < 8) {
            $score += 10;
            $feedback[] = '⚠️ قصيرة (6-7 أحرف)';
        } elseif ($length >= 8 && $length < 12) {
            $score += 25;
            $feedback[] = '✅ طول جيد (8-11 حرف)';
        } elseif ($length >= 12 && $length < 16) {
            $score += 40;
            $feedback[] = '✅⭐ طول ممتاز (12-15 حرف)';
        } else {
            $score += 50;
            $feedback[] = '✅🏆 طول خارق (16+ حرف)';
        }

        // 2. أحرف كبيرة
        if (preg_match('/[A-Z]/', $password)) {
            $score += 15;
            $feedback[] = '✅ تحتوي على أحرف كبيرة';
        } else {
            $feedback[] = '❌ ينصح بإضافة أحرف كبيرة (A-Z)';
        }

        // 3. أحرف صغيرة
        if (preg_match('/[a-z]/', $password)) {
            $score += 15;
            $feedback[] = '✅ تحتوي على أحرف صغيرة';
        } else {
            $feedback[] = '❌ ينصح بإضافة أحرف صغيرة (a-z)';
        }

        // 4. أرقام
        if (preg_match('/[0-9]/', $password)) {
            $score += 15;
            $feedback[] = '✅ تحتوي على أرقام';
        } else {
            $feedback[] = '❌ ينصح بإضافة أرقام (0-9)';
        }

        // 5. رموز خاصة
        if (preg_match('/[!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?]/', $password)) {
            $score += 20;
            $feedback[] = '✅ تحتوي على رموز خاصة';
        } else {
            $feedback[] = '❌ ينصح بإضافة رموز خاصة (!@#$%^&*)';
        }

        // 6. كلمات المرور الضعيفة
        if (in_array(strtolower($password), $this->commonPasswords)) {
            $score = 0;
            $feedback = ['❌❌❌ هذه كلمة مرور ضعيفة جداً ومعروفة!'];
        }

        // 7. تكرار الأحرف
        if (preg_match('/(.)\1{2,}/', $password)) {
            $score -= 10;
            $feedback[] = '⚠️ يوجد تكرار للأحرف (مثل aaa)';
        }

        // 8. أنماط لوحة المفاتيح
        $keyboardPatterns = ['qwerty', 'asdfgh', 'zxcvbn', 'qwertyuiop', 'asdfghjkl'];
        foreach ($keyboardPatterns as $pattern) {
            if (str_contains(strtolower($password), $pattern)) {
                $score -= 15;
                $feedback[] = '⚠️ يحتوي على نمط لوحة مفاتيح (qwerty)';
                break;
            }
        }

        // 9. كلمات متتالية
        $sequential = ['123', '234', '345', '456', '567', '678', '789', 'abc', 'bcd', 'cde', 'def'];
        foreach ($sequential as $seq) {
            if (str_contains($password, $seq)) {
                $score -= 10;
                $feedback[] = '⚠️ يحتوي على أرقام/حروف متتالية';
                break;
            }
        }

        // 10. كلمات شائعة في اللغة
        $commonWords = ['password', 'admin', 'user', 'login', 'welcome', 'hello', 'love', 'god', 'secret', '123'];
        foreach ($commonWords as $word) {
            if (str_contains(strtolower($password), $word)) {
                $score -= 10;
                $feedback[] = '⚠️ يحتوي على كلمة شائعة';
                break;
            }
        }

        // 11. تاريخ الميلاد (أرقام متتالية 4 أرقام)
        if (preg_match('/\d{4}/', $password)) {
            $score -= 5;
            $feedback[] = '⚠️ يحتوي على أرقام (قد تكون تاريخ ميلاد)';
        }

        // تحديد النتيجة النهائية
        $score = max(0, min(100, $score));

        // ===== وقت الاختراق =====
        $crackTime = $this->estimateCrackTime($password);

        // ===== طرق الاختراق =====
        $attackMethods = $this->getAttackMethods($password, $score);

        // ===== النتيجة النهائية =====
        $result = $this->getResult($score);

        return [
            'score' => $score,
            'strength' => $result['strength'],
            'color' => $result['color'],
            'emoji' => $result['emoji'],
            'feedback' => $feedback,
            'crack_time' => $crackTime,
            'length' => $length,
            'has_uppercase' => (bool) preg_match('/[A-Z]/', $password),
            'has_lowercase' => (bool) preg_match('/[a-z]/', $password),
            'has_numbers' => (bool) preg_match('/[0-9]/', $password),
            'has_special' => (bool) preg_match('/[!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?]/', $password),
            'attack_methods' => $attackMethods,
            'is_common' => in_array(strtolower($password), $this->commonPasswords),
        ];
    }

    private function estimateCrackTime(string $password): string
    {
        $charset = 0;
        if (preg_match('/[a-z]/', $password)) $charset += 26;
        if (preg_match('/[A-Z]/', $password)) $charset += 26;
        if (preg_match('/[0-9]/', $password)) $charset += 10;
        if (preg_match('/[!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?]/', $password)) $charset += 32;

        $combinations = pow($charset, strlen($password));
        $guessesPerSecond = 1e9;

        $seconds = $combinations / $guessesPerSecond;

        if ($seconds < 60) return 'أقل من دقيقة ⚡';
        if ($seconds < 3600) return round($seconds / 60) . ' دقيقة';
        if ($seconds < 86400) return round($seconds / 3600) . ' ساعة';
        if ($seconds < 31536000) return round($seconds / 86400) . ' يوم';
        if ($seconds < 31536000 * 100) return round($seconds / 31536000) . ' سنة';
        return 'أكثر من 100 سنة 🛡️';
    }

    private function getAttackMethods(string $password, int $score): array
    {
        $methods = [];

        // هجوم القاموس
        if (in_array(strtolower($password), $this->commonPasswords)) {
            $methods[] = [
                'name' => 'هجوم القاموس (Dictionary Attack)',
                'icon' => '📖',
                'description' => 'كلمة المرور موجودة في قائمة الكلمات الشائعة'
            ];
        }

        // هجوم القوة العمياء
        if (strlen($password) < 8) {
            $methods[] = [
                'name' => 'هجوم القوة العمياء (Brute Force)',
                'icon' => '💪',
                'description' => 'كلمة المرور قصيرة وسهلة التخمين'
            ];
        }

        // هجوم الأنماط
        $patterns = ['qwerty', 'asdfgh', '123456', 'abcdef'];
        foreach ($patterns as $pattern) {
            if (str_contains(strtolower($password), $pattern)) {
                $methods[] = [
                    'name' => 'هجوم الأنماط (Pattern Attack)',
                    'icon' => '🔍',
                    'description' => 'يحتوي على نمط معروف مثل (qwerty, 123456)'
                ];
                break;
            }
        }

        // هجوم التكرار
        if (preg_match('/(.)\1{2,}/', $password)) {
            $methods[] = [
                'name' => 'هجوم التكرار (Repeated Characters)',
                'icon' => '🔁',
                'description' => 'يحتوي على أحرف مكررة مما يسهل اختراقه'
            ];
        }

        // مقاوم للهجمات
        if ($score >= 80 && empty($methods)) {
            $methods[] = [
                'name' => '✅ مقاوم للهجمات',
                'icon' => '🛡️',
                'description' => 'كلمة مرور قوية جداً، صعبة الاختراق'
            ];
        }

        return $methods;
    }

    private function getResult(int $score): array
    {
        if ($score >= 80) {
            return [
                'strength' => 'خارقة 💪',
                'color' => '#22c55e',
                'emoji' => '🏆'
            ];
        } elseif ($score >= 60) {
            return [
                'strength' => 'قوية 🔒',
                'color' => '#3b82f6',
                'emoji' => '🔒'
            ];
        } elseif ($score >= 40) {
            return [
                'strength' => 'متوسطة ⚠️',
                'color' => '#f59e0b',
                'emoji' => '⚠️'
            ];
        } elseif ($score >= 20) {
            return [
                'strength' => 'ضعيفة ❌',
                'color' => '#ef4444',
                'emoji' => '❌'
            ];
        } else {
            return [
                'strength' => 'خطيرة 🚨',
                'color' => '#dc2626',
                'emoji' => '🚨'
            ];
        }
    }
}