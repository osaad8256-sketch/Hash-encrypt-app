<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TempMailService
{
    protected $baseUrl = 'https://api.tempmail.lol/v2';

    // ===== إنشاء بريد مؤقت =====
    public function createEmail()
    {
        try {
            $response = Http::post($this->baseUrl . '/inbox/create');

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

    // ===== جلب الرسائل =====
    public function getMessages($token)
    {
        try {
            $response = Http::get($this->baseUrl . '/inbox', [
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