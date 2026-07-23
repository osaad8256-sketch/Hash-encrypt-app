<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GuerrillaMailService
{
    protected $baseUrl = 'https://api.guerrillamail.com/ajax.php';

    // ===== إنشاء بريد مؤقت =====
    public function createEmail()
    {
        try {
            $response = Http::get($this->baseUrl, [
                'f' => 'get_email_address',
                'ip' => '127.0.0.1',
                'agent' => 'Mozilla/5.0',
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'email' => $data['email_addr'] ?? null,
                    'sid_token' => $data['sid_token'] ?? null,
                ];
            }

            return null;
        } catch (\Exception $e) {
            return null;
        }
    }

    // ===== جلب الرسائل =====
    public function getMessages($sidToken)
    {
        try {
            $response = Http::get($this->baseUrl, [
                'f' => 'fetch_email',
                'sid_token' => $sidToken,
                'seq' => 0,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return $data['list'] ?? [];
            }

            return [];
        } catch (\Exception $e) {
            return [];
        }
    }

    // ===== جلب محتوى رسالة =====
    public function getMessageContent($sidToken, $emailId)
    {
        try {
            $response = Http::get($this->baseUrl, [
                'f' => 'fetch_email',
                'sid_token' => $sidToken,
                'email_id' => $emailId,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            return null;
        } catch (\Exception $e) {
            return null;
        }
    }

    // ===== حذف بريد مؤقت =====
    public function deleteEmail($sidToken, $emailId)
    {
        try {
            $response = Http::get($this->baseUrl, [
                'f' => 'del_email',
                'sid_token' => $sidToken,
                'email_id' => $emailId,
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }
}