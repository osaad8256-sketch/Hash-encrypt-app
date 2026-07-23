<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class AnonMailService
{
    // ===== إنشاء بريد مؤقت من TempMail =====
    public function createTempEmail()
    {
        try {
            $response = Http::timeout(10)->post('https://api.tempmail.lol/v2/inbox/create');

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'email' => $data['address'] ?? null,
                    'token' => $data['token'] ?? null,
                ];
            }

            return null;
        } catch (\Exception $e) {
            return null;
        }
    }

    // ===== جلب رسائل البريد المؤقت =====
    public function getMessages($token)
    {
        try {
            $response = Http::timeout(10)->get('https://api.tempmail.lol/v2/inbox', [
                'token' => $token
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['emails'] ?? [];
            }

            return [];
        } catch (\Exception $e) {
            return [];
        }
    }
}