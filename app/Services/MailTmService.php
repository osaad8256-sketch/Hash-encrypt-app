<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class MailTmService
{
    protected $baseUrl = 'https://api.mail.tm';

    // ===== إنشاء بريد مؤقت =====
    public function createEmail()
    {
        try {
            // 1. جلب دومين متاح
            $domains = Http::get($this->baseUrl . '/domains');
            $domain = $domains->json()[0]['domain'] ?? 'mail.tm';

            // 2. توليد بريد عشوائي
            $prefix = $this->generateRandomString(8);
            $email = $prefix . '@' . $domain;
            $password = $this->generateRandomString(12);

            // 3. إنشاء حساب
            $response = Http::post($this->baseUrl . '/accounts', [
                'address' => $email,
                'password' => $password,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'email' => $data['address'] ?? $email,
                    'password' => $password,
                    'id' => $data['id'] ?? null,
                ];
            }

            return null;
        } catch (\Exception $e) {
            return null;
        }
    }

    // ===== جلب رمز الدخول (Token) =====
    public function getToken($email, $password)
    {
        try {
            $response = Http::post($this->baseUrl . '/token', [
                'address' => $email,
                'password' => $password,
            ]);

            if ($response->successful()) {
                return $response->json()['token'] ?? null;
            }

            return null;
        } catch (\Exception $e) {
            return null;
        }
    }

    // ===== جلب الرسائل =====
    public function getMessages($token)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->get($this->baseUrl . '/messages');

            if ($response->successful()) {
                return $response->json();
            }

            return [];
        } catch (\Exception $e) {
            return [];
        }
    }

    private function generateRandomString($length = 8)
    {
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $result = '';
        for ($i = 0; $i < $length; $i++) {
            $result .= $characters[random_int(0, strlen($characters) - 1)];
        }
        return $result;
    }
}